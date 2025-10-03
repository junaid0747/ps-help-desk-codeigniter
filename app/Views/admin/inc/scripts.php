<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<!-- Vendor bundle -->
<script src="<?= base_url('assets/admin/vendors/js/vendor.bundle.base.js'); ?>"></script>

<script>
    let ROOT_URL = '<?= base_url(); ?>'; 
    let uriSegment = "<?= get_uri_segment(2); ?>";  // Get URI segment dynamically
    console.log('URI Segment:', uriSegment);  // You can log it to check if it's correct
</script>

<?php if(get_uri_segment(2) == 'home') : ?>
    <script src="<?= base_url('assets/admin/vendors/chartjs/Chart.min.js'); ?>"></script>
    <script src="<?= base_url('assets/admin/vendors/jvectormap/jquery-jvectormap.min.js'); ?>"></script>
    <script src="<?= base_url('assets/admin/vendors/jvectormap/jquery-jvectormap-world-mill-en.js'); ?>"></script>
<?php endif; ?>

<?php if(get_uri_segment(2) == 'customers') : ?>
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script>
        $('#customersList').DataTable({
            "order": [[0, "desc"]] // Sort by first column (ID), descending
        });
    </script>
    <script src="<?= base_url('assets/admin/js/customers.js'); ?>"></script>
<?php endif; ?>

<?php if(get_uri_segment(2) == 'claims') : ?>
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#claimsList').DataTable({
            "order": [[0, "desc"]] // Sort by first column (ID), descending
        });
    });
</script>

    <script src="<?= base_url('assets/admin/js/claims.js'); ?>"></script>
<?php endif; ?>

<!-- Common scripts -->
<script src="<?= base_url('assets/admin/js/material.js'); ?>"></script>
<script src="<?= base_url('assets/admin/js/misc.js'); ?>"></script>
<script src="<?= base_url('assets/admin/js/dashboard.js'); ?>"></script>

<script>
    $(".close-alert").click(function(e) {
        $(this).parent().addClass('d-none');
        e.preventDefault();
    });

    $(document).on('click', '#logOut', function() {
        if(!confirm('Are you sure you want to logout?')) return false;
        window.location.href = "<?= base_url('admin/logout'); ?>";
    });

    $(document).on('click', '#profileSettings', function() {
        window.location.href = "<?= base_url('admin/update_profile'); ?>";
    });

    $(document).on('click', '#changePassword', function() {
        window.location.href = "<?= base_url('admin/change_password'); ?>";
    });
</script>
