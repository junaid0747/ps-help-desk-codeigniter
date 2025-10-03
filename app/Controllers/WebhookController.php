<?php

namespace App\Controllers;

use App\Models\CommonModel;
use App\Models\TopdeskWebhookSync;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\I18n\Time;

class WebhookController extends ResourceController
{
    protected $commonModel;
    protected $topdeskWebhookSyncModel;

    public function __construct()
    {
        $this->commonModel = new CommonModel();
        $this->topdeskWebhookSyncModel = new TopdeskWebhookSync();
    }

    public function topdesk()
    {
        $request = service('request');
        $providedKey = $request->getHeaderLine('X-PsHelpDesk-Webhook-Key');
        $expectedKey = getenv('TOPDESK_WEBHOOK_KEY');

        if (empty($providedKey) || $providedKey !== $expectedKey) {
            return $this->failUnauthorized('Invalid or missing webhook key.');
        }

        $payload = $request->getJSON(true);
        log_message('info', 'Received Topdesk Webhook: ' . json_encode($payload));

        $incidentNumber = $payload['incident'] ?? null;

        if (!$incidentNumber) {
            return $this->fail('Incident number is missing from payload.');
        }

        // ✅ Check if the incident number exists in claims table
        $claim = $this->commonModel->getOne('claims', ['incident_number' => $incidentNumber]);

        if (!$claim) {
            log_message('info', "Incident {$incidentNumber} not found in claims table. Skipping webhook.");
            return $this->respond([
                'status'  => 'skipped',
                'message' => "Incident {$incidentNumber} not found in claims table. Webhook ignored.",
            ], ResponseInterface::HTTP_OK);
        }

        $dateTime = Time::now()->toDateTimeString();

        // ✅ Only insert webhook data into table
        $this->topdeskWebhookSyncModel->insert([
            'incident_number' => $incidentNumber,
            'webhook_data'    => json_encode($payload),
            'received_at'     => $dateTime,
            'status'          => 'pending',
            'created_at'      => $dateTime,
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => "Webhook data stored for incident {$incidentNumber}.",
        ], ResponseInterface::HTTP_OK);
    }


    // public function topdesk()
    // {
    //     $request = service('request');
    //     $providedKey = $request->getHeaderLine('X-PsHelpDesk-Webhook-Key');
    //     $expectedKey = getenv('TOPDESK_WEBHOOK_KEY');

    //     if (empty($providedKey) || $providedKey !== $expectedKey) {
    //         return $this->failUnauthorized('Invalid or missing webhook key.');
    //     }

    //     $payload = $request->getJSON(true);
    //     log_message('info', 'Received Topdesk Webhook: ' . json_encode($payload));

    //     $incidentNumber = $payload['incident'] ?? null;

    //     if (!$incidentNumber) {
    //         return $this->fail('Incident number is missing from payload.');
    //     }

    //     // Insert into topdesk_webhook_sync table



    //     $this->topdeskWebhookSyncModel->insert([
    //         'incident_number' => $incidentNumber,
    //         'webhook_data'    => json_encode($payload),
    //         'received_at'     => date('Y-m-d H:i:s'),
    //         'status'          => 'pending',
    //         'created_at'      => date('Y-m-d H:i:s'),
    //     ]);


    //     try {

    //         $this->topdeskWebhookSyncModel
    //             ->where('incident_number', $incidentNumber)
    //             ->where('status', 'pending')
    //             ->set(['status' => 'processing'])
    //             ->update();

    //         $topDeskService = new \App\Libraries\TopDeskService();
    //         $commonModel = new \App\Models\CommonModel();
    //         $mailjet = new \App\Libraries\MailjetService();

    //         $claim = $commonModel->getOne('claims', ['incident_number' => $incidentNumber]);

    //         if (!$claim) {

    //             $this->topdeskWebhookSyncModel
    //                 ->where('incident_number', $incidentNumber)
    //                 ->where('status', 'processing')
    //                 ->set(['status' => 'fail'])
    //                 ->update();

    //             return $this->failNotFound("No claim found with incident number: {$incidentNumber}");
    //         }

    //         $incident = $topDeskService->fetchIncidentByNumber($incidentNumber);

    //         if ($incident) {
    //             $topdeskStatus = $incident['processingStatus']['name'] ?? '';

    //             if (!empty($topdeskStatus) && $topdeskStatus !== $claim['status']) {
    //                 $commonModel->letUpdate('claims', ['status' => $topdeskStatus], $claim['id']);

    //                 $user = $commonModel->getOne('users', ['id' => $claim['user_id']]);
    //                 if ($user) {
    //                     // ✅ Send Email
    //                     $mailjet->sendStatusUpdateEmail(
    //                         $user,
    //                         $claim,
    //                         $topdeskStatus,
    //                         'Parts Specialists Incident Request Status Changed'
    //                     );

    //                     // ✅ Send Firebase Notification
    //                     $this->sendFirebase(
    //                         $claim['user_id'],
    //                         "Your Incident #{$claim['incident_number']} status has been updated to: {$topdeskStatus}",
    //                         $claim['id']
    //                     );

    //                     log_message('info', "Email and notification sent for claim #{$claim['id']}.");
    //                 }

    //                 log_message('info', "Webhook: Incident #{$claim['id']} status updated to '{$topdeskStatus}'.");
    //             }

    //             $topDeskService->syncIncidentActionsWithClaimsChat($claim);
    //             $topDeskService->syncIncidentAttchments($incidentNumber, $claim['id']);
    //         }

    //         $this->topdeskWebhookSyncModel
    //             ->where('incident_number', $incidentNumber)
    //             ->set(['status' => 'completed'])
    //             ->update();

    //         return $this->respond([
    //             'status'  => 'success',
    //             'message' => "Webhook processed for incident {$incidentNumber}.",
    //         ], ResponseInterface::HTTP_OK);
    //     } catch (\Throwable $e) {

    //         $this->topdeskWebhookSyncModel
    //             ->where('incident_number', $incidentNumber)
    //             ->where('status', 'processing')
    //             ->set(['status' => 'fail'])
    //             ->update();

    //         log_message('error', 'Webhook Processing Failed: ' . $e->getMessage());
    //         return $this->failServerError('Something went wrong while processing the webhook. ' . $e->getMessage());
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
