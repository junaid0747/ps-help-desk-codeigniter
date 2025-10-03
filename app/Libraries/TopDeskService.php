<?php

namespace App\Libraries;

use App\Models\TopdeskDownloadQueue;
use CodeIgniter\I18n\Time;
use Config\Services;
use GuzzleHttp\Psr7\Utils;


class TopDeskService
{
    protected $apiUrl;
    protected $psDownloadUrl;
    protected $username;
    protected $password;
    protected $client;
    protected $storageType;
    protected $azureAccount;
    protected $azureContainer;

    public function __construct()
    {
        $this->apiUrl = getenv('PS_API_URL');
        $this->psDownloadUrl = getenv('PS_DOWNLOAD_URL');
        $this->username = getenv('PS_API_USERNAME');
        $this->password = getenv('PS_API_PASSWORD');
        $this->client = Services::curlrequest();

        $this->storageType = env('STORAGE_TYPE'); // 'local' or 'azure'
        $this->azureAccount = env('AZURE_STORAGE_ACCOUNT_NAME');
        $this->azureContainer = env('AZURE_STORAGE_CONTAINER');
    }

    public function fetchIncidents(): array
    {
        try {
            $response = $this->client->get($this->apiUrl, [
                'auth' => [$this->username, $this->password],
                'headers' => ['Accept' => 'application/json'],
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', 'TopDesk API Fetch Error: ' . $e->getMessage());
            return [];
        }
    }

    public function fetchIncidentByNumber(string $incidentNumber): ?array
    {

        try {
            $url = $this->apiUrl . 'number/' . $incidentNumber;

            $response = $this->client->get($url, [
                'auth' => [$this->username, $this->password],
                'headers' => ['Accept' => 'application/json'],
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', "TopDesk API Incident Fetch Error for {$incidentNumber}: " . $e->getMessage());
            return null;
        }
    }

    public function createIncident(array $claimData): array
    {
        $payload = [
            'callerLookup' => [
                'id' => env('CALLER_LOOKUP_ID'),
            ],
            'status' => env('STATUS'),
            'briefDescription' => "{$claimData['subject']}",
            'request' => "{$claimData['request']}",
            'entryType' => ['id' => env('ENTRY_TYPE_ID')],
            'category' => ['id' => env('CATEGORY_ID')],
            'subcategory' => ['id' => env('SUBCATEGORY_ID')],
            'callType' => ['id' => env('CALL_TYPE_ID')], // ✅ Add this line for Incident Type*
            'operator' => ['id' => env('OPERATOR_ID')],
            'operatorGroup' => ['id' => env('OPERATOR_ID')],
            'impact' => ['id' => env('IMPACT_ID')],
            'urgency' => ['id' => env('URGENCY_ID')],
            'priority' => ['id' => env('PRIORITY_ID')],
            'duration' => ['id' => env('DURATION_ID')],
        ];

        try {
            $response = $this->client->post($this->apiUrl, [
                'auth' => [$this->username, $this->password],
                'headers' => ['Content-Type' => 'application/json'],
                'json' => $payload,
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', 'TopDesk API Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    public function updateIncidentStatus(string $incidentNumber, string $statusName = 'closed', string $actionText = 'Done with closed status.', bool $completed = true): array
    {
        $url = $this->apiUrl . 'number/' . $incidentNumber;


        $payload = [
            // 'action' => $actionText,
            'processingStatus' => [
                'name' => $statusName
            ],
            'completed' => $completed
        ];

        try {
            $response = $this->client->patch($url, [
                'auth' => [$this->username, $this->password],
                'headers' => ['Content-Type' => 'application/json;charset=utf-8'],
                'json' => $payload,
            ]);
            // return apiResponse(true, 'Success', $response, 200);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', 'TopDesk API Update Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    // fetch and send message
    /**
     * Update incident with just an action text
     */
    public function updateIncidentAction(string $incidentNumber, string $actionText): array
    {
        $url = $this->apiUrl . 'number/' . $incidentNumber;

        $payload = [
            'action' => $actionText,
        ];

        try {
            $response = $this->client->patch($url, [
                'auth' => [$this->username, $this->password],
                'headers' => ['Content-Type' => 'application/json;charset=utf-8'],
                'json' => $payload,
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', 'TopDesk API Update Action Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Fetch actions of a specific incident
     */
    public function fetchIncidentActions(string $incidentNumber): array
    {
        $url = $this->apiUrl . 'number/' . $incidentNumber . '/actions';

        try {
            $response = $this->client->get($url, [
                'auth' => [$this->username, $this->password],
                'headers' => ['Accept' => 'application/json'],
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', 'TopDesk API Fetch Incident Actions Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
    public function syncIncidentActionsWithClaimsChat(array $claim): array
    {
        $incidentNumber = $claim['incident_number'];
        $claimId = $claim['id'];

        if (!$incidentNumber || !$claimId) {
            return ['status' => false, 'message' => 'Invalid claim data'];
        }

        $claimChatModel = new \App\Models\ClaimsChatModel();
        $claimModel = new \App\Models\ClaimModel();
        $claimRecord = $claimModel->find($claimId);

        if (!$claimRecord) {
            return ['status' => false, 'message' => 'Claim not found'];
        }

        $incidentCreatorId = $claimRecord['incident_creator_id'];

        $lastChat = $claimChatModel
            ->where('claim_id', $claimId)
            ->orderBy('added_date', 'DESC')
            ->orderBy('added_time', 'DESC')
            ->first();

        $lastDateTime = $lastChat ? $lastChat['added_date'] . ' ' . $lastChat['added_time'] : null;

        $existingActionIds = $claimChatModel
            ->where('claim_id', $claimId)
            ->select('incident_last_action_id')
            ->findAll();

        $existingActionIds = array_column($existingActionIds, 'incident_last_action_id');

        $url = $this->apiUrl . 'number/' . $incidentNumber . '/actions';

        try {
            $response = $this->client->get($url, [
                'auth' => [$this->username, $this->password],
                'headers' => ['Accept' => 'application/json'],
            ]);

            $body = (string) $response->getBody();
            $actions = json_decode($body, true);

            // Confirm it's an array
            if (!is_array($actions)) {
                log_message('error', 'Invalid actions response: ' . $body);
                return ['status' => false, 'message' => 'Invalid JSON structure from TopDesk'];
            }

            // Keep only visible actions
            $actions = array_filter($actions, function ($action) {
                return isset($action['invisibleForCaller']) && $action['invisibleForCaller'] === false;
            });

            if (empty($actions) || !is_array($actions)) {
                return ['status' => false, 'message' => 'No actions found'];
            }

            // Get attachment list once
            $attachments = $this->getIncidentAttachments($incidentNumber);

            $newActions = [];
            $topdeskAttachments = [];

            foreach ($actions as $action) {
                $creationDate = $action['creationDate'] ?? null;
                $actionId = $action['id'] ?? null;
                $operatorId = $action['operator']['id'] ?? null;

                if (!$creationDate || !$actionId || in_array($actionId, $existingActionIds)) {
                    continue;
                }

                $actionDateTime = date('Y-m-d H:i:s', strtotime($creationDate));
                if ($lastDateTime && $actionDateTime <= $lastDateTime) {
                    continue;
                }

                $date = date('Y-m-d', strtotime($creationDate));
                $time = date('H:i:s', strtotime($creationDate));

                $memoText = $action['memoText'] ?? '';
                $plainText = $action['plainText'] ?? '';
                // $message = $this->sanitizeText($plainText ?: strip_tags($memoText));
                // preg_match('/([a-zA-Z0-9_\-]+\.(jpg|jpeg|png|pdf|docx|xls|xlsx))/i', $plainText, $matches);
                $decodedText = urldecode(html_entity_decode($plainText));
                preg_match('/([a-zA-Z0-9_\-() %]+?\.(jpg|jpeg|png|pdf|docx|xls|xlsx))/i', $decodedText, $matches);

                if (!empty($matches[1])) {
                    $filename = $matches[1];
                    $matchedAttachment = null;

                    // Plain PHP to find the matching attachment
                    foreach ($attachments as $attachment) {
                        if (isset($attachment['fileName']) && $attachment['fileName'] === $filename) {
                            $matchedAttachment = $attachment;
                            break;
                        }
                    }

                    if ($matchedAttachment && isset($matchedAttachment['downloadUrl'])) {
                        $fullUrl = rtrim($this->psDownloadUrl, '/') . $matchedAttachment['downloadUrl'];
                        $filename = basename($matchedAttachment['fileName']);
                        $downloadUrl = $fullUrl;

                        // Clean up placeholder marker in message (if exists)
                        // $pattern = "/\n※\n" . preg_quote($filename, '/') . "/";
                        $pattern = "/\s*※?\s*\n?" . preg_quote($filename, '/') . "/";
                        $plainText = preg_replace($pattern, '', $plainText);

                        // Optionally, mark that file will be downloaded later

                    }
                }
                // Build new action for DB
                $newActions[] = [
                    'claim_id' => $claimId,
                    'sender_id' => 1, // You can map $operatorId to internal user if needed
                    'admin_sent' => 1,
                    'message' => base64_encode($plainText),
                    'added_date' => $date,
                    'added_time' => $time,
                    'is_read' => 0,
                    'is_alerted' => 0,
                    'status' => 1,
                    'incident_last_action_id' => $actionId,
                    'filename' => $filename ?? null,
                    'download_url' => $downloadUrl ?? null,
                ];
            }

            if (empty($newActions)) {
                return ['status' => true, 'message' => 'No new actions to sync'];
            }

            usort(
                $newActions,
                fn($a, $b) =>
                strtotime($a['added_date'] . ' ' . $a['added_time']) <=> strtotime($b['added_date'] . ' ' . $b['added_time'])
            );

            $chatModel = new \App\Models\ClaimsChatModel();
            $queueModel = new \App\Models\TopdeskDownloadQueue();

            foreach ($newActions as $action) {
                $chatModel->insert($action);
                $actionId = $chatModel->getInsertID();

                if (!empty($action['filename']) && !empty($action['download_url'])) {
                    // $queueModel->insert([
                    //     'action_id' => $actionId,
                    //     'claim_id' => $claimId,
                    //     'filename' => $action['filename'],
                    //     'download_url' => $action['download_url'],
                    //     'status' => 'pending',
                    // ]);

                    if (!empty($action['filename']) && !empty($action['download_url'])) {

                        $this->downloadTopdeskAttachment($action['download_url'], $action['filename'], $claimId, $incidentNumber, $attachment, $actionId);
                    }
                }
            }

            if ($newActions) {
                // Mark claim as unread
               $updatedClaim = $claimModel->where('id', $claimId)
                ->where('unread', 0)
                ->set(['unread' => 1])
                ->update();
            }

            return [
                'status' => true,
                'message' => count($newActions) . ' new actions synced.',
                'action_synced_count' => count($newActions),
            ];
        } catch (\Exception $e) {
            log_message('error', 'TopDesk API Sync Incident Actions Error: ' . $e->getMessage());
            return ['status' => false, 'message' => 'Error syncing actions: ' . $e->getMessage()];
        }
    }

    public function syncIncidentAttchments(string $incidentNumber, int $claimId): array
    {
        $attachments = $this->getIncidentAttachments($incidentNumber);

        $queueModel = model(\App\Models\TopdeskDownloadQueue::class);
        $uploadedModel = model(\App\Models\TopdeskUploadedAttachment::class);
        $attachmentModel = model(\App\Models\ClaimAttachmentsModel::class);
        $claimModel = new \App\Models\ClaimModel();

        $newCount = 0;
        foreach ($attachments as $attachment) {
            if (!empty($attachment['invisibleForCaller'])) {
                continue;
            }

            $filename = $attachment['fileName'];
            $downloadUrl = rtrim($this->psDownloadUrl, '/') . $attachment['downloadUrl'];
            $createdAt = date('Y-m-d H:i:s', strtotime($attachment['entryDate']));

            $exists = $queueModel
                ->where('claim_id', $claimId)
                ->where('filename', $filename)
                ->where('download_url', $downloadUrl)
                ->first();

            if ($exists) {
                continue;
            }

            $uploadedFromApp = $uploadedModel
                ->where('incident_id', $incidentNumber)
                ->where('topdesk_attachment_id', $attachment['id'])
                ->first();

            if ($uploadedFromApp) {
                continue;
            }

            $alreadyStored = $attachmentModel
                ->where('topdesk_attachment_id', $attachment['id'])
                ->where('attach_src', 'topdesk/' . $filename)
                ->first();

            if ($alreadyStored) {
                continue;
            }

            try {
             
                 $chatModel = new \App\Models\ClaimsChatModel();

                $action = [
                    'claim_id' => $claimId,
                    'sender_id' => 1,
                    'admin_sent' => 1,
                    'message' => '',
                    'added_date' => date('Y-m-d'),
                    'added_time' => date('H:i:s'),
                    'is_read' => 0,
                    'is_alerted' => 0,
                    'status' => 1,
                    'incident_last_action_id' => null,
                    'filename' => $filename,
                    'download_url' => $downloadUrl,
                ];

                $chatModel->insert($action);
                $actionId = $chatModel->getInsertID();
                $this->downloadTopdeskAttachment($downloadUrl, $filename, $claimId, $incidentNumber, $attachment, $actionId, $attachment['id']);
                $newCount++;
            } catch (\Throwable $e) {
                log_message('error', 'Failed to download Topdesk attachment: ' . $e->getMessage());
            }
        }

        if (!empty($newCount) && $newCount > 0) {
            $updatedClaim = $claimModel->where('id', $claimId)
                ->where('unread', 0)
                ->set(['unread' => 1])
                ->update();
            
        }
        return [
            'status' => true,
            'attachment_synced_count' => $newCount,
            'total_attachments' => count($attachments),
        ];
    }



    protected function downloadAndStoreAttachment(string $downloadUrl, string $fileName, string $incidentNumber): ?string
    {
        $baseUrl = rtrim($this->psDownloadUrl, '/');
        $safeFileName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $fileName);

        // Format local path based on incident number (e.g., I-2505-039 -> I/2505/039)
        $incidentPath = str_replace('-', '/', $incidentNumber);
        $localPath = 'uploads/topdesk/incident/' . $incidentPath;
        $fullLocalPath = FCPATH . $localPath;

        if (!is_dir($fullLocalPath)) {
            if (!mkdir($fullLocalPath, 0755, true) && !is_dir($fullLocalPath)) {
                log_message('error', 'Failed to create directory: ' . $fullLocalPath);
                return null;
            }
        }

        $fullFilePath = $fullLocalPath . '/' . $safeFileName;

        try {
            $response = $this->client->get($baseUrl . $downloadUrl, [
                'auth' => [$this->username, $this->password],
                'headers' => ['Accept' => 'application/octet-stream'],
                'sink' => $fullFilePath,
            ]);

            // Optional: Check status code and file existence
            if ($response->getStatusCode() === 200 && file_exists($fullFilePath)) {
                return base_url($localPath . '/' . $safeFileName);
            } else {
                log_message('error', 'Download failed or file missing after download: ' . $fileName);
            }
        } catch (\Exception $e) {
            log_message('error', 'Failed to download attachment: ' . $e->getMessage());
        }

        return null;
    }


    protected function getIncidentAttachments(string $incidentNumber): array
    {
        $url = $this->apiUrl . 'number/' . $incidentNumber . '/attachments';
        $response = $this->client->get($url, [
            'auth' => [$this->username, $this->password],
            'headers' => ['Accept' => 'application/json'],
        ]);

        return json_decode($response->getBody(), true) ?: [];
    }

    private function sanitizeText(string $text): string
    {
        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');
        $text = preg_replace('/[\x00-\x1F\x80-\x9F]/u', '', $text);
        return $text;
    }


    // public function uploadAttachmentToIncident(string $incidentNumber, $file, string $description = 'attachments'): array
    // {
    //     $url = $this->apiUrl . 'number/' . $incidentNumber . '/attachments';
    //     $auth = base64_encode($this->username . ':' . $this->password);

    //     try {
    //         // Check if file is valid
    //         if ($file && $file->isValid()) {
    //             // Prepare the cURL request
    //             $curl = curl_init();
    //             $filePath = $file->getTempName(); // Temporary file path
    //             $fileName = $file->getName();      // Original file name

    //             $postData = [
    //                 'file' => new \CURLFile($filePath, $file->getMimeType(), $fileName),
    //                 // 'invisibleForCaller' => 'true',
    //                 'description' => $description,
    //             ];
    //             // return ['status' => 'error', 'message' => $postData];

    //             curl_setopt_array($curl, [
    //                 CURLOPT_URL => $url, // Dynamic URL with incident number
    //                 CURLOPT_RETURNTRANSFER => true,
    //                 CURLOPT_ENCODING => "",
    //                 CURLOPT_MAXREDIRS => 10,
    //                 CURLOPT_TIMEOUT => 30,
    //                 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //                 CURLOPT_CUSTOMREQUEST => "POST",
    //                 CURLOPT_POSTFIELDS => $postData,
    //                 CURLOPT_HTTPHEADER => [
    //                     "Authorization: Basic $auth"
    //                 ],
    //             ]);

    //             // Execute the request
    //             $response = curl_exec($curl);
    //             $err = curl_error($curl);
    //             $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    //             curl_close($curl);
    //             if ($err) {
    //                 return ['status' => 'error', 'message' => $err];
    //             } else {
    //                 return ['status' => 'success', 'response' => json_decode($response, true)];
    //             }
    //         } else {
    //             return ['status' => 'error', 'message' => 'Invalid file upload.'];
    //         }
    //     } catch (\Exception $e) {
    //         log_message('error', 'TopDesk API Upload Attachment Error: ' . $e->getMessage());
    //         return ['status' => 'error', 'message' => $e->getMessage()];
    //     }
    // }

public function uploadAttachmentToIncident(string $incidentNumber, $file, string $description = 'attachments'): array
{
    $url = $this->apiUrl . 'number/' . $incidentNumber . '/attachments';
    $auth = base64_encode($this->username . ':' . $this->password);

    try {
        if ($file && $file->isValid()) {
            $filePath = $file->getTempName();
            $fileName = $file->getClientName();   // original file name
            $extension = strtolower($file->getExtension());

            // ✅ Use fallback MIME type for better accuracy
            $mimeType = $file->getMimeType();
            if ($mimeType === 'application/octet-stream') {
                $mimeType = $this->getMimeTypeFromExtension($extension);
            }

            $postData = [
                'file'        => new \CURLFile($filePath, $mimeType, $fileName),
                'description' => $description,
            ];

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 60, // longer for big files
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postData,
                CURLOPT_HTTPHEADER => [
                    "Authorization: Basic $auth",
                    "Content-Type: multipart/form-data"
                ],
            ]);

            $response = curl_exec($curl);
            $err = curl_error($curl);
            $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if ($err) {
                return ['status' => 'error', 'message' => $err];
            }

            return [
                'status'     => $statusCode >= 200 && $statusCode < 300 ? 'success' : 'error',
                'response'   => json_decode($response, true),
                'http_code'  => $statusCode
            ];
        }

        return ['status' => 'error', 'message' => 'Invalid file upload.'];
    } catch (\Exception $e) {
        log_message('error', 'TopDesk API Upload Attachment Error: ' . $e->getMessage());
        return ['status' => 'error', 'message' => $e->getMessage()];
    }
}

  protected function getMimeTypeFromExtension($extension)
{
    $mimeTypes = [
        // Images
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'png'   => 'image/png',
        'gif'   => 'image/gif',
        'webp'  => 'image/webp',
        'jfif'  => 'image/jpeg',
        'bmp'   => 'image/bmp',
        'tiff'  => 'image/tiff',
        'heic'  => 'image/heic',
        'heif'  => 'image/heif',
        'dng'   => 'image/x-adobe-dng',

        // Documents
        'pdf'   => 'application/pdf',
        'doc'   => 'application/msword',
        'docx'  => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls'   => 'application/vnd.ms-excel',
        'xlsx'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'ppt'   => 'application/vnd.ms-powerpoint',
        'pptx'  => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'txt'   => 'text/plain',
        'csv'   => 'text/csv',
        'rtf'   => 'application/rtf',

        // Archives
        'zip'   => 'application/zip',
        'rar'   => 'application/vnd.rar',
        '7z'    => 'application/x-7z-compressed',
        'tar'   => 'application/x-tar',
        'gz'    => 'application/gzip',

        // Audio
        'mp3'   => 'audio/mpeg',
        'wav'   => 'audio/wav',
        'ogg'   => 'audio/ogg',
        'm4a'   => 'audio/mp4',

        // Video
        'mp4'   => 'video/mp4',
        'mov'   => 'video/quicktime',
        'avi'   => 'video/x-msvideo',
        'mkv'   => 'video/x-matroska',
        'wmv'   => 'video/x-ms-wmv',
        'flv'   => 'video/x-flv',
        'webm'  => 'video/webm',
    ];

    $extension = strtolower($extension);

    return $mimeTypes[$extension] ?? 'application/octet-stream';
}

    public function uploadImage($file)
    {

        try {
            $curl = curl_init();

            $postData = [
                'file' => new \CURLFile(
                    $file->getTempName(),
                    $file->getMimeType(),
                    $file->getName()
                ),
                'invisibleForCaller' => 'true',
                'description' => 'claim image',
            ];

            curl_setopt_array($curl, [
                CURLOPT_URL => "https://td-91237.dieseltechnic.com/tas/api/incidents/number/I-2504-108/attachments",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postData,
                CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
                CURLOPT_HTTPHEADER => [
                    "Authorization: Basic cHNIZWxwRGVza0FwcDpzZ3l5eC1jaGpqYS1sdTI2My14Z2ZlZy1ob3dwaA=="
                ],
            ]);

            $response = curl_exec($curl);
            $error = curl_error($curl);

            curl_close($curl);

            if ($error) {
                return [
                    'status' => 'error',
                    'message' => 'cURL Error: ' . $error
                ];
            }

            // Try to decode JSON response
            $decodedResponse = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                return [
                    'status' => 'success',
                    'data' => $decodedResponse
                ];
            } else {
                return [
                    'status' => 'success',
                    'data' => $response
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }


    // NEW FUNCTIONALITY

    private function downloadTopdeskAttachment(
        string $downloadUrl,
        string $filename,
        int $claimId,
        string $incidentId,
        array $attachment,
        $actionId,
        $topdeskaAttachmentId = null
    ): bool {

        $authHeader = 'Authorization: Basic ' . base64_encode($this->username . ':' . $this->password);

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "$authHeader\r\nAccept: application/json\r\n"
            ]
        ]);

        $fileContents = @file_get_contents($downloadUrl, false, $context);

        $relativePath = 'topdesk/' . $filename;

        if ($this->storageType === 'azure') {
            $connectionString = getenv('AZURE_STORAGE_CONNECTION_STRING');
            $containerName = getenv('AZURE_STORAGE_CONTAINER');

            try {
                $blobClient = \MicrosoftAzure\Storage\Blob\BlobRestProxy::createBlobService($connectionString);
                $blobClient->createBlockBlob($containerName, $relativePath, $fileContents);
            } catch (\Exception $e) {
                log_message('error', "Azure upload failed for: $filename - " . $e->getMessage());
                return false;
            }
        } else {
            $uploadDir = FCPATH . 'uploads/topdesk/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            file_put_contents($uploadDir . $filename, $fileContents, LOCK_EX);
        }


        // ✅ Insert into `claim_attachments`
        $attachmentModel = new \App\Models\CommonModel();

        $photoData = [
            'user_id' => 1, // Or use actual user if available
            'message_id' => $actionId ?? 0,
            'attach_src' => 'topdesk/' . $filename,
            'topdesk_attachment_id' => $topdeskaAttachmentId,
            'added' => date('Y-m-d H:i:s'),
        ];
        $photoId = $attachmentModel->addNew('claim_attachments', $photoData);

        if (!$photoId) {
            log_message('error', "Downloaded but failed to save claim attachment: $filename");
            return false;
        }

        // ✅ Update `claims.images`
        $claimsModel = new \App\Models\CommonModel();
        $claim = $claimsModel->getOne('claims', ['id' => $claimId]);

        if ($claim) {
            $existing = !empty($claim['images']) ? explode(',', $claim['images']) : [];
            $allPhotos = array_merge($existing, [$photoId]);
            $claimsModel->letUpdate('claims', ['images' => implode(',', $allPhotos)], $claimId);
        }

        return true;
    }
}
