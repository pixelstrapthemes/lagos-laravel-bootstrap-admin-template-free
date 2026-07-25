@extends('layouts.simple.master')

@section('css')
@endsection

@section('breadcrumb-title')
<h4>Blog Grids</h4>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item f-w-400">Blog</li>
<li class="breadcrumb-item f-w-400 active">Blog Grids</li>
@endsection

@section('main_content')
<!-- Container-fluid starts-->
<div class="container-fluid blog-grid-page">
    <div class="row">
        <div class="col-xxl-9 col-xl-8 box-col-12">
            <div class="row">
                <div class="col-xxl-4 col-xl-6 col-lg-4 col-sm-6">
                    <div class="card grid-cards">
                        <div class="card-header p-0 border-0"><img class="img-fluid"
                                src="{{ asset('assets/images/blog/grid-1.jpg') }}" alt=""></div>
                        <div class="card-body">
                            <div class="d-flex gap-2 align-items-center">
                                <div class="flex-shrink-0"><img class="img-fluid"
                                        src="{{ asset('assets/images/blog/about/1.png') }}" alt="avatar"></div>
                                <div class="flex-grow-1">
                                    <h6>Erin M. Baker</h6>
                                    <p class="mb-0">Feb 6,2024</p>
                                </div><i class="fa fa-ellipsis-v"></i>
                            </div>
                            <h5>Mobile App Development</h5>
                            <p>Mobile Simple log in – logging in to your website is easyThey have added a dedicated
                                login page inside the app.<a class="font-danger mx-1" href="{{ route('admin.blog_details') }}">Read
                                    more...</a></p>
                            <ul class="d-flex gap-3 justify-content-between">
                                <li>8k views</li>
                                <li class="blog-like">
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#blog-heart') }}"></use>
                                    </svg>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-6 col-lg-4 col-sm-6">
                    <div class="card grid-cards">
                        <div class="card-header p-0 border-0"><img class="img-fluid"
                                src="{{ asset('assets/images/blog/grid-2.jpg') }}" alt=""></div>
                        <div class="card-body">
                            <div class="d-flex gap-2 align-items-center">
                                <div class="flex-shrink-0"><img class="img-fluid"
                                        src="{{ asset('assets/images/blog/about/2.png') }}" alt="avatar"></div>
                                <div class="flex-grow-1">
                                    <h6>Amy A. Servants</h6>
                                    <p class="mb-0">Feb 2,2024</p>
                                </div><i class="fa fa-ellipsis-v"></i>
                            </div>
                            <h5>Publish Policy</h5>
                            <p>The new rules classify companies with more than 45 million users as very.The laptop
                                visible with some text and icons on it.<a class="font-danger mx-1"
                                    href="{{ route('admin.blog_details') }}">Read more...</a></p>
                            <ul class="d-flex gap-3 justify-content-between">
                                <li>2k views</li>
                                <li class="blog-like">
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#blog-heart') }}"></use>
                                    </svg>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-6 col-lg-4 col-sm-6">
                    <div class="card grid-cards">
                        <div class="card-header p-0 border-0"><img class="img-fluid"
                                src="{{ asset('assets/images/blog/grid-3.jpg') }}" alt=""></div>
                        <div class="card-body">
                            <div class="d-flex gap-2 align-items-center">
                                <div class="flex-shrink-0"><img class="img-fluid"
                                        src="{{ asset('assets/images/blog/about/3.png') }}" alt="avatar"></div>
                                <div class="flex-grow-1">
                                    <h6>Jackie M. Martin</h6>
                                    <p class="mb-0">Feb 9,2024</p>
                                </div><i class="fa fa-ellipsis-v"></i>
                            </div>
                            <h5>Cozy Workspace</h5>
                            <p>The image is designed to convey a sense of comfort and warmth, as seen from the soft
                                lighting and the cozy wooden.<a class="font-danger mx-1" href="{{ route('admin.blog_details') }}">Read
                                    more...</a></p>
                            <ul class="d-flex gap-3 justify-content-between">
                                <li>12k views</li>
                                <li class="blog-like">
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#blog-heart') }}"></use>
                                    </svg>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-6 col-lg-4 col-sm-6">
                    <div class="card grid-cards">
                        <div class="card-header p-0 border-0"><img class="img-fluid"
                                src="{{ asset('assets/images/blog/grid-4.jpg') }}" alt=""></div>
                        <div class="card-body">
                            <div class="d-flex gap-2 align-items-center">
                                <div class="flex-shrink-0"><img class="img-fluid"
                                        src="{{ asset('assets/images/blog/about/4.png') }}" alt="avatar"></div>
                                <div class="flex-grow-1">
                                    <h6>Mary S. Jelks</h6>
                                    <p class="mb-0">Jan 25,2024</p>
                                </div><i class="fa fa-ellipsis-v"></i>
                            </div>
                            <h5>Take the stress out of code</h5>
                            <p>Are you wondering how to get a text short code and get start with reaching your customers
                                in new SMS into steps.<a class="font-danger mx-1" href="{{ route('admin.blog_details') }}">Read
                                    more...</a></p>
                            <ul class="d-flex gap-3 justify-content-between">
                                <li>5k views</li>
                                <li class="blog-like">
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#blog-heart') }}"></use>
                                    </svg>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-6 col-lg-4 col-sm-6">
                    <div class="card grid-cards">
                        <div class="card-header p-0 border-0"><img class="img-fluid"
                                src="{{ asset('assets/images/blog/grid-5.jpg') }}" alt=""></div>
                        <div class="card-body">
                            <div class="d-flex gap-2 align-items-center">
                                <div class="flex-shrink-0"><img class="img-fluid"
                                        src="{{ asset('assets/images/blog/about/5.png') }}" alt="avatar"></div>
                                <div class="flex-grow-1">
                                    <h6>Kathe W. Williams</h6>
                                    <p class="mb-0">Jan 5,2024</p>
                                </div><i class="fa fa-ellipsis-v"></i>
                            </div>
                            <h5>Myths about code</h5>
                            <p>All of the paragraphs in the are written by humans. thought about to generate the
                                paragraph, but they weren't very.<a class="font-danger mx-1"
                                    href="{{ route('admin.blog_details') }}">Read more...</a></p>
                            <ul class="d-flex gap-3 justify-content-between">
                                <li>4k views</li>
                                <li class="blog-like">
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#blog-heart') }}"></use>
                                    </svg>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-6 col-lg-4 col-sm-6">
                    <div class="card grid-cards">
                        <div class="card-header p-0 border-0"><img class="img-fluid"
                                src="{{ asset('assets/images/blog/grid-6.jpg') }}" alt=""></div>
                        <div class="card-body">
                            <div class="d-flex gap-2 align-items-center">
                                <div class="flex-shrink-0"><img class="img-fluid"
                                        src="{{ asset('assets/images/blog/about/6.png') }}" alt="avatar"></div>
                                <div class="flex-grow-1">
                                    <h6>Anna G. Proas</h6>
                                    <p class="mb-0">Dec 31, 2024</p>
                                </div><i class="fa fa-ellipsis-v"></i>
                            </div>
                            <h5>Old School Coded</h5>
                            <p>Particular I learned about our mental and physical limits,the nature of stress and
                                anxiety, and most importantly.<a class="font-danger mx-1"
                                    href="{{ route('admin.blog_details') }}">Read more...</a></p>
                            <ul class="d-flex gap-3 justify-content-between">
                                <li>11k views</li>
                                <li class="blog-like">
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#blog-heart') }}"></use>
                                    </svg>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header pb-0 border-0">
                            <h4>Latest News and Trends</h4>
                        </div>
                        <div class="card-body">
                            <div class="row gy-3">
                                <div class="col-xxl-6 col-xl-12 col-md-6">
                                    <div class="blog-card">
                                        <h5>Top Men’s Fashion Trends From Spring</h5>
                                        <p>Offer budget-friendly alternatives and shopping tips for men who want to stay
                                            on-trend without breaking the bank, such as shopping at thrift stores or
                                            opting for affordable brands.</p>
                                        <div class="post-social">
                                            <ul class="d-flex align-items-center">
                                                <li class="bg-light-primary txt-primary">25 May 2024</li>
                                                <li class="bg-light-secondary txt-secondary"><i
                                                        class="fa fa-user mx-1"></i>Admin</li>
                                                <li class="bg-light-info txt-info"><i
                                                        class="fa fa-comments mx-1"></i>10 Comments</li>
                                            </ul>
                                        </div><a class="btn" href="{{ route('admin.blog_details') }}">View more<i
                                                class="fa fa-long-arrow-right"></i></a>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-md-6">
                                    <div class="blog-card">
                                        <h5>Spicy Crispy Chicken Burger Recipe</h5>
                                        <p>Share tips for meal prepping burger components ahead of time, such as
                                            preparing the chicken patties in advance or making extra sauce for later
                                            use, provide tips for the perfect crispy chicken.</p>
                                        <div class="post-social">
                                            <ul class="d-flex align-items-center">
                                                <li class="bg-light-primary txt-primary">15 July 2024</li>
                                                <li class="bg-light-secondary txt-secondary"><i
                                                        class="fa fa-user mx-1"></i>Admin</li>
                                                <li class="bg-light-info txt-info"><i
                                                        class="fa fa-comments mx-1"></i>11 Comments</li>
                                            </ul>
                                        </div><a class="btn" href="{{ route('admin.blog_details') }}">View more<i
                                                class="fa fa-long-arrow-right"></i></a>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-md-6">
                                    <div class="blog-card">
                                        <h5>Headsets Are Better if You’re Playing Game</h5>
                                        <p>Explain how headsets with surround sound capabilities improve spatial
                                            awareness in games, allowing players to pinpoint the direction of in-game
                                            sounds such as footsteps or gunfire.</p>
                                        <div class="post-social">
                                            <ul class="d-flex align-items-center">
                                                <li class="bg-light-primary txt-primary">14 June 2024</li>
                                                <li class="bg-light-secondary txt-secondary"><i
                                                        class="fa fa-user mx-1"></i>Admin</li>
                                                <li class="bg-light-info txt-info"><i
                                                        class="fa fa-comments mx-1"></i>18 Comments</li>
                                            </ul>
                                        </div><a class="btn" href="{{ route('admin.blog_details') }}">View more<i
                                                class="fa fa-long-arrow-right"></i></a>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-md-6">
                                    <div class="blog-card">
                                        <h5>Mistakes You Might Be Making With Watch</h5>
                                        <p>Overwinding mechanical watches can cause serious damage to the movement.
                                            Content could explain how to properly wind mechanical watches and recognize
                                            when they are fully wound.</p>
                                        <div class="post-social">
                                            <ul class="d-flex align-items-center">
                                                <li class="bg-light-primary txt-primary">10 April 2024</li>
                                                <li class="bg-light-secondary txt-secondary"><i
                                                        class="fa fa-user mx-1"></i>Admin</li>
                                                <li class="bg-light-info txt-info"><i
                                                        class="fa fa-comments mx-1"></i>15 Comments</li>
                                            </ul>
                                        </div><a class="btn" href="{{ route('admin.blog_details') }}">View more<i
                                                class="fa fa-long-arrow-right"> </i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-4 blog-filter">
            <div class="md-sidebar"><a class="btn btn-primary email-aside-toggle md-sidebar-toggle">Blog Filter</a>
                <div class="md-sidebar-aside job-sidebar theme-scrollbar">
                    <div class="row blog-sidebar">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0 border-0">
                                    <h4>Search</h4>
                                </div>
                                <div class="card-body">
                                    <div class="blog-search">
                                        <input class="form-control" type="text" placeholder="Search here..."><i
                                            class="fa fa-search"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0 border-0">
                                    <h4>Trending Posts</h4>
                                </div>
                                <div class="card-body">
                                    <ul class="recent-blog trending-blog">
                                        <li>
                                            <div class="d-flex gap-2 align-items-start">
                                                <h5>01.</h5>
                                                <div class="flex-grow-1">
                                                    <h6>Mistakes You Might Be Making With Watch</h6>
                                                    <p>June 29, 2024</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex gap-2 align-items-start">
                                                <h5>02.</h5>
                                                <div class="flex-grow-1">
                                                    <h6>Top Men’s Fashion Trends From Spring</h6>
                                                    <p>May 11, 2024</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex gap-2 align-items-start">
                                                <h5>03.</h5>
                                                <div class="flex-grow-1">
                                                    <h6>Surprising Benefits of Honeydew Melon</h6>
                                                    <p>March 25, 2024</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex gap-2 align-items-start">
                                                <h5>04.</h5>
                                                <div class="flex-grow-1">
                                                    <h6>Spicy Crispy Chicken Burger Recipe</h6>
                                                    <p>July 17, 2024</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex gap-2 align-items-start">
                                                <h5>05.</h5>
                                                <div class="flex-grow-1">
                                                    <h6>Headsets Are Better if You’re Playing Games</h6>
                                                    <p>April 22, 2024</p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0 border-0">
                                    <h4>Follow Us</h4>
                                </div>
                                <div class="card-body">
                                    <ul class="blog-follow">
                                        <li><a href="https://en-gb.facebook.com/login/" target="_blank"><i
                                                    class="fa fa-facebook-square"></i></a></li>
                                        <li><a href="https://twitter.com/LOGIN" target="_blank"><i
                                                    class="fa fa-twitter"></i></a></li>
                                        <li><a href="https://www.instagram.com/accounts/login/" target="_blank"><i
                                                    class="fa fa-instagram"></i></a></li>
                                        <li><a href="https://www.skype.com/en/" target="_blank"><i
                                                    class="fa fa-skype"></i></a></li>
                                        <li><a href="https://www.linkedin.com/login" target="_blank"><i
                                                    class="fa fa-linkedin"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0 border-0">
                                    <h4>Recent Posts</h4>
                                </div>
                                <div class="card-body">
                                    <ul class="recent-blog">
                                        <li>
                                            <div class="d-flex gap-2 align-items-start"><img class="img-fluid rounded"
                                                    src="{{ asset('assets/images/blog/small/1.jpg') }}"
                                                    alt="Generic placeholder image">
                                                <div class="flex-grow-1">
                                                    <h6>Gadgets That Will Upgrade Your Home</h6>
                                                    <p>4 months ago</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex gap-2 align-items-start"><img class="img-fluid rounded"
                                                    src="{{ asset('assets/images/blog/small/2.jpg') }}"
                                                    alt="Generic placeholder image">
                                                <div class="flex-grow-1">
                                                    <h6>Headsets Are Better if You’re Playing Games</h6>
                                                    <p>5 months ago</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex gap-2 align-items-start"><img class="img-fluid rounded"
                                                    src="{{ asset('assets/images/blog/small/3.jpg') }}"
                                                    alt="Generic placeholder image">
                                                <div class="flex-grow-1">
                                                    <h6>Laugh, Cry and Learn Within Virtual Reality</h6>
                                                    <p>7 months ago</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex gap-2 align-items-start"><img class="img-fluid rounded"
                                                    src="{{ asset('assets/images/blog/small/4.jpg') }}"
                                                    alt="Generic placeholder image">
                                                <div class="flex-grow-1">
                                                    <h6>Mistakes You Might Be Making With Your Watch</h6>
                                                    <p>8 months ago</p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0 border-0">
                                    <h4>Popular Tags</h4>
                                </div>
                                <div class="card-body">
                                    <ul class="tags">
                                        <li> <a href="#">Design</a></li>
                                        <li><a href="#">Clean</a></li>
                                        <li><a href="#">CSS3</a></li>
                                        <li><a href="#">Portfolio</a></li>
                                        <li><a href="#">Pixelstrap</a></li>
                                        <li><a href="#">Perfect</a></li>
                                        <li><a href="#">No Jquery </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0 border-0">
                                    <h4>Subscriber</h4>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2">To get more detail for new types of blogs.</p>
                                    <input class="form-control" type="email" placeholder="Enter your email">
                                    <div class="btn btn-primary w-100 mt-3">Get Started</div>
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
@endsection