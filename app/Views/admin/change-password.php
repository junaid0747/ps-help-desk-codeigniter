<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="Parts Specialists is at community service">
  <meta name="author" content="Parts Specialists">
  <meta name="keywords" content="Parts Specialists, community service, complaints">
  <title>Parts Specialists Dash | Admin Password Update</title>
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
                  <div class="mdc-layout-grid__cell--span-12" id="adminDetailForm">
                      <div class="mdc-card">
                          <h6 class="card-title">Update your login password</h6>
                          <input type="hidden" id="text-field-adminid-input" value="<?php echo $data['id'];?>">
                          <div class="mdc-layout-grid__inner">
                              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
                                  <div class="mdc-text-field mdc-text-field--outlined">
                                      <input class="mdc-text-field__input" type="password" id="text-field-old-input" value="">
                                      <div class="mdc-notched-outline mdc-notched-outline--upgraded">
                                          <div class="mdc-notched-outline__leading"></div>
                                          <div class="mdc-notched-outline__notch" style="">
                                          <label for="text-field-hero-input" class="mdc-floating-label" style="">Old Password</label>
                                          </div>
                                          <div class="mdc-notched-outline__trailing"></div>
                                      </div>
                                  </div>
                              </div>
                              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
                                  <div class="mdc-text-field mdc-text-field--outlined">
                                      <input class="mdc-text-field__input" type="password" id="text-field-new1-input" value="">
                                      <div class="mdc-notched-outline mdc-notched-outline--upgraded">
                                          <div class="mdc-notched-outline__leading"></div>
                                          <div class="mdc-notched-outline__notch" style="">
                                          <label for="text-field-hero-input" class="mdc-floating-label" style="">New Password</label>
                                          </div>
                                          <div class="mdc-notched-outline__trailing"></div>
                                      </div>
                                  </div>
                              </div>
                              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
                                  <div class="mdc-text-field mdc-text-field--outlined">
                                      <input class="mdc-text-field__input" type="password" id="text-field-new2-input" value="">
                                      <div class="mdc-notched-outline mdc-notched-outline--upgraded">
                                          <div class="mdc-notched-outline__leading"></div>
                                          <div class="mdc-notched-outline__notch" style="">
                                              <label for="text-field-hero-input" class="mdc-floating-label" style="">Retype Password</label>
                                          </div>
                                          <div class="mdc-notched-outline__trailing"></div>
                                      </div>
                                  </div>
                              </div>
                              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
                                  <a href="<?php echo base_url().'admin/home'?>" class="mdc-button mdc-button--raised filled-button--dark mdc-ripple-upgraded" style="--mdc-ripple-fg-size:56px; --mdc-ripple-fg-scale:1.96936; --mdc-ripple-fg-translate-start:34.8px, -6.79999px; --mdc-ripple-fg-translate-end:18.8px, -10px;">
                                      Cancel
                                  </a>
                                  <button class="mdc-button mdc-button--unelevated filled-button--success mdc-ripple-upgraded" style="--mdc-ripple-fg-size:56px; --mdc-ripple-fg-scale:1.96936; --mdc-ripple-fg-translate-start:34.8px, -6.79999px; --mdc-ripple-fg-translate-end:18.8px, -10px; margin-left: 20px" id="savePassword">
                                      Save
                                  </button>
                              </div>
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
  <script type="text/javascript">
    $(document).on('click', '#savePassword', function() {
        let oldPass     = $("#text-field-old-input").val();
        let newPass     = $("#text-field-new1-input").val();
        let newPass2    = $("#text-field-new2-input").val();
        let adminID     = $("#text-field-adminid-input").val();
        if(newPass != newPass2) {
            $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Retype password should match with new password.');
            setTimeout(function() {
                $('.alert.alert-warning').addClass('d-none');
            },4000);
            return false;
        }
        else if(oldPass == newPass) {
            $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Your new password should not match with old password.');
            setTimeout(function() {
                $('.alert.alert-warning').addClass('d-none');
            },4000);
            return false;
        }
        else {
            $(this).prop('disabled', true);
            let url = ROOT_URL+"admin/settings/update_admin_password/";
            $.ajax({
                url: url,
                type: 'POST',
                data: {'oldpass': oldPass, 'newpass': newPass2, 'id': adminID},
                beforeSend: function() {
                    $('#loader').removeClass('hidden')
                },
                success: function (res) {
                    console.log(res);
                    let result = res;
                    if(result.msg == 'success') {
                        $('#savePassword').removeAttr('disabled');
                        $('.alert.alert-success').removeClass('d-none').find('p.message').html('Password successfully updated.');
                        setTimeout(function() {
                            $('.alert.alert-success').addClass('d-none');
                        },2000);
                        return false;
                    }
                    else if(result.msg == 'oldwrong') {
                        $('#savePassword').removeAttr('disabled');
                        $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Your old password is incorrect.');
                        setTimeout(function() {
                            $('.alert.alert-warning').addClass('d-none');
                        },2000);
                        return false;
                    }
                    else if(result.msg == 'error') {
                        $('#savePassword').removeAttr('disabled');
                        $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Server not responding.');
                        setTimeout(function() {
                            $('.alert.alert-warning').addClass('d-none');
                        },2000);
                        return false;
                    }
                },
                error: function (error) {
                    $('#saveCustomer').removeAttr('disabled');
                    $('.alert.alert-warning').removeClass('d-none').find('p.message').html(error);
                    setTimeout(function() {
                        $('.alert.alert-warning').addClass('d-none');
                    },2000);
                    return false;
                },
                complete: function() {
                    $('#loader').addClass('hidden')
                },
            });
        }
    });
  </script>
</body>
</html>