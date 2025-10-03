<?php defined('APPPATH') OR exit('No direct script access allowed'); ?>
<footer>
    <div class="top_footer" id="contact">
        <!-- animation line -->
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
        <!-- container start -->
        <div class="container">
            <!-- row start -->
            <div class="row">
                <!-- footer link 1 -->
                <div class="col-lg-5 col-md-6 col-12">
                    <div class="abt_side">
                        <div class="logo"> <img src="<?= base_url('front_assets/images/footer_logo.png');?>" alt="image" ></div>
                        <ul>
                            <li><a href="mailto:aftersales-ae@dieseltechnic.com">aftersales-ae@dieseltechnic.com</a></li>
                        </ul>
                        <ul class="social_media">
                            <li><a href="#"><i class="icofont-facebook"></i></a></li>
                            <li><a href="#"><i class="icofont-twitter"></i></a></li>
                            <li><a href="#"><i class="icofont-instagram"></i></a></li>
                            <li><a href="#"><i class="icofont-pinterest"></i></a></li>
                        </ul>
                    </div>
                </div>

                <!-- footer link 2 -->
                <div class="col-lg-5 col-md-6 col-12">
                    <div class="links">
                        <h3>Useful Links</h3>
                        <ul>
                            <li><a href="<?= base_url(); ?>">Home</a></li>
                            <li><a href="#features">Features</a></li>
                            <li><a href="#how_it_work">How it works</a></li>
                            <li><a href="#interfaces">Screens</a></li>
                            <li><a href="#contact">Contact us</a></li>
                        </ul>
                    </div>
                </div>

                <!-- footer link 3 -->
                <div class="col-lg-2 col-md-6 col-12">
                    <div class="try_out">
                        <h3>Let’s Try Out</h3>
                        <ul class="app_btn">
                            <li>
                                <a href="<?= getenv('APPLE_APP_DOWNLOAD_URL') ?>" target="_blank">
                                    <img src="<?= base_url('front_assets/images/appstore_blue.png');?>" alt="Download Parts Specialists From Appstore" >
                                </a>
                            </li>
                            <li>
                                <a href="<?= getenv('GOOGLE_APP_DOWNLOAD_URL') ?>" target="_blank">
                                    <img src="<?= base_url('front_assets/images/googleplay_blue.png');?>" alt="Download Parts Specialists From PlayStore" >
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- row end -->
        </div>
        <!-- container end -->
    </div>

    <!-- last footer -->
    <div class="bottom_footer">
        <!-- container start -->
        <div class="container">
            <!-- row start -->
            <div class="row">
                <div class="col-md-6">
                    <p>© Copyrights <?= date('Y');?>. All rights reserved.</p>
                </div>
                <div class="col-md-6">
                    <p class="developer_text">Design & developed by <a href="<?= base_url()?>" target="blank">Parts Specialists</a></p>
                </div>
            </div>
            <!-- row end -->
        </div>
        <!-- container end -->
    </div>

    <!-- go top button -->
    <div class="go_top">
        <span><img src="<?= base_url('front_assets/images/go_top.png');?>" alt="image" ></span>
    </div>
</footer>

