<?php

namespace App\Controllers\api;

use App\Libraries\MailjetService;
use App\Libraries\TopDeskService;
use App\Libraries\UploadService;
use App\Models\ClaimModel;
use App\Models\CommonModel;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\I18n\Time;
use DateTime;
use DateTimeZone;
use App\Services\LanguageService;

class Claims extends ResourceController
{
    use ResponseTrait;

    protected $model;
    protected $format    = 'json';
    protected $topDesk;
    protected $utcNow;
    protected $localNow;
    protected $user;
    protected $userId;
    protected $uploadService;
    protected $storageType;
    protected $azureAccount;
    protected $azureContainer;
    protected $languageService;



    public function __construct()
    {
        $this->model = new CommonModel();
        helper(['url', 'form', 'date']);
        $this->topDesk = new TopDeskService();
        $this->utcNow =  Time::now('UTC');
        $this->localNow = Time::now('Asia/Karachi');

        $this->user = service('jwtUser')->getUser();
        $this->userId = service('jwtUser')->getUserId();

        $this->uploadService = new UploadService();
        $this->languageService = new LanguageService();

        $this->storageType = env('STORAGE_TYPE'); // 'local' or 'azure'
        $this->azureAccount = env('AZURE_STORAGE_ACCOUNT_NAME');
        $this->azureContainer = env('AZURE_STORAGE_CONTAINER');
    }

    public function get_my_claims()
    {

        $user_id = $this->userId;
        $checkUser = $this->model->getOne('users', ['id' => $user_id]);

        if (!$checkUser) {
            return apiResponse(404, 'errors.user_not_found', null, 200);
        }
        if (!empty($user_id)) {
            $responseData = [];

            // Get user's own claims
            $claimsData = $this->model->getAll('claims', ['user_id' => $user_id], 'id DESC');

            if (!empty($claimsData)) {
                foreach ($claimsData as $item) {
                    $responseData[] = $this->oneClaim($item);
                }
            }

            // Get claims of employees added by user
            $employeesData = $this->model->getAll('users', ['added_by' => $user_id], 'id');

            if (!empty($employeesData)) {
                foreach ($employeesData as $user) {
                    $employeeClaims = $this->model->getAll('claims', ['user_id' => $user['id']], 'id DESC');

                    if (!empty($employeeClaims)) {
                        foreach ($employeeClaims as $item) {
                            $responseData[] = $this->oneClaim($item);
                        }
                    }
                }
            }


            if (empty($responseData)) {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }

            usort($responseData, function ($a, $b) {
                $aTime = isset($a['display_time']) ? strtotime($a['display_time']) : 0;
                $bTime = isset($b['display_time']) ? strtotime($b['display_time']) : 0;

                return $bTime <=> $aTime; // Descending order (latest first)
            });


            return apiResponse(200, 'success.success', $responseData, 200);
        }
        return apiResponse(406, 'errors.empty_fields', null, 200);
    }


    public function claim_details()
    {
        $claim_id = $this->request->getPost('claim_id');

        if (!empty($claim_id)) {
            $claimData = $this->model->getOne('claims', ['id' => $claim_id]);

            if ($claimData && !empty($claimData)) {
                $data = $this->oneClaim($claimData);

                return apiResponse(200, 'success.success', $data, 200);
            }
            return apiResponse(404, 'errors.user_not_found', null, 200);
        }

        return apiResponse(406, 'errors.empty_fields', null, 200);
    }

    protected function oneClaim($item)
    {
        $by = $this->claimBy($item['user_id']);

        $data = [
            'id' => $item['id'],
            'reference_no' => $item['id'],
            'subject' => $item['subject'],
            'question' => $item['question'],
            'item_no' => $item['item_no'],
            'quantity' => $item['quantity'],
            'chassis' => empty($item['chassis_number']) ? '' : $item['chassis_number'],
            'app_model' => empty($item['application_model']) ? '' : $item['application_model'],
            'company' => empty($item['company']) ? '' : $item['company'],
            'request_call' => $item['request_call'],
            // 'details' => $item['details'],
            'added' => date('d/m/Y', strtotime($item['added'])),
            'time'       => date('h:iA', strtotime($item['added'])),
            'status' => $item['status'],
            'incident_number' => $item['incident_number'],
            'incident_id' => $item['incident_id'],
            'incident_creator_id' => $item['incident_creator_id'],
            'incident_creator_name' => $item['incident_creator_name'],
            'closing' => empty($item['close_date']) ? '' : date('d/m/Y', strtotime($item['close_date'])),
            'user_name' => $by['name'],
            'user_phone' => $by['phone'],
            'is_chat_available' => (string)$this->checkChatIfActiveFromAdmin($item['id']),
            'is_new_message' => (string)$this->checkChatNewMessage($item['id'], $item['user_id']),
        ];

        // Getting attached images
        $images = [];
        if (!empty($item['images'])) {
            $image_ids = explode(',', $item['images']);
            foreach ($image_ids as $img) {
                $result = $this->model->getAll('claim_attachments', ['id' => $img]);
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

        $allMessages = $this->model->getAll('claims_chat', ['claim_id' => $item['id']]);


        // Retrieve all unread messages
        $unreadCount = $this->model->letCount('claims_chat', [
            'claim_id' => $item['id'],
            'admin_sent' => 1,
            'is_read' => 0
        ]);



        // Determine the latest message
        $latestMessage = !empty($allMessages) ? end($allMessages) : null;
        $latestMessage = !empty($allMessages) ? end($allMessages) : null;

        if ($latestMessage && isset($latestMessage['message'])) {
            $latestMessage['message'] = base64_decode($latestMessage['message']);
        }

        $data['images'] = $images;
        $data['user'] = $by;
        $data['latest_message'] = $latestMessage;

        if (!$unreadCount) {
            $claimUnread = $this->model->letCount('claims', [
                'id' => $item['id'],
                'unread' => 1,
            ]);

            $data['unread_count'] = ($claimUnread ? 1 : 0);
        } else {
            $data['unread_count'] = 1;
        }

        if ($latestMessage && isset($latestMessage['added_date']) && isset($latestMessage['added_time'])) {
            $data['display_time'] = $latestMessage['added_date'] . ' ' . $latestMessage['added_time'];
        } else {
            $data['display_time'] = $item['added'];
        }

        return $data;
    }

    protected function claimBy($user_id)
    {
        $data = [];
        $result = $this->model->getOne('users', ['id' => $user_id]);

        if (!empty($result['profile_image'])) {;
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
            $user = $result;
        }

        return $data['user'] = $user;
    }

    public function upload_claim_photo()
    {
        $user_id = $this->userId;
        if (!empty($user_id)) {
            $uploaded = $this->uploadService->uploadImages('file');

            if ($uploaded !== false) {
                $add_photo = [
                    'user_id' => $user_id,
                    'attach_src' => $uploaded['file_name'],
                    'added' => date('Y-m-d H:i:s'),
                ];

                if (!empty($add_photo)) {
                    $added = $this->model->addNew('claim_attachments', $add_photo);

                    return apiResponse(200, 'success.success', ['id' => $added], 200);
                }
            }
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }

        return apiResponse(406, 'errors.empty_fields', null, 200);
    }

    public function add_photo_after_adding_claim()
    {
        $user_id = $this->userId;
        $claim_id = $this->request->getPost('claim_id');

        if (!empty($user_id) && !empty($claim_id)) {
            $claimData = $this->model->getOne('claims', ['id' => $claim_id]);

            if (!$claimData) {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }

            $sizeCheck = validateMaxUploadSize('file');
            if ($sizeCheck !== null) {
                return apiResponse(406, $sizeCheck['message_key'], null, 200, $sizeCheck['params']);
            }

            $uploadToTopDesk = $this->topDeskPhotoUpload('file', $claimData['incident_number'], $claimData['id']);

            // return apiResponse(404, 'errors.record_not_found', $uploadToTopDesk, 200);

            $uploaded = $this->uploadService->uploadImages('file');

            if ($uploaded !== false) {
                $photoIds = [];
                $photoUrls = [];

                foreach ($uploaded as $file) {
                    $add_photo = [
                        'user_id' => $user_id,
                        'attach_src' => $file['file_name'],
                        'added' => date('Y-m-d H:i:s'),
                    ];
                    $added = $this->model->addNew('claim_attachments', $add_photo);

                    if ($added !== false) {
                        $photoIds[] = $added;

                        $currentTimestamp = time();
                        $expiryTime = strtotime($added['sas_expiry'] ?? 0);

                        if ($this->storageType === 'azure') {
                            if (empty($added['sas_url']) || $currentTimestamp >= $expiryTime) {
                                $sasUrl = $this->uploadService->generateAzureBlobSasUrl($file['file_name']);
                                $expiry = date('Y-m-d H:i:s', $currentTimestamp + (60 * 60)); // 1 hour expiry

                                // Save to DB
                                $claimAttachmentModel = new \App\Models\ClaimAttachmentsModel();
                                $claimAttachmentModel->update($added, [
                                    'sas_url'    => $sasUrl,
                                    'sas_expiry' => $expiry,
                                ]);
                            } else {
                                $sasUrl = $added['sas_url'];
                            }

                            $photoUrls[] = $sasUrl;
                        } else {
                            $photoUrls[] = base_url('uploads/' . $file['file_name']);
                        }
                    }
                }

                if (!empty($photoIds)) {
                    $existing = !empty($claimData['images']) ? explode(',', $claimData['images']) : [];
                    $allPhotos = array_merge($existing, $photoIds);

                    $this->model->letUpdate('claims', ['images' => implode(',', $allPhotos)], $claim_id);

                    return apiResponse(200, 'success.success', [
                        'claim_id' => $claim_id,
                        'claim_photos' => $photoUrls
                    ], 200);
                }
            }

            return apiResponse(406, 'errors.empty_fields_file', null, 200);
        }
        return apiResponse(406, 'errors.empty_fields', null, 200);
    }



    public function add_new_claim()
    {
        $user_id = $this->userId;
        $topic = $this->request->getPost('topic');
        $subject = $this->request->getPost('subject');
        $question = $this->request->getPost('question');
        $item_no = $this->request->getPost('product_number');
        $quantity = $this->request->getPost('product_quantity');
        $chassis = $this->request->getPost('chassis_number');
        $online_marketplace = $this->request->getPost('online_marketplace');
        $warranty_case_description = $this->request->getPost('warranty_case_description');
        $lot_no = $this->request->getPost('lot_no');
        $request_call = $this->request->getPost('request_call');

        $checkUser = $this->model->getOne('users', ['id' => $user_id]);

        if (!$checkUser) {
            return apiResponse(404, 'errors.user_not_found', null, 200);
        }
        // Validate required fields
        if (empty($user_id)) {
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }

        $sizeCheck = validateMaxUploadSize('file');
        if ($sizeCheck !== null) {
            return apiResponse(406, $sizeCheck['message_key'], null, 200, $sizeCheck['params']);
        }


        $add_data = [
            'user_id' => $user_id,
            'topic'   => $topic,
            'question' => $question,
            'subject' => $subject,
            'added'   => date('Y-m-d H:i:s'),
            'request_call' => $request_call,

        ];

        // Insert claim
        $claimId = $this->model->addNew('claims', $add_data);

        if (!$claimId) {
            $db = \Config\Database::connect();

            $lastError = $db->error();
            return apiResponse(500, 'errors.claim_creation_failed', null, 500, ['message' => $lastError['message']]);
        }

        // 2. Send email to admin
        $cusNum = $this->model->getOne('users', ['id' => $user_id], 'customer_no');
        $adminData = $this->model->getOne('users', ['id' => $user_id, 'type' => 'user']);
        $request_call_status = ($request_call == 1) ? 'Enabled' : 'Disabled';

        $request = implode('<br>', [
            "First Name: {$adminData['first_name']}",
            "Last Name: {$adminData['name']}",
            "Email: {$adminData['email']}",
            "Company: {$adminData['company_name']}",
            "Country: {$adminData['country']}",
            "Phone No: {$adminData['country_code']} {$adminData['phone']}",
            "Request Call: {$request_call_status}",

            '',
            '<strong>Question:</strong>',
            nl2br(htmlspecialchars($question)) // Convert newlines in question text to <br>
        ]);


        $add_data['company_name'] = $adminData['company_name'];

        // 3. Create TopDesk Incident
        $topdeskResponse = $this->topDesk->createIncident([
            'user_id'    => $user_id,
            'claim_id'   => $claimId,
            'topic'   => $topic,
            'subject'    => $subject,
            'question'   => $question,
            'request'         => $request,
        ]);

        if (isset($topdeskResponse['error'])) {
            return apiResponse(500, 'errors.topdesk_error', null, 200, ['error' => $topdeskResponse['error']]);
        }

        $addMessage = [
            'claim_id' => $claimId,
            'sender_id' => $user_id,
            'admin_sent' => '0',
            'message' => base64_encode($question),
            'added_date' => $this->utcNow->toDateString(),   // 'Y-m-d'
            'added_time' => $this->utcNow->toTimeString(),   // 'H:i:s'
            'is_read' => '0',
            'is_alerted' => '0',
            'status' => '1',
        ];

        $messageAdded = $this->model->addNew('claims_chat', $addMessage);

        $photoIds = [];
        // Upload only if file exists in the request
        if (!empty($_FILES['file']) && is_array($_FILES['file']['name'])) {
            $uploadToTopDesk = $this->topDeskPhotoUpload('file', $topdeskResponse['number'], $claimId);
            // $uploaded = $this->photoUpload('file');
            $uploaded = $this->uploadService->uploadImages('file');

            if (!empty($uploaded) && is_array($uploaded)) {
                foreach ($uploaded as $file) {
                    $add_photo = [
                        'user_id'    => $user_id,
                        'message_id' => $messageAdded,
                        'attach_src' => $file['file_name'] ?? '',
                        'added'      => date('Y-m-d H:i:s'),
                    ];
                    $added = $this->model->addNew('claim_attachments', $add_photo);

                    if ($added !== false) {
                        $photoIds[] = $added;
                    }
                }
            }
        }



        if (!isset($topdeskResponse['error']) && isset($topdeskResponse['number'])) {
            $status = $topdeskResponse['processingStatus']['name'] ?? 'incident_created';
            $updateData = [
                'incident_number'        => $topdeskResponse['number'] ?? null,
                'incident_id'            => $topdeskResponse['id'] ?? null,
                'incident_creator_id'    => $topdeskResponse['creator']['id'] ?? null,
                'incident_creator_name'  => $topdeskResponse['creator']['name'] ?? null,
                'status'                 => $status,
            ];

            if (!empty($photoIds)) {
                $updateData['images'] = implode(',', $photoIds);
            }

            $this->model->letUpdate('claims', $updateData, null, ['id' => $claimId]);
        }

        $claimData = $this->model->getOne('claims', ['id' => $claimId]);

        if (!empty($messageAdded)) {

            if (!empty($claimData['incident_number']) && !empty($question)) {
                $topDeskService = new \App\Libraries\TopDeskService();
                $incidentUpdateResponse = $topDeskService->updateIncidentAction($claimData['incident_number'], $question);
                $incidentActions = $topDeskService->fetchIncidentActions($claimData['incident_number']);

                $firstActionId = null;
                if (!empty($incidentActions) && is_array($incidentActions)) {
                    $firstAction = reset($incidentActions);
                    if (!empty($firstAction['id'])) {
                        $firstActionId = $firstAction['id'];
                    }
                }

                if (!empty($firstActionId)) {
                    $this->model->letUpdate('claims_chat', ['incident_last_action_id' => $firstActionId], null, ['id' => $messageAdded]);
                }
            }
        }


        try {
            if ($adminData && (!isset($adminData['is_email_enabled']) || $adminData['is_email_enabled'])) {
                $mailjet = new MailjetService();

                $message = $mailjet->emailMessage(
                    $adminData['name'],
                    $add_data,
                    $cusNum,
                    $claimId
                );

                $mailjet->sendEmail(
                    $adminData,
                    $claimData,
                    'Parts Specialists App : Incident Request Received'
                );
            } else {

                log_message('info', "Email not sent: user {$adminData['id']} has disabled mail.");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to send claim email: ' . $e->getMessage());
        }

        return apiResponse(200, 'success.success', [$this->oneClaim($claimData)], 200);
    }


    /**
     * Create a TopDesk Incident
     */

    protected function sendEmailUsingSMTP($emailTo, $message)
    {
        $fromEmail = env('email.SMTPUser');

        // Check if SMTP user is set before attempting to send
        if (empty($fromEmail)) {
            log_message('error', 'SMTPUser is not configured in the .env file. Email not sent.');
            return false; // or return a custom message if you want
        }

        $email = \Config\Services::email();
        $config = new \Config\Email();

        $email->initialize([
            'protocol'  => env('email.protocol'),
            'SMTPHost'  => env('email.SMTPHost'),
            'SMTPPort'  => (int) env('email.SMTPPort'),
            'SMTPUser'  => $fromEmail,
            'SMTPPass'  => env('email.SMTPPass'),
            'mailType'  => env('email.mailType'),
            'charset'   => env('email.charset'),
            'wordWrap'  => env('email.wordWrap'),
            'newline'   => env('email.newline'),
        ]);

        $email->setFrom($fromEmail, 'New Claim Request');
        $email->setTo($emailTo);
        $email->setSubject('Parts Specialists Claim Request Received');
        $email->setMessage($message);

        if ($email->send()) {
            return true;
        }

        return $email->printDebugger(['headers']);
    }

    protected function checkChatIfActiveFromAdmin($claim_id)
    {
        $response = 0;
        $result = $this->model->getOne('claims_chat', ['claim_id' => $claim_id, 'admin_sent' => '1', 'status' => '1'], 'id');

        if ($result && is_array($result)) {
            $response = 1;
        }

        return $response;
    }

    protected function checkChatNewMessage($claim_id, $user_id)
    {
        $response = 0;
        $where = [
            'claim_id' => $claim_id,
            'sender_id !=' => $user_id,
            'admin_sent' => '1',
            'is_read' => '0'
        ];

        $result = $this->model->getOne('claims_chat', $where, 'COUNT(id) as newMessages');

        if ($result && !empty($result['newMessages'])) {
            $response = $result['newMessages'];
        }

        return $response;
    }

    public function send_message_to_claim()
    {
        $user_id = $this->userId;
        $claim_id = $this->request->getPost('claim_id');
        $message = $this->request->getPost('message');
        $messageAdded = null;
        $messageAttachmentsAdded = null;

        $sizeCheck = validateMaxUploadSize('file');
        if ($sizeCheck !== null) {
            return apiResponse(406, $sizeCheck['message_key'], null, 200, $sizeCheck['params']);
        }

        if (!empty($user_id) && !empty($claim_id) && (!empty($message) || (!empty($_FILES['file']) && is_array($_FILES['file']['name'])))) {


            $claimSQL = $this->model->getOne('claims', ['id' => $claim_id], 'id,status,incident_number,incident_id');


            if ($claimSQL && !empty($claimSQL)) {
                if ($claimSQL['status'] === 'closed') {
                    return apiResponse(406, 'errors.claim_closed', null, 200);

                    // return $this->fail('', 406);
                }

                // Send message to admin with notification
                $addMessage = [
                    'claim_id' => $claim_id,
                    'sender_id' => $user_id,
                    'admin_sent' => '0',
                    'message' => base64_encode($message),

                    'added_date' => $this->utcNow->toDateString(),   // 'Y-m-d'
                    'added_time' => $this->utcNow->toTimeString(),   // 'H:i:s'
                    'is_read' => '0',
                    'is_alerted' => '0',
                    'status' => '1',
                ];

                $messageAdded = $this->model->addNew('claims_chat', $addMessage);
                $photoIds = [];
                if (!empty($_FILES['file']) && is_array($_FILES['file']['name'])) {
                    $uploadToTopDesk = $this->topDeskPhotoUpload('file', $claimSQL['incident_number'], $claim_id);
                    $uploaded = $this->uploadService->uploadImages('file');

                    if (!empty($uploaded) && is_array($uploaded)) {
                        foreach ($uploaded as $file) {
                            $add_photo = [
                                'user_id'    => $user_id,
                                'message_id' => $messageAdded, // Set message_id here
                                'attach_src' => $file['file_name'] ?? '',
                                'added'      => date('Y-m-d H:i:s'),
                            ];
                            $added = $this->model->addNew('claim_attachments', $add_photo);
                            if ($added !== false) {
                                $photoIds[] = $added;
                            }
                        }



                        if (!empty($photoIds)) {
                            // Get existing image IDs
                            $claim = $this->model->getOne('claims', ['id' => $claim_id]);
                            $existingImages = $claim['images'] ?? '';
                            $existingIds = !empty($existingImages) ? explode(',', $existingImages) : [];

                            // Merge and update
                            $allIds = array_unique(array_merge($existingIds, $photoIds));
                            $images = implode(',', $allIds);


                            $messageAttachmentsAdded = $this->model->letUpdate('claims', ['images' => $images], null, ['id' => $claim_id]);
                        }
                    }
                }
                if (!empty($messageAdded) || !empty($messageAttachmentsAdded)) {

                    if (!empty($claimSQL['incident_number']) && !empty($message)) {
                        $topDeskService = new \App\Libraries\TopDeskService();
                        $incidentUpdateResponse = $topDeskService->updateIncidentAction($claimSQL['incident_number'], $message);
                        $incidentActions = $topDeskService->fetchIncidentActions($claimSQL['incident_number']);

                        $firstActionId = null;
                        if (!empty($incidentActions) && is_array($incidentActions)) {
                            $firstAction = reset($incidentActions);
                            if (!empty($firstAction['id'])) {
                                $firstActionId = $firstAction['id'];
                            }
                        }

                        if (!empty($firstActionId)) {
                            $this->model->letUpdate('claims_chat', ['incident_last_action_id' => $firstActionId], null, ['id' => $messageAdded]);
                        }
                    }

                    return apiResponse(200, 'success.success', ['id' => (string)$messageAdded], 200);
                }


                return apiResponse(406, 'errors.message_not_sent', null, 200);
            }

            return apiResponse(404, 'errors.record_not_found', null, 200);
        }

        return apiResponse(406, 'errors.empty_fields', null, 200);
    }

    public function get_messages_for_claim()
    {
        $user_id = $this->userId;
        $claim_id = $this->request->getPost('claim_id');

        if (!empty($user_id) && !empty($claim_id)) {
            $item = $this->model->getOne('claims', ['id' => $claim_id]);
            if (!$item) {
                return apiResponse(404, 'errors.claim_not_found', null, 200);
            }



            $chatData = [];
            $isChatAvailable = $this->checkChatIfActiveFromAdmin($claim_id);

            $sql = "SELECT added_date FROM claims_chat WHERE claim_id = ? AND status = '1' GROUP BY added_date";
            $chatSQL = $this->model->letQuery($sql, [$claim_id]);

            if ($chatSQL) {
                foreach ($chatSQL as $chatDate) {
                    $messagesData = [];
                    $q = "SELECT id, claim_id, sender_id, message, added_date, added_time 
                    FROM claims_chat 
                    WHERE claim_id = ? AND added_date = ? 
                    ORDER BY added_time DESC";

                    $messagesSQL = $this->model->letQuery($q, [$claim_id, $chatDate['added_date']]);

                    if ($messagesSQL) {
                        foreach ($messagesSQL as $message) {
                            // Fetch attachments related to the current message
                            $attachmentsQuery = "SELECT id, attach_src ,sas_url,sas_expiry FROM claim_attachments WHERE message_id = ?";
                            $attachments = $this->model->letQuery($attachmentsQuery, [$message['id']]);
                            $images = [];


                            if (!empty($attachments)) {
                                foreach ($attachments as $atch) {
                                    // $images[] = base_url('uploads/' . $atch['attach_src']);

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

                            // $utcDateTime = $message['added_date'] . ' ' . $message['added_time'];
                            // $utcTime = Time::createFromFormat('Y-m-d H:i:s', $utcDateTime, 'UTC');
                            // $localTime = $utcTime->setTimezone('Asia/Karachi');

                            $messagesData[] = [
                                'message_id' => $message['id'],
                                'claim_id' => $message['claim_id'],
                                'sender_id'  => $message['sender_id'],
                                'message_text' => base64_decode($message['message']),
                                // 'date'          => $localTime->format('d/m/Y'),   // Local date
                                // 'time'          => $localTime->format('h:i A'),   // Local time
                                'date'       => $message['added_date'],
                                'time'       => $message['added_time'],
                                'images'     => $images,
                            ];
                        }
                    }

                    $chatData[] = [
                        'date' => date('d/m/Y', strtotime($chatDate['added_date'])),
                        'chat_data' => $messagesData,
                    ];
                }
            }

            // Update chat read status
            $where = [
                'claim_id' => $claim_id,
                'admin_sent' => '1',
                'is_read' => '0',
            ];

            $this->model->letUpdate('claims_chat', ['is_read' => '1'], null, $where);
            return apiResponse(200, 'success.success', $chatData, 200);
        }

        return apiResponse(406, 'errors.empty_fields', null, 200);
    }


    protected function photoUpload($fieldName)
    {
        $files = $this->request->getFiles();

        if (!isset($files[$fieldName])) {
            return false;
        }

        $uploadedFiles = [];
        $fieldFiles = $files[$fieldName];

        if (!is_array($fieldFiles)) {
            $fieldFiles = [$fieldFiles]; // Handle single file
        }

        foreach ($fieldFiles as $file) {
            if (!$file->isValid()) {
                continue;
            }

            $mimeType = $file->getClientMimeType();
            $fileOriginalName = $file->getName();
            $fileOriginalPath = $file->getTempName();

            if ($mimeType === 'application/octet-stream') {
                $extension = strtolower($file->getExtension());
                $mimeType = $this->getMimeTypeFromExtension($extension);
            }

            // Allow any file type that starts with 'image/'
            if (strpos($mimeType, 'image/') !== 0 || $file->getSize() > 10 * 1024 * 1024) {
                continue;
            }


            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $newName);

            $uploadedFiles[] = [
                'file_name' => $newName,
                'file_type' => $mimeType,
                'file_size' => $file->getSize(),
                'file_original_name' =>  $fileOriginalName,
                'file_temp_name' =>  $fileOriginalPath,

            ];
        }

        return count($uploadedFiles) > 0 ? $uploadedFiles : false;
    }

    private function getMimeTypeFromExtension($extension)
    {
        $mimeTypes = [
            'jpg' => 'image/jpg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'jfif' => 'image/jpeg', // JFIF is basically JPEG
            'bmp' => 'image/bmp',
            'tiff' => 'image/tiff',
            'heic' => 'image/heic',     // Added for iPhone images
            'heif' => 'image/heif',     // Added for iPhone images
            'dng' => 'image/x-adobe-dng'
        ];

        return $mimeTypes[strtolower($extension)] ?? 'application/octet-stream';
    }


    protected function topDeskPhotoUpload($fieldName, $incidentId, $claimId)
    {
        $fileBuffer = $this->request->getFileMultiple($fieldName);
        $results = [];

        if (!empty($fileBuffer)) {
            $topDeskService = new \App\Libraries\TopDeskService();

            foreach ($fileBuffer as $file) {
                if (!$file->isValid()) {
                    log_message('error', 'Invalid file skipped.');
                    continue;
                }

                $uploadResult = $topDeskService->uploadAttachmentToIncident(
                    $incidentId,
                    $file,
                    'Attachment for claim ' . $claimId
                );

                $topdeskResponse = $uploadResult['response'] ?? null;

                if ($topdeskResponse && isset($topdeskResponse['id'])) {
                    $uploadedModel = new \App\Models\TopdeskUploadedAttachment();

                    $uploadedModel->insert([
                        'claim_id'              => $claimId,
                        'incident_id'           => $incidentId,
                        'file_name'             => $file->getClientName(),
                        'topdesk_attachment_id' => $topdeskResponse['id'],
                        'created_at'            => date('Y-m-d H:i:s'),
                        'updated_at'            => date('Y-m-d H:i:s'),
                    ]);
                }

                if (isset($uploadResult['error'])) {
                    log_message('error', 'Error uploading attachment to TopDesk: ' . $uploadResult['error']);
                }

                $results[] = $uploadResult; // collect results
            }
        }

        return $results; // return all results after loop
    }



    public function claimStatusUpdate()
    {
        $now_date = date('Y-m-d H:i:s');
        $response = ['response' => 'empty'];


        $post = $this->request->getPost();

        if ($post['id'] != '' && $post['status'] != '') {
            $claim_id = $post['id'];
            $result = $this->model->getOne('claims', ['id' => $claim_id], 'user_id');

            if (!empty($result) && is_array($result)) {
                $data = ['status' => $post['status']];
                if ($post['status'] == 'closed') {
                    $data['close_date'] = $now_date;
                }

                $updated = $this->model->letUpdate('claims', $data, $claim_id);
            } else {

                return apiResponse(404, 'errors.record_not_found', $response, 200);
            }
        }

        return apiResponse(200, 'success.success', $response, 200);
    }

    public function update_incident_status()
    {
        $claim_id = $this->request->getPost('claim_id');
        $statusName = $this->request->getPost('status_name');
        $actionText = $this->request->getPost('action_text');

        $now_date = date('Y-m-d H:i:s');
        $response = ['response' => 'empty'];

        if (empty($claim_id) || empty($statusName)) {
            return apiResponse(406, 'errors.missing_claim_id_status', null, 200);
        }

        // 1. Get claim to fetch incident number
        $claim = $this->model->getOne('claims', ['id' => $claim_id], 'id, incident_number');

        if (empty($claim) || !isset($claim['incident_number'])) {
            return apiResponse(404, 'errors.claim_not_found', null, 200);
        }

        $incidentNumber = $claim['incident_number'];

        // 2. Update in TopDesk
        $topdeskResponse = $this->topDesk->updateIncidentStatus($incidentNumber, $statusName, $actionText);

        if (isset($topdeskResponse['error'])) {
            log_message('error', 'Failed to update TopDesk incident: ' . $topdeskResponse['error']);
            return apiResponse(500, 'errors.topdesk_update_failed', null, 200);
        }

        // 3. Update in claims table
        $data = ['status' => $statusName];
        if ($statusName === 'closed') {
            $data['close_date'] = $now_date;
        }

        $updated = $this->model->letUpdate('claims', $data, $claim['id']);

        if ($updated) {
            $response['response'] = 'Claim status updated in DB and TopDesk';
            return apiResponse(200, 'success.success', $response, 200);
        } else {
            return apiResponse(500, 'errors.db_update_failed', null, 200);
        }
    }

    public function mark_as_read()
    {
        $claimId = $this->request->getPost('claim_id');
        try {
            // Validate claim_id is numeric
            if (!is_numeric($claimId)) {
                return apiResponse(400, 'errors.invalid_claim_format', null, 400);
            }

            $model = new \App\Models\ClaimsChatModel();

            // Check if messages exist for this claim_id
            $messages = $model->where('claim_id', $claimId)->findAll();

            if (empty($messages)) {
                return apiResponse(404, 'errors.no_messages_found', null, 404);
            }

            // Update unread messages
            $updated = $model->where('claim_id', $claimId)
                ->where('is_read', 0)
                ->set(['is_read' => 1])
                ->update();

            $claimModel = new \App\Models\ClaimModel();
            $updatedClaim = $claimModel->where('id', $claimId)
                ->where('unread', 1)
                ->set(['unread' => 0])
                ->update();

            if (!$updated) {
                return apiResponse(200, 'errors.messages_already_read', 0, 200);
            }

            return apiResponse(200, 'success.messages_marked_read', $updated, 200);
        } catch (\Exception $e) {
            return apiResponse(500, 'errors.message_update_error', $e->getMessage(), 500);
        }
    }




    // Testing
    public function all_incidents()
    {
        $data = [];
        $topDeskIncidents = $this->topDesk->fetchIncidents();
        $data['topdesk_incidents'] = $topDeskIncidents ?? [];

        return apiResponse(200, 'success.success', $data, 200);
    }

    public function testingIncidentAttachements()
    {
        $incidentId = 'I-2504-162';
        $file =  $this->request->getFile('file');



        // 🛑 Check if file exists and is valid
        if (!$file || !$file->isValid()) {
            return apiResponse(400, 'No file uploaded or file invalid', null, 400);
        }
        $topDeskService = new \App\Libraries\TopDeskService();
        $result = $this->topDesk->uploadAttachmentToIncident($incidentId, $file, 'Attachment Description');
        // $result = $this->topDesk->uploadImage($file);


        return apiResponse(200, 'topdesk', $result, 200);
    }

    public function testingNewApiCall()
    {
        $incidentId = 'test success';







        return apiResponse(200, 'test', $incidentId, 200);
    }
}
