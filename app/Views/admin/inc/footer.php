<?php defined('APPPATH') or exit('No direct script access allowed'); ?>
<div id="chat-success" class="chat-alert chat-success">
  <p></p>
</div>
<footer>
  <div class="mdc-layout-grid">
    <div class="mdc-layout-grid__inner">
      <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
        <span class="text-center text-sm-left d-block d-sm-inline-block tx-14">
          Copyright ©
          <a href="<?= getenv('APP_COPYRIGHT_URL') ?>" target="_blank">Parts Specialists</a>
          <?= date('Y'); ?>
        </span>
      </div>
    </div>
  </div>
</footer>