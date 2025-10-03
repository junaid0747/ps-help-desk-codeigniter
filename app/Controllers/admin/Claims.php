<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Libraries\MailjetService;
use App\Libraries\TopDeskService;
use App\Libraries\UploadService;
use App\Models\CommonModel;
use CodeIgniter\I18n\Time;
use App\Services\LanguageService;

class Claims extends BaseController
{

    protected $commonModel;
    protected $topDesk;
    protected $storageType;
    protected $azureAccount;
    protected $azureContainer;
    protected $uploadService;
    protected $languageService;

    public function __construct()
    {
        // Load admin model
        $this->commonModel = new CommonModel();
        $this->topDesk = new TopDeskService();
        $this->uploadService = new UploadService();
        $this->languageService = new LanguageService();
        $this->storageType = env('STORAGE_TYPE'); // 'local' or 'azure'
        $this->azureAccount = env('AZURE_STORAGE_ACCOUNT_NAME');
        $this->azureContainer = env('AZURE_STORAGE_CONTAINER');
    }

    public function claims_list()
    {
        if (!session()->has('email')) {
            return redirect()->to(base_url("admin/login"));
        }

        $data = [];
        $data['breadcrumb']   = ['Home' => base_url('admin/home'), 'Claims' => ''];
        $data['page_heading'] = 'Claims List';
        $data['page_desc']    = 'All customer claims list, You can edit, update or delete them.';

        // Get all claims
        $claimsData = $this->commonModel->getAll('claims');
        $data['claims'] = is_array($claimsData) ? $this->claimDetails($claimsData) : [];

        return view('admin/claims', $data);
    }



    public function customerClaims($user_id = '')
    {
        if (!session()->has('email')) {
            return redirect()->to(base_url("admin/login"));
        }

        $data = [];
        $url_id = $this->request->getUri()->getSegment(3);
        $user_id = base64_decode($url_id);

        $data['breadcrumb']     = ['Home' => base_url('admin/home'), 'Claims' => ''];
        $data['page_heading']   = 'Customer Claims List';
        $data['page_desc']      = 'Customer claims list, You can edit, update or delete them.';

        $claimsData = $this->commonModel->getAll('claims', ['user_id' => $user_id]);
        $data['claims'] = ($claimsData !== false) ? $this->claimDetails($claimsData) : [];
        $data['claim_by'] = $this->claimBy($user_id);

        return view('admin/customer_claims', $data);
    }

    public function customerClaimDetails($claim_id = '')
    {
        if (!session()->has('email')) {
            return redirect()->to(base_url("admin/login"));
        }

        $data = [];
        $url_id = $this->request->getUri()->getSegment(4);
        $claim_id = base64_decode($url_id);

        $data['breadcrumb']     = ['Home' => base_url('admin/home'), 'Claims' => ''];
        $data['page_heading']   = 'Customer Claim Details';
        $data['page_desc']      = 'Customer claim details, You can edit, update or delete them.';

        $claimDetails = $this->commonModel->getOne('claims', ['id' => $claim_id]);

        $data['claim_details'] = $this->oneClaim($claimDetails);

        $data['is_new_message'] = $this->checkChatNewMessage($claim_id, session()->get('id'));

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
            'id'        => $item['id'],
            'incident_number'  => $item['incident_number'],
            'question'  => $item['question'],
            'subject'  => $item['subject'],
            'item_no'   => $item['item_no'],
            'quantity'  => $item['quantity'],
            'chassis'   => empty($item['chassis_number']) ? '' : $item['chassis_number'],
            'app_model' => empty($item['application_model']) ? '' : $item['application_model'],
            'reason'    => empty($item['reason']) ? '' : $item['reason'],
            'company'   => empty($item['company']) ? '' : $item['company'],
            'details'   => $item['details'],
            'added'     => date('jS F, Y', strtotime($item['added'])),
            'status'    => $item['status'],
            'closing'   => empty($item['close_date']) ? '' : date('jS F, Y', strtotime($item['close_date'])),
            'first_name' => $by['first_name'] ?? '',
            'name' => $by['name'] ?? '',
            'phone'     => $by['phone'] ?? '',
            'number'    => $by['customer_no'] ?? '',
            'incident_number'  => $item['incident_number'],

        ];

        // Getting Attached Images with Claim
        $images = [];
        if (!empty($item['images'])) {
            $image_ids = explode(',', $item['images']);
            foreach ($image_ids as $img) {
                $result = $this->commonModel->getAll('claim_attachments', ['id' => $img]);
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
        $result = $this->commonModel->getOne('users', ['id' => $user_id]);
        if (!empty($result['profile_image'])) {

            $currentTimestamp = time();
            $expiryTime = strtotime($result['sas_expiry'] ?? 0);

            if ($this->storageType === 'azure') {
                if (empty($result['sas_url']) || $currentTimestamp >= $expiryTime) {
                    $sasUrl = $this->uploadService->generateAzureBlobSasUrl($result['profile_image']);
                    $expiry = date('Y-m-d H:i:s', $currentTimestamp + (60 * 60)); // 1 hour expiry

                    // Save to DB
                    $claimAttachmentModel = new \App\Models\ClaimAttachmentsModel();
                    $claimAttachmentModel->update($result['id'], [
                        'sas_url'    => $sasUrl,
                        'sas_expiry' => $expiry,
                    ]);
                } else {
                    $sasUrl = $result['sas_url'];
                }

                $result['profile_image'] = $sasUrl;
            } else {
                $result['profile_image'] = base_url('uploads/' . $result['profile_image']);
            }
        } else {
            $result['profile_image'] = ''; // or null, depending on your use case
        }

        if (!empty($result) && is_array($result)) {
            unset($result['password'], $result['enc_pass']);
            $data = $result;
        }


        return $data;
    }

    public function getClaim()
    {
        $response = ['response' => 'empty'];
        if ($this->request->getMethod() === 'post') {
            $id = $this->request->getPost('id');
            $result = $this->commonModel->getOne('users', ['id' => $id]);

            if (!empty($result) && is_array($result)) {
                $response['response'] = 'success';
                $response['data'] = [
                    'name'      => $result['name'],
                    'email'     => $result['email'],
                    'phone'     => $result['phone'],
                    'number'    => $result['customer_no'],
                    'password'  => base64_decode($result['enc_pass']),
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

        $id = $this->request->getPost('id');
        $result = $this->commonModel->getOne('claims', ['id' => $id]);

        if (!empty($result) && is_array($result)) {
            $deleted = $this->commonModel->letDelete('claims', $id);
            if ($deleted !== false) {
                $response['response'] = 'success';
            } else {
                $response['response'] = 'error';
            }
        } else {
            $response['response'] = 'not_found';
        }

        return $this->response->setJSON($response);
    }

    public function claimInProgress()
    {
        $response = ['response' => 'empty'];
        if ($this->request->getMethod() === 'post' && $this->request->getPost('id') != '') {
            $id = $this->request->getPost('id');
            $result = $this->commonModel->getOne('claims', ['id' => $id]);

            if (!empty($result) && is_array($result)) {
                $updated = $this->commonModel->letUpdate('claims', ['status' => 'progress'], $id);
                $response['response'] = ($updated !== false) ? 'success' : 'error';
            } else {
                $response['response'] = 'not_found';
            }
        }
        return $this->response->setJSON($response);
    }

    // Chat Part
    private function utf8ize($mixed)
    {
        if (is_array($mixed)) {
            foreach ($mixed as $key => $value) {
                $mixed[$key] = $this->utf8ize($value);
            }
        } elseif (is_string($mixed)) {
            return mb_convert_encoding($mixed, 'UTF-8', 'UTF-8');
        }
        return $mixed;
    }


    public function checkNewMessage()
    {
        $response = ['response' => 'empty'];
        if ($this->request->getPost('id') != '') {
            $id = $this->request->getPost('id');
            $where = [
                'claim_id' => $id,
                'admin_sent' => '0',
                'is_read' => '0',
                'is_alerted' => '0'
            ];

            $result = $this->commonModel->getOne('claims_chat', $where, 'id,message', 'id', 'DESC');
            if ($result !== false && is_array($result)) {
                $response['response'] = 'success';
                $response['message'] = base64_decode($result['message']);
                $this->commonModel->letUpdate('claims_chat', ['is_alerted' => '1'], $result['id']);
            } else {
                $response['response'] = 'not_found';
            }
        }
        return $this->response->setJSON($response);
    }

    public function getChatHistoryData()
    {
        $response = ['response' => 'empty'];

        if ($this->request->getPost('id') != '') {
            $claim_id = $this->request->getPost('id');
            $chatHistory = $this->getChatData($claim_id);

            if (!empty($chatHistory) && count($chatHistory) > 0) {
                $response['response'] = 'success';
                $response['is_scroll'] = '0';

                $where = [
                    'claim_id' => $claim_id,
                    'admin_sent' => '0',
                    'is_alerted' => '0'
                ];
                $result = $this->commonModel->getOne('claims_chat', $where, 'id', 'id', 'DESC');

                if ($result !== false && is_array($result)) {
                    $response['is_scroll'] = '1';
                }

                $where = [
                    'claim_id' => $claim_id,
                    'admin_sent' => '0'
                ];
                $this->commonModel->letUpdate('claims_chat', ['is_read' => '1', 'is_alerted' => '1'], null, $where);
                $response['chat_list'] = $chatHistory;
            } else {
                $response['response'] = 'not_found';
            }
        }

        // ✅ Ensure all strings are UTF-8 encoded before sending
        $cleanResponse = $this->utf8ize($response);

        return $this->response->setJSON($cleanResponse);
    }

    private function cleanUtf8($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->cleanUtf8($value);
            }
        } elseif (is_string($data)) {
            $data = mb_convert_encoding($data, 'UTF-8', 'UTF-8');
        }
        return $data;
    }

    public function sendMessageToClaimClient()
    {
        $response = ['response' => 'empty'];

        $post = $this->request->getPost();

        if ($post['id'] != '' && $post['message'] != '') {
            $claim_id = $post['id'];
            $message = 'Parts Specialists Admin wrote: ' . $post['message'];

            // Getting Client Data
            $client_id = '';
            $result = $this->commonModel->getOne('claims', ['id' => $claim_id]);

            if ($result !== false && is_array($result)) {
                $client_id = $result['user_id'];
            }

            // Send Message to Admin With Notification
            $addMessage = [
                'claim_id'      => $claim_id,
                'sender_id'     => session()->get('id'),
                'admin_sent'    => '1',
                'message'       => base64_encode($message),
                'added_date'    => date('Y-m-d'),
                'added_time'    => date('H:i:s'),
                'is_read'       => '0',
                'status'        => '1',
                'is_alerted'    => '1',
            ];

            $messageAdded = $this->commonModel->addNew('claims_chat', $addMessage);

            if ($messageAdded !== false) {
                if (!empty($result['incident_number'])) {
                    $topDeskService = new \App\Libraries\TopDeskService();
                    $incidentUpdateResponse = $topDeskService->updateIncidentAction($result['incident_number'], $message);
                    $incidentActions = $topDeskService->fetchIncidentActions($result['incident_number']);

                    $firstActionId = null;
                    if (!empty($incidentActions) && is_array($incidentActions)) {

                        $firstAction = reset($incidentActions);
                        if (!empty($firstAction['id'])) {
                            $firstActionId = $firstAction['id'];
                        }
                    }

                    if (!empty($firstActionId)) {
                        $this->commonModel->letUpdate('claims_chat', ['incident_last_action_id' => $firstActionId], null, ['id' => $messageAdded]);
                    }
                }

                $data = [
                    'unread' => 1
                ];
                $updated = $this->commonModel->letUpdate('claims', $data, $claim_id);

                // $res = $this->sendFirebase($client_id, $message, $claim_id, $messageAdded);
                // $response['notification'] = $res;

                $user = $this->commonModel->getOne('users', ['id' => $result['user_id']]);
                $userLang = $user['default_lang'] ?? null;

                $newMessage = $this->languageService->translate('incident.incident_message_updated', [
                    'incident' => $result['incident_number']
                ], $userLang);

                $res = $this->sendFirebase(
                    $result['user_id'],
                    $newMessage,
                    $result['id'],
                    '',
                    'action_sync',
                );
                $response['notification'] = $res;
                $response['response'] = 'success';
                $response['chat_list'] = $this->getChatData($claim_id);
            } else {
                $response['response'] = 'error';
            }
        }

        return $this->response->setJSON($this->cleanUtf8($response));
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

        // return $userTokens;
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
            log_message('error', 'Curl failed: ' . curl_error($ch));
            return curl_error($ch);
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
            log_message('error', 'Failed to get access token: ' . json_encode($response));
            return json_encode($response);
        }

        return $response['access_token'];
    }



    public function claimClose()
    {
        $now_date = date('Y-m-d H:i:s');
        $response = ['response' => 'empty'];

        if ($this->request->getMethod() === 'post' && $this->request->getPost('id') != '') {
            $id = $this->request->getPost('id');
            $result = $this->commonModel->getOne('claims', ['id' => $id]);

            if (!empty($result) && is_array($result)) {
                $updated = $this->commonModel->letUpdate('claims', ['status' => 'closed', 'close_date' => $now_date], $id);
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

        $result = $this->commonModel->getOne('claims_chat', $where, 'COUNT(id) as newMessages');
        if ($result !== false && !empty($result['newMessages'])) {
            $response = $result['newMessages'];
        }
        return $response;
    }

    protected function getChatData($claim_id, $load = 'all')
    {
        $response = [];

        if ($load == 'all') {
            $sql = "SELECT added_date FROM claims_chat WHERE claim_id = ? AND status = '1' GROUP BY added_date";
        } else {
            $sql = "SELECT added_date FROM claims_chat WHERE claim_id = ? AND is_read = '0' AND admin_sent = '0' AND status = '1' GROUP BY added_date";
        }

        $chatSQL = $this->commonModel->letQuery($sql, [$claim_id]);

        if ($chatSQL !== false) {
            foreach ($chatSQL as $chatDate) {
                $messagesData = [];
                $q = "SELECT id,sender_id,message,admin_sent,is_alerted,added_date,added_time FROM claims_chat WHERE claim_id = ? AND added_date = ?";
                $messagesSQL = $this->commonModel->letQuery($q, [$claim_id, $chatDate['added_date']]);


                if ($messagesSQL !== false) {
                    foreach ($messagesSQL as $message) {
                        $senderData = $this->claimBy($message['sender_id']);

                        $messagesData[] = [
                            'message_id'    => $message['id'],
                            'sender_id'     => $message['sender_id'],
                            'sender_name'   => $senderData['first_name'] . ' ' . $senderData['name'],
                            'admin_sent'    => $message['admin_sent'],
                            'message_text'  => base64_decode($message['message']),
                            'is_alerted'    => $message['is_alerted'],
                            'date' => $message['added_date'],
                            'time' =>  $message['added_time'],
                        ];
                    }
                }
                $response[] = [
                    'date'      => date('d/m/Y', strtotime($chatDate['added_date'])),
                    'chat_data' => $messagesData,
                ];
            }
        }
        return $response;
    }

    public function claimStatusUpdate()
    {
        try {
            $now_date = date('Y-m-d H:i:s');
            $response = ['response' => 'empty'];

            $post = $this->request->getPost();
            log_message('error', 'POST received: ' . json_encode($post));

            if (!empty($post['id']) && !empty($post['status'])) {
                $claim_id = $post['id'];
                $statusName = $post['status'];
                $actionText = isset($post['action_text']) ? $post['action_text'] : $statusName;

                $claim = $this->commonModel->getOne('claims', ['id' => $claim_id]);

                if (!empty($claim) && is_array($claim)) {
                    if (!empty($claim['incident_number'])) {
                        $topdeskResponse = $this->topDesk->updateIncidentStatus($claim['incident_number'], $statusName, $actionText);
                        if (isset($topdeskResponse['error'])) {
                            return $this->response->setJSON([
                                'response' => 'error',
                                'message' => 'Failed to update TopDesk'
                            ]);
                        }
                    }

                    $data = [
                        'status' => $statusName,
                        'unread' => 1

                    ];
                    if ($statusName == 'closed') {
                        $data['close_date'] = $now_date;
                    }

                    $updated = $this->commonModel->letUpdate('claims', $data, $claim_id);

                    if ($updated !== false) {
                        $user = $this->commonModel->getOne('users', ['id' => $claim['user_id']]);
                        $userLang = $user['default_lang'] ?? null;

                        if ($user && (!isset($user['is_email_enabled']) || $user['is_email_enabled'])) {

                            $mailjet = new MailjetService();
                            $success = $mailjet->sendStatusUpdateEmail(
                                $user,
                                $claim,
                                $statusName,
                                $this->languageService->translate('incident.email_subject', [], $userLang),

                            );
                        } else {

                            log_message('info', "Email not sent: user {$claim['user_id']} has disabled mail.");
                        }


                        $message = $this->languageService->translate('incident.incident_status_updated', [
                            'incident' => $claim['incident_number'],
                            'status'   => ucfirst(str_replace("_", " ", $statusName))
                        ], $userLang);

                        $res = $this->sendFirebase($claim['user_id'], $message, $claim_id, '', 'Incident');
                        //  return $this->response->setJSON($res);
                        $response['notification'] = $res;
                        $response['response'] = 'success';
                        $response['date'] = date('jS F, Y', strtotime($now_date));
                    } else {
                        $response['response'] = 'error';
                    }
                } else {
                    $response['response'] = 'not_found';
                }
            } else {
                $response['response'] = 'invalid_request';
            }

            return $this->response->setJSON($response);
        } catch (\Throwable $e) {
            log_message('error', 'claimStatusUpdate Exception: ' . $e->getMessage());
            return $this->response->setJSON([
                'response' => 'error',
                'message' => 'Exception: ' . $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString(), // Optional, long output
            ]);
        }
    }
}
