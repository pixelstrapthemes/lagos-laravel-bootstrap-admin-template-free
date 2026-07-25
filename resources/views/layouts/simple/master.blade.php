<!DOCTYPE html>
<html lang="en" @if (Route::currentRouteName()=='admin.rtl_layout') dir="rtl" @endif>
@use('App\Helpers\Helpers')
@php
    $settings = Helpers::getSettingPageContent();
@endphp
<head>
    @include('layouts.simple.head')
    @include('layouts.simple.css')
</head>

@switch(Route::currentRouteName())
    @case('admin.box_layout')
    <body class="box-layout"> 
    @break

    @case('admin.rtl_layout')
    <body class="rtl"> 
    @break 

    @case('admin.dark_layout')
    <body class="dark-only"> 
    @break

    @default
    <body>
@endswitch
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
    <div @if(Route::currentRouteName()=='box_layout') class="page-wrapper compact-wrapper box-layout" id="pageWrapper" @else class="page-wrapper compact-wrapper" id="pageWrapper" @endif >

        <div class="page-header row">
            <div class="header-logo-wrapper col-auto">
              <div class="logo-wrapper"><a href="{{ route('admin.dashboard') }}"><img class="img-fluid for-light" src="{{ asset('assets/images/logo/logo.png') }}" alt=""/><img class="img-fluid for-dark" src="{{ asset('assets/images/logo/logo_light.png') }}" alt=""/></a></div>
            </div>
            <div class="header-welcome"> 
              <div class="welcome-title">
                <h4>Welcome!!</h4><img class="img-fluid" src="{{ asset('assets/images/giftools.gif') }}" alt=""/>
              </div>
              <p class="mb-0">Here’s what’s happening with your store today.</p>
            </div>
            <div class="col-4 col-xl-4 page-title">
                @yield('breadcrumb-title')
                <nav>
                <ol class="breadcrumb justify-content-sm-start align-items-center mb-0">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"> <i data-feather="home"> </i></a></li>
                  @yield('breadcrumb-items')
                </ol>
              </nav>
            </div>
            @include('layouts.simple.header')
        </div>

        <div class="page-body-wrapper">
            @include('layouts.simple.sidebar')

            <div @if(Route::currentRouteName()=='checkout') class="page-body checkout" @else class="page-body" @endif>
                @yield('main_content')
            </div>

            @include('layouts.simple.footer')
        </div>
    </div>

    @include('layouts.simple.script')
    @include('admin.inc.alerts')

</body>

</html>
