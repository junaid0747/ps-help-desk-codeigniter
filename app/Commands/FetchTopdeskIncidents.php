<?php

namespace App\Commands;

use App\Libraries\MailjetService;
use App\Libraries\TopDeskService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\CommonModel;
use App\Models\MailJobModel;
use App\Models\TopdeskWebhookSync;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Services\LanguageService;

class FetchTopdeskIncidents extends BaseCommand
{
    protected $group       = 'Custom';
    protected $name        = 'fetch:topdesk-incidents';
    protected $description = 'Fetch incidents from Topdesk and update local DB';

    protected $commonModel;
    protected $topDesk;
    protected $mailJobModel;
    protected $topdeskWebhookSyncModel;
    protected $languageService;

    public function __construct()
    {
        $this->commonModel = new CommonModel();
        $this->topDesk = new TopDeskService();
        $this->mailJobModel = new MailJobModel(); // initialize model
        $this->topdeskWebhookSyncModel = new \App\Models\TopdeskWebhookSync();
        $this->languageService = new LanguageService();
    }

    public function run(array $params)
    {
        $db = \Config\Database::connect();


        try {
            // Fetch all pending syncs (no locking here yet, just to get candidates)
            $pendingSyncs = $this->topdeskWebhookSyncModel
                ->where('status', 'pending')
                ->orderBy('id', 'ASC')
                ->findAll();

            foreach ($pendingSyncs as $sync) {
                $incidentNumber = $sync['incident_number'];

                // Start transaction for this incident processing
                $db->transStart();

                // Lock all pending rows for this incident_number FOR UPDATE
                $lockedRows = $db->query(
                    "SELECT * FROM topdesk_webhook_sync WHERE incident_number = ? AND status = 'pending' FOR UPDATE",
                    [$incidentNumber]
                )->getResultArray();

                // If no pending rows found after locking, skip to next
                if (empty($lockedRows)) {
                    CLI::write("No pending syncs for incident {$incidentNumber}, skipping...", 'yellow');
                    $db->transComplete();
                    continue;
                }

                // Update locked rows from 'pending' to 'processing'
                $this->topdeskWebhookSyncModel
                    ->where('incident_number', $incidentNumber)
                    ->where('status', 'pending')
                    ->set(['status' => 'processing'])
                    ->update();

                // Fetch claim for incident
                $claim = $this->commonModel->getOne('claims', ['incident_number' => $incidentNumber]);

                if (!$claim) {
                    // Mark processing rows as 'fail'
                    $this->topdeskWebhookSyncModel
                        ->where('incident_number', $incidentNumber)
                        ->where('status', 'processing')
                        ->set(['status' => 'fail'])
                        ->update();

                    CLI::error("No claim found with incident number: {$incidentNumber}");
                    $db->transComplete();
                    continue;
                }

                $incident = $this->topDesk->fetchIncidentByNumber($incidentNumber);

                if ($incident) {
                    $topdeskStatus = $incident['processingStatus']['name'] ?? '';

                    if (!empty($topdeskStatus) && $topdeskStatus !== $claim['status']) {
                        $this->commonModel->letUpdate('claims', ['status' => $topdeskStatus, 'unread' => 1], $claim['id']);

                        $user = $this->commonModel->getOne('users', ['id' => $claim['user_id']]);
                        $userLang = $user['default_lang'] ?? null;

                        if ($user) {
                            if ($user && (!isset($user['is_email_enabled']) || $user['is_email_enabled'])) {
                                (new MailjetService())->sendStatusUpdateEmail(
                                    $user,
                                    $claim,
                                    $topdeskStatus,
                                    $this->languageService->translate('incident.ps_email_subject', [], $userLang)
                                );
                            } else {

                                log_message('info', "Email not sent: user {$claim['user_id']} has disabled mail.");
                            }

                            $message = $this->languageService->translate('incident.incident_status_updated', [
                                'incident' => $claim['incident_number'],
                                'status'   => ucfirst(str_replace("_", " ", $topdeskStatus))
                            ], $userLang);

                            $this->sendFirebase(
                                $claim['user_id'],
                                $message,
                                $claim['id']
                            );

                            log_message('info', "Email and notification sent for claim #{$claim['id']}.");
                        }

                        log_message('info', "Webhook: Incident #{$claim['id']} status updated to '{$topdeskStatus}'.");
                    }

                    $result = $this->topDesk->syncIncidentActionsWithClaimsChat($claim);


                    $attachmentsResult = $this->topDesk->syncIncidentAttchments($incidentNumber, $claim['id']);
                }

                // Mark all rows for this incident as 'completed'
                $this->topdeskWebhookSyncModel
                    ->where('incident_number', $incidentNumber)
                    ->set(['status' => 'completed'])
                    ->update();

                $user = $this->commonModel->getOne('users', ['id' => $claim['user_id']]);
                $userLang = $user['default_lang'] ?? null;

                if (!empty($result['action_synced_count']) && $result['action_synced_count'] > 0) {
                    $newMessage = $this->languageService->translate('incident.incident_message_updated', [
                        'incident' => $claim['incident_number']
                    ], $userLang);

                    $this->sendFirebase(
                        $claim['user_id'],
                        $newMessage,
                        $claim['id'],
                        '',
                        'action_sync',
                    );
                }

                if (!empty($attachmentsResult['attachment_synced_count']) && $attachmentsResult['attachment_synced_count'] > 0) {
                    $newAttachments = $this->languageService->translate('incident.incident_attachment_updated', [
                                'incident' => $claim['incident_number'],
                                'attachmentsResult'   => $attachmentsResult['attachment_synced_count']
                            ], $userLang);

                    $this->sendFirebase(
                        $claim['user_id'],
                       $newAttachments,
                        $claim['id'],
                        '',
                        ['type' => 'incident_attachment_sync']
                    );
                }

                CLI::write("Webhook processed for incident {$incidentNumber}.", 'green');

                $db->transComplete();

                if (!$db->transStatus()) {
                    // Transaction failed — handle rollback
                    log_message('error', "Transaction failed while processing incident {$incidentNumber}");
                    CLI::error("Transaction failed while processing incident {$incidentNumber}");
                }
            }
        } catch (\Throwable $e) {
            // Catch outside the loop to handle unexpected errors globally
            if (isset($incidentNumber)) {
                $this->topdeskWebhookSyncModel
                    ->where('incident_number', $incidentNumber)
                    ->where('status', 'processing')
                    ->set(['status' => 'fail'])
                    ->update();
            }

            log_message('error', 'Webhook Processing Failed: ' . $e->getMessage());
            CLI::error('Something went wrong: ' . $e->getMessage());
        }
    }



    //     public function run(array $params)
    // {
    //     try {
    //         $claimsData = $this->commonModel->getAll('claims', ['status' => 'open'], 'id ASC');


    //         if ($claimsData !== false) {
    //             foreach ($claimsData as $claim) {
    //                 $incidentNumber = $claim['incident_number'] ?? null;

    //                 if ($incidentNumber) {
    //                     $incident = $this->topDesk->fetchIncidentByNumber($incidentNumber);

    //                     if ($incident) {
    //                         $topdeskStatus = $incident['processingStatus']['name'] ?? '';

    //                         if (!empty($topdeskStatus) && $topdeskStatus !== $claim['status']) {
    //                             // Update status in DB
    //                             $this->commonModel->letUpdate('claims', ['status' => $topdeskStatus], $claim['id']);

    //                             // Send notification to user
    //                             $user = $this->commonModel->getOne('users', ['id' => $claim['user_id']]);
    //                             if ($user) {
    //                                     $this->mailJobModel->insert([
    //                                         'user_id'        => $user['id'],
    //                                         'claim_id'       => $claim['id'],
    //                                         'to_email'       => $user['email'],
    //                                         'subject'        => 'Parts Specialists Incident Request Status Changed',
    //                                         'status'         => 'pending',
    //                                         'topdesk_status' => $topdeskStatus,
    //                                     ]);
    //                                 }

    //                             CLI::write("Incident #{$claim['id']} status updated to '{$topdeskStatus}'.", 'yellow');
    //                         }

    //                         // Sync any actions/comments from incident to claim chat
    //                         $this->topDesk->syncIncidentActionsWithClaimsChat($claim);

    //                        $this->topDesk->syncIncidentAttchments($incidentNumber, $claim['id']);

    //                     } else {
    //                         CLI::write("No incident found for Incident #{$claim['id']} with number {$incidentNumber}.", 'red');
    //                     }
    //                 } else {
    //                     CLI::write("Incident #{$claim['id']} has no incident number.", 'blue');
    //                 }
    //             }

    //             CLI::write('All claims synced with TopDesk.', 'green');
    //         } else {
    //             CLI::write('No claims found.', 'red');
    //         }
    //     } catch (\Throwable $e) {
    //         log_message('error', 'Topdesk Sync Failed: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
    //         CLI::error('Topdesk sync failed: ' . $e->getMessage());
    //     }
    // }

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
}
