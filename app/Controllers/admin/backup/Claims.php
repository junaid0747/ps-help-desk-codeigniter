<?php

namespace App\Controllers;

use App\Libraries\UploadService;
use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;

class Claims extends BaseController
{
    use ResponseTrait;

    protected $modal;
    protected $session;
    protected $uri;
    protected $storageType;
    protected $azureAccount;
    protected $azureContainer;
    protected $uploadService;


    public function __construct()
    {
        $this->modal = model('CommonModel'); // Assuming you've created a CommonModel
        $this->session = \Config\Services::session();
        $this->uri = service('uri');
        helper('url');
        date_default_timezone_set('Asia/Dubai');
        $this->storageType = env('STORAGE_TYPE'); // 'local' or 'azure'
        $this->azureAccount = env('AZURE_STORAGE_ACCOUNT_NAME');
        $this->azureContainer = env('AZURE_STORAGE_CONTAINER');
        $this->uploadService = new UploadService();
    }

    public function claims_list()
    {
        if (!$this->session->get('email')) {
            return redirect()->to(base_url("admin/login"));
        }

        $data = [];
        $data['breadcrumb'] = ['Home' => base_url('admin/home'), 'Claims' => ''];
        $data['page_heading'] = 'Claims List';
        $data['page_desc'] = 'All customer claims list, You can edit, update or delete them.';

        $claimsData = $this->modal->getAll('claims');
        $data['claims'] = $claimsData ? $this->claimDetails($claimsData) : [];

        return view('admin/claims', $data);
    }

    public function customer_claims($user_id = '')
    {
        if (!$this->session->get('email')) {
            return redirect()->to(base_url("admin/login"));
        }

        $url_id = $this->uri->getSegment(3);
        $user_id = base64_decode($url_id);

        $data = [];
        $data['breadcrumb'] = ['Home' => base_url('admin/home'), 'Claims' => ''];
        $data['page_heading'] = 'Customer Claims List';
        $data['page_desc'] = 'Customer claims list, You can edit, update or delete them.';

        $claimsData = $this->modal->getAll('claims', ['user_id' => $user_id]);
        $data['claims'] = $claimsData ? $this->claimDetails($claimsData) : [];
        $data['claim_by'] = $this->claimBy($user_id);

        return view('admin/customer_claims', $data);
    }

    public function customer_claim_details($claim_id = '')
    {
        if (!$this->session->get('email')) {
            return redirect()->to(base_url("admin/login"));
        }

        $url_id = $this->uri->getSegment(4);
        $claim_id = base64_decode($url_id);

        $data = [];
        $data['breadcrumb'] = ['Home' => base_url('admin/home'), 'Claims' => ''];
        $data['page_heading'] = 'Customer Claim Details';
        $data['page_desc'] = 'Customer claim details, You can edit, update or delete them.';

        $claimDetails = $this->modal->getOne('claims', ['id' => $claim_id]);
        $data['claim_details'] = $this->oneClaim($claimDetails);
        $data['is_new_message'] = $this->checkChatNewMessage($claim_id, $this->session->get('id'));
        $data['chat_list'] = $this->getChatData($claim_id);

        return view('admin/claim-details', $data);
    }

    protected function claimDetails($claims)
    {
        $data = [];
        foreach ($claims as $item) {
            $data[] = $this->oneClaim($item);
        }
        return $data;
    }

    protected function oneClaim($item)
    {
        $by = $this->claimBy($item['user_id']);
        $data = [
            'id' => $item['id'],
            'item_no' => $item['item_no'],
            'quantity' => $item['quantity'],
            'chassis' => empty($item['chassis_number']) ? '' : $item['chassis_number'],
            'app_model' => empty($item['application_model']) ? '' : $item['application_model'],
            'reason' => empty($item['reason']) ? '' : $item['reason'],
            'company' => empty($item['company']) ? '' : $item['company'],
            'details' => $item['details'],
            'added' => date('jS F, Y', strtotime($item['added'])),
            'status' => $item['status'],
            'closing' => empty($item['close_date']) ? '' : date('jS F, Y', strtotime($item['close_date'])),
            'name' => $by['name'],
            'phone' => $by['phone'],
            'number' => $by['number'],
        ];

        // Getting Attached Images with Claim
        $images = [];
        if (!empty($item['images'])) {
            $image_ids = explode(',', $item['images']);
            foreach ($image_ids as $img) {
                $result = $this->modal->getAll('claim_attachments', ['id' => $img]);
                if (!empty($result) && is_array($result)) {
                    foreach ($result as $atch) {

                        $currentTimestamp = time();
                        $expiryTime = strtotime($atch['sas_expiry'] ?? 0);

                        if ($this->storageType === 'azure') {
                            if (empty($atch['sas_url']) || $currentTimestamp >= $expiryTime) {
                                $sasUrl = $this->uploadService->generateAzureBlobSasUrl($atch['attach_src']);
                                $expiry = date('Y-m-d H:i:s', $currentTimestamp + (60 * 60)); // 1 hour expiry

                                // Save to DB
                                $claimAttachmentModel = new \App\Models\ClaimAttachmentsModel();
                                $claimAttachmentModel->update($atch['id'], [
                                    'sas_url'    => $sasUrl,
                                    'sas_expiry' => $expiry,
                                ]);
                            } else {
                                $sasUrl = $atch['sas_url'];
                            }

                            $images[] = $sasUrl;
                        } else {
                            $images[] = base_url('uploads/' . $atch['attach_src']);
                        }
                    }
                }
            }
        }
        $data['images'] = $images;
        return $data;
    }

    protected function claimBy($user_id)
    {
        $data = [];
        $result = $this->modal->getOne('users', ['id' => $user_id]);
        if (!empty($result) && is_array($result)) {
            $data = [
                'name' => $result['name'],
                'phone' => $result['phone'],
                'number' => $result['customer_no'],
            ];
        }
        return $data;
    }

    public function getClaim()
    {
        $response = ['response' => 'empty'];

        if ($this->request->getMethod() === 'post') {
            $id = $this->request->getPost('id');
            $result = $this->modal->getOne('users', ['id' => $id]);

            if (!empty($result) && is_array($result)) {
                $response['response'] = 'success';
                $response['data'] = [
                    'name' => $result['name'],
                    'email' => $result['email'],
                    'phone' => $result['phone'],
                    'number' => $result['customer_no'],
                    'password' => base64_decode($result['enc_pass']),
                ];
            } else {
                $response['response'] = 'error';
            }
        }

        return $this->response->setJSON($response);
    }

    public function deleteClaim()
    {
        $response = ['response' => 'empty'];

        if ($this->request->getMethod() === 'post' && $this->request->getPost('id')) {
            $id = $this->request->getPost('id');
            $result = $this->modal->getOne('claims', ['id' => $id]);

            if (!empty($result) && is_array($result)) {
                $deleted = $this->modal->letDelete('claims', $id);
                if ($deleted !== false) {
                    $response['response'] = 'success';
                } else {
                    $response['response'] = 'error';
                }
            } else {
                $response['response'] = 'not_found';
            }
        }

        return $this->response->setJSON($response);
    }

    public function claimInProgress()
    {
        $response = ['response' => 'empty'];

        if ($this->request->getMethod() === 'post' && $this->request->getPost('id')) {
            $id = $this->request->getPost('id');
            $result = $this->modal->getOne('claims', ['id' => $id]);

            if (!empty($result) && is_array($result)) {
                $updated = $this->modal->letUpdate('claims', ['status' => 'progress'], $id);
                if ($updated !== false) {
                    $response['response'] = 'success';
                } else {
                    $response['response'] = 'error';
                }
            } else {
                $response['response'] = 'not_found';
            }
        }

        return $this->response->setJSON($response);
    }

    public function checkNewMessage()
    {
        $response = ['response' => 'empty'];

        if ($this->request->getMethod() === 'post' && $this->request->getPost('id')) {
            $where = [
                'claim_id' => $this->request->getPost('id'),
                'admin_sent' => '0',
                'is_read' => '0',
                'is_alerted' => '0'
            ];

            $result = $this->modal->getOne('claims_chat', $where, 'id,message', 'id', 'DESC');

            if ($result !== false && is_array($result)) {
                $response['response'] = 'success';
                $response['message'] = base64_decode($result['message']);
                $this->modal->letUpdate('claims_chat', ['is_alerted' => '1'], $result['id']);
            } else {
                $response['response'] = 'not_found';
            }
        }

        return $this->response->setJSON($response);
    }

    public function getChatHistoryData()
    {
        $response = ['response' => 'empty'];

        if ($this->request->getMethod() === 'post' && $this->request->getPost('id')) {
            $claim_id = $this->request->getPost('id');
            $chatHistory = $this->getChatData($claim_id);

            if (!empty($chatHistory) && count($chatHistory) > 0) {
                $response['response'] = 'success';
                $response['is_scroll'] = '0';

                $where = [
                    'claim_id' => $this->request->getPost('id'),
                    'admin_sent' => '0',
                    'is_alerted' => '0'
                ];

                $result = $this->modal->getOne('claims_chat', $where, 'id', 'id', 'DESC');

                if ($result !== false && is_array($result)) {
                    $response['is_scroll'] = '1';
                }

                $where = [
                    'claim_id' => $this->request->getPost('id'),
                    'admin_sent' => '0'
                ];

                $this->modal->letUpdate('claims_chat', ['is_read' => '1', 'is_alerted' => '1'], null, $where);
                $response['chat_list'] = $chatHistory;
            } else {
                $response['response'] = 'not_found';
            }
        }

        return $this->response->setJSON($response);
    }

    public function sendMessageToClaimClient()
    {
        $response = ['response' => 'empty'];

        if (
            $this->request->getMethod() === 'post' &&
            $this->request->getPost('id') &&
            $this->request->getPost('message')
        ) {

            $claim_id = $this->request->getPost('id');
            $message = $this->request->getPost('message');
            $client_id = '';

            $result = $this->modal->getOne('claims', ['id' => $claim_id], 'user_id');

            if ($result !== false && is_array($result)) {
                $client_id = $result['user_id'];
            }

            $addMessage = [
                'claim_id' => $claim_id,
                'sender_id' => $this->session->get('id'),
                'admin_sent' => '1',
                'message' => base64_encode($message),
                'added_date' => date('Y-m-d'),
                'added_time' => date('H:i:s'),
                'is_read' => '0',
                'status' => '1',
                'is_alerted' => '1',
            ];

            $messageAdded = $this->modal->addNew('claims_chat', $addMessage);

            if ($messageAdded !== false) {
                $res = $this->sendFirebase($client_id, $message, $claim_id, $messageAdded);
                $response['notification'] = $res;
                $response['response'] = 'success';
                $response['chat_list'] = $this->getChatData($claim_id);
            } else {
                $response['response'] = 'error';
            }
        }

        return $this->response->setJSON($response);
    }

    protected function sendFirebase($userID, $message, $claimID, $messageID = '', $type = null)
    {
        $now = date('Y-m-d H:i:s');
        $userTokenModel = new \App\Models\UserTokenModel();
        $userTokens = $userTokenModel
            ->where('user_id', $userID)
            ->where('status', '1')
            ->where('max_validity >=', $now)
            ->findAll();

        if (empty($userTokens)) {
            return false;
        }

        $accessToken = $this->getGoogleAccessToken();

        $data = [
            'title'         => getenv('FIREBASE_TITLE'),
            'body'          => $message,
            "claim_id"      => strval($claimID),
            "receiver_id"   => strval($userID),
            "sender_id"     => strval(session()->get('id')),
            "message_id"    => $messageID != '' ? strval($messageID) : '',
            "message_text"  => $message,
            'type'          => $type,
            "date"          => date('d/m/Y'),
            "time"          => date('h:iA'),
        ];

        $response = false;
        foreach ($userTokens as $token) {
            $response = $this->sendFirebaseNotification($token['device_token'], $message, $accessToken, $data);
        }

        return $response;
    }

    protected function sendFirebaseNotification($deviceToken, $body, $accessToken, $data = [])
    {
        $fields = [
            'message' => [
                'token' => $deviceToken,
                'notification' => [
                    'title' => getenv('FIREBASE_TITLE') ?: 'Parts-Specialists',
                    'body' => $body,
                ],
                'android' => [
                    'notification' => [
                        'sound' => getenv('FIREBASE_NOTIFICATION_SOUND') ?: 'default'
                    ]
                ],
                'apns' => [
                    'payload' => [
                        'aps' => [
                            'sound' => getenv('FIREBASE_NOTIFICATION_SOUND') ?: 'default'
                        ]
                    ]
                ],
                'data' => $data
            ]
        ];

        $headers = [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json"
        ];

        $firebaseUrl = "https://fcm.googleapis.com/v1/projects/" . getenv('FIREBASE_PROJECT_ID') . "/messages:send";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $firebaseUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

        $result = curl_exec($ch);
        if ($result === FALSE) {
            die('Curl failed: ' . curl_error($ch));
        }

        curl_close($ch);
        log_message('error', 'FCM result: ' . print_r($result, true));

        return $result;
    }


    protected function getGoogleAccessToken()
    {
        $keyFilePath = ROOTPATH  . getenv('FIREBASE_CREDENTIALS_PATH');

        if (!is_file($keyFilePath)) {
            throw new \Exception('Firebase service account file not found at: ' . $keyFilePath);
        }

        log_message('error', 'Config File : ' . $keyFilePath);

        $credentials = json_decode(file_get_contents($keyFilePath), true);

        $clientEmail = $credentials['client_email'];
        $privateKey = $credentials['private_key'];

        $jwtHeader = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));

        // Ensure correct iat and exp values
        $iat = time();
        $exp = $iat + 3600; // Set exp to 1 hour later

        log_message('error', 'JWT iat: ' . $iat);
        log_message('error', 'JWT exp: ' . $exp);

        $jwtPayload = base64_encode(json_encode([
            'iss'   => $clientEmail,
            'scope' => getenv('FIREBASE_JWT_SCOPE') ?: 'https://www.googleapis.com/auth/firebase.messaging',
            'aud'   => getenv('FIREBASE_TOKEN_URL') ?: 'https://oauth2.googleapis.com/token',
            'exp'   => $exp,
            'iat'   => $iat,
        ]));

        $signature = '';
        openssl_sign("$jwtHeader.$jwtPayload", $signature, $privateKey, 'sha256');
        $jwt = "$jwtHeader.$jwtPayload." . base64_encode($signature);

        $postData = http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, getenv('FIREBASE_TOKEN_URL') ?: 'https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (!isset($response['access_token'])) {
            die('Failed to get access token: ' . json_encode($response));
        }

        return $response['access_token'];
    }

    public function claimClose()
    {
        $now_date = date('Y-m-d H:i:s');
        $response = ['response' => 'empty'];

        if ($this->request->getMethod() === 'post' && $this->request->getPost('id')) {
            $id = $this->request->getPost('id');
            $result = $this->modal->getOne('claims', ['id' => $id]);

            if (!empty($result) && is_array($result)) {
                $updated = $this->modal->letUpdate('claims', ['status' => 'closed', 'close_date' => $now_date], $id);

                if ($updated !== false) {
                    $response['response'] = 'success';
                    $response['date'] = date('jS F, Y', strtotime($now_date));
                } else {
                    $response['response'] = 'error';
                }
            } else {
                $response['response'] = 'not_found';
            }
        }

        return $this->response->setJSON($response);
    }

    protected function checkChatNewMessage($claim_id, $user_id)
    {
        $response = 0;
        $where = [
            'claim_id' => $claim_id,
            'sender_id !=' => $user_id,
            'admin_sent' => '0',
            'is_read' => '0'
        ];

        $result = $this->modal->getOne('claims_chat', $where, 'COUNT(id) as newMessages');

        if ($result !== false && !empty($result['newMessages'])) {
            $response = $result['newMessages'];
        }

        return $response;
    }

    protected function getChatData($claim_id, $load = 'all')
    {
        $response = [];

        if ($load == 'all') {
            $sql = "SELECT added_date FROM claims_chat WHERE claim_id = '" . $claim_id . "' AND status = '1' GROUP BY added_date";
        } else {
            $sql = "SELECT added_date FROM claims_chat WHERE claim_id = '" . $claim_id . "' AND is_read = '0' AND admin_sent = '0' AND status = '1' GROUP BY added_date";
        }

        $chatSQL = $this->modal->letQuery($sql);

        if ($chatSQL !== false) {
            foreach ($chatSQL as $chatDate) {
                $messagesData = [];
                $q = "SELECT id,sender_id,message,admin_sent,is_alerted,added_date,added_time FROM claims_chat WHERE claim_id = '" . $claim_id . "' AND added_date = '" . $chatDate['added_date'] . "'";
                $messagesSQL = $this->modal->letQuery($q);

                if ($messagesSQL !== false) {
                    foreach ($messagesSQL as $message) {
                        $senderData = $this->claimBy($message['sender_id']);
                        $messagesData[] = [
                            'message_id' => $message['id'],
                            'sender_id' => $message['sender_id'],
                            'sender_name' => $senderData['name'],
                            'admin_sent' => $message['admin_sent'],
                            'message_text' => base64_decode($message['message']),
                            'is_alerted' => $message['is_alerted'],
                            'date' => date('d/m/Y', strtotime($message['added_date'])),
                            'time' => date('h:iA', strtotime($message['added_time'])),
                        ];
                    }
                }

                $response[] = [
                    'date' => date('d/m/Y', strtotime($chatDate['added_date'])),
                    'chat_data' => $messagesData,
                ];
            }
        }

        return $response;
    }

    public function claimStatusUpdate()
    {
        $response = ['response' => 'empty'];
        $now_date = date('Y-m-d H:i:s');

        if (
            $this->request->getMethod() === 'post' &&
            $this->request->getPost('id') &&
            $this->request->getPost('status')
        ) {

            $claim_id = $this->request->getPost('id');
            $status = $this->request->getPost('status');

            $result = $this->modal->getOne('claims', ['id' => $claim_id], 'user_id');

            if (!empty($result) && is_array($result)) {
                $data = ['status' => $status];

                if ($status == 'closed') {
                    $data['close_date'] = $now_date;
                }

                $updated = $this->modal->letUpdate('claims', $data, $claim_id);

                if ($updated !== false) {
                    $message = "Your claim status has been updated to: " . ucfirst(str_replace("_", " ", $status));
                    $res = $this->sendFirebase($result['user_id'], $message, $claim_id, '', 'claim');
                    $response['notification'] = $res;
                    $response['response'] = 'success';
                    $response['date'] = date('jS F, Y', strtotime($now_date));
                } else {
                    $response['response'] = 'error';
                }
            } else {
                $response['response'] = 'not_found';
            }
        }

        return $this->response->setJSON($response);
    }
}
