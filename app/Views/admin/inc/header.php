<?php defined('APPPATH') OR exit('No direct script access allowed'); ?>  
  <header class="mdc-top-app-bar">
  <div class="mdc-top-app-bar__row">
    <div class="mdc-top-app-bar__section mdc-top-app-bar__section--align-start">
        <button class="material-icons mdc-top-app-bar__navigation-icon mdc-icon-button sidebar-toggler">menu</button>
        <!--HEADER START-->
        <?php include_once('logo.php')?>
        <!--HEADER END-->
        <p class="header-slogan">Global Automotive Solutions – Made in Germany</p>
    </div>
    <div class="mdc-top-app-bar__section mdc-top-app-bar__section--align-end mdc-top-app-bar__section-right">
      <div class="menu-button-container d-none d-md-block">
        <button class="mdc-button mdc-menu-button" id="iconProfile">
          <i class="mdi mdi-account-circle"></i>
        </button>
        <div class="mdc-menu mdc-menu-surface" tabindex="-1">
          <ul class="mdc-list" role="menu" aria-hidden="true" aria-orientation="vertical">
            <li class="mdc-list-item" role="menuitem" id="profileSettings">
              <div class="item-thumbnail item-thumbnail-icon-only">
                <i class="mdi mdi-account-circle text-primary"></i>
              </div>
              <div class="item-content d-flex align-items-start flex-column justify-content-center">
                <h6 class="item-subject font-weight-normal">Profile Settings</h6>
              </div>
            </li>
            <li class="mdc-list-item" role="menuitem" id="changePassword">
              <div class="item-thumbnail item-thumbnail-icon-only">
                <i class="mdi mdi-lock-outline text-primary"></i>
              </div>
              <div class="item-content d-flex align-items-start flex-column justify-content-center">
                <h6 class="item-subject font-weight-normal">Change Password</h6>
              </div>
            </li>
            <li class="mdc-list-item" role="menuitem" id="logOut">
              <div class="item-thumbnail item-thumbnail-icon-only">
                <i class="mdi mdi-logout-variant text-primary"></i>                      
              </div>
              <div class="item-content d-flex align-items-start flex-column justify-content-center">
                <h6 class="item-subject font-weight-normal">Logout</h6>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</header>