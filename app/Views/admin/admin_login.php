<!DOCTYPE html>
<html>

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url('assets/images/favicon.png'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Parts Specialists is at community service">
    <meta name="author" content="Parts Specialists">
    <meta name="keywords" content="Parts Specialists, community service, complaints">
    <!-- Title Page-->
    <title>Login at Parts Specialists | Parts Specialists</title>
    <!-- Include Styles-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/themify-icons.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/styles.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/responsive.css'); ?>">

    <style>
        .form-gp {
            position: relative;
        }

        .form-gp input {
            padding-right: 40px;
            /* Prevent overlap with the icon */
        }
    </style>
</head>

<body>
    <!-- preloader area start -->
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <!-- preloader area end -->
    <!-- login area start -->
    <div class="login-area login-bg">
        <div class="container">
            <div class="login-box ptb--100">
                <form action="javascript:void(0)" method="post" id="user_login">
                    <div class="login-form-head">
                        <h4>Parts Specialists</h4>
                        <p>Sign in and start managing your panel.</p>
                    </div>
                    <div class="login-form-body">
                        <div class="form-gp focused">
                            <label for="inputEmail">Email</label>
                            <input type="email" id="inputEmail" class="validate overflow-hidden" name="email" maxlength="50" required>
                            <i class="ti-email"></i>
                            <div class="text-danger"></div>
                        </div>

                        <div class="form-gp focused">
                            <label for="inputPassword">Password</label>
                            <input type="password" id="inputPassword" class="validate" name="password" maxlength="50" required>
                            <i class="ti-eye toggle-password"></i>
                            <div class="text-danger"></div>
                        </div>
                        <div class="form-footer text-center mt-5"></div>
                        <div class="submit-btn-area">
                            <button id="form_submit" class="user_login" type="submit">Login <i class="ti-arrow-right"></i></button>
                        </div>
                        <div class="form-footer text-center mt-5"></div>
                    </div>
                </form>
            </div>
        </div>
         <div style="position:absolute; bottom:10px; left:15px; font-size:11px; color:#888;">
            Build ID: <?= getenv('GIT_COMMIT') ?: '-' ?>
        </div>
    </div>
    <!-- login area end -->

    <!-- Page script -->
    <!-- jquery latest version -->
    <script src="<?php echo base_url('assets/js/vendor/jquery-2.2.4.min.js'); ?>"></script>
    <!-- bootstrap 4 js -->
    <script src="<?php echo base_url('assets/js/popper.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/bootstrap.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/scripts.js'); ?>"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            // Appending Notify
            $('body').prepend('<div class="loading">Loading&#8230;</div><div class="notify"></div>');

            // Logout script
            $('.admin-logout').on('click', function() {
                window.location.href = '<?php echo base_url('admin/logout'); ?>';
            });

            // Form input change borders on changing value
            // $('form input').on('input', function(){
            //     $(this).css('border-color', '#ced4da');
            // });
            // $('form select').on('change', function(){
            //     $(this).css('border-color', '#ced4da');
            //     $('.select2-selection.select2-selection--single').css('border-color', '#ced4da');
            // });
        });
        /**
         * Notification alert box
         * type = success / primary / secondary / info / error / dark / warning
         * msg = any message want to display
         */
        function notify_me(type, msg) {
            var $this = $(this);
            var value = $this.data('btn');
            $this.addClass('active ' + type);
            $('.notify').addClass('active ' + type).text(msg);
            //Setting time to hide
            setTimeout(function() {
                $this.removeClass('active');
                $('.notify').removeClass('active ' + type).text('');
            }, 5000);
        }
    </script>
    <script type="text/javascript">
        $('#password, #email').bind('keypress', function(e) {
            if (e.keyCode == 13) {
                $('.user_login').trigger('click');
            }
        });

        //Login Script
        $(document).on('click', '.user_login', function() {
            var flag = '0';
            $('#user_login *').filter(':input').each(function() {
                if ($(this).hasClass('validate')) {
                    if ($(this).val() == '' && $(this).val() == 0) {
                        $(this).css('border, 1px solid #da8885');
                        flag = '1';
                    } else {
                        // $(this).css('border, 1px solid #f7f7f7');
                    }
                }
            });
            if (flag == '1') {
                notify_me('error', 'Please enter valid email and password!');
                return false;
            } else {
                var formData = new FormData(document.getElementById("user_login"));
                var url = '<?php echo base_url("admin/login"); ?>';

                $('.loading').show();
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        $('.loading').fadeOut(200);
                        var result = res;
                        if (result.response == 'success') {
                            window.location.href = '<?php echo base_url("admin/home"); ?>';
                        } else if (result.response == 'wrong password') {
                            notify_me('error', 'Your password is Wrong!');
                            return false;
                        } else if (result.response == 'no record') {
                            notify_me('warning', 'No record found check your email address');
                            return false;
                        } else {
                            notify_me('error', 'Something went wrong contact admin.');
                            return false;
                        }
                    },
                    error: function(error) {
                        $('.loading').fadeOut(200);
                        notify_me('error', error);
                        return false;
                    }
                });
            }
        });

        $(document).on('click', '.toggle-password', function() {
            const input = $('#inputPassword');
            const type = input.attr('type') === 'password' ? 'text' : 'password';
            input.attr('type', type);

            // Optionally toggle icon class
            // $(this).toggleClass('ti-eye ti-eye-off');
        });
    </script>
    <script>
        $('#inputEmail').on('input', function() {
            const maxLength = 50;
            if ($(this).val().length > maxLength) {
                notify_me('warning', 'Email must be less than 100 characters!');
                $(this).val($(this).val().substring(0, maxLength)); // Trim input
            }
        });
        $('#inputPassword').on('input', function() {
            const maxLength = 50;
            if ($(this).val().length > maxLength) {
                notify_me('warning', 'Email must be less than 100 characters!');
                $(this).val($(this).val().substring(0, maxLength)); // Trim input
            }
        });
    </script>
</body>

</html>