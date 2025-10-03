<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="Parts Specialists is at community service">
  <meta name="author" content="Parts Specialists">
  <meta name="keywords" content="Parts Specialists, community service, complaints">

  <meta name="csrf-token" content="<?= csrf_hash() ?>">
  <title>Parts Specialists Dash | End-users Management</title>

  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/themify-icons.css'); ?>">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- SweetAlert2 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!--HEADER START-->
  <?php include_once('inc/styles.php') ?>
  <!--HEADER END-->

  <style type="text/css">
    a.disabled {
      cursor: not-allowed;
      /* Change cursor to show it's disabled */
      color: #aaa;
      /* Change color to show it's disabled */
    }
  </style>
</head>

<body>
  <!-- Pre Loader Script -->
  <script src="<?php echo base_url('assets/admin/js/preloader.js'); ?>"></script>
  <!-- Pre Loader Script -->
  <div class="body-wrapper">
    <!--SIDEBAR START-->
    <?php include_once('inc/menu.php') ?>
    <!--SIDEBAR END-->
    <!-- partial -->
    <div class="main-wrapper mdc-drawer-app-content">
      <!--TOP HEADER START-->
      <?php include_once('inc/header.php') ?>
      <!--TOP HEADER END-->
      <div class="page-wrapper mdc-toolbar-fixed-adjust">
        <main class="content-wrapper">
          <div class="mdc-layout-grid">
            <div class="mdc-layout-grid__inner">
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12-desktop text-right">
                <button class="mdc-button mdc-button--raised filled-button--success mdc-ripple-upgraded" style="--mdc-ripple-fg-size:56px; --mdc-ripple-fg-scale:1.96936; --mdc-ripple-fg-translate-start:-8.25px, -6px; --mdc-ripple-fg-translate-end:18.8px, -10px;" id="addCustomerBtn">
                  <i class="material-icons mdc-button__icon" style="margin-right: 5px">add</i> Add New End-user
                </button>

              </div>
              <!-- CUSTOMERS FORM START -->
              <?php include_once('customer-form.php') ?>
              <!-- CUSTOMERS FORM START -->
            </div>
          </div>
          <div class="mdc-layout-grid">
            <div class="mdc-layout-grid__inner">
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                <div class="mdc-card p-0">
                  <div class="table-responsive">
                    <!--CUSTOMERS DATATABLE START-->
                    <?php include_once('customers-table.php') ?>
                    <!--CUSTOMERS DATATABLE END-->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </main>
        <!--FOOTER START-->
        <?php include_once('inc/footer.php') ?>
        <!--FOOTER END-->
      </div>
    </div>
  </div>
  <!--FOOTER START-->
  <?php include_once('inc/scripts.php') ?>
  <!--FOOTER END-->
  <div id="loader" class="lds-dual-ring hidden overlay"></div>
</body>


</html>