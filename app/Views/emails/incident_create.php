<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OTP Verification</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: rgb(54, 53, 53);
    }

    .container {
      max-width: 480px;
      margin: 20px auto;
      background: white;
      border-radius: 8px;
      overflow: hidden;
    }

    .header {
      background: rgb(36, 37, 37);
      padding: 10px;
      text-align: center;
      color: #f0f0f0;
    }

    .header img {
      max-height: 60px;
      margin-bottom: 10px;
    }

    .content {
      padding: 25px;
      line-height: 1.5;
    }

    .otp-code {
      display: inline-block;
      padding: 15px 25px;
      background: #004080;
      color: white;
      font-size: 24px;
      font-weight: bold;
      margin: 15px 0;
      border-radius: 4px;
    }

    .footer {
      background: #f0f0f0;
      padding: 15px;
      text-align: center;
      font-size: 12px;
      color: #777;
    }
  </style>
</head>

<body>
  <div class="container">

    <div class="header">
      <!-- REPLACE WITH YOUR ACTUAL LOGO URL -->
      <img src="<?= esc($logo_url) ?>" alt="Parts Specialists Logo">
      <h1>Parts Specialists App</h1>
    </div>
    <div class="content">
      <p>Hello <?= esc($name) ?>,</p>
      <p>Thank you for creating an incident with us.</p>
      <p><strong>Incident Number:</strong> <?= esc($incident_number) ?></p>
      <p><strong>Subject:</strong> <?= esc($subject) ?></p>
      <p>Our support team has received your request and will follow up shortly.</p>
      <p>For any updates or to view the incident, please log in to your account.</p>
    </div>
    <div class="footer">
      &copy; <?= date('Y') ?> Parts Specialists. All rights reserved.
    </div>


  </div>
</body>

</html>