@extends('layouts.simple.master')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
@endsection

@section('breadcrumb-title')
<h4>Roles</h4>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item f-w-400">Laravel Example</li>
<li class="breadcrumb-item f-w-400 active">Roles</li>
@endsection

@section('main_content')
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <div class="col-xxl-6 box-col-6">
            <div class="card role-management">
                <div class="card-body bg-primary">
                    <div class="blog-card">
                        <div class="blog-card-content">
                            <div class="role-details">
                                <div class="role-profile">
                                    @php
                                    $image = Auth::user()->getFirstMedia('image');
                                    @endphp
                                    @isset($image)
                                    <img src="{{ $image->getUrl() }}" alt="Ticket-star">
                                    @else
                                    <img src="{{ asset('assets/images/avtar/3.jpg') }}" alt="Ticket-star">
                                    @endisset
                                </div>
                                <div class="role-profile-details">
                                    <h3>Welcome back {{ \Illuminate\Support\Str::title(Auth::user()->first_name ?? '') }} {{ \Illuminate\Support\Str::title(Auth::user()->last_name ?? '') }}!</h3>
                                </div>
                            </div>
                            <div class="divider-h-line"></div>
                            <div class="blog-tags">
                                <div class="tags-icon">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#multi-user') }}"></use>
                                    </svg>
                                </div>
                                <div class="tag-details">
                                    <h2 class="total-num counter">{{ sprintf("%02d",\App\Models\User::where('system_reserve',false)->count()) }}</h2>
                                    <p>Total Users</p>
                                </div>
                            </div>
                        </div>
                        <div class="blog-card-image">
                            <img src="{{ asset('assets/images/user-management.png') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 box-col-6">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="btn-light1-primary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-primary">
                                        <svg class="stroke-icon">
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-form') }}"></use>
                                        </svg>
                                    </div>
                                    <p>Role</p>
                                    <a href="{{ route('admin.role.create') }}" class="btn btn-primary">{{ __('Add Role') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 tag-card">
                            <div class="btn-light1-secondary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-secondary">
                                        <svg class="stroke-icon">
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#user-plus') }}"></use>
                                        </svg>
                                    </div>
                                    <p>User</p>
                                    <a href="{{ route('admin.user.create') }}" class="btn btn-secondary">{{ __('Add User') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Zero Configuration  Starts-->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body row">
                <div class="table-responsive theme-scrollbar">
                    {!! $dataTable->table() !!}
                </div>
            </div>
        </div>
        <!-- Zero Configuration  Ends-->
    </div>
</div>
<!-- Container-fluid Ends-->
@endsection

@section('scripts')
<!-- calendar js-->
<script src="{{ asset('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
{!! $dataTable->scripts() !!}
@endsection