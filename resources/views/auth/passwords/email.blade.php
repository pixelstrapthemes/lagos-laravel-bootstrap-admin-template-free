@extends('layouts.authentication.master')

@section('css')
@endsection

@section('main_content')
    @use('App\Helpers\Helpers')
    @php
        $settings = Helpers::getSettingPageContent();
    @endphp
    <!-- loader starts-->
    <div class="loader-wrapper">
        <div class="theme-loader">
            <div class="loader-p"></div>
        </div>
    </div>
    <!-- loader ends-->
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="arrow-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-12">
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
                                @if (session('status'))
                                    <div class="alert alert-primary p-2" role="alert">
                                        {{ session('status') }}
                                    </div>
                                @endif
                                <form class="theme-form" method="POST" action="{{ route('password.email') }}"
                                    id="resetPasswordLinkForm">
                                    @csrf
                                    <h4>Reset Password</h4>
                                    <div class="form-group">
                                        <label class="col-form-label">Email Address</label>
                                        <div class="form-input position-relative">
                                            <input id="email" type="email" class="form-control" name="email"
                                                value="{{ old('email') }}" placeholder="Enter Your Email"
                                                autocomplete="email" autofocus>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div>
                                            <button class="btn btn-primary mt-2 spinner-btn" type="submit"
                                                style="inline-size: -webkit-fill-available;">Send Password Reset
                                                Link</button>
                                        </div>
                                    </div>
                                    <a href="{{ route('login') }}" class="text-center">
                                        <p><i class="fa fa-long-arrow-left"></i>
                                            Back to Login Page</p>
                                    </a>
                                </form>
                            </div>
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
@endsection
