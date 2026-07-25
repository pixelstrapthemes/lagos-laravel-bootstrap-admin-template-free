@extends('layouts.authentication.master')

@section('css')
<!-- Toastr css-->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/toastr.min.css') }}">
@endsection


@section('main_content')
@use('App\Helpers\Helpers')
@php
$settings = Helpers::getSettingPageContent();
@endphp
<!-- login page start-->
<div class="container-fluid p-0">
    <div class="row m-0">
        <div class="col-12 p-0">
            <div class="login-card login-dark">
                <div>
                    <div>
                        <a class="logo" href="{{ route('admin.dashboard') }}">
                            <img class="img-fluid for-dark" src="{{ asset($settings['general']['light_logo']) }}"
                                alt="looginpage">
                            <img class="img-fluid for-light" src="{{ asset($settings['general']['dark_logo']) }}"
                                alt="looginpage">
                        </a>
                    </div>
                    <div class="login-main">
                        <form class="theme-form" method="POST" action="{{ route('login') }}" id="loginForm">
                            @csrf
                            <h4>Sign in to account</h4>
                            <p>Enter your email & password to login</p>

                            <div class="form-group">
                                <label class="col-form-label">Email Address</label>
                                <input class="form-control" id="email" value="{{ old('email') }}" type="email"
                                    name="email" autocomplete="email" autofocus placeholder="Enter Your Email">
                                @error('email')
                                <span class="text-danger d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="col-form-label">Password</label>
                                <div class="form-input position-relative">
                                    <input class="form-control" type="password" id="password" name="password"
                                        placeholder="Enter password">
                                    <div class="show-hide"><span class="show"> </span></div>
                                </div>
                                @error('password')
                                <span class="text-danger d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group mb-0 text-end">
                                @if (Route::has('password.request'))
                                <a class="checkbox p-0" href="{{ route('password.request') }}">Forgot
                                    Password?</a>
                                @endif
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
                            @if (
                            $settings['social_login']['google']['google_login_status'] == 1 ||
                            $settings['social_login']['facebook']['facebook_login_status'] == 1)
                            <h6 class="text-muted mt-4 or">Or Sign in with</h6>
                            <div class="login-social social mt-4">
                                <div class="btn-showcase">
                                    @isset($settings['social_login']['google']['google_login_status'])
                                    @if ($settings['social_login']['google']['google_login_status'] == 1)
                                    @if (isset($settings['social_login']['google']['google_client_id']) && isset($settings['social_login']['google']['google_client_secret']) && isset($settings['social_login']['google']['google_redirect_url']))
                                    <a class="btn btn-light"
                                        href="{{ route('redirectToProvider', ['provider' => 'google']) }}"
                                        target="_blank"><img class="img-fluid"
                                            src="{{ asset('assets/images/login/google.png') }}" alt="">
                                        Google</a>
                                    @endif
                                    @endif
                                    @endisset
                                    @isset($settings['social_login']['facebook']['facebook_login_status'])
                                    @if ($settings['social_login']['facebook']['facebook_login_status'] == 1)
                                    @if (isset($settings['social_login']['facebook']['facebook_client_id']) && isset($settings['social_login']['facebook']['facebook_client_secret']) && isset($settings['social_login']['facebook']['facebook_redirect_url']))
                                    <a class="btn btn-light"
                                        href="{{ route('redirectToProvider', ['provider' => 'facebook']) }}"
                                        target="_blank"><img class="img-fluid"
                                            src="{{ asset('assets/images/login/facebook.png') }}"
                                            alt="">
                                        Facebook</a>
                                    @endif
                                    @endif
                                    @endisset
                                </div>
                            </div>
                            @endif
                            <p class="mt-4 mb-0 text-center">Don't have account?<a class="ms-2"
                                    href="{{ route('register') }}">Create Account</a></p>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/bookmark/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/js/custom-validation/validation.js') }}"></script>
<!-- toastr js -->
<script src="{{ asset('assets/js/toastr.min.js') }}"></script>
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
@if ($settings['google_reCaptcha']['status'] == 1 && $settings['google_reCaptcha']['site_key'] != null)
<script src="https://www.google.com/recaptcha/api.js?render={{ $settings['google_reCaptcha']['site_key'] }}"></script>
<script type="text/javascript">
    $('#loginForm').submit(function(event) {
        event.preventDefault();
        $('.re-captcha').empty();
        let form = $(this);
        try {
            grecaptcha.execute("{{ $settings['google_reCaptcha']['site_key'] }}", {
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
@endif
@endsection