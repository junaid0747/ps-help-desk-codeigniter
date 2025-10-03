<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Incident Status Update</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
    }

    .container {
      max-width: 480px;
      margin: 20px auto;
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .header {
      background:rgb(36, 37, 37);
      padding: 15px;
      text-align: center;
      color: #ffffff;
    }

    .header img {
      max-height: 60px;
      margin-bottom: 10px;
    }

    .content {
      padding: 25px;
      color: #333;
      line-height: 1.6;
    }

    .status-badge {
      display: inline-block;
      padding: 10px 20px;
      background: #004080;
      color: #ffffff;
      font-weight: bold;
      border-radius: 5px;
      margin: 10px 0;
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
       <img src="<?= esc($logo_url) ?>" alt="Parts Specialists Logo">
      <h1>Parts Specialists App</h1>
    </div>

    <div class="content">
      <p>Hello <?= esc($name) ?>,</p>
      <p>The status of your incident has been updated.</p>

      <p><strong>Incident Number:</strong> <?= esc($incident_number) ?></p>
      <p><strong>Subject:</strong> <?= esc($subject) ?></p>
      <p><strong>Updated Status:</strong> <?= esc($status) ?></p>
      

      <p>Please open the Parts Specialists app for more details. Thank you.</p>
      <p>Your Parts Specialists Team</p>

    </div>

    <div class="footer">
      &copy; <?= date('Y') ?> Parts Specialists. All rights reserved.
    </div>

  </div>
</body>

</html>
