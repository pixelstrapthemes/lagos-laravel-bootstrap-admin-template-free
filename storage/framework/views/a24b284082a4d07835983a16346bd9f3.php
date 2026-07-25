<!DOCTYPE html>
<html lang="en" <?php if(Route::currentRouteName()=='admin.rtl_layout'): ?> dir="rtl" <?php endif; ?>>
<?php use \App\Helpers\Helpers; ?>
<?php
    $settings = Helpers::getSettingPageContent();
?>
<head>
    <?php echo $__env->make('layouts.simple.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.simple.css', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch(Route::currentRouteName()):
    case ('admin.box_layout'): ?>
    <body class="box-layout"> 
    <?php break; ?>

    <?php case ('admin.rtl_layout'): ?>
    <body class="rtl"> 
    <?php break; ?> 

    <?php case ('admin.dark_layout'): ?>
    <body class="dark-only"> 
    <?php break; ?>

    <?php default: ?>
    <body>
<?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <!-- loader starts-->
    <div class="loader-wrapper">
        <div class="theme-loader">
            <div class="loader-p"></div>
        </div>
    </div>
    <!-- loader ends-->

    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="arrow-up"></i></div>
    <div class="buy-now-btn" style="position: fixed; bottom: 30px; right: 80px; z-index: 99;">
        <a href="https://www.pixelstrap.com/category/admin-templates" target="_blank" class="btn btn-primary" style="padding: 8px 15px; border-radius: 5px; font-weight: bold; box-shadow: 0 4px 14px rgba(0,0,0,0.15);">Buy Now Pro</a>
    </div>
    <!-- tap on tap ends-->

    <!-- page-wrapper Start-->
    <div <?php if(Route::currentRouteName()=='box_layout'): ?> class="page-wrapper compact-wrapper box-layout" id="pageWrapper" <?php else: ?> class="page-wrapper compact-wrapper" id="pageWrapper" <?php endif; ?> >

        <div class="page-header row">
            <div class="header-logo-wrapper col-auto">
              <div class="logo-wrapper"><a href="<?php echo e(route('admin.dashboard')); ?>"><img class="img-fluid for-light" src="<?php echo e(asset('assets/images/logo/logo.png')); ?>" alt=""/><img class="img-fluid for-dark" src="<?php echo e(asset('assets/images/logo/logo_light.png')); ?>" alt=""/></a></div>
            </div>
            <div class="header-welcome"> 
              <div class="welcome-title">
                <h4>Welcome!!</h4><img class="img-fluid" src="<?php echo e(asset('assets/images/giftools.gif')); ?>" alt=""/>
              </div>
              <p class="mb-0">Here’s what’s happening with your store today.</p>
            </div>
            <div class="col-4 col-xl-4 page-title">
                <?php echo $__env->yieldContent('breadcrumb-title'); ?>
                <nav>
                <ol class="breadcrumb justify-content-sm-start align-items-center mb-0">
                  <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>"> <i data-feather="home"> </i></a></li>
                  <?php echo $__env->yieldContent('breadcrumb-items'); ?>
                </ol>
              </nav>
            </div>
            <?php echo $__env->make('layouts.simple.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div class="page-body-wrapper">
            <?php echo $__env->make('layouts.simple.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div <?php if(Route::currentRouteName()=='checkout'): ?> class="page-body checkout" <?php else: ?> class="page-body" <?php endif; ?>>
                <?php echo $__env->yieldContent('main_content'); ?>
            </div>

            <?php echo $__env->make('layouts.simple.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <?php echo $__env->make('layouts.simple.script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('admin.inc.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</body>

</html>
<?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/layouts/simple/master.blade.php ENDPATH**/ ?>