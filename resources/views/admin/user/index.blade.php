@extends('layouts.simple.master')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
@endsection

@section('breadcrumb-title')
<h4>Users</h4>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item f-w-400">Laravel Example</li>
<li class="breadcrumb-item f-w-400 active">Users</li>
@endsection

@section('main_content')
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <div class="col-xxl-2 col-lg-4 box-col-4">
            <div class="card user-management">
                <div class="card-body bg-primary">
                    <div class="blog-card p-0">
                        <div class="blog-card-content">
                            <div class="blog-tags">
                                <div class="tags-icon">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-task') }}"></use>
                                    </svg>
                                </div>
                                <div class="tag-details">
                                    <h2 class="total-num counter">{{ sprintf("%02d",Spatie\Permission\Models\Role::where('system_reserve',false)->count()) }}</h2>
                                    <p>Total Roles</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 col-lg-8 box-col-8">
            <div class="card">
                <div class="card-header">
                    <h4>Total Users by Role</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="total-num counter">
                                @php
                                $roles= Spatie\Permission\Models\Role::where('system_reserve',false)->latest()->take(7)->get();
                                @endphp
                                <div class="d-flex by-role theme-scrollbar">
                                    @foreach ($roles as $role)
                                    <div>
                                        <div class="total-user bg-light-primary">
                                            <h5> {{ $role->name }} </h5>
                                            <span class="total-num counter">{{ sprintf("%02d",$role->users->count()) }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-4 box-col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="btn-light1-primary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-primary">
                                        <svg class="stroke-icon">
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#user-plus') }}"></use>
                                        </svg>
                                    </div>
                                    <p>User</p>
                                    <a href="{{ route('admin.user.create') }}" class="btn btn-primary">{{ __('Add User') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 tag-card">
                            <div class="btn-light1-secondary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-secondary">
                                        <svg class="stroke-icon">
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-form') }}"></use>
                                        </svg>
                                    </div>
                                    <p>Role</p>
                                    <a href="{{ route('admin.role.create') }}" class="btn btn-secondary">{{ __('Add Role') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive theme-scrollbar">
                    {!! $dataTable->table() !!}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->
@endsection

@section('scripts')
<!-- calendar js-->
<script src="{{ asset('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
{!! $dataTable->scripts() !!}
@endsection