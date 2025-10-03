<?php

namespace App\Controllers\api;

use CodeIgniter\API\ResponseTrait;
use App\Controllers\BaseController;
use App\Libraries\MailjetService;
use App\Libraries\UploadService;
use App\Models\CommonModel;
use App\Models\UserModel;
use App\Models\UserTokenModel;
use Config\Services;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Services\LanguageService;


class Users extends BaseController
{
    use ResponseTrait;

    protected $model;
    protected $domain;
    protected $today_date;
    protected $today_datetime;
    protected $user;
    protected $userId;
    protected $storageType;
    protected $azureAccount;
    protected $azureContainer;
    protected $uploadService;
    protected $languageService;


    public function __construct()
    {


        // Load model
        $this->model = new \App\Models\UserModel();
        $this->domain = (new \Config\App())->baseURL;
        // Timezone settings
        date_default_timezone_set('Asia/Dubai');
        $this->today_date = date('Y-m-d');
        $this->today_datetime = date('Y-m-d H:i:s');

        $this->user = service('jwtUser')->getUser();
        $this->userId = service('jwtUser')->getUserId();

        $this->storageType = env('STORAGE_TYPE'); // 'local' or 'azure'
        $this->azureAccount = env('AZURE_STORAGE_ACCOUNT_NAME');
        $this->azureContainer = env('AZURE_STORAGE_CONTAINER');

        $this->uploadService = new UploadService();
        $this->languageService = new LanguageService();
    }

    public function register()
    {

        $email = $this->request->getPost('email');
       
        $user = $this->model->where('email', $email)->first();

        if ($user) {
            return apiResponse(400, 'errors.email_exists', null, 200);
        }

        $rules = [
            'first_name'     => 'required',
            'name'     => 'required',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'country'     => 'required',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $firstError = reset($errors); // Get the first error message

            return $this->respond([
                'status' => 422,
                'message' => $firstError, // Return string instead of array
                'data' => null
            ], 422);
        }

        $salutation     = $this->request->getPost('salutation');
        $first_name     = $this->request->getPost('first_name');
        $name     = $this->request->getPost('name');
        $email    = $this->request->getPost('email');
        $company    = $this->request->getPost('company');
        $country    = $this->request->getPost('country');
        $password = $this->request->getPost('password');
        $type     = 'user';
        $country_code    = $this->request->getPost('country_code');
        $country_short_code    = $this->request->getPost('country_short_code');
        $phone    = $this->request->getPost('phone');
        $default_lang = $this->request->getPost('default_lang');

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $userData = [
            'salutation'        => $salutation,
            'first_name'        => $first_name,
            'name'        => $name,
            'email'       => $email,
            'company_name'       => $company,
            'country'       => $country,
            'password'    => $hashedPassword,
            'enc_pass'    => $password,
            'enc_pass'     => base64_encode($password),
            'type'        => $type,
            'country_code'       => $country_code,
            'country_short_code'       => $country_short_code,
            'phone'       => $phone,
            'status'      => 1,
            'added'       => date('Y-m-d H:i:s'),
            'added_by'    => 1 ,
            'default_lang'    => $default_lang
        ];

        $userId = $this->model->insert($userData);
        $userData = $this->model->where('id', $userId)->first();
        unset($userData['password'], $userData['enc_pass']);


        if ($userId) {
            $key = getenv('JWT_SECRET');
            $now = time();

            $payload = [
                'iss' => $this->domain,
                'aud' => $this->domain,
                'iat' => time(),
                'nbf' => time(),
                'exp'         => $now + 900,         // Access token expiry (15 minutes)
                'refresh_exp' => $now + 604800,      // Refresh token expiry (7 days)
                'uid' => $userId,
                'email' => $email
            ];

            $token = JWT::encode($payload, $key, 'HS256');

            $otp = (env('ENVIRONMENT_MODE') === 'development') ? 1122 : rand(1000, 9999);
            $otpExpiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

            // insert or update OTP
            $db = \Config\Database::connect();

            $builder = $db->table('user_otps');
            $exists = $builder->where('user_id', $userId)->get()->getRow();

            if ($exists) {
                $builder->where('user_id', $userId)->update([
                    'otp' => $otp,
                    'expires_at' => $otpExpiresAt,
                ]);
            } else {
                $builder->insert([
                    'user_id' => $userId,
                    'otp' => $otp,
                    'created_at' => date('Y-m-d H:i:s'),
                    'expires_at' => $otpExpiresAt,
                ]);
            }

            // send email
            $mailjet = new MailjetService();
            $success = $mailjet->sendOtpEmail(
                $userData['email'],
                $userData['first_name'],
                'Parts Specialists App : OTP Code',
                $otp
            );


            return apiResponse(200, 'success.otp_sent.', [
                'user' => $userData,
            ], 200);
        }

        return apiResponse('500', 'errors.registration_failed', null, 200);
    }

    public function verifyOtp()
    {
        $userId = $this->request->getPost('user_id');
        $otp = $this->request->getPost('otp');
        

        $db = \Config\Database::connect();

        $otpBuilder = $db->table('user_otps');
        $record = $otpBuilder->where(['user_id' => $userId, 'otp' => $otp])->get()->getRow();

        if (!$record) {
            return apiResponse(400, 'errors.invalid_otp', null, 200);
        }

        if (strtotime($record->expires_at) < time()) {
            return apiResponse(400, 'errors.otp_expired', null, 200);
        }

        $userBuilder = $db->table('users');
        $userBuilder->where('id', $userId)->update(['email_verified' => 1]);

        // Fetch user data
        $userData = $userBuilder->where('id', $userId)->get()->getRowArray();

        if (!$userData) {
            return apiResponse(404, 'errors.no_user_found', 200);
        }

        $otpBuilder->where('user_id', $userId)->delete();

        $key = getenv('JWT_SECRET');
        $now = time();
        $accessTokenPayload = [
            'iss' => $this->domain,
            'aud' => $this->domain,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + (is_numeric(getenv('JWT_TOKEN_EXP')) ? (int) getenv('JWT_TOKEN_EXP') : 300),
            'uid' => $userData['id'],
            'email' => $userData['email'],
            'type' => 'access'
        ];
        $newAccessToken = JWT::encode($accessTokenPayload, $key, 'HS256');

        $refreshTokenPayload = [
            'iss' => $this->domain,
            'aud' => $this->domain,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + (is_numeric(getenv('JWT_REFRESH_TOKEN_EXP')) ? (int) getenv('JWT_REFRESH_TOKEN_EXP') : 604800),
            'uid' => $userData['id'],
            'email' => $userData['email'],
            'type' => 'refresh'
        ];
        $refreshToken = JWT::encode($refreshTokenPayload, $key, 'HS256');

        $device_type = $this->request->getPost('device_type');
        $device_id = $this->request->getPost('device_id');
        $device_token = $this->request->getPost('device_token');
        $app_version = $this->request->getPost('app_version');
        $app_name = $this->request->getPost('app_name');
        $maxValidity = date('Y-m-d H:i:s', $refreshTokenPayload['exp']);

        if (!empty($device_id) && !empty($device_type) && !empty($device_token)) {
            $this->addUserDeviceToken($device_id, $device_type, $userId, $device_token, $app_version, $app_name, $maxValidity);
        }

        unset($userData['password'], $userData['enc_pass']); // hide sensitive info

        return apiResponse(200, 'success.email_verified', [
            'user' => $userData,
            'token' => $newAccessToken,
            'refresh_token' => $refreshToken
        ], 200);
    }

    public function resendOtp()
    {
        $userId = $this->request->getPost('user_id');
        $user = $this->model->find($userId);

        if (!$user) {
            return apiResponse(404, 'errors.no_user_found', null, 200);
        }

        if ($user['email_verified']) {
            return apiResponse(400, 'success.email_already_verified', null, 200);
        }

        $otp = (env('ENVIRONMENT_MODE') === 'development') ? 1122 : rand(1000, 9999);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        $builder = \Config\Database::connect('default', true)->table('user_otps');
        $exists = $builder->where('user_id', $userId)->get()->getRow();

        if ($exists) {
            $builder->where('user_id', $userId)->update(['otp' => $otp, 'expires_at' => $expiresAt]);
        } else {
            $builder->insert(['user_id' => $userId, 'otp' => $otp, 'expires_at' => $expiresAt]);
        }

        // Send Email
        $mailjet = new MailjetService();
        $success = $mailjet->sendOtpEmail(
            $user['email'],
            $user['first_name'],
            'Parts Specialists App : OTP Code',
            $otp
        );

        return apiResponse(200, 'success.otp_resent_check_email', $user, 200);
    }



    public function user_login()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
      

        if (!empty($email) && !empty($password)) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return apiResponse(406, 'errors.invalid_email_format', null, 200);
            }

            $result = $this->model->where('email', $email)->where('status', '1')->first();

            if (!$result) {
                return apiResponse(404, 'errors.no_user_found', null, 200);
            }
           
            $user_data = $this->user_data($result);

            if ($result) {
                if (password_verify($password, $result['password'])) {
                    $verifyEmail = $this->model->where('email', $email)
                        ->where('email_verified', '1')
                        ->first();

                    if (!$verifyEmail) {
                        return apiResponse(200, 'errors.email_not_verified.', $user_data, 200);
                    }

                    // JWT Creation
                    $key = getenv('JWT_SECRET');
                    $now = time();

                    // Access Token (short-lived)
                    $accessTokenPayload = [
                        'iss' => $this->domain,
                        'aud' => $this->domain,
                        'iat' => $now,
                        'nbf' => $now,
                        'exp' => $now + (is_numeric(getenv('JWT_TOKEN_EXP')) ? (int) getenv('JWT_TOKEN_EXP') : 300),
                        'uid' => $result['id'],
                        'email' => $result['email'],
                        'type' => 'access'
                    ];
                    $accessToken = JWT::encode($accessTokenPayload, $key, 'HS256');

                    // Refresh Token (long-lived)
                    $refreshTokenPayload = [
                        'iss' => $this->domain,
                        'aud' => $this->domain,
                        'iat' => $now,
                        'nbf' => $now,
                        'exp' => $now + (is_numeric(getenv('JWT_REFRESH_TOKEN_EXP')) ? (int) getenv('JWT_REFRESH_TOKEN_EXP') : 604800),
                        'uid' => $result['id'],
                        'email' => $result['email'],
                        'type' => 'refresh'
                    ];
                    $refreshToken = JWT::encode($refreshTokenPayload, $key, 'HS256');

                    $device_type = $this->request->getPost('device_type');
                    $device_id = $this->request->getPost('device_id');
                    $device_token = $this->request->getPost('device_token');
                    $app_version = $this->request->getPost('app_version');
                    $app_name = $this->request->getPost('app_name');
                    $maxValidity = date('Y-m-d H:i:s', $refreshTokenPayload['exp']);

                    if (!empty($device_id) && !empty($device_type) && !empty($device_token)) {
                        $this->addUserDeviceToken($device_id, $device_type, $result['id'], $device_token, $app_version, $app_name, $maxValidity);
                    }



                    return apiResponse(200, 'success.login_success', [
                        'user' => $user_data,
                        'token' => $accessToken,
                        'refresh_token' => $refreshToken,

                    ], 200);
                } else {
                    return apiResponse(406, 'errors.invalid_password', null, 200);
                }
            } else {
                return apiResponse(404, 'errors.no_user_found', null, 200);
            }
        } else {
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }
    }

    public function refresh_token()
    {
        $refreshToken = $this->request->getPost('refresh_token');

        if (empty($refreshToken)) {
            return apiResponse(400, 'errors.refresh_token_required', null, 400);
        }

        $key = getenv('JWT_SECRET');

        try {
            // Decode the refresh token
            $decoded = JWT::decode($refreshToken, new \Firebase\JWT\Key($key, 'HS256'));

            // Verify it's a refresh token
            if (!isset($decoded->type) || $decoded->type !== 'refresh') {
                return apiResponse(401, 'errors.invalid_token_type', null, 401);
            }

            // Check if refresh token is expired
            $now = time();
            if (!isset($decoded->exp) || $now > $decoded->exp) {
                return apiResponse(401, 'errors.refresh_token_expired', null, 401);
            }

            // Verify user exists
            $user = $this->model->where('id', $decoded->uid)->first();
            if (!$user) {
                return apiResponse(404, 'errors.no_user_found', null, 404);
            }

            // Generate new access token
            $accessTokenPayload = [
                'iss' => $this->domain,
                'aud' => $this->domain,
                'iat' => $now,
                'nbf' => $now,
                'exp' => $now + (is_numeric(getenv('JWT_TOKEN_EXP')) ? (int) getenv('JWT_TOKEN_EXP') : 300),
                'uid' => $user['id'],
                'email' => $user['email'],
                'type' => 'access'
            ];
            $newAccessToken = JWT::encode($accessTokenPayload, $key, 'HS256');

            $refreshTokenPayload = [
                'iss' => $this->domain,
                'aud' => $this->domain,
                'iat' => $now,
                'nbf' => $now,
                'exp' => $now + (is_numeric(getenv('JWT_REFRESH_TOKEN_EXP')) ? (int) getenv('JWT_REFRESH_TOKEN_EXP') : 604800),
                'uid' => $user['id'],
                'email' => $user['email'],
                'type' => 'refresh'
            ];
            $newRefreshToken = JWT::encode($refreshTokenPayload, $key, 'HS256');

            return apiResponse(200, 'success.token_refreshed', [
                'token' => $newAccessToken,
                'refresh_token' => $newRefreshToken
            ], 200);
        } catch (\Firebase\JWT\ExpiredException $e) {
            return apiResponse(401, 'errors.refresh_token_expired', null, 401);
        } catch (\Firebase\JWT\SignatureInvalidException $e) {
            return apiResponse(401, 'errors.invalid_token_signature', null, 401);
        } catch (\Exception $e) {
            return apiResponse(401, 'errors.invalid_token', ['error' => $e->getMessage()], 401);
        }
    }


    public function forgotPassword()
    {
        $email = $this->request->getPost('email');
        if (empty($email)) {
            return apiResponse(406, 'errors.email_required', null, 200);
        }

        // Find user by email
        $user = $this->model->where('email', $email)->first();

        if (!$user) {
            return apiResponse(404, 'errors.no_user_found', null, 200);
        }

        // Generate OTP
        $otp = (env('ENVIRONMENT_MODE') === 'development') ? 1122 : rand(1000, 9999);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Store or update OTP in user_otps table
        $builder = \Config\Database::connect('default', true)->table('user_otps');
        $exists = $builder->where('user_id', $user['id'])->get()->getRow();

        if ($exists) {
            $builder->where('user_id', $user['id'])->update([
                'otp' => $otp,
                'expires_at' => $expiresAt,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } else {
            $builder->insert([
                'user_id' => $user['id'],
                'otp' => $otp,
                'expires_at' => $expiresAt,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // Send OTP email
        $mailjet = new MailjetService();
        $success = $mailjet->sendOtpEmail(
            $user['email'],
            $user['first_name'],
            'Parts Specialists App : OTP Code',
            'Your OTP Code Is : ' . $otp
        );

        return apiResponse(200, 'success.otp_sent_success', $user, 200);
    }


    public function verifyPasswordOtp()
    {
        $userId = $this->request->getPost('user_id');
        $otp = $this->request->getPost('otp');

        if (empty($userId) || empty($otp)) {
            return apiResponse(406, 'errors.user_otp_required', null, 200);
        }

        $builder = \Config\Database::connect('default', true)->table('user_otps');
        $row = $builder->where('user_id', $userId)->get()->getRow();

        if (!$row) {
            return apiResponse(404, 'errors.otp_not_found', null, 200);
        }

        if ($row->otp != $otp) {
            return apiResponse(400, 'errors.invalid_otp', null, 200);
        }

        if (strtotime($row->expires_at) < time()) {
            return apiResponse(400, 'errors.otp_expired', null, 200);
        }

        return apiResponse(200, 'success.otp_verified', null, 200);
    }

    public function passwordResendOtp()
    {
        $userId = $this->request->getPost('user_id');
        $user = $this->model->find($userId);

        if (!$user) {
            return apiResponse(404, 'errors.no_user_found', null, 200);
        }



        $otp = (env('ENVIRONMENT_MODE') === 'development') ? 1122 : rand(1000, 9999);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        $builder = \Config\Database::connect('default', true)->table('user_otps');
        $exists = $builder->where('user_id', $userId)->get()->getRow();

        if ($exists) {
            $builder->where('user_id', $userId)->update(['otp' => $otp, 'expires_at' => $expiresAt]);
        } else {
            $builder->insert(['user_id' => $userId, 'otp' => $otp, 'expires_at' => $expiresAt]);
        }

        // Send Email
        $mailjet = new MailjetService();
        $success = $mailjet->sendOtpEmail(
            $user['email'],
            $user['first_name'],
            'Parts Specialists App : OTP Code',
            'Your OTP Code Is : ' . $otp
        );

        return apiResponse(200, 'success.otp_resent_check_email', $user, 200);
    }

    public function resetPassword()
    {
        $userId = $this->request->getPost('user_id');
        $newPassword = $this->request->getPost('new_password');

        if (empty($userId)  || empty($newPassword)) {
            return apiResponse(406, 'errors.missing_required_fields', null, 200);
        }


        // Update Password
        $updateData = [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'enc_pass' => base64_encode($newPassword),
            'updated' => date('Y-m-d H:i:s')
        ];

        $updated = $this->model->update($userId, $updateData);

        if ($updated) {
            // Optional: Delete used OTP
            $builder = \Config\Database::connect('default', true)->table('user_otps');

            $builder->where('user_id', $userId)->delete();
            $user = $this->model->find($userId);
            return apiResponse(200, 'success.password_reset', $user, 200);
        }

        return apiResponse(500, 'errors.password_update_failed', null, 200);
    }


    protected function user_data($user)
    {
        $added_by = 'admin';
        if (!empty($user['added_by']) && is_numeric($user['added_by'])) {
            $result = $this->model->select('type')
                ->where('id', $user['added_by'])
                ->first();
            if ($result) {
                $added_by = $result['type'];
            }
        }

        if (!empty($user['profile_image'])) {
            $currentTimestamp = time();
            $expiryTime = strtotime($user['sas_expiry'] ?? 0);
            $blobChanged = ($user['sas_blob_name'] ?? '') !== $user['profile_image'];

            if ($this->storageType === 'azure') {
                if (empty($user['sas_url']) || $currentTimestamp >= $expiryTime || $blobChanged) {
                    $sasUrl = $this->uploadService->generateAzureBlobSasUrl($user['profile_image']);
                    $expiry = date('Y-m-d H:i:s', $currentTimestamp + 3600);

                    // ✅ Save new SAS and blob reference
                    $userModel = new \App\Models\UserModel();
                    $userModel->update($user['id'], [
                        'sas_url'        => $sasUrl,
                        'sas_expiry'     => $expiry,
                        'sas_blob_name'  => $user['profile_image'], // track the blob used
                    ]);
                } else {
                    $sasUrl = $user['sas_url'];
                }

                $storageUrl = $sasUrl;
            } else {
                $storageUrl = base_url('uploads/' . $user['profile_image']);
            }
        } else {
            $storageUrl = '';
        }

        return [
            'id' => $user['id'],
            'salutation' => $user['salutation'],
            'first_name' => $user['first_name'],
            'name' => $user['name'],
            'username' => $user['username'],
            'email' => $user['email'],
            'email_verified' => $user['email_verified'],
            'country_code' => empty($user['country_code']) ? '' : $user['country_code'],
            'country_short_code' => empty($user['country_short_code']) ? '' : $user['country_short_code'],
            'phone' => empty($user['phone']) ? '' : $user['phone'],
            'customer_no' => empty($user['customer_no']) ? '' : $user['customer_no'],
            'type' => $user['type'],
            'added' => date('d/m/Y', strtotime($user['added'])),
            'added_by' => $added_by,
            'status' => $user['status'],
            'profile_image' => $storageUrl,
            'company_name' => $user['company_name'],
            'country' => $user['country'],
            'is_email_enabled' => $user['is_email_enabled'],
            'default_lang' => $user['default_lang'],

        ];
    }

    public function add_new_user()
    {
        $user_id = $this->userId;
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $phone = $this->request->getPost('phone');
        $password = $this->request->getPost('password');

        if (!empty($user_id) && !empty($name) && !empty($email) && !empty($password)) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return apiResponse(406, 'errors.invalid_email_format', null, 200);
            }

            $addedBy = $this->model->select('added_by')
                ->where('id', $user_id)
                ->first();

            if ($addedBy && $addedBy['added_by'] != 'admin' && is_numeric($addedBy['added_by'])) {
                return apiResponse(406, 'errors.no_permission_add_user', null, 200);
            }

            // Email Duplication Check
            $userEmail = $this->model->select('email')
                ->where('email', $email)
                ->first();
            if ($userEmail) {
                return apiResponse(406, 'errors.email_exists', null, 200);
            }

            $customer_no = '';
            $result = $this->model->select('customer_no')
                ->where('id', $user_id)
                ->first();
            if ($result) {
                $customer_no = $result['customer_no'];
            }

            // Counting Added Users
            $userFound = $this->model->where('added_by', $user_id)
                ->countAllResults();
            if ($userFound > 3) {
                return apiResponse(406, 'errors.cannot_add_more_users', null, 200);
            }

            $add_data = [
                'added_by' => $user_id,
                'name' => $name,
                'username' => strtolower(str_replace(' ', '', $name)),
                'email' => $email,
                'phone' => $phone,
                'customer_no' => $customer_no,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'enc_pass' => base64_encode($password),
                'type' => 'user',
                'added' => date('Y-m-d H:i:s'),
                'status' => '1',
            ];

            $added = $this->model->insert($add_data);
            if ($added) {
                $userData = $this->model->find($this->model->getInsertID());
                $data = $this->user_data($userData);
                return apiResponse(200, 'success.user_added', $data, 200);
            } else {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }
        } else {
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }
    }

    public function get_all_users()
    {
        $user_id = $this->userId;

        if (!empty($user_id)) {
            $result = $this->model->where('added_by', $user_id)
                ->findAll();

            if ($result) {
                $users = [];
                foreach ($result as $data) {
                    $user_data = $this->user_data($data);
                    $addBy = $this->model->select('customer_no')
                        ->where('id', $user_id)
                        ->first();
                    $user_data['customer_no'] = $addBy['customer_no'];
                    $users[] = $user_data;
                }
                return apiResponse(200, 'success.success', $users, 200);
            } else {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }
        } else {
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }
    }

    public function get_one_user()
    {
        $user_id = $this->userId;
        if (!empty($user_id)) {
            $userData = $this->model->find($user_id);
            if ($userData) {
                $users = $this->user_data($userData);
                return apiResponse(200, 'success.success', $users, 200);
            } else {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }
        } else {
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }
    }

    public function update_user_data()
    {
        $_id = $this->request->getPost('id');
        //  $user_id = $this->userId;
        $name = $this->request->getPost('name');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (!empty($_id)) {
            // $where = ['id' => $_id, 'added_by' => $user_id];
            $where = ['id' => $_id];
            $userFound = $this->model->where($where)
                ->first();

            if ($userFound) {
                $update_data = ['updated' => date('Y-m-d H:i:s')];
                $update_data['phone'] = $phone;

                if ($name != '') {
                    $update_data['name'] = $name;
                    $update_data['username'] = strtolower(str_replace(' ', '', $name));
                }
                if ($email != '') {
                    $update_data['email'] = $email;
                }

                if ($password != '') {
                    $update_data['password'] = password_hash($password, PASSWORD_DEFAULT);
                    $update_data['enc_pass'] = base64_encode($password);
                }

                $updated = $this->model->update($_id, $update_data);
                if ($updated) {
                    $userData = $this->model->where($where)
                        ->first();
                    $users = $this->user_data($userData);
                    return apiResponse(200, 'success.updated', $users, 200);
                } else {
                    return apiResponse(406, 'errors.server_error', null, 200);
                }
            } else {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }
        } else {
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }
    }

    public function delete_user_data()
    {
        $_id = $this->request->getPost('id');
        //  $user_id = $this->userId;

        if (!empty($_id)) {
            $where = ['id' => $_id];
            $userData = $this->model->where($where)
                ->first();

            if ($userData) {
                $deleted = $this->model->where($where)
                    ->delete();
                if ($deleted) {
                    return apiResponse(200, 'success.deleted', null, 200);
                } else {
                    return apiResponse(406, 'errors.server_error', null, 200);
                }
            } else {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }
        } else {
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }
    }

    public function update_my_profile()
    {
        $user_id = $this->userId;
        $first_name = $this->request->getPost('first_name');
        $name = $this->request->getPost('name');
        $country_code = $this->request->getPost('country_code');
        $country_short_code = $this->request->getPost('country_short_code');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');
        $company_name = $this->request->getPost('company_name');
        $country = $this->request->getPost('country');
        $default_lang = $this->request->getPost('default_lang');


        if (!empty($user_id)) {
            $where = ['id' => $user_id];
            $userFound = $this->model->where($where)->first();

            if ($userFound) {
                $update_data['updated'] = date('Y-m-d H:i:s');
                $update_data['first_name'] = $first_name;
                $update_data['company_name'] = $company_name;
                $update_data['country'] = $country;
                $update_data['country_code'] = $country_code;
                $update_data['country_short_code'] = $country_short_code;
                $update_data['default_lang'] = $default_lang;
                $update_data['phone'] = $phone;
                if ($name !== '') {
                    $update_data['name'] = $name;
                    $update_data['username'] = strtolower(str_replace(' ', '', $name));
                }
                if ($email !== '') {
                    $update_data['email'] = $email;
                }


                // ✅ Handle profile image upload
                // $uploaded = $this->photoUpload('profile_image'); // expecting form field name 'profile_image'
                $uploaded = $this->uploadService->uploadImages('profile_image');
                if (!empty($uploaded) && isset($uploaded[0]['file_name'])) {
                    $update_data['profile_image'] = $uploaded[0]['file_name'];
                }

                $updated = $this->model->update($user_id, $update_data);
                if ($updated) {
                    $userData = $this->model->find($user_id);
                    $users = $this->user_data($userData);
                    return apiResponse(200, 'success.updated', $users, 200);
                } else {
                    return apiResponse(406, 'errors.server_error', null, 200);
                }
            } else {
                return apiResponse(404,  'errors.record_not_found', null, 200);
            }
        } else {
            return apiResponse(406,  'errors.empty_fields', null, 200);
        }
    }


    public function update_my_password()
    {
        $user_id = $this->userId;
        $old_password = $this->request->getPost('old_password');
        $new_password = $this->request->getPost('new_password');

        if (!empty($old_password) && !empty($new_password) && !empty($user_id)) {
            $userFound = $this->model->where(['id' => $user_id])->first();

            if ($userFound) {
                if (password_verify($old_password, $userFound['password'])) {
                    $update_data = [
                        'password' => password_hash($new_password, PASSWORD_DEFAULT),
                        'enc_pass' => base64_encode($new_password),
                        'updated' => date('Y-m-d H:i:s')
                    ];

                    $updated = $this->model->update($user_id, $update_data);

                    if ($updated) {
                        $users = $this->user_data($userFound);
                        return apiResponse(200, 'success.updated', $users, 200);
                    }

                    return apiResponse(406, 'errors.server_error', null, 200);
                }

                return apiResponse(406, 'errors.invalid_old_password', null, 200);
            }

            return apiResponse(404, 'errors.record_not_found', null, 200);
        }

        return apiResponse(406, 'errors.empty_fields', null, 200);
    }


    public function add_user_device_token()
    {
        $user = $this->request->getPost('user_id');
        $type = $this->request->getPost('device_type');
        $device = $this->request->getPost('device_id');
        $token = $this->request->getPost('device_token');
        $version = $this->request->getPost('app_version');
        $appName = $this->request->getPost('app_name');

        if (!empty($device) && !empty($type) && !empty($user) && !empty($token)) {
            $tokenAdded = $this->addUserDeviceToken($device, $type, $user, $token, $version, $appName);
            if ($tokenAdded) {
                return apiResponse(200,  'success.success', $tokenAdded, 200);
            } else {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }
        } else {
            return apiResponse(406,  'errors.empty_fields', null, 200);
        }
    }

    public function user_logout()
    {
        $user = $this->request->getPost('user_id');
        $device = $this->request->getPost('device_id');

        if (!empty($user) && !empty($device)) {
            $userFound = $this->model->select('id')
                ->where('id', $user)
                ->first();

            if ($userFound) {
                $userTokenModel = new UserTokenModel(); // You'll need to create this
                $userTokenModel->where('device_id', $device)
                    ->delete();

                return apiResponse(200, 'success.success', null, 200);
            } else {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }
        } else {
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }
    }

    public function delete_my_account()
    {
        $user_id = $this->userId;
        if (!empty($user_id)) {
            $where = ['id' => $user_id, 'status' => '1'];
            $result = $this->model->where($where)
                ->first();

            if ($result) {
                $this->model->update($user_id, ['status' => '0']);
                return apiResponse(200, 'success.account_deleted', null, 200);
            } else {
                return apiResponse(404, 'errors.record_not_found', null, 200);
            }
        } else {
            return apiResponse(406, 'errors.empty_fields', null, 200);
        }
    }

    protected function addUserDeviceToken($device, $type, $user, $token, $version = '1.0', $appName = 'Parts Specialists', $maxValidity = null)
    {
        if (empty($device) || empty($type) || empty($user) || empty($token)) {
            return false;
        }

        $userTokenModel = new \App\Models\UserTokenModel();
        $where = [
            'device_id'   => $device,
        ];

        $existing = $userTokenModel->where($where)->findAll();

        if (!empty($existing)) {
            $userTokenModel->where($where)->delete();
        }

        $data = [
            'user_id'       => $user,
            'device_id'     => $device,
            'device_token'  => $token,
            'device_type'   => $type,
            'app_version'   => $version,
            'app_name'      => $appName,
            'max_validity'  => $maxValidity,
            'added_date'    => date('Y-m-d H:i:s'),
            'added_time'    => date('H:i:s')
        ];

        return $userTokenModel->insert($data);
    }

    protected function photoUpload($fieldName)
    {
        $file = $this->request->getFile($fieldName);

        if (!$file || !$file->isValid()) {
            return false;
        }

        // Get MIME type
        $mimeType = $file->getClientMimeType();
        if ($mimeType === 'application/octet-stream') {
            $extension = $file->getExtension();
            $mimeType = $this->getMimeTypeFromExtension($extension);
        }

        // Validation: Must be an image and under 2MB
        if (strpos($mimeType, 'image/') !== 0 || $file->getSize() > 5 * 1024 * 1024) {
            return false;
        }

        // Move file
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads', $newName);

        return [
            'file_name' => $newName,
            'file_type' => $mimeType,
            'file_size' => $file->getSize()
        ];
    }


    private function getMimeTypeFromExtension($extension)
    {
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'jfif' => 'image/jpeg', // Assuming jfif is treated as jpeg
            'bmp' => 'image/bmp',
            'tiff' => 'image/tiff',
        ];

        return isset($mimeTypes[$extension]) ? $mimeTypes[$extension] : 'application/octet-stream';
    }

    public function toggle_mail()
    {
        $userModel = new UserModel();
        $authUserId = $this->userId;

        if (!$authUserId) {
            return apiResponse(401, 'errors.unauthorized', null, 200);
        }

        $user = $userModel->find($authUserId);

        if (!$user) {
            return apiResponse(404, 'errors.no_user_found', null, 200);
        }

        // ✅ Toggle (flip current value without needing request input)
        $newStatus = !$user['is_email_enabled'];
        $userModel->update($authUserId, ['is_email_enabled' => $newStatus]);

        return apiResponse(200, 'success.mail_status_updated', $newStatus, 200);
    }
}
