<?php $__env->startSection('css'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/vendors/datatables.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/vendors/date-range-picker/flatpickr.min.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-title'); ?>
<h4>Default Dashboard</h4>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-items'); ?>
<li class="breadcrumb-item f-w-400">Dashboard</li>
<li class="breadcrumb-item f-w-400 active">Default</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main_content'); ?>
<!-- Container-fluid starts-->
<div class="container-fluid default-dashboard">
    <div class="row">
        <div class="col-xxl-4 col-xl-6 col-md-7 box-col-6">
            <div class="card profile-greeting">
                <div class="card-body">
                    <div class="profile-greeting-details">
                        <h3 class="f-w-600">Welcome Back, </h3>
                        <h4 class="txt-secondary f-w-600"><?php echo e(\Illuminate\Support\Str::title(Auth::user()->first_name ?? '')); ?> <?php echo e(\Illuminate\Support\Str::title(Auth::user()->last_name ?? '')); ?></h4>
                        <p>You have completed 40% of your this day! Start a goal & improve result.</p><a
                            class="btn btn-primary" href="<?php echo e(route('admin.dashboard')); ?>" target="_blank">Get Started<i
                                class="fa fa-angle-double-right ms-1"></i></a>
                    </div><img class="img-fluid" src="<?php echo e(asset('assets/images/dashboard/greeting.png')); ?>"
                        alt="">
                </div>
                <div class="shap-block">
                    <div class="rounded-shap"><i></i><i></i><i> </i></div>
                </div>
            </div>
        </div>
        <div class="col-xxl-2 col-xl-4 col-md-5 order-item-1 box-col-5">
            <div class="row">
                <div class="col-md-12 col-sm-6">
                    <div class="card since">
                        <div class="card-body">
                            <div class="customer-card d-flex b-l-primary border-2">
                                <div class="ms-3">
                                    <h3 class="mt-1">Clients</h3>
                                    <h5 class="mt-1">2.536</h5>
                                </div>
                                <div class="dashboard-user bg-light-primary"><span></span>
                                    <svg>
                                        <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#male')); ?>"></use>
                                    </svg>
                                </div>
                            </div>
                            <div class="customers text-center social-group">
                                <ul class="d-flex">
                                    <li class="d-inline-block"><img class="img-30 rounded-circle"
                                            src="<?php echo e(asset('assets/images/dashboard/user/1.png')); ?>" alt=""></li>
                                    <li class="d-inline-block"><img class="img-30 rounded-circle"
                                            src="<?php echo e(asset('assets/images/dashboard/user/2.png')); ?>" alt=""></li>
                                    <li class="d-inline-block"><img class="img-30 rounded-circle"
                                            src="<?php echo e(asset('assets/images/dashboard/user/3.png')); ?>" alt=""></li>
                                    <li class="d-inline-block"><img class="img-30 rounded-circle"
                                            src="<?php echo e(asset('assets/images/dashboard/user/4.png')); ?>" alt=""></li>
                                    <li class="d-inline-block"><img class="img-30 rounded-circle"
                                            src="<?php echo e(asset('assets/images/dashboard/user/5.png')); ?>" alt=""></li>
                                </ul>
                            </div>
                            <div class="customer mt-2"><span class="me-1">
                                    <svg>
                                        <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#arrow-up')); ?>"></use>
                                    </svg></span><span class="font-success me-2">+ 4.6%</span><span>Since last
                                    Week</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-sm-6">
                    <div class="card since">
                        <div class="card-body money">
                            <div class="customer-card d-flex b-l-secondary border-2">
                                <div class="ms-3">
                                    <h3 class="mt-1">Earnings</h3>
                                    <h5 class="mt-1">$6.642</h5>
                                </div>
                                <div class="dashboard-user bg-light-secondary"><span></span>
                                    <svg>
                                        <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#money')); ?>"></use>
                                    </svg>
                                </div>
                            </div>
                            <div class="customer mt-2"><span class="me-1">
                                    <svg>
                                        <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#arrow-up')); ?>"></use>
                                    </svg></span><span class="font-success me-2">+ 3.5%</span><span>Since last
                                    Week</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-height">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Sell Overview</h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" id="userdropdown6" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown6"><a
                                    class="dropdown-item" href="#">Weekly</a><a class="dropdown-item"
                                    href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a></div>
                        </div>
                    </div>
                </div>
                <div class="card-body py-0 ps-0">
                    <div class="monthly-overview" id="monthly-overview"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-5 col-md-6 xl-60 box-col-7">
            <div class="card statistics-card card-height">
                <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                        <h4>Statistical Analysis</h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" id="userdropdown" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false"><i
                                    class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown"><a
                                    class="dropdown-item" href="#">Weekly</a><a class="dropdown-item"
                                    href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body pe-0">
                    <div class="studay-statistics">
                        <ul class="d-flex align-item-center gap-2">
                            <li> <span class="bg-primary"> </span>Web Design</li>
                            <li> <span class="bg-secondary"> </span>Flutter App</li>
                        </ul>
                    </div>
                    <div id="study-statistics"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-7 xl-100 xl-order-1 box-col-12">
            <div class="card">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Order History </h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                    href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a
                                    class="dropdown-item" href="#">Yearly</a></div>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 recent">
                    <div class="table-responsive theme-scrollbar">
                        <table class="table display" id="recent-order" style="width:100%">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </th>
                                    <th>No.</th>
                                    <th>Customer Name</th>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>City</th>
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
                                    <td>1</td>
                                    <td>
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img
                                                    src="<?php echo e(asset('assets/images/dashboard/order/1.png')); ?>"
                                                    alt=""></div>
                                            <div class="flex-grow-1 ms-3"><a href="<?php echo e(route('admin.user_profile')); ?>">
                                                    <h5>Ossim Keter </h5>
                                                </a>
                                                <p>UX Designer</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>#8653</td>
                                    <td>25/1/2024</td>
                                    <td>Sydney</td>
                                    <td>
                                        <button class="btn btn-primary">Pending</button>
                                    </td>
                                    <td>$ 5.538</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>2</td>
                                    <td>
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img
                                                    src="<?php echo e(asset('assets/images/dashboard/order/2.png')); ?>"
                                                    alt=""></div>
                                            <div class="flex-grow-1 ms-3"><a href="<?php echo e(route('admin.user_profile')); ?>">
                                                    <h5>Vent Loren</h5>
                                                </a>
                                                <p>Website Design</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>#6549</td>
                                    <td>10/09/2024</td>
                                    <td>Mecca</td>
                                    <td>
                                        <button class="btn btn-secondary text-white">Cancel</button>
                                    </td>
                                    <td>$ 1.923</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>3</td>
                                    <td>
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img
                                                    src="<?php echo e(asset('assets/images/dashboard/order/3.png')); ?>"
                                                    alt=""></div>
                                            <div class="flex-grow-1 ms-3"><a href="<?php echo e(route('admin.user_profile')); ?>">
                                                    <h5>Fran Loain</h5>
                                                </a>
                                                <p>Web Research</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>#3674</td>
                                    <td>26/11/2024</td>
                                    <td>Kolkata</td>
                                    <td>
                                        <button class="btn btn-warning text-white">Paid</button>
                                    </td>
                                    <td>$ 2.937</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>4</td>
                                    <td>
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img
                                                    src="<?php echo e(asset('assets/images/dashboard/order/4.png')); ?>"
                                                    alt=""></div>
                                            <div class="flex-grow-1 ms-3"><a href="<?php echo e(route('admin.user_profile')); ?>">
                                                    <h5>Lofte Horen</h5>
                                                </a>
                                                <p>Flutter App</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>#9614</td>
                                    <td>22/07/2024</td>
                                    <td>Chicago</td>
                                    <td>
                                        <button class="btn btn-tertiary text-white">Done </button>
                                    </td>
                                    <td>$ 7.938 </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-7 xl-40 box-col-5">
            <div class="card appointment-detail card-height">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Overall Appointment</h4>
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
                    <div class="table-responsive theme-scrollbar">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex"><img class="img-fluid align-top circle"
                                                src="<?php echo e(asset('assets/images/dashboard/appointment/01.png')); ?>"
                                                alt="">
                                            <div class="flex-grow-1"><a href="<?php echo e(route('admin.user_profile')); ?>"><span>Elle
                                                        Abeson</span></a>
                                                <p class="mb-0">5 Hour</p>
                                            </div>
                                            <div class="active-status active-online"></div>
                                        </div>
                                    </td>
                                    <td>10 March </td>
                                    <td class="text-end">
                                        <button class="btn background-light-primary" type="button"
                                            onclick="document.location='<?php echo e(route('admin.user_cards')); ?>'">Pending</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex"><img class="img-fluid align-top circle"
                                                src="<?php echo e(asset('assets/images/dashboard/appointment/02.png')); ?>"
                                                alt="">
                                            <div class="flex-grow-1"><a href="<?php echo e(route('admin.user_profile')); ?>"><span>Anna
                                                        Catmire</span></a>
                                                <p class="mb-0">1 Hour</p>
                                            </div>
                                            <div class="active-status active-busy"></div>
                                        </div>
                                    </td>
                                    <td>25 May </td>
                                    <td class="text-end">
                                        <button class="btn background-light-secondary" type="button"
                                            onclick="document.location='<?php echo e(route('admin.user_cards')); ?>'">Done<i
                                                class="fa fa-check-circle ms-1"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex"><img class="img-fluid align-top circle"
                                                src="<?php echo e(asset('assets/images/dashboard/appointment/03.png')); ?>"
                                                alt="">
                                            <div class="flex-grow-1"><a
                                                    href="<?php echo e(route('admin.user_profile')); ?>"><span>Rachel
                                                        Gren</span></a>
                                                <p class="mb-0">5 Day After</p>
                                            </div>
                                            <div class="active-status active-offline"></div>
                                        </div>
                                    </td>
                                    <td>25 March</td>
                                    <td class="text-end">
                                        <button class="btn background-light-tertiary" type="button"
                                            onclick="document.location='<?php echo e(route('admin.user_cards')); ?>'">Pending</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex"><img class="img-fluid align-top circle"
                                                src="<?php echo e(asset('assets/images/dashboard/appointment/04.png')); ?>"
                                                alt="">
                                            <div class="flex-grow-1"><a href="<?php echo e(route('admin.user_profile')); ?>"><span>Lara
                                                        Dason</span></a>
                                                <p class="mb-0">Now</p>
                                            </div>
                                            <div class="active-status active-online"></div>
                                        </div>
                                    </td>
                                    <td>12 August</td>
                                    <td class="text-end">
                                        <button class="btn background-light-warning" type="button"
                                            onclick="document.location='<?php echo e(route('admin.user_cards')); ?>'">Cancel</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex"><img class="img-fluid align-top circle"
                                                src="<?php echo e(asset('assets/images/dashboard/appointment/05.png')); ?>"
                                                alt="">
                                            <div class="flex-grow-1"><a href="<?php echo e(route('admin.user_profile')); ?>"><span>Lory
                                                        Fentor</span></a>
                                                <p class="mb-0">2 Hour</p>
                                            </div>
                                            <div class="active-status active-offline"></div>
                                        </div>
                                    </td>
                                    <td>06 May</td>
                                    <td class="text-end">
                                        <button class="btn background-light-success" type="button"
                                            onclick="document.location='<?php echo e(route('admin.user_cards')); ?>'">Pending</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-5 xl-50 box-col-6">
            <div class="card sellview-sec card-height">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Monthly Overview</h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                    href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a
                                    class="dropdown-item" href="#">Yearly</a></div>
                        </div>
                    </div>
                </div>
                <div class="card-body py-0">
                    <div id="sell-view"> </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 xl-50 lg-order-1 md-order-1 box-col-6">
            <div class="card our-todolist card-height">
                <div class="card-header pb-0 card-no-border">
                    <div class="header-top">
                        <h4>Activity Timeline</h4>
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
                    <div class="activity-timeline todo-timeline">
                        <div class="d-flex">
                            <div class="activity-line"></div>
                            <div class="activity-dot-primary"></div>
                            <div class="flex-grow-1">
                                <p class="mt-0 todo-font"><span class="font-primary">25-11-2024 </span>Today</p>
                                <div class="d-flex mt-0"><img class="img-fluid img-30"
                                        src="<?php echo e(asset('assets/images/dashboard/todo.png')); ?>" alt="">
                                    <div class="flex-grow-1">
                                        <h5>New Order $6348</h5>
                                        <p class="mb-0">Update New Product Pdf And Delivery Product</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="activity-dot-secondary"></div>
                            <div class="flex-grow-1">
                                <p class="mt-0 todo-font"><span class="font-primary">25-11-2024 </span>Today<span
                                        class="badge badge-primary ms-2">New</span></p>
                                <h5>Sade just like your product</h5>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="activity-dot-primary"></div>
                            <div class="flex-grow-1">
                                <p class="mt-0 todo-font"><span class="font-primary">25-11-2024 </span>Today</p>
                                <h5>Vent Loren just like your product</h5>
                                <p class="mb-0">Design and style should work making you look good and feel good
                                    without lot of effort.</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="activity-dot-primary"></div>
                            <div class="flex-grow-1">
                                <p class="mt-0 todo-font"><span class="font-primary">25-11-2024 </span>Today</p>
                                <h5>Take Our Client Meeting</h5>
                                <p class="mb-0">Hosting an effective client meeting.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-7 box-col-12">
            <div class="card revenue-card">
                <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                        <h4>Product Revenue</h4>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" id="userdropdown15" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false"><i
                                    class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown15"><a
                                    class="dropdown-item" href="#">Weekly</a><a class="dropdown-item"
                                    href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body sales-product pt-0">
                    <div class="table-responsive theme-scrollbar">
                        <table class="table display" id="sale-product" style="width:100%">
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
                                    <th>Amount</th>
                                    <th>Sold</th>
                                    <th>Progressbar</th>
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
                                            <div class="flex-shrink-0"><img
                                                    src="<?php echo e(asset('assets/images/dashboard/product/1.png')); ?>"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1"><a href="<?php echo e(route('admin.list_products')); ?>">
                                                    <h5>Light sensor Lamp</h5>
                                                </a></div>
                                        </div>
                                    </td>
                                    <td>25 Aug 2024</td>
                                    <td> $ 5.938</td>
                                    <td> 50.93%</td>
                                    <td>
                                        <div class="progress progress-striped-primary b-r-2">
                                            <div class="progress-bar" role="progressbar" style="width: 60%"
                                                aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0"><img
                                                    src="<?php echo e(asset('assets/images/dashboard/product/2.png')); ?>"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1"><a href="<?php echo e(route('admin.list_products')); ?>">
                                                    <h5>Sony Bluetooth </h5>
                                                </a></div>
                                        </div>
                                    </td>
                                    <td>10 Mar 2024</td>
                                    <td> $ 5.937</td>
                                    <td> 25.52%</td>
                                    <td>
                                        <div class="progress progress-striped-secondary b-r-2">
                                            <div class="progress-bar" role="progressbar" style="width: 50%"
                                                aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0"><img
                                                    src="<?php echo e(asset('assets/images/dashboard/product/3.png')); ?>"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1"><a href="<?php echo e(route('admin.list_products')); ?>">
                                                    <h5>Watch series </h5>
                                                </a></div>
                                        </div>
                                    </td>
                                    <td>10 Jun 2024</td>
                                    <td> $ 3.256</td>
                                    <td> 56.12%</td>
                                    <td>
                                        <div class="progress progress-striped-warning b-r-2">
                                            <div class="progress-bar" role="progressbar" style="width: 50%"
                                                aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0"><img
                                                    src="<?php echo e(asset('assets/images/dashboard/product/4.png')); ?>"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1"><a href="<?php echo e(route('admin.list_products')); ?>">
                                                    <h5>Macbook Pro </h5>
                                                </a></div>
                                        </div>
                                    </td>
                                    <td>21 Oct 2024</td>
                                    <td> $ 6.538</td>
                                    <td> 23.41%</td>
                                    <td>
                                        <div class="progress progress-striped-tertiary b-r-2">
                                            <div class="progress-bar" role="progressbar" style="width: 80%"
                                                aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0"><img
                                                    src="<?php echo e(asset('assets/images/dashboard/product/5.png')); ?>"
                                                    alt="">
                                            </div>
                                            <div class="flex-grow-1"><a href="<?php echo e(route('admin.list_products')); ?>">
                                                    <h5>I phone Pro max</h5>
                                                </a></div>
                                        </div>
                                    </td>
                                    <td>10 Nov 2024</td>
                                    <td> $ 1.258</td>
                                    <td> 14.34%</td>
                                    <td>
                                        <div class="progress progress-striped-primary b-r-2">
                                            <div class="progress-bar" role="progressbar" style="width: 50%"
                                                aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-5 col-xl-8 col-md-6 box-col-7">
            <div class="beyo-line row card-height">
                <div class="beyoline-header bg-light-primary">
                    <div id="beyo-line"></div>
                </div>
                <div class="beyo-detail">
                    <h4>Exploring Boundaries <span class="badge badge-primary">4 hours ago</span></h4>
                    <p>One of the world's most finest, young surf srars, Kanoa lgarashi.</p>
                    <div class="date-history">
                        <ul>
                            <li><img class="img-fluid" src="<?php echo e(asset('assets/images/dashboard/beyond-line/1.png')); ?>"
                                    alt=""></li>
                            <li><img class="img-fluid" src="<?php echo e(asset('assets/images/dashboard/beyond-line/2.png')); ?>"
                                    alt=""></li>
                            <li><img class="img-fluid" src="<?php echo e(asset('assets/images/dashboard/beyond-line/3.png')); ?>"
                                    alt=""></li>
                            <li><img class="img-fluid" src="<?php echo e(asset('assets/images/dashboard/beyond-line/4.png')); ?>"
                                    alt=""></li>
                            <li>
                                <h2>+ 255</h2>
                            </li>
                        </ul>
                        <div class="date-lable">
                            <h3 class="float-end">15</h3>
                            <p class="float-end">January</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/js/chart/apex-chart/apex-chart.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/chart/apex-chart/stock-prices.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/chart/apex-chart/moment.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/notify/bootstrap-notify.min.js')); ?>"></script>
<!-- calendar js-->
<script src="<?php echo e(asset('assets/js/dashboard/default.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/notify/index.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/datatable/datatables/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/datatable/datatables/datatable.custom.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/datatable/datatables/datatable.custom1.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/datepicker/date-range-picker/moment.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/datepicker/date-range-picker/datepicker-range-custom.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/typeahead/handlebars.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/typeahead/typeahead.bundle.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/typeahead/typeahead.custom.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/typeahead-search/handlebars.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/typeahead-search/typeahead-custom.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/height-equal.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/animation/wow/wow.min.js')); ?>"></script>
<script>
    new WOW().init();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.simple.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/dashboards/default_dashboard.blade.php ENDPATH**/ ?>