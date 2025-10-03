<?php

namespace App\Filters;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Config\Services;

class JwtMiddleware implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $key = getenv('JWT_SECRET');
        $authHeader = $request->getHeaderLine('Authorization');

        // Check if the Authorization header is missing
        if (!$authHeader) {
            return Services::response()->setJSON([
                'status' => 401,
                'message' => service('languageService')->translate('errors.authorization_missing')
            ])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
        }

        // Extract the token from the Authorization header
        $token = str_replace('Bearer ', '', $authHeader);

        try {
            // Decode the JWT token
           $decoded = JWT::decode($token, new Key($key, 'HS256'));
            $now = time();

            // Critical Security Check: Verify this is an ACCESS token
            if (!isset($decoded->type) || $decoded->type !== 'access') {
                return $this->unauthorizedResponse(service('languageService')->translate('errors.access_token_required'));
            }

            // Extract expiry times and user ID from the decoded token
            $expiresAt = $decoded->exp ?? 0;
            $userId = $decoded->uid ?? null;

            // Check if the user ID is missing
            if (!$userId) {
                return Services::response()->setJSON([
                    'status' => 401,
                    'message' => service('languageService')->translate('errors.user_id_not_found')
                ])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
            }

            // Check if the access token is expired
            if ($expiresAt <= $now) {
                return Services::response()->setJSON([
                    'status' => 401,
                    'message' => service('languageService')->translate('errors.access_token_expired')
                ])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
            }

            // Load user from the database
            $userModel = new \App\Models\CommonModel();
            $user = $userModel->getOne('users', ['id' => $userId]);

            // If the user is not found, return an error
            if (!$user) {
                return Services::response()->setJSON([
                    'status' => 404,
                    'message' => service('languageService')->translate('errors.user_not_found_token')
                ])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
            }

            // Set the user in the JWT service
            $jwtUser = service('jwtUser');
            $jwtUser->setUser((object) $user);

        } catch (\Exception $e) {
            // Handle any errors in decoding or invalid token
            return Services::response()->setJSON([
                'status' => 401,
                'message' => service('languageService')->translate('errors.invalid_expired_token'),
                'error'   => $e->getMessage()
            ])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // This method can be used if needed for post-processing
    }

     protected function unauthorizedResponse(string $message, array $additionalData = [])
    {
        $response = [
            'status' => 401,
            'message' => $message
        ];
        
        if (!empty($additionalData)) {
            $response = array_merge($response, $additionalData);
        }
        
        return Services::response()
            ->setJSON($response)
            ->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
    }
}
