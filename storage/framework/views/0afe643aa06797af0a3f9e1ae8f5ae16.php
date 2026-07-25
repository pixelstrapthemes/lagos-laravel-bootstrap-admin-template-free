<?php $__env->startSection('css'); ?>
<!-- Toastr css-->
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/vendors/toastr.min.css')); ?>">
<?php $__env->stopSection(); ?>


<?php $__env->startSection('main_content'); ?>
<?php use \App\Helpers\Helpers; ?>
<?php
$settings = Helpers::getSettingPageContent();
?>
<!-- login page start-->
<div class="container-fluid p-0">
    <div class="row m-0">
        <div class="col-12 p-0">
            <div class="login-card login-dark">
                <div>
                    <div>
                        <a class="logo" href="<?php echo e(route('admin.dashboard')); ?>">
                            <img class="img-fluid for-dark" src="<?php echo e(asset($settings['general']['light_logo'])); ?>"
                                alt="looginpage">
                            <img class="img-fluid for-light" src="<?php echo e(asset($settings['general']['dark_logo'])); ?>"
                                alt="looginpage">
                        </a>
                    </div>
                    <div class="login-main">
                        <form class="theme-form" method="POST" action="<?php echo e(route('login')); ?>" id="loginForm">
                            <?php echo csrf_field(); ?>
                            <h4>Sign in to account</h4>
                            <p>Enter your email & password to login</p>

                            <div class="form-group">
                                <label class="col-form-label">Email Address</label>
                                <input class="form-control" id="email" value="<?php echo e(old('email')); ?>" type="email"
                                    name="email" autocomplete="email" autofocus placeholder="Enter Your Email">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger d-block" role="alert">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label">Password</label>
                                <div class="form-input position-relative">
                                    <input class="form-control" type="password" id="password" name="password"
                                        placeholder="Enter password">
                                    <div class="show-hide"><span class="show"> </span></div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger d-block" role="alert">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="form-group mb-0 text-end">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('password.request')): ?>
                                <a class="checkbox p-0" href="<?php echo e(route('password.request')); ?>">Forgot
                                    Password?</a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="text-end mt-3">
                                    <button class="btn btn-primary btn-block w-100 spinner-btn" type="submit">Sign
                                        in</button>
                                </div>
                                <div class="role-btn mt-3">
                                    <button type="button" class="btn btn-outline-primary btn-block w-100 default-credentials"
                                        data-email="admin@example.com" data-password="123456789">Admin</button>
                                    <button type="button" class="btn btn-outline-primary btn-block w-100 default-credentials"
                                        data-email="user@example.com" data-password="123456789">User</button>
                                </div>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                            $settings['social_login']['google']['google_login_status'] == 1 ||
                            $settings['social_login']['facebook']['facebook_login_status'] == 1): ?>
                            <h6 class="text-muted mt-4 or">Or Sign in with</h6>
                            <div class="login-social social mt-4">
                                <div class="btn-showcase">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['social_login']['google']['google_login_status'])): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings['social_login']['google']['google_login_status'] == 1): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['social_login']['google']['google_client_id']) && isset($settings['social_login']['google']['google_client_secret']) && isset($settings['social_login']['google']['google_redirect_url'])): ?>
                                    <a class="btn btn-light"
                                        href="<?php echo e(route('redirectToProvider', ['provider' => 'google'])); ?>"
                                        target="_blank"><img class="img-fluid"
                                            src="<?php echo e(asset('assets/images/login/google.png')); ?>" alt="">
                                        Google</a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['social_login']['facebook']['facebook_login_status'])): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings['social_login']['facebook']['facebook_login_status'] == 1): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($settings['social_login']['facebook']['facebook_client_id']) && isset($settings['social_login']['facebook']['facebook_client_secret']) && isset($settings['social_login']['facebook']['facebook_redirect_url'])): ?>
                                    <a class="btn btn-light"
                                        href="<?php echo e(route('redirectToProvider', ['provider' => 'facebook'])); ?>"
                                        target="_blank"><img class="img-fluid"
                                            src="<?php echo e(asset('assets/images/login/facebook.png')); ?>"
                                            alt="">
                                        Facebook</a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <p class="mt-4 mb-0 text-center">Don't have account?<a class="ms-2"
                                    href="<?php echo e(route('register')); ?>">Create Account</a></p>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/js/bookmark/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/custom-validation/validation.js')); ?>"></script>
<!-- toastr js -->
<script src="<?php echo e(asset('assets/js/toastr.min.js')); ?>"></script>
<script>
    $(document).ready(function() {
        $(".default-credentials").click(function() {
            $("#email").val("");
            $("#password").val("");
            var email = $(this).data("email");
            $("#email").val(email);
            $("#password").val("123456789");
        });
    });
</script>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings['google_reCaptcha']['status'] == 1 && $settings['google_reCaptcha']['site_key'] != null): ?>
<script src="https://www.google.com/recaptcha/api.js?render=<?php echo e($settings['google_reCaptcha']['site_key']); ?>"></script>
<script type="text/javascript">
    $('#loginForm').submit(function(event) {
        event.preventDefault();
        $('.re-captcha').empty();
        let form = $(this);
        try {
            grecaptcha.execute("<?php echo e($settings['google_reCaptcha']['site_key']); ?>", {
                action: 'login'
            }).then(function(token) {
                if (!token) {
                    throw new Error("Empty reCAPTCHA token");
                }
                form.prepend('<input type="hidden" name="g-recaptcha-response" value="' + token + '">');
                form.unbind('submit').submit();
            });
        } catch (e) {
            toastr.warning("We couldn't verify the reCAPTCHA.");
            setTimeout(function() {
                form.unbind('submit').submit();
            }, 1000);
        }
    });
</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.authentication.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/auth/login.blade.php ENDPATH**/ ?>