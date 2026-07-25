<?php $__env->startSection('css'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main_content'); ?>
      <!-- error-404 start-->
      <div class="error-wrapper">
        <div class="container"><img class="img-100" src="<?php echo e(asset('assets/images/other-images/sad3.gif')); ?>" alt="">
          <div class="error-heading">
            <h2 class="headline font-danger">404</h2>
          </div>
          <div class="col-md-8 offset-md-2">
            <p class="sub-content">The page you are attempting to reach is currently not available. This may be because the page does not exist or has been moved.</p>
          </div>
          <div><a class="btn btn-danger-gradien btn-lg" href="<?php echo e(route('admin.dashboard')); ?>">BACK TO HOME PAGE</a></div>
        </div>
      </div>
      <!-- error-404 end -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.errors.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/others/error_pages/error_404.blade.php ENDPATH**/ ?>