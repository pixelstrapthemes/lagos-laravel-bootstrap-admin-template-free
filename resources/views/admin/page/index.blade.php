@extends('layouts.simple.master')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
@endsection

@section('breadcrumb-title')
<h4>Pages</h4>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item f-w-400">Laravel Example</li>
<li class="breadcrumb-item f-w-400 active">Pages</li>
@endsection

@section('main_content')
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-end">
                    <a href="{{ route('admin.page.create') }}" class="btn btn-primary">{{ __('Add Page') }}</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive theme-scrollbar">
                        {!! $dataTable->table() !!}
                    </div>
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