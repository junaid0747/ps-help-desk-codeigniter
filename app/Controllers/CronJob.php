<?php

namespace App\Controllers;

use App\Libraries\TopDeskService;
use App\Models\CommonModel;


class CronJob extends BaseController
{
    protected $commonModel;
    protected $topDesk;

    public function __construct()
    {
        $this->commonModel = new CommonModel();
        $this->topDesk = new TopDeskService();
    }

    public function syncIncidentsWithClaims()
    {
        $topDeskIncidents = $this->topDesk->fetchIncidents();

        if (!empty($topDeskIncidents)) {
            foreach ($topDeskIncidents as $incident) {
                $brief = $incident['briefDescription'] ?? '';
                preg_match('/Claim\s+#(\d+)/', $brief, $matches);

                if (isset($matches[1])) {
                    $claimId = $matches[1];
                    $status = $incident['status'] ?? '';

                    $this->commonModel->letUpdate('claims', ['status' => $status], $claimId);
                }
            }
        }

        echo "Sync complete: " . count($topDeskIncidents) . " incidents checked.\n";
    }
}
