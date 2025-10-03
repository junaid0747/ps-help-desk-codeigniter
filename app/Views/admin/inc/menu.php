<?php defined('APPPATH') OR exit('No direct script access allowed'); ?>  
  <!-- partial:partials/_sidebar.html -->
  <aside class="mdc-drawer mdc-drawer--dismissible mdc-drawer--open">
  <div class="mdc-drawer__header">
    <a href="<?php echo base_url('/admin/home'); ?>" class="brand-logo" style="font-size: 26px;margin: 0 0 15px;color: #ffffff;">
    Parts Specialists
    </a>
  </div>
  <div class="mdc-drawer__content">
    <div class="mdc-list-group">
      <nav class="mdc-list mdc-drawer-menu">
        <div class="mdc-list-item mdc-drawer-item">
          <a class="mdc-drawer-link" href="<?php echo base_url('/admin/home'); ?>">
            <i class="material-icons mdc-list-item__start-detail mdc-drawer-item-icon" aria-hidden="true">home</i>
            Dashboard
          </a>
        </div>
        <div class="mdc-list-item mdc-drawer-item">
          <a class="mdc-drawer-link" href="<?php echo base_url('admin/customers');?>">
            <i class="mdi mdi-account-multiple" style="margin-right: 15px;"></i> End-Users List
          </a>
        </div>
        <div class="mdc-list-item mdc-drawer-item">
          <a class="mdc-drawer-link" href="<?php echo base_url('admin/claims');?>">
            <i class="mdi mdi-account-card-details" style="margin-right: 15px;"></i> End-Users Incidents
          </a>
        </div>
      </nav>
    </div>
  </div>
</aside>