<?php defined('APPPATH') or exit('No direct script access allowed'); ?>
<!-- plugins:css -->
<link rel="stylesheet" type="text/css" href="<?= base_url('assets/admin/vendors/mdi/css/materialdesignicons.min.css'); ?>">
<link rel="stylesheet" type="text/css" href="<?= base_url('assets/admin/vendors/css/vendor.bundle.base.css'); ?>">

<?php if (get_uri_segment(2) == 'customers') { ?>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
<?php } ?>

<?php if (get_uri_segment(2) == 'claims') { ?>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
<?php } ?>

<!-- endinject -->
<!-- Layout styles -->
<link rel="stylesheet" type="text/css" href="<?= base_url('assets/admin/css/demo/style.css'); ?>">
<!-- End layout styles -->
<link rel="shortcut icon" type="text/css" href="<?= base_url('assets/images/favicon.png'); ?>" />

<style>
    .videos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
        margin-top: 15px;
    }

    .video-item {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .video-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .format-badge {
        font-size: 11px;
        font-weight: bold;
        padding: 4px 8px;
        border-radius: 4px;
        color: white;
    }

    .video-js {
        border-radius: 4px;
        overflow: hidden;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
    }

    .btn-sm {
        padding: 5px 10px;
        font-size: 12px;
    }

    .alert {
        border-radius: 4px;
        margin: 0;
    }

    /* Modal styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 500px;
        border-radius: 8px;
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close:hover {
        color: black;
    }

    code {
        background: #f4f4f4;
        padding: 2px 5px;
        border-radius: 3px;
        font-family: monospace;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .videos-grid {
            grid-template-columns: 1fr;
        }

        .video-item {
            margin-bottom: 15px;
        }
    }
</style>