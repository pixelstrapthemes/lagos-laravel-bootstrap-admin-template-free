@extends('layouts.simple.master')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/range-slider.css') }}">
@endsection

@section('breadcrumb-title')
<h4>Ecommerce Dashboard</h4>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item f-w-400">Dashboard</li>
<li class="breadcrumb-item f-w-400 active">Ecommerce</li>
@endsection

@section('main_content')
<!-- Container-fluid starts-->
<div class="container-fluid dashboard-2">
    <div class="row">
        <div class="col-xl-3 col-sm-6">
            <div class="card total-sales">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 box-col-12 ecommerce-chart-data">
                            <div class="d-flex"> <span>
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#Revenue') }}"></use>
                                    </svg></span>
                                <div class="flex-shrink-0">
                                    <h4>$25,456</h4>
                                    <h6>Total Revenue </h6>
                                    <div class="arrow-chart">
                                        <svg>
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#arrow-chart-up') }}"></use>
                                        </svg>
                                        <h5 class="font-success">+45%</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 p-0 ecommerce-chart">
                            <div class="earning-chart" id="earning-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card total-sales">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 box-col-12 ecommerce-chart-data">
                            <div class="d-flex up-sales"><span>
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#Sales') }}"></use>
                                    </svg></span>
                                <div class="flex-shrink-0">
                                    <h4>20k USD</h4>
                                    <h6>Total Sales</h6>
                                    <div class="arrow-chart">
                                        <svg>
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#arrow-chart') }}"></use>
                                        </svg>
                                        <h5 class="font-danger">-10%</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 p-0 ecommerce-chart">
                            <div class="sales-chart" id="sales-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card total-sales">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 box-col-12 ecommerce-chart-data">
                            <div class="d-flex total-customer"><span>
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#Customer') }}"></use>
                                    </svg></span>
                                <div class="flex-shrink-0">
                                    <h4>50,863</h4>
                                    <h6>All Customer</h6>
                                    <div class="arrow-chart">
                                        <svg>
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#arrow-chart') }}"></use>
                                        </svg>
                                        <h5 class="font-danger">-15%</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 p-0 ecommerce-chart">
                            <div class="customer-chart" id="total-customer-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card total-sales">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 box-col-12 ecommerce-chart-data">
                            <div class="d-flex total-product"><span>
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#Product') }}"></use>
                                    </svg></span>
                                <div class="flex-shrink-0">
                                    <h4>56,491</h4>
                                    <h6>Total Product</h6>
                                    <div class="arrow-chart">
                                        <svg>
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#arrow-chart-up') }}"></use>
                                        </svg>
                                        <h5 class="font-success">+30%</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 p-0 ecommerce-chart">
                            <div class="total-product-chart" id="total-product-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-7 box-col-12">
            <div class="card best-seller card-height">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Gross Sales </h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                    href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a
                                    class="dropdown-item" href="#">Yearly</a></div>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive theme-scrollbar">
                        <table class="table display" id="total-sold" style="width:100%">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </th>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Product</th>
                                    <th>Country</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0"><img class="img-fluid"
                                                    src="{{ asset('assets/images/dashboard-2/dash-2/01.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1"><span class="f-14 f-w-600"> <a
                                                        href="{{ route('admin.user_profile') }}">Anna Catmire</a></span>
                                                <p class="mb-0">2024</p>
                                            </div>
                                            <div class="active-status active-online"></div>
                                        </div>
                                    </td>
                                    <td>10 August</td>
                                    <td>Watch</td>
                                    <td> <i class="flag-icon flag-icon-gb"></i></td>
                                    <td> <span>$56,764</span></td>
                                    <td> <span>Success</span><i class="fa fa-check-circle f-14"></i></td>
                                    <td><span> <a href="{{ route('admin.edit_profile') }}">Edit</a></span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center"><img class="img-fluid"
                                                src="{{ asset('assets/images/dashboard-2/dash-2/02.png') }}"
                                                alt="">
                                            <div class="flex-grow-1"><span class="f-14 f-w-600"> <a
                                                        href="{{ route('admin.user_profile') }}">Laura Dason</a></span>
                                                <p class="mb-0">2024</p>
                                            </div>
                                            <div class="active-status active-online"></div>
                                        </div>
                                    </td>
                                    <td>15 Sept</td>
                                    <td>Electronics</td>
                                    <td> <i class="flag-icon flag-icon-us"></i></td>
                                    <td> <span>$56,845</span></td>
                                    <td> <span>Success</span><i class="fa fa-check-circle f-14"></i></td>
                                    <td> <span><a href="{{ route('admin.edit_profile') }}">Edit</a></span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center"><img class="img-fluid"
                                                src="{{ asset('assets/images/dashboard-2/dash-2/03.png') }}"
                                                alt="">
                                            <div class="flex-grow-1"><span class="f-14 f-w-600"> <a
                                                        href="{{ route('admin.user_profile') }}">Rachel Gree</a></span>
                                                <p class="mb-0">2024</p>
                                            </div>
                                            <div class="active-status active-online"></div>
                                        </div>
                                    </td>
                                    <td>10 March</td>
                                    <td>Shoes</td>
                                    <td> <i class="flag-icon flag-icon-za"></i></td>
                                    <td> <span>$96,658</span></td>
                                    <td> <span>Success</span><i class="fa fa-check-circle f-14"></i></td>
                                    <td> <span> <a href="{{ route('admin.edit_profile') }}">Edit</a></span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center"><img class="img-fluid"
                                                src="{{ asset('assets/images/dashboard-2/dash-2/04.png') }}"
                                                alt="">
                                            <div class="flex-grow-1"><span class="f-14 f-w-600"> <a
                                                        href="{{ route('admin.user_profile') }}">Polly Meery</a></span>
                                                <p class="mb-0">2024</p>
                                            </div>
                                            <div class="active-status active-online"></div>
                                        </div>
                                    </td>
                                    <td>25 May</td>
                                    <td>Clothes</td>
                                    <td> <i class="flag-icon flag-icon-at"></i></td>
                                    <td> <span>$65,874</span></td>
                                    <td> <span>Success</span><i class="fa fa-check-circle f-14"></i></td>
                                    <td> <span> <a href="{{ route('admin.edit_profile') }}">Edit</a></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-5 col-md-6 box-col-6">
            <div class="card sales-summary card-height">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Order Activity </h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                    href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a
                                    class="dropdown-item" href="#">Yearly</a></div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-2 pb-0">
                    <div class="medium-chart">
                        <div class="recent-chart" id="recent-chart"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-4 col-md-6 box-col-6">
            <div class="card categories-card">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Core Categories </h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                    href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a
                                    class="dropdown-item" href="#">Yearly</a></div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="categories-chart">
                        <div id="categories"></div>
                        <ul>
                            <li>
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-2"><span class="bg-primary"></span></div>
                                    <div class="flex-grow-1">
                                        <h4>50%</h4>
                                        <h6>Groceries</h6>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-2"><span class="bg-secondary"></span></div>
                                    <div class="flex-grow-1">
                                        <h4>30%</h4>
                                        <h6>Cloths Trends</h6>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-2"><span class="bg-warning"></span></div>
                                    <div class="flex-grow-1">
                                        <h4>20%</h4>
                                        <h6>Crockery</h6>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-5 col-xl-7 box-col-7">
            <div class="card product-card card-height">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Trending Product </h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                    href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a
                                    class="dropdown-item" href="#">Yearly</a></div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex">
                        <div class="card-product"> <a href="{{ route('admin.product') }}"> <span> <img
                                        src="{{ asset('assets/images/dashboard-2/product/6.png') }}"
                                        alt=""></span><span class="badge badge-primary">Hot</span>
                                <div class="details-product">
                                    <h5>Men's Green Jacket</h5>
                                    <ul>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star-o"></i></li>
                                    </ul>
                                    <div class="price-product">$24.00
                                        <del>$30.00</del>
                                    </div>
                                </div>
                            </a></div>
                        <div class="card-product"> <a href="{{ route('admin.product') }}"> <span> <img
                                        src="{{ asset('assets/images/dashboard-2/product/5.png') }}"
                                        alt=""></span>
                                <div class="details-product">
                                    <h5>Full Sleeve Women Top</h5>
                                    <ul>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star-half-o"></i></li>
                                    </ul>
                                    <div class="price-product">$20.00
                                        <del>$25.00</del>
                                    </div>
                                </div>
                            </a></div>
                        <div class="card-product"> <a href="{{ route('admin.product') }}"> <span> <img
                                        src="{{ asset('assets/images/dashboard-2/product/4.png') }}"
                                        alt=""></span><span class="badge badge-secondary">50%</span>
                                <div class="details-product">
                                    <h5>Women's Yellow top</h5>
                                    <ul>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                        <li> <i class="fa fa-star"></i></li>
                                    </ul>
                                    <div class="price-product">$25.00
                                        <del>$35.00 </del>
                                    </div>
                                </div>
                            </a></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-md-5 col-sm-6 box-col-5">
            <div class="card weekend-view card-height">
                <div class="card-body">
                    <div class="inner-bg"></div>
                    <div class="img-wrapper"> <img class="img-fluid"
                            src="{{ asset('assets/images/dashboard-2/headphone.png') }}" alt="headphone"></div>
                    <div class="product-detail">
                        <h3>Special Weekend Offer</h3>
                        <h5>Upto 70% Off Discount</h5><a class="btn" href="{{ route('admin.list_products') }}">View
                            More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 col-xl-5 col-md-7 col-sm-6 box-col-5">
            <div class="card total-profit-chart overflow-hidden">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Net Income</h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                    href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a
                                    class="dropdown-item" href="#">Yearly </a></div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="profit-goal">
                        <h4>$56,365.65 <span class="badge badge-secondary ms-3">New</span></h4>
                        <p>Net Income </p>
                    </div>
                    <div id="total-profit"></div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 col-xl-7 box-col-7">
            <div class="card">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Open Invoices</h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                    href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a
                                    class="dropdown-item" href="#">Yearly</a></div>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 open-invoice">
                    <div class="table-responsive theme-scrollbar">
                        <table class="table display" id="invoice" style="width:100%">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </th>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>FV 00012/05/2024</td>
                                    <td>
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img
                                                    src="{{ asset('assets/images/dashboard-2/user/16.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1 ms-3"><a href="{{ route('admin.list_products') }}">
                                                    <h6>Walter Reuter</h6><span>walter.reuter@gmail.com</span>
                                                </a></div>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-primary">Paid</button>
                                    </td>
                                    <td>$5,654.00</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>FV 00009/10/2024</td>
                                    <td>
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img
                                                    src="{{ asset('assets/images/dashboard-2/user/17.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1 ms-3"><a href="{{ route('admin.list_products') }}">
                                                    <h6>Selena Waner</h6><span>selena.waner@gmail.com</span>
                                                </a></div>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-secondary">Overdue</button>
                                    </td>
                                    <td>$2,942.00</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>FV 00025/04/2024</td>
                                    <td>
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img
                                                    src="{{ asset('assets/images/dashboard-2/user/18.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1 ms-3"><a href="{{ route('admin.list_products') }}">
                                                    <h6>Fran Loain</h6><span>fran.loain@gmail.com</span>
                                                </a></div>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-warning">Unpaid</button>
                                    </td>
                                    <td>$3,753.00</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>FV 00002/11/2024</td>
                                    <td>
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img
                                                    src="{{ asset('assets/images/dashboard-2/user/19.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1 ms-3"><a href="{{ route('admin.list_products') }}">
                                                    <h6>Wilson Smith</h6><span>wilson.smith@gmail.com</span>
                                                </a></div>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-info">Paid</button>
                                    </td>
                                    <td>$5,365.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->
@endsection

@section('scripts')
<script src="{{ asset('assets/js/chart/apex-chart/apex-chart.js') }}"></script>
<script src="{{ asset('assets/js/chart/apex-chart/stock-prices.js') }}"></script>
<script src="{{ asset('assets/js/chart/apex-chart/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/notify/bootstrap-notify.min.js') }}"></script>
<!-- calendar js-->
<script src="{{ asset('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatables/datatable.custom.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatables/datatable.custom1.js') }}"></script>
<script src="{{ asset('assets/js/range-slider/ion.rangeSlider.min.js') }}"></script>
<script src="{{ asset('assets/js/range-slider/rangeslider-script.js') }}"></script>
<script src="{{ asset('assets/js/typeahead/handlebars.js') }}"></script>
<script src="{{ asset('assets/js/typeahead/typeahead.bundle.js') }}"></script>
<script src="{{ asset('assets/js/typeahead/typeahead.custom.js') }}"></script>
<script src="{{ asset('assets/js/typeahead-search/handlebars.js') }}"></script>
<script src="{{ asset('assets/js/typeahead-search/typeahead-custom.js') }}"></script>
<script src="{{ asset('assets/js/dashboard/dashboard_2.js') }}"></script>
<script src="{{ asset('assets/js/height-equal.js') }}"></script>
<script src="{{ asset('assets/js/animation/wow/wow.min.js') }}"></script>
<script>
    new WOW().init();
</script>
@endsection