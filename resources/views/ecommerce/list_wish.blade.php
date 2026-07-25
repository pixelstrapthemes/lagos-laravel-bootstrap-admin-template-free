@extends('layouts.simple.master')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
@endsection

@section('breadcrumb-title')
    <h4>Wishlist</h4>
@endsection

@section('breadcrumb-items')
    <li class="breadcrumb-item f-w-400">Ecommerce</li>
    <li class="breadcrumb-item f-w-400 active">Wishlist</li>
@endsection

@section('main_content')
    <!-- Container-fluid starts -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Wishlist</h4>
                    </div>
                    <div class="card-body">
                        <div class="row g-sm-4 g-3">
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-6.png') }}" alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Women Top</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-5.png') }}" alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Denim Jacket</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-4.png') }}" alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Cyclamen </a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-3.png') }}" alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Men T-shirt</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-2.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Woman T-shirt</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-1.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">White T-shirt</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-1.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">White T-shirt</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-6.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Women Top</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-5.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Denim Jacket</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-4.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Cyclamen</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-3.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Men T-shirt</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-3.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Men T-shirt</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-2.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Woman T-shirt</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-6.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Women Top</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="prooduct-details-box">
                                    <div class="d-flex"><img class="align-self-center img-fluid img-60"
                                            src="{{ asset('assets/images/ecommerce/product-table-5.png') }}"
                                            alt="#">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="product-name">
                                                <h6><a href="#">Denim Jacket</a></h6>
                                            </div>
                                            <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                    class="fa fa-star"></i></div>
                                            <div class="price d-flex border-0 p-0">
                                                <div class="text-muted me-2">Price</div>: 210$
                                            </div>
                                            <div class="avaiabilty">
                                                <div class="text-success">In stock</div>
                                            </div><a class="btn btn-primary btn-xs" href="#">Move to Cart </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    <script src="{{ asset('assets/js/datatable/datatables/datatable.custom.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip-init.js') }}"></script>
@endsection
