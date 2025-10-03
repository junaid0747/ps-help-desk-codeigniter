<?php

namespace App\Commands;

use App\Libraries\MailjetService;
use App\Libraries\TopDeskService;
use App\Models\CommonModel;
use App\Models\MailJobModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\TopdeskWebhookSyncModel;

use App\Services\FirebaseNotificationService;
use CodeIgniter\I18n\Time;
use Throwable;

class RetryTopdeskIncidents extends BaseCommand
{
    protected $group       = 'Topdesk';
    protected $name        = 'retry:topdesk-incidents';
    protected $description = 'Retry failed or stuck Topdesk webhook incidents';

    protected $commonModel;
    protected $topDesk;
    protected $mailJobModel;
    protected $topdeskWebhookSyncModel;


    public function __construct()
    {
        $this->commonModel = new CommonModel();
        $this->topDesk = new TopDeskService();
        $this->mailJobModel = new MailJobModel(); // initialize model
        $this->topdeskWebhookSyncModel = new \App\Models\TopdeskWebhookSync();
    }

    public function run(array $params)
    {
        $db = \Config\Database::connect();

        try {
            $cutoffTime = Time::now()->subMinutes(30)->toDateTimeString();

            // First, select and lock rows that are eligible for update
            $query = "
            SELECT * FROM topdesk_webhook_sync 
            WHERE 
                (status = 'fail') 
                OR (status = 'processing' AND received_at < ?)
            FOR UPDATE
        ";

            // Start transaction because FOR UPDATE requires a transaction
            $db->transStart();

            $lockedRows = $db->query($query, [$cutoffTime])->getResultArray();

            if (empty($lockedRows)) {
                CLI::write('No incidents to resync.', 'yellow');
                $db->transComplete();
                return;
            }

            // Group locked rows by incident_number and status so we can update properly
            foreach ($lockedRows as $sync) {
                $incidentNumber = $sync['incident_number'];
                $currentStatus = $sync['status'];

                $description = '';
                if ($currentStatus === 'fail') {
                    $description = 'Resync from failed incident';
                } elseif ($currentStatus === 'processing') {
                    $description = 'Resync from timeout processing incident';
                }

                // Update locked rows to pending with description
                if ($currentStatus == 'fail') {
                    $this->topdeskWebhookSyncModel
                        ->where('incident_number', $incidentNumber)
                        ->where('status', 'fail')
                        ->set([
                            'status' => 'pending',
                            'description' => $description,
                        ])
                        ->update();
                } else {
                    $this->topdeskWebhookSyncModel
                        ->where('incident_number', $incidentNumber)
                        ->where('status', 'processing')
                        ->where('received_at <', $cutoffTime)
                        ->set([
                            'status' => 'pending',
                            'description' => $description,
                        ])
                        ->update();
                }


                CLI::write("Incident {$incidentNumber} status changed from '{$currentStatus}' to 'pending' with description '{$description}'.", 'green');
            }

            $db->transComplete();

            if (!$db->transStatus()) {
                throw new \Exception('Transaction failed while locking and updating incidents');
            }
        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Resync Update Failed: ' . $e->getMessage());
            CLI::error('Something went wrong: ' . $e->getMessage());
        }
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
