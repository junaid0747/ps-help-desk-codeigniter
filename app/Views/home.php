<?php defined('APPPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Parts Specialists is at community service">
    <meta name="author" content="Parts Specialists">
    <meta name="keywords" content="Parts Specialists, community service, complaints">
    <!-- Title Page-->
    <title>Parts Specialists | Parts Specialists Project of DIESEL TECHNIC</title>
    <?php include_once('styles.php');?>
</head>

<body>

  <!-- Page-wrapper-Start -->
  <div class="page_wrapper">

    <!-- Preloader -->
    <div id="preloader">
      <div id="loader"></div>
    </div>

    <!-- Header Start -->
    <?php include_once('header.php'); ?>

    <!-- Banner-Section-Start -->
    <section class="banner_section">
      <!-- container start -->
      <div class="container">
      	<!-- vertical animation line -->
        <div class="anim_line">
            <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
            <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
            <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
            <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
            <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
            <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
            <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
            <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
            <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
        </div>
        <!-- row start -->
        <div class="row">
          <div class="col-lg-6 col-md-12"  data-aos="fade-right" data-aos-duration="1500">
          	<!-- banner text -->
            <div class="banner_text">
              <!-- h1 -->
              <h1>Your trusted <span>Middle East and Africa.</span> partner.</h1>
              <!-- p -->
              <p>Simply download the Parts Specialists App and install it on Your Device.
              </p>
            </div>
            <!-- app buttons -->
            <ul class="app_btn">
              <li>
                <a href="<?= getenv('APPLE_APP_DOWNLOAD_URL') ?>" target="_blank">
                  <img class="blue_img" src="<?= base_url('front_assets/images/appstore_blue.png');?>" alt="image" >
                  <img class="white_img" src="<?= base_url('front_assets/images/appstore_white.png');?>" alt="image" >
                </a>
              </li>
              <li>
                <a href="<?= getenv('GOOGLE_APP_DOWNLOAD_URL') ?>" target="_blank">
                  <img class="blue_img" src="<?= base_url('front_assets/images/googleplay_blue.png');?>" alt="image" >
                  <img class="white_img" src="<?= base_url('front_assets/images/googleplay_white.png');?>" alt="image" >
                </a>
              </li>
            </ul>
          </div>

          <!-- banner slides start -->
          <div class="col-lg-6 col-md-12"  data-aos="fade-in" data-aos-duration="1500">
            <div class="banner_slider">
              <div class="left_icon">
                <img src="<?= base_url('front_assets/images/message_icon.png');?>" alt="image" >
              </div>
              <div class="right_icon">
                <img src="<?= base_url('front_assets/images/shield_icon.png');?>" alt="image" >
              </div>
              <div id="frame_slider" class="owl-carousel owl-theme">
                <div class="item">
                  <div class="slider_img">
                    <img src="<?= base_url('front_assets/images/screen-01.png');?>" alt="Parts Specialists Banner image" >
                  </div>
                </div>
                <div class="item">
                  <div class="slider_img">
                    <img src="<?= base_url('front_assets/images/screen-02.png');?>" alt="Parts Specialists Banner image" >
                  </div>
                </div>
                <div class="item">
                  <div class="slider_img">
                    <img src="<?= base_url('front_assets/images/screen-03.png');?>" alt="Parts Specialists Banner image" >
                  </div>
                </div>
              </div>
              <div class="slider_frame">
                <img src="<?= base_url('front_assets/images/mobile_frame_svg.svg');?>" alt="Parts Specialists Banner Frame" >
              </div>
            </div>
          </div>
          <!-- banner slides end -->

        </div>
        <!-- row end -->
      </div>
      <!-- container end -->
    </section>
    <!-- Banner-Section-end -->

    <!-- Features-Section-Start -->
    <section class="row_am features_section" id="features">
      <!-- container start -->
      <div class="container">
        <div class="section_title" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100">
          <!-- h2 -->
          <h2><span>Features</span> that makes app different!</h2>
          <!-- p -->
          <p>Exceptional Customer Support and User Community Engagement, <br> Enhanced Security and Privacy Measures.
          </p>
        </div>
        <div class="feature_detail">
          <!-- feature box left -->
          <div class="left_data feature_box">

          	<!-- feature box -->
            <div class="data_block" data-aos="fade-right" data-aos-duration="1500">
              <div class="icon">
                <img src="<?= base_url('front_assets/images/secure_data.png');?>" alt="image" >
              </div>
              <div class="text">
                <h4>Secure data</h4>
                <p>User data is stored in highly secure and protected environments, such as secure cloud storage.
                </p>
              </div>
            </div>

            <!-- feature box -->
            <div class="data_block" data-aos="fade-right" data-aos-duration="1500">
              <div class="icon">
                <img src="<?= base_url('front_assets/images/functional.png');?>" alt="image" >
              </div>
              <div class="text">
                <h4>Fully functional</h4>
                <p>Enables users to efficiently handle their complaints by facilitating direct communication with us.
                </p>
              </div>
            </div>
          </div>

          <!-- feature box right -->
          <div class="right_data feature_box">

          	<!-- feature box -->
            <div class="data_block" data-aos="fade-left" data-aos-duration="1500">
              <div class="icon">
                <img src="<?= base_url('front_assets/images/live-chat.png');?>" alt="image" >
              </div>
              <div class="text">
                <h4>Live chat</h4>
                <p>Users can initiate instant conversations with support agents within the app.
                </p>
              </div>
            </div>

            <!-- feature box -->
            <div class="data_block" data-aos="fade-left" data-aos-duration="1500">
              <div class="icon">
                <img src="<?= base_url('front_assets/images/support.png');?>" alt="image" >
              </div>
              <div class="text">
                <h4>24-7 Support</h4>
                <p>24/7 support is available to assist users at any time of the day or night.</p>
              </div>
            </div>

          </div>
          <!-- feature image -->
          <div class="feature_img" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100">
            <img src="<?= base_url('front_assets/images/features_frame.png');?>" alt="image" >
          </div>
        </div>
      </div>
      <!-- container end -->
    </section>
    <!-- Features-Section-end -->

    <!-- How-It-Workes-Section-Start -->
    <section class="row_am how_it_works" id="how_it_work">
      <!-- container start -->
      <div class="container">
        <div class="how_it_inner">
          <div class="section_title" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="300">
          	<!-- h2 -->
            <h2><span>How it works</span> - 3 easy steps</h2>
            <!-- p -->
            <p>Take control by downloading Parts Specialists. With a simple login, you gain the power to raise any complaints effortlessly.</p>
          </div>
          <div class="step_block">
          	<!-- UL -->
            <ul>
              <!-- step -->
              <li>
                <div class="step_text" data-aos="fade-right" data-aos-duration="1500">
                  <h4>Download app</h4>
                  <div class="app_icon">
                    <a href="<?= getenv('GOOGLE_APP_DOWNLOAD_URL') ?>" target="_blank"><i class="icofont-brand-android-robot"></i></a>
                    <a href="<?= getenv('APPLE_APP_DOWNLOAD_URL') ?>" target="_blank"><i class="icofont-brand-apple"></i></a>
                  </div>
                  <p>Download the app for either iOS or Android.</p>
                </div>
                <div class="step_number">
                  <h3>01</h3>
                </div>
                <div class="step_img" data-aos="fade-left" data-aos-duration="1500">
                  <img src="<?= base_url('front_assets/images/download_app.png');?>" alt="Parts Specialists How It Works image" >
                </div>
              </li>

              <!-- step -->
              <li>
                <div class="step_text" data-aos="fade-left" data-aos-duration="1500">
                  <h4>Login details</h4>
                  <p>You will receive your personal Login details from your dedicated customer service contact.</p>
                </div>
                <div class="step_number"> 
                  <h3>02</h3>
                </div>
                <div class="step_img" data-aos="fade-right" data-aos-duration="1500">
                  <img src="<?= base_url('front_assets/images/create_account.png');?>" alt="Parts Specialists How It Works image" >
                </div>
              </li>

              <!-- step -->
              <li>
                <div class="step_text" data-aos="fade-right" data-aos-duration="1500">
                  <h4>It’s done, enjoy the app</h4>
                  <p>Get most amazing app experience, Explore and share the app.</p>
                </div>
                <div class="step_number">
                  <h3>03</h3>
                </div>
                <div class="step_img" data-aos="fade-left" data-aos-duration="1500">
                  <img src="<?= base_url('front_assets/images/enjoy_app.png');?>" alt="Parts Specialists How It Works image">
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <!-- container end -->
    </section>
    <!-- How-It-Workes-Section-end -->

    <!-- Download-Free-App-section-Start  -->
    <section class="row_am free_app_section" id="getstarted">
    	<!-- container start -->
        <div class="container">
            <div class="free_app_inner" data-aos="fade-in" data-aos-duration="1500" data-aos-delay="100"> 
              <!-- vertical line animation -->
              <div class="anim_line dark_bg">
                <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
                <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
                <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
                <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
                <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
                <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
                <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
                <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
                <span><img src="<?= base_url('front_assets/images/anim_line.png');?>" alt="anim_line"></span>
              </div>
              	<!-- row start -->
                <div class="row">
                	<!-- content -->
                    <div class="col-md-6">
                        <div class="free_text">
                            <div class="section_title">
                                <h2>Let’s download free from apple and play store</h2>
                                <p>Access our services anytime, anywhere with just a tap.
                                    Get exclusive features, real-time updates, and enhanced security.</p>
                            </div>
                            <ul class="app_btn">
                              <li>
                                <a href="<?= getenv('APPLE_APP_DOWNLOAD_URL') ?>" target="_blank">
                                  <img src="<?= base_url('front_assets/images/appstore_blue.png');?>" alt="image" >
                                </a>
                              </li>
                              <li>
                                <a href="<?= getenv('GOOGLE_APP_DOWNLOAD_URL') ?>" target="_blank">
                                  <img src="<?= base_url('front_assets/images/googleplay_blue.png');?>" alt="image" >
                                </a>
                              </li>
                            </ul>
                        </div>
                    </div>

                    <!-- images -->
                    <div class="col-md-6">
                        <div class="free_img">
                            <img src="<?= base_url('front_assets/images/download-screen01.png');?>" alt="image" >
                            <img class="mobile_mockup" src="<?= base_url('front_assets/images/download-screen02.png');?>" alt="image" >
                        </div>
                    </div>
                </div>
                <!-- row end -->
            </div>
        </div>
        <!-- container end -->
    </section>
    <!-- Download-Free-App-section-end  -->

    <!-- Beautiful-interface-Section start -->
    <section class="row_am interface_section" id="interfaces">
	  <!-- container start -->
      <div class="container-fluid">
        <div class="section_title" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="300">
            <!-- h2 -->
            <h2>Beautiful <span>interface</span></h2>
            <!-- p -->
            <p>
                Get ready to be delighted by the beauty and functionality of our app's interface, making every interaction a pleasure.
            </p>
        </div>

          <!-- screen slider start -->
          <div class="screen_slider" >
            <div id="screen_slider" class="owl-carousel owl-theme">
              <div class="item">
                <div class="screen_frame_img">
                    <img src="<?= base_url('front_assets/images/screen-1.png');?>" alt="image" >
                </div>
              </div>
              <div class="item">
                <div class="screen_frame_img">
                    <img src="<?= base_url('front_assets/images/screen-2.png');?>" alt="image" >
                </div>
              </div>
              <div class="item">
                <div class="screen_frame_img">
                    <img src="<?= base_url('front_assets/images/screen-3.png');?>" alt="image" >
                </div>
              </div>
              <div class="item">
                <div class="screen_frame_img">
                    <img src="<?= base_url('front_assets/images/screen-4.png');?>" alt="image" >
                </div>
              </div>
              <div class="item">
                <div class="screen_frame_img">
                    <img src="<?= base_url('front_assets/images/screen-5.png');?>" alt="image" >
                </div>
              </div>
              <div class="item">
                <div class="screen_frame_img">
                    <img src="<?= base_url('front_assets/images/screen-6.png');?>" alt="image" >
                </div>
              </div>
              <div class="item">
                <div class="screen_frame_img">
                    <img src="<?= base_url('front_assets/images/screen-7.png');?>" alt="image" >
                </div>
              </div>
          </div>
          </div>
          <!-- screen slider end -->
      </div>
      <!-- container end -->
    </section>
    <!-- Beautifull-interface-Section end -->

    <!-- Footer-Section start -->
    <?php include_once('footer.php'); ?>
    <!-- Footer-Section end -->

    <div class="purple_backdrop"></div>
  </div>
  <!-- Page-wrapper-End -->

  <!-- Page Scripts-->
  <?php include_once('scripts.php');?>
  <!-- Page Scripts-->
</body>

</html>