<?php

namespace App\Commands;

use App\Libraries\MailjetService;
use App\Models\CommonModel;
use App\Models\MailJobModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class MailJobs extends BaseCommand
{
    protected $group       = 'Custom';
    protected $name        = 'process:mail-jobs';
    protected $description = 'Process queued mail jobs';
    protected $commonModel;

    public function __construct()
    {
        $this->commonModel = new CommonModel();
    }

    public function run(array $params)
    {
        $mailJobModel  = new MailJobModel();
        $commonModel   = new CommonModel();
        $mailjet       = new MailjetService();

        $jobs = $mailJobModel->where('status', 'pending')->findAll();

        foreach ($jobs as $job) {
            $user  = $commonModel->getOne('users', ['id' => $job['user_id']]);
            $claim = $commonModel->getOne('claims', ['id' => $job['claim_id']]);

            if ($user && $claim) {
                try {
                    $mailjet->sendStatusUpdateEmail(
                        $user,
                        $claim,
                        $job['topdesk_status'],
                        $job['subject']
                    );

                    $message = "Your Incident #" . $claim['incident_number'] . " status has been updated to: " . ucfirst(str_replace("_", " ", $job['topdesk_status']));
                    $res = $this->sendFirebase($claim['user_id'], $message, $job['claim_id'], '', 'claim');

                    $mailJobModel->update($job['id'], ['status' => 'sent']);
                    CLI::write("Mail sent for claim #{$claim['id']} to {$user['email']}", 'green');
                } catch (\Throwable $e) {
                    $mailJobModel->update($job['id'], ['status' => 'failed']);
                    log_message('error', "Failed to send mail for job ID {$job['id']}: " . $e->getMessage());
                    CLI::error("Failed to send mail for job ID {$job['id']}: " . $e->getMessage());
                }
            }
        }

        CLI::write('Mail job processing complete.');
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
