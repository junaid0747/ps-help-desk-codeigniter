<?php

namespace App\Libraries;

use Illuminate\Support\Facades\View;
use \Mailjet\Resources;

class MailjetService
{
    protected $mj;
    protected $senderEmail;
    protected $senderName;
    protected $baseUrl;


    public function __construct()
    {
        $apiKey = getenv('mailjet.api_key');
        $secretKey = getenv('mailjet.secret_key');
        $this->senderEmail = getenv('mailjet.sender_email');
        $this->senderName = getenv('mailjet.sender_name');
        $this->baseUrl = getenv('app.baseURL');

        $this->mj = new \Mailjet\Client($apiKey, $secretKey, true, ['version' => 'v3.1']);
    }


    public function sendEmail($adminData, $claimData, $subject = '', $textContent = '')
    {
        $logoUrl = rtrim($this->baseUrl, '/') . '/assets/images/logo.png';
        $htmlTemplate = view('emails/incident_create', [
            'name' => $adminData['first_name'],
            'incident_number'  => $claimData['incident_number'],
            'subject'  => $claimData['subject'],
            'logo_url' => $logoUrl,

        ]);
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => $this->senderEmail,
                        'Name' => $this->senderName,
                    ],
                    'To' => [
                        [
                            'Email' => $adminData['email'],
                            'Name' => $adminData['first_name'] . $adminData['name'],
                        ],
                    ],
                    'Subject' => $subject,
                    'TextPart' => $textContent,
                    'HTMLPart' => $htmlTemplate,
                ],
            ],
        ];

        $response = $this->mj->post(Resources::$Email, ['body' => $body]);

        return $response->success() ? true : $response->getData();
    }

    public function sendOtpEmail($toEmail, $toName, $subject, $otp)
    {
         $logoUrl = rtrim($this->baseUrl, '/') . '/assets/images/logo.png';
        $htmlTemplate = view('emails/otp_template', [
            'name' => $toName,
            'otp'  => $otp,
            'logo_url' => $logoUrl,
        ]);

        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => $this->senderEmail,
                        'Name' => $this->senderName,
                    ],
                    'To' => [
                        [
                            'Email' => $toEmail,
                            'Name' => $toName,
                        ],
                    ],
                    'Subject' => $subject,
                    'HTMLPart' => $htmlTemplate, // Use HTML part instead of TextPart
                ],
            ],
        ];

        $response = $this->mj->post(Resources::$Email, ['body' => $body]);

        log_message('info', 'Mailjet Response: ' . print_r([
            'success' => $response->success(),
            'status' => $response->getStatus(),
            'data'    => $response->getData(),
        ], true));

        return $response->getData();
    }

    public function sendStatusUpdateEmail($userData, $claimData, $statusName, $subject = '', $textContent = '')
    {
        $logoUrl = rtrim($this->baseUrl, '/') . '/assets/images/logo.png';
        $htmlTemplate = view('emails/update_incident_status', [
            'name' => $userData['first_name'],
            'incident_number'  => $claimData['incident_number'],
            'status'  => $statusName,
            'subject'  => $claimData['subject'],
            'logo_url' => $logoUrl,

        ]);
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => $this->senderEmail,
                        'Name' => $this->senderName,
                    ],
                    'To' => [
                        [
                            'Email' => $userData['email'],
                            'Name' => $userData['first_name'] . $userData['name'],
                        ],
                    ],
                    'Subject' => $subject,
                    'TextPart' => $textContent,
                    'HTMLPart' => $htmlTemplate,
                ],
            ],
        ];

        $response = $this->mj->post(Resources::$Email, ['body' => $body]);

        return $response->success() ? true : $response->getData();
    }


    public function emailMessage($name, $data, $cusNum = false, $added = '')
    {

        // $cusNum = ($cusNum === false) ? $data['company_name'] : $cusNum['customer_no'];
        $cusNum = ($cusNum === false) ? $data['company_name'] : $cusNum['customer_no'];

        return '<html>
                <body>
                    <h5>Hi ' . $name . ',</h5>
                    <p>You have Created Claim Request, below are the details:</p>
                    
                    <table border="1" style="border-collapse:collapse;">
                        <tbody>
                        <tr>
                            <td width="100" style="border: 1px solid #dddddd;padding: 5px 10px;">
                                Reference Number
                            </td>
                            <td style="border: 1px solid #dddddd;padding: 5px 10px;">
                                ' . $added . '
                            </td>
                        </tr>
                        <tr>
                            <td width="100" style="border: 1px solid #dddddd;padding: 5px 10px;">
                                Company
                            </td>
                            <td style="border: 1px solid #dddddd;padding: 5px 10px;">
                                ' . $cusNum . '
                            </td>
                        </tr>
                      
                        <tr>
                            <td style="border: 1px solid #dddddd;padding: 5px 8px;">
                                Details
                            </td>
                            <td style="border: 1px solid #dddddd;padding: 5px 10px;">
                                ' . $data['subject'] . '
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </body>
            </html>';
    }

    public function emailStatusMessage($user, $claimId, $status, $added = '')
    {


        return '<html>
                <body>
                    <h5>Hi ' . $user['first_name'] . ',</h5>
                    <p>Your Claim Request Status Have Updated, below are the details:</p>
                    
                    <table border="1" style="border-collapse:collapse;">
                        <tbody>
                        <tr>
                            <td width="100" style="border: 1px solid #dddddd;padding: 5px 10px;">
                                Reference By
                            </td>
                            <td style="border: 1px solid #dddddd;padding: 5px 10px;">
                                ' . $added . '
                            </td>
                        </tr>
                        <tr>
                            <td width="100" style="border: 1px solid #dddddd;padding: 5px 10px;">
                                Status
                            </td>
                            <td style="border: 1px solid #dddddd;padding: 5px 10px;">
                                ' . $status . '
                            </td>
                        </tr>
                      
                        <tr>
                            <td style="border: 1px solid #dddddd;padding: 5px 8px;">
                                Claim ID
                            </td>
                            <td style="border: 1px solid #dddddd;padding: 5px 10px;">
                                ' . $claimId . '
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </body>
            </html>';
    }
}
