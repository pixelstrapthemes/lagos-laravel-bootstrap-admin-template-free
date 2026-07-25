<?php $__env->startSection('main_content'); ?>
<?php use \App\Helpers\Helpers; ?>
<?php
$content = $content = Helpers::getLandingPageContent();
?>
<section class="section-space lagos-demo-section layout overflow-hidden">
    <div class="container-fluid">
        <div class="title">
            <h5 class="sub-title mb-0"><?php echo e($content['home']['dashboard']['sub_title']); ?></h5>
            <h2><?php echo e($content['home']['dashboard']['title']); ?></h2>
            <p><?php echo e($content['home']['dashboard']['description']); ?></p>
        </div>
    </div>
    <div class="container-fluid fluid-space layout-sec">
        <div class="col-xxl-12 layout-wrap demo-imgs">
            <div class="layout-wrapper">
                <div class="swiper layout-slider">
                    <div class="swiper-wrapper">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $content['home']['dashboard']['banners'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dashboard): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="swiper-slide">
                            <div class="col demo-content fadeInUp wow">
                                <div class="lagos-demo-img">
                                    <div class="overflow-hidden"><a href="<?php echo e($dashboard['url']); ?>" target="_blank"><img
                                                class="img-fluid" src="<?php echo e(asset($dashboard['image'])); ?>" alt="default"></a></div>
                                </div>
                                <div class="title-wrapper">
                                    <h3 class="theme-name mb-0"> <a href="<?php echo e($dashboard['url']); ?>"
                                            target="_blank"><?php echo e($dashboard['title']); ?> </a></h3>
                                </div>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p>No Data Found</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-space app-section overflow-hidden bg-white" id="applications">
    <div class="container-fluid">
        <div class="title">
            <h5 class="sub-title"><?php echo e($content['application']['sub_title']); ?></h5>
            <h2><?php echo e($content['application']['title']); ?> </h2>
            <p><?php echo e($content['application']['description']); ?> </p>
        </div>
    </div>
    <div class="container demo-section app-sec">
        <div class="row demo-block">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $content['application']['banners'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="col-lg-4 col-sm-6 wow pulse">
                <div class="demo-box">
                    <div class="img-wrraper"><a href="<?php echo e($app['url']); ?>" target="_blank"><img class="img-fluid"
                                src="<?php echo e(asset($app['image'])); ?>" alt=""></a>
                    </div>
                    <div class="demo-detail">
                        <div class="demo-title">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($app['title'])): ?>
                            <a class="btn btn-primary" href="<?php echo e($app['url']); ?>"
                                target="_blank"><?php echo e($app['title']); ?></a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <p>No Data Found</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="show-more btn"></div>
    </div>
</section>
<section class="section-space framework-section overflow-hidden" id="frameworks">
    <div class="container">
        <div class="title">
            <h5 class="sub-title lh-1"><?php echo e($content['frameworks']['sub_title']); ?></h5>
            <h2><?php echo e($content['frameworks']['title']); ?></h2>
            <p><?php echo e($content['frameworks']['description']); ?></p>
        </div>
    </div>
    <div class="container framework-sec">
        <div class="col-sm-12">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="html" role="tabpanel" aria-labelledby="html-tab">
                    <div class="row g-xxl-5 g-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $content['frameworks']['banners'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $framework): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="col-xxl-4 col-md-6 slideInUp wow">
                            <div class="framework-box">
                                <div class="frame-icon"> <img src="<?php echo e(asset($framework['image'])); ?>" alt=""></div>
                                <div class="frame-details">
                                    <h5><?php echo e($framework['title']); ?></h5>
                                    <p class="f-light"><?php echo e($framework['description']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p>No Data Found</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="show-more btn"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-space boxed customer-support overflow-hidden">
    <div class="container">
        <div class="col-xxl-12 customer-wrap">
            <div class="customer-support-wrapper">
                <div class="swiper support-slider">
                    <div class="swiper-wrapper">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $content['frameworks']['customer_support'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $support): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="swiper-slide">
                            <div class="col zoomIn wow">
                                <div class="customer-wrapper pt-0">
                                    <div class="customer-box"> <img src="<?php echo e(asset($support['svg_img'])); ?>" alt="">
                                        <h6 class="f-light mb-0 mt-2"><?php echo e($support['title']); ?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p>No Data Found</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
            <div class="line zoomIn wow"> <img class="img-fluid"
                    src="<?php echo e(asset($content['frameworks']['support_line_img'])); ?>" alt=""></div>
        </div>
    </div>
    </div>
</section>
<section class="section-space feature-section overflow-hidden" id="core feature">
    <div class="container-fluid">
        <div class="title">
            <h5 class="sub-title lh-1"><?php echo e($content['core_feature']['sub_title']); ?></h5>
            <h2><?php echo e($content['core_feature']['title']); ?></h2>
            <p><?php echo e($content['core_feature']['description']); ?></p>
        </div>
    </div>
    <div class="container feature-sec">
        <div class="row g-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $content['core_feature']['banners'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $core): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="col-xxl-3 col-lg-4 col-sm-6 slideInUp wow">
                <div class="feature-box">
                    <div class="feature-icon"><img src="<?php echo e(asset($core['svg_icon'])); ?>" alt=""></div>
                    <h5><?php echo e($core['title']); ?></h5>
                    <p class="mb-0 f-light"><?php echo e($core['description']); ?></p>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <p>No Data Found</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="show-more btn"></div>
    </div>
</section>
<section class="faq-section section-space overflow-hidden" id="faq">
    <div class="container-fluid">
        <div class="title">
            <h5 class="sub-title lh-1"><?php echo e($content['core_feature']['design_assortment']['sub_title']); ?></h5>
            <h2><?php echo e($content['core_feature']['design_assortment']['title']); ?></h2>
            <p><?php echo e($content['core_feature']['design_assortment']['description']); ?></p>
        </div>
    </div>
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-4 col-12 faq-sec-con theme-scrollbar">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $content['core_feature']['design_assortment']['content'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $design): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="d-flex">
                    <div class="flex-shrink-0"><img class="img-30 img-fluid" src="<?php echo e(asset($design['image'])); ?>"
                            alt="Education"></div>
                    <div class="flex-grow-1">
                        <h3><?php echo e($design['main_text']); ?></h3>
                        <p class="mb-0"><?php echo e($design['sub_text']); ?></p>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p>No Data Found</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="col-lg-8 col-12">
                <div class="faq-img"> <img class="img-fluid"
                        src="<?php echo e(asset($content['core_feature']['design_assortment']['image'])); ?>" alt="faq">
                    <div class="faq-bg"> <img class="img-fluid"
                            src="<?php echo e(asset('/frontend/assets/images/landing/faq/1.png')); ?>" alt=""></div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/frontend/home/index.blade.php ENDPATH**/ ?>