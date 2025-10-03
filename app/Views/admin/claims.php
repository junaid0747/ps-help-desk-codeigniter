<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="Parts Specialists is at community service">
  <meta name="author" content="Parts Specialists">
  <meta name="keywords" content="Parts Specialists, community service, complaints">
  <title>Parts Specialists Dash | Incidents Management</title>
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
    <!-- partial -->
    <div class="main-wrapper mdc-drawer-app-content">
      <!--TOP HEADER START-->
      <?php include_once('inc/header.php')?>
      <!--TOP HEADER END-->
      <div class="page-wrapper mdc-toolbar-fixed-adjust">
        <main class="content-wrapper">
            <div class="mdc-layout-grid">
                <div class="mdc-layout-grid__inner">
                  <div class="mdc-layout-grid__cell--span-12">
                    <div class="mdc-card">
                        <h6 class="card-title" style="margin-bottom:0;">End-users Incidents Submission History</h6>
                    </div>
                  </div>  
                </div>
            </div>
            <div class="mdc-layout-grid">
                <div class="mdc-layout-grid__inner">
                    <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                        <div class="mdc-card p-0">
                            <div class="table-responsive">
                                <!--CLAIMS DATATABLE START-->
                                <?php include_once('claims-table.php')?>
                                <!--CLAIMS DATATABLE END-->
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
  <div class="alert alert-warning d-none" role="alert">
    <button type="button" class="close-alert">×</button>
    <p class='message'></p>
  </div>
  <div class="alert alert-success d-none" role="alert">
    <button type="button" class="close-alert">×</button>
    <p class='message'></p>
  </div>
  <div id="loader" class="lds-dual-ring hidden overlay"></div>
</body>
</html>