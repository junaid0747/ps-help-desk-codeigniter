<?php defined('APPPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Parts Specialists is at community service">
    <meta name="author" content="Parts Specialists">
    <meta name="keywords" content="Parts Specialists, community service, complaints">
    <!-- Title Page-->
    <title>Parts Specialists Dashboard | Parts Specialists</title>
    <!--HEADER START-->
    <?php include_once('inc/styles.php')?>
    <!--HEADER END-->
</head>
  <body>
    <!-- Pre Loader Script -->
    <script src="<?php echo base_url('assets/admin/js/preloader.js'); ?>"></script>
    <!-- Pre Loader Script -->
    <div class="body-wrapper">
      <!--SIDEBAR START-->
        <?php include_once('inc/menu.php')?>
      <!--SIDEBAR END-->
      <div class="main-wrapper mdc-drawer-app-content">
        <!--TOP HEADER START-->
        <?php include_once('inc/header.php')?>
        <!--TOP HEADER END-->
        <div class="page-wrapper mdc-toolbar-fixed-adjust">
          <main class="content-wrapper">
            <div class="mdc-layout-grid">
              <div class="mdc-layout-grid__inner">
                <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-12-tablet">
                  <div class="mdc-card info-card info-card--success">
                    <div class="card-inner">
                      <h5 class="card-title">Total End-users</h5>
                      <h5 class="font-weight-light pb-2 mb-1"><?php echo $customer_count;?></h5>
                      <a href="<?php echo  base_url('admin/customers');?>">
                        <div class="card-icon-wrapper">
                          <i class="mdi mdi-account-multiple"></i>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
                <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-12-tablet">
                  <div class="mdc-card info-card info-card--success">
                    <div class="card-inner">
                      <h5 class="card-title">Total Incidents Received</h5>
                      <h5 class="font-weight-light pb-2 mb-1"><?php echo $claims_count;?></h5>
                      <a href="<?php echo  base_url('admin/claims');?>">
                        <div class="card-icon-wrapper">
                        
                          <i class="mdi mdi-clipboard-text"></i>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </main>
          <!--FOOTER START-->
          <?php include_once('inc/footer.php')?>
          <!--FOOTER END-->
        </div>
      </div>
    </div>
    <!--FOOTER START-->
    <?php include_once('inc/scripts.php')?>
    <!--FOOTER END-->
  </body>
</html> 