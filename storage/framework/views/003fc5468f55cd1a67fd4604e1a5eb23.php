<script>
    $(document).ready(function() {
        <?php if(session('error')): ?>
            toastr.error("<?php echo e(session('error')); ?>");
        <?php endif; ?>
        <?php if(session('success')): ?>
            toastr.success("<?php echo e(session('success')); ?>");
        <?php endif; ?>
        <?php if(session('warning')): ?>
            toastr.warning("<?php echo e(session('warning')); ?>");
        <?php endif; ?>
        <?php if(session('info')): ?>
            toastr.info("<?php echo e(session('info')); ?>");
        <?php endif; ?>
    });
</script>
<?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/admin/inc/alerts.blade.php ENDPATH**/ ?>