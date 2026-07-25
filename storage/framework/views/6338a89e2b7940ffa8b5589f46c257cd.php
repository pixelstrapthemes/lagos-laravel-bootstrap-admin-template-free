<!DOCTYPE html>
<html lang="en">

<?php use \App\Helpers\Helpers; ?>
<?php
    $settings = Helpers::getSettingPageContent();
    $content = $content = Helpers::getLandingPageContent();
?>

<?php echo $__env->make('frontend.layouts.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<body class="landing-page">
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="arrow-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start-->
    <div class="landing-page">
        <!-- Page Body Start            -->
        <div class="landing-home">
            <div class="paginacontainer">
                <div class="progress-wrap">
                    <svg class="progress-circle svg-content" width="100%" height="100%" viewbox="-1 -1 102 102">
                        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
                    </svg>
                </div>
            </div>
            <div class="container-fluid">
                <div class="sticky-header">
                    <?php echo $__env->make('frontend.layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
            <!--home-section-start-->
            <section class="landing-banner" id="home">
                <div class="container-fluid fluid-space h-100">
                    <div class="row h-100">
                        <div class="col-12 col-lg-5 home-left order-1 order-lg-0">
                            <div class="landing-title text-center text-lg-start">
                                <h5 class="sub-title font-primary"><img class="html-gif img-fluid img-32"
                                        src="<?php echo e(asset($content['home']['sub_title']['image'])); ?>"
                                        alt=""><?php echo e($content['home']['sub_title']['text']); ?></h5>
                                <?php echo $content['home']['title']; ?>

                                <p class="mx-0"><?php echo e($content['home']['description']); ?></p>
                                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($content['home']['buttons']['btn_text'])): ?>
                                        <a class="btn btn-primary doc-btn d-flex align-items-center"
                                            href="<?php echo e($content['home']['buttons']['btn_url']); ?>" target="_blank">
                                            <svg class="svg-w-25 me-2">
                                                <use
                                                    href="<?php echo e(asset('frontend/assets/svg/icon-sprite.svg#fill-layout')); ?>">
                                                </use>
                                            </svg>
                                            <?php echo e($content['home']['buttons']['btn_text']); ?>

                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($content['home']['buttons']['btn_img'])): ?>
                                        <a class="btn btn-light html-btn"
                                            href="<?php echo e($content['home']['buttons']['btn_img_url']); ?>" target="_blank">
                                            <img class="img-fluid" src="<?php echo e(asset($content['home']['buttons']['btn_img'])); ?>"
                                                alt="">
                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-7 home-right">
                            <div class="landing-image"><img class="img-fluid home-img"
                                    src="<?php echo e(asset($content['home']['main_img'])); ?>" alt="">
                                <ul class="animate-img">
                                    <li class="right-img"><img class="img-fluid" src="<?php echo e(asset($content['home']['top_img'])); ?>"
                                            alt=""></li>
                                    <li class="left-img"><img class="img-fluid"
                                            src="<?php echo e(asset($content['home']['bottom_img'])); ?>" alt=""></li>
                                    <li class="sub-title"> <span>Fantastic</span></li>
                                    <li class="arrow-decore"><img
                                            src="<?php echo e(asset('frontend/assets/images/landing/arrow.png')); ?>"
                                            alt=""></li>
                                    <li class="outline-text">
                                        <h2>
                                            <h2><?php echo e($content['home']['outline_text']); ?></h2>
                                        </h2>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!--home-section-end-->
        <!-- Page Body Start-->
        <!--laravel-page-start-->
        <?php echo $__env->yieldContent('main_content'); ?>

        
        <?php echo $__env->make('frontend.layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        
    </div>
    <!-- Plugins JS start-->
    <?php echo $__env->make('frontend.layouts.script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!-- Plugins JS Ends-->
</body>

</html>
<?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/frontend/layouts/master.blade.php ENDPATH**/ ?>