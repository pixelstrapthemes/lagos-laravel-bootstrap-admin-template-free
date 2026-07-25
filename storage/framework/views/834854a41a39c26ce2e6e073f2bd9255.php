<?php $__env->startSection('css'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/vendors/animate.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/vendors/datatables.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/vendors/scrollable.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-title'); ?>
<h4>Settings</h4>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-items'); ?>
<li class="breadcrumb-item f-w-400">Settings</li>
<li class="breadcrumb-item f-w-400 active">Settings</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main_content'); ?>
<div class="container-fluid basic_table setting-page">
    <div class="card">
        <div class="card-header">
            <h4>Settings</h4>
        </div>
        <div class="card-body setting-page-con">
            <div class="row">
                <div class="col-xxl-3 box-col-12 pe-0 left-sidebar">
                    <div class="md-sidebar sticky-sidebar">
                        <div class="job-left-aside theme-scrollbar">
                            <div class="file-sidebar">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                            <ul class="theme-scrollbar">
                                                <li>
                                                    <a class="nav-link btn main active" id="General_tab" data-bs-toggle="pill"
                                                        href="#General" role="tab" aria-controls="v-pills-settings"
                                                        aria-selected="false"><i data-feather="settings"></i>
                                                        General
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="nav-link main btn" id="Google_Recaptcha_tab" data-bs-toggle="pill"
                                                        href="#Google_Recaptcha" role="tab" aria-controls="v-pills-settings"
                                                        aria-selected="false"><img src="<?php echo e(asset('assets/svg/captcha.svg')); ?>" alt="">
                                                        Google reCAPTCHA
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="nav-link main btn" id="Social_Login_tab" data-bs-toggle="pill"
                                                        href="#Social_Login" role="tab" aria-controls="v-pills-settings"
                                                        aria-selected="false"><img src="<?php echo e(asset('assets/svg/social-login.svg')); ?>"
                                                            alt="">
                                                        Social Login
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-9 col-md-12 box-col-12">
                    <form method="POST" class="needs-validation user-add" id="settingsForm"
                        action="<?php echo e(route('admin.update.settings', $settingsId)); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="tab-content w-100" id="v-pills-tabContent">

                            <div class="tab-pane main fade show active" id="General" role="tabpanel"
                                aria-labelledby="v-pills-settings-tab" tabindex="1">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label for="image" class="col-md-2" for="general[light_logo]">Light Logo <span
                                                    class="txt-danger">*</span></label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="file" id="general[light_logo]"
                                                    name="general[light_logo]">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['general[light_logo]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <span class="help-text">*Upload image size 115×39px
                                                    recommended</span>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['general']['light_logo'])): ?>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-10 mb-3">
                                                    <div class="image-list d-inline-block">
                                                        <div class="image-list-detail">
                                                            <div class="position-relative">
                                                                <img src="<?php echo e(asset($settings['general']['light_logo'])); ?>"
                                                                    height="40px"
                                                                    id="<?php echo e($settings['general']['light_logo']); ?>"
                                                                    alt="Light Logo" class="image-list-item">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="form-group row">
                                            <label for="image" class="col-md-2" for="general[dark_logo]">Dark Logo <span
                                                    class="txt-danger">*</span></label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="file" id="general[dark_logo]"
                                                    name="general[dark_logo]">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['general[dark_logo]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <span class="help-text">*Upload image size 115×39px
                                                    recommended</span>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['general']['dark_logo'])): ?>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-10 mb-3">
                                                    <div class="image-list">
                                                        <div class="image-list-detail">
                                                            <div class="position-relative">
                                                                <img src="<?php echo e(asset($settings['general']['dark_logo'])); ?>"
                                                                    height="40px"
                                                                    id="<?php echo e($settings['general']['dark_logo']); ?>"
                                                                    alt="Dark Logo" class="image-list-item">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="form-group row">
                                            <label for="image" class="col-md-2" for="general[favicon]">Favicon <span
                                                    class="txt-danger">*</span></label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="file" id="general[favicon]"
                                                    name="general[favicon]">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['general[favicon]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <span class="help-text">*Upload image size 29×34px
                                                    recommended</span>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['general']['favicon'])): ?>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-10 mb-3">
                                                    <div class="image-list">
                                                        <div class="image-list-detail">
                                                            <div class="position-relative">
                                                                <img src="<?php echo e(asset($settings['general']['favicon'])); ?>"
                                                                    height="40px"
                                                                    id="<?php echo e($settings['general']['favicon']); ?>"
                                                                    alt="favicon" class="image-list-item">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="form-group row">
                                            <label class="col-md-2" for="general[site_name]">Site Name<span
                                                    class="txt-danger">*</span></label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="text" id="general[site_name]"
                                                    name="general[site_name]"
                                                    value="<?php echo e($settings['general']['site_name'] ?? old('site_name')); ?>"
                                                    placeholder="Enter Site Name">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['general[site_name]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-md-2" for="general[right_side_footer]">Right Side Footer
                                                Text<span class="txt-danger">*</span></label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="text"
                                                    id="general[right_side_footer]" name="general[right_side_footer]"
                                                    value="<?php echo e($settings['general']['right_side_footer'] ?? old('right_side_footer')); ?>"
                                                    placeholder="Enter Text">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['general[right_side_footer]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-2" for="general[copyright_text]">Copyright Text <span
                                                    class="txt-danger">*</span></label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="text"
                                                    id="general[copyright_text]" name="general[copyright_text]"
                                                    value="<?php echo e($settings['general']['copyright_text'] ?? old('copyright_text')); ?>"
                                                    placeholder="Enter Text">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['general[copyright_text]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-2" for="general[right_side_footer]">Right Side Footer
                                                Text <span class="txt-danger">*</span></label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="text"
                                                    id="general[right_side_footer]" name="general[right_side_footer]"
                                                    value="<?php echo e($settings['general']['right_side_footer'] ?? old('right_side_footer')); ?>"
                                                    placeholder="Enter Text">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['general[right_side_footer]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="image" class="col-md-2" for="general[footer_icon]">Footer Icon <span
                                                    class="txt-danger">*</span></label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="file" id="general[footer_icon]"
                                                    name="general[footer_icon]">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['general[footer_icon]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <span class="help-text">*Upload image size 24×24px
                                                    recommended</span>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['general']['footer_icon'])): ?>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-10 mb-3">
                                                    <div class="image-list">
                                                        <div class="image-list-detail">
                                                            <div class="position-relative">
                                                                <img src="<?php echo e(asset($settings['general']['footer_icon'])); ?>"
                                                                    height="40px"
                                                                    id="<?php echo e($settings['general']['footer_icon']); ?>"
                                                                    alt="Dark Logo" class="image-list-item">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="text-end">
                                            <button class="btn btn-primary spinner-btn" type="submit">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane main fade" id="Google_Recaptcha" role="tabpanel"
                                aria-labelledby="v-pills-settings-tab" tabindex="2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-md-2" for="google_reCaptcha[secret]">Secret Key</label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="password"
                                                    id="google_reCaptcha[secret]" name="google_reCaptcha[secret]"
                                                    value="<?php echo e($settings['google_reCaptcha']['secret'] ?? old('secret')); ?>"
                                                    placeholder="Enter Secret Key">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['google_reCaptcha[secret]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-2" for="google_reCaptcha[site_key]">Site
                                                Key</label>
                                            <div class="col-md-10 mb-3">
                                                <input class="form-control" type="password"
                                                    id="google_reCaptcha[site_key]" name="google_reCaptcha[site_key]"
                                                    value="<?php echo e($settings['google_reCaptcha']['site_key'] ?? old('site_key')); ?>"
                                                    placeholder="Enter Site Key">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['google_reCaptcha[site_key]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><?php echo e($message); ?></strong>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-2" for="google_reCaptcha[status]">Status</label>
                                            <div class="col-md-10 mb-3">
                                                <div class="editor-space">
                                                    <label class="switch">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['google_reCaptcha']['status'])): ?>
                                                        <input class="form-control" type="hidden"
                                                            name="google_reCaptcha[status]" value="0">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="google_reCaptcha[status]" value="1"
                                                            <?php echo e($settings['google_reCaptcha']['status'] ? 'checked' : ''); ?>>
                                                        <?php else: ?>
                                                        <input class="form-control" type="hidden"
                                                            name="google_reCaptcha[status]" value="0">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="google_reCaptcha[status]" value="1">
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        <span class="switch-state"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-primary spinner-btn" type="submit">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane main fade" id="Social_Login" role="tabpanel"
                                aria-labelledby="v-pills-settings-tab" tabindex="3">
                                <div class="card">
                                    <div class="card-body">
                                        <ul class="simple-wrapper nav nav-tabs border-tab nav-primary mb-5 theme-scrollbar"
                                            id="pills-tab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="google_tab" data-bs-toggle="pill"
                                                    href="#google" role="tab" aria-controls="google"
                                                    aria-selected="true">Google</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="facebook_tab" data-bs-toggle="pill"
                                                    href="#facebook" role="tab" aria-controls="facebook"
                                                    aria-selected="false">Facebook</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content">
                                            <div class="tab-pane fade show active" id="google" role="tabpanel"
                                                aria-labelledby="google_tab">
                                                <div class="form-group row">
                                                    <label class="col-md-2"
                                                        for="social_login[google][google_client_id]">
                                                        Client
                                                        Id</label>
                                                    <div class="col-md-10 mb-3">
                                                        <input class="form-control" type="password"
                                                            id="social_login[google][google_client_id]"
                                                            name="social_login[google][google_client_id]"
                                                            value="<?php echo e($settings['social_login']['google']['google_client_id'] ?? old('social_login[google][google_client_id]')); ?>"
                                                            placeholder="Enter Client Id">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['social_login[google][google_client_id]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><?php echo e($message); ?></strong>
                                                        </span>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-2"
                                                        for="social_login[google][google_client_secret]">
                                                        Client
                                                        Secret</label>
                                                    <div class="col-md-10 mb-3">
                                                        <input class="form-control" type="password"
                                                            id="social_login[google][google_client_secret]"
                                                            name="social_login[google][google_client_secret]"
                                                            value="<?php echo e($settings['social_login']['google']['google_client_secret'] ?? old('social_login[google][google_client_secret]')); ?>"
                                                            placeholder="Enter Client Secret">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['social_login[google][google_client_secret]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><?php echo e($message); ?></strong>
                                                        </span>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-2"
                                                        for="social_login[google][google_redirect_url]">
                                                        Redirect
                                                        Url</label>
                                                    <div class="col-md-10 mb-3">
                                                        <input class="form-control" type="password"
                                                            id="social_login[google][google_redirect_url]"
                                                            name="social_login[google][google_redirect_url]"
                                                            value="<?php echo e($settings['social_login']['google']['google_redirect_url'] ?? old('social_login[google][google_redirect_url]')); ?>"
                                                            placeholder="Enter Redirect Url">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['social_login[google][google_redirect_url]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><?php echo e($message); ?></strong>
                                                        </span>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-2"
                                                        for="social_login[google][google_login_status]">Status</label>
                                                    <div class="col-md-10 mb-3">
                                                        <div class="editor-space">
                                                            <label class="switch">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['social_login']['google']['google_login_status'])): ?>
                                                                <input class="form-control" type="hidden"
                                                                    name="social_login[google][google_login_status]"
                                                                    value="0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="social_login[google][google_login_status]"
                                                                    value="1"
                                                                    <?php echo e($settings['social_login']['google']['google_login_status'] ? 'checked' : ''); ?>>
                                                                <?php else: ?>
                                                                <input class="form-control" type="hidden"
                                                                    name="social_login[google][google_login_status]"
                                                                    value="0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="social_login[google][google_login_status]"
                                                                    value="1">
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                <span class="switch-state"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="facebook" role="tabpanel"
                                                aria-labelledby="facebook_tab">
                                                <div class="form-group row">
                                                    <label class="col-md-2"
                                                        for="social_login[facebook][facebook_client_id]">
                                                        App
                                                        Id</label>
                                                    <div class="col-md-10 mb-3">
                                                        <input class="form-control" type="password"
                                                            id="social_login[facebook][facebook_client_id]"
                                                            name="social_login[facebook][facebook_client_id]"
                                                            value="<?php echo e($settings['social_login']['facebook']['facebook_client_id'] ?? old('social_login[facebook][facebook_client_id]')); ?>"
                                                            placeholder="Enter App Id">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['social_login[facebook][facebook_client_id]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><?php echo e($message); ?></strong>
                                                        </span>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-2"
                                                        for="social_login[facebook][facebook_client_secret]">
                                                        App Secret</label>
                                                    <div class="col-md-10 mb-3">
                                                        <input class="form-control" type="password"
                                                            id="social_login[facebook][facebook_client_secret]"
                                                            name="social_login[facebook][facebook_client_secret]"
                                                            value="<?php echo e($settings['social_login']['facebook']['facebook_client_secret'] ?? old('social_login[facebook][facebook_client_secret]')); ?>"
                                                            placeholder="Enter App Secret">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['social_login[facebook][facebook_client_secret]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><?php echo e($message); ?></strong>
                                                        </span>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-2"
                                                        for="social_login[facebook][facebook_redirect_url]">
                                                        Redirect Url</label>
                                                    <div class="col-md-10 mb-3">
                                                        <input class="form-control" type="password"
                                                            id="social_login[facebook][facebook_redirect_url]"
                                                            name="social_login[facebook][facebook_redirect_url]"
                                                            value="<?php echo e($settings['social_login']['facebook']['facebook_redirect_url'] ?? old('social_login[facebook][facebook_redirect_url]')); ?>"
                                                            placeholder="Enter Redirect Url">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['social_login[facebook][facebook_redirect_url]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><?php echo e($message); ?></strong>
                                                        </span>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-2"
                                                        for="social_login[facebook][facebook_login_status]">Status</label>
                                                    <div class="col-md-10 mb-3">
                                                        <div class="editor-space">
                                                            <label class="switch">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['social_login']['facebook']['facebook_login_status'])): ?>
                                                                <input class="form-control" type="hidden"
                                                                    name="social_login[facebook][facebook_login_status]"
                                                                    value="0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="social_login[facebook][facebook_login_status]"
                                                                    value="1"
                                                                    <?php echo e($settings['social_login']['facebook']['facebook_login_status'] ? 'checked' : ''); ?>>
                                                                <?php else: ?>
                                                                <input class="form-control" type="hidden"
                                                                    name="social_login[facebook][facebook_login_status]"
                                                                    value="0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="social_login[facebook][facebook_login_status]"
                                                                    value="1">
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                <span class="switch-state"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-primary spinner-btn" type="submit">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/js/bookmark/jquery.validate.min.js')); ?>"></script>
<script>
    $(document).ready(function() {

        "use strict";

        function addImageMimeValidation(methodName, mimeTypes, errorMessage) {
            $.validator.addMethod(methodName, function(value, element) {
                const file = element.files && element.files[0];
                if (file) {
                    const mime = file.type;
                    return mimeTypes.includes(mime);
                }
                return true;
            }, errorMessage);
        }

        addImageMimeValidation("imageMime", ["image/png", "image/jpeg", "image/jpg"],
            "Please enter a value with a valid MIME type. (JPG, PNG, JPEG).");

        addImageMimeValidation("svgImageMime", ["image/svg+xml"],
            "Please enter a value with a valid mimetype. (SVG).");

        $('#settingsForm').validate({
            ignore: [],
            rules: {
                'general[dark_logo]': {
                    required: isDarkLogo,
                    imageMime: true
                },
                'general[light_logo]': {
                    required: isLightLogo,
                    imageMime: true
                },
                'general[favicon]': {
                    required: isFavicon,
                    imageMime: true
                },
                'general[footer_icon]': {
                    required: isFooterIcon,
                    svgImageMime: true
                },
                'general[site_name]': "required",
                'general[copyright_text]': "required",
                'general[right_side_footer]': "required",
            },
            invalidHandler: function(event, validator) {
                let invalidMainTabs = [];
                let invalidSubTabs = new Map(); // Store invalid sub-tabs per main tab

                // Collect all invalid tabs
                $.each(validator.errorList, function(index, error) {
                    const subTabId = $(error.element).closest('.tab-pane').attr('id');
                    const mainTabId = $("#" + subTabId).closest('.main').attr('id');

                    if (mainTabId && !invalidMainTabs.includes(mainTabId)) {
                        invalidMainTabs.push(mainTabId);
                    }

                    if (subTabId) {
                        if (!invalidSubTabs.has(mainTabId)) {
                            invalidSubTabs.set(mainTabId, []);
                        }
                        if (!invalidSubTabs.get(mainTabId).includes(subTabId)) {
                            invalidSubTabs.get(mainTabId).push(subTabId);
                        }
                    }
                });

                if (invalidMainTabs.length > 0) {
                    let firstMainTab = invalidMainTabs[0];
                    let firstSubTab = invalidSubTabs.get(firstMainTab)?.[0];

                    // If no invalid sub-tabs exist, activate the first available sub-tab inside this main tab
                    if (!firstSubTab) {
                        firstSubTab = $("#" + firstMainTab).find(".tab-pane").first().attr('id');
                    }

                    activateTab(firstMainTab, firstSubTab);
                }

                function activateTab(mainTabId, subTabId) {
                    // Reset only main tabs, sub-tabs are handled separately
                    $(".nav-link.main.active").removeClass("active");
                    $(".tab-pane.main.show").removeClass("show active");

                    // Activate the first invalid main tab
                    if (mainTabId) {
                        $("#" + mainTabId + "_tab").addClass("active");
                        $("#" + mainTabId).addClass("show active");
                    }

                    // Activate the first invalid sub-tab OR the first available sub-tab
                    if (subTabId) {
                        $("#" + subTabId + "_tab").tab("show"); // Bootstrap handles proper switching
                    }
                }
            }
        });

        function isDarkLogo() {
            <?php if(isset($settings['general']['dark_logo'])): ?>
            return false;
            <?php else: ?>
            return true;
            <?php endif; ?>
        }

        function isLightLogo() {
            <?php if(isset($settings['general']['light_logo'])): ?>
            return false;
            <?php else: ?>
            return true;
            <?php endif; ?>
        }

        function isFavicon() {
            <?php if(isset($settings['general']['favicon'])): ?>
            return false;
            <?php else: ?>
            return true;
            <?php endif; ?>
        }

        function isFooterIcon() {
            <?php if(isset($settings['general']['footer_icon'])): ?>
            return false;
            <?php else: ?>
            return true;
            <?php endif; ?>
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.simple.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/webiotspc/Videos/Lagos-bootstrap-free/Lagos-bootstrap-free/resources/views/admin/settings/index.blade.php ENDPATH**/ ?>