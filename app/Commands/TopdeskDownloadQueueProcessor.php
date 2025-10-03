<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TopdeskDownloadQueueProcessor extends BaseCommand
{
    protected $group       = 'Topdesk';
    protected $name        = 'topdesk:download-queue';
    protected $description = 'Downloads pending files from Topdesk queue';

    public function run(array $params)
    {
        $queueModel = new \App\Models\TopdeskDownloadQueue();

        $pendingItems = $queueModel->where('status', 'pending')->findAll();

        if (empty($pendingItems)) {
            CLI::write('No pending downloads found.', 'yellow');
            return;
        }

        foreach ($pendingItems as $item) {
            $filename = $item['filename'];
            $downloadUrl = $item['download_url'];
            $claimId = $item['claim_id'];
            $action_id = $item['action_id'];
        
            $uploadDir = FCPATH . 'uploads/topdesk/';
            $savePath = $uploadDir . $filename;
        
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
        
            $authHeader = 'Authorization: Basic ' . base64_encode(env('PS_API_USERNAME') . ':' . env('PS_API_PASSWORD'));
        
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => "$authHeader\r\nAccept: application/json\r\n"
                ]
            ]);
        
            try {
                $fileContents = file_get_contents($downloadUrl, false, $context);
        
                if ($fileContents === false) {
                    CLI::error("Failed to download: $filename");
                    $queueModel->update($item['id'], ['status' => 'failed']);
                    continue;
                }
        
                file_put_contents($savePath, $fileContents, LOCK_EX);
        
                // Insert into claim_attachments table
                $attachmentModel = new \App\Models\CommonModel();
              
                $photoData = [
                    'user_id' => 1, // or get the actual uploader if available
                    'message_id' => $action_id,
                    'attach_src' => 'topdesk/' . $filename,
                    'added' => date('Y-m-d H:i:s'),
                ];
                $photoId = $attachmentModel->addNew('claim_attachments', $photoData);
        
                if ($photoId) {
                    // Update claim images list
                    $claimsModel = new \App\Models\CommonModel(); // or ClaimsModel
                    $claim = $claimsModel->getOne('claims', ['id' => $claimId]);
        
                    if ($claim) {
                        $existing = !empty($claim['images']) ? explode(',', $claim['images']) : [];
                        $allPhotos = array_merge($existing, [$photoId]);
                        $claimsModel->letUpdate('claims', ['images' => implode(',', $allPhotos)], $claimId);
                    }
        
                    // Mark as done
                    $queueModel->update($item['id'], ['status' => 'done']);
                    CLI::write("Downloaded and attached: $filename", 'green');
                } else {
                    CLI::error("Downloaded but failed to save attachment record: $filename");
                    $queueModel->update($item['id'], ['status' => 'error_db']);
                }
        
            } catch (\Throwable $e) {
                CLI::error("Error downloading $filename: " . $e->getMessage());
                $queueModel->update($item['id'], ['status' => 'failed']);
            }
        }
        
    }
}
