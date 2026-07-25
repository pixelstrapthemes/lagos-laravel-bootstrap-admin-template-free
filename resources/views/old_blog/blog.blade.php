@extends('layouts.simple.master')

@section('css')
@endsection

@section('breadcrumb-title')
<h4>Blog Details</h4>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item f-w-400">Blog</li>
<li class="breadcrumb-item f-w-400 active">Blog Details</li>
@endsection

@section('main_content')
<!-- Container-fluid starts -->
<div class="container-fluid blog-detail-page">
    <div class="row">
        <div class="col-xxl-9 col-xl-8 box-col-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card blog-detail">
                        <div class="card-header pb-0 border-0"><img class="img-fluid w-100"
                                src="{{ asset('assets/images/blog/blog-detail.jpg') }}" alt=""></div>
                        <div class="card-body">
                            <h4>Exploring the Intersection of Technology and Business</h4>
                            <div class="post-social">
                                <ul class="d-flex align-items-center">
                                    <li>25 March 2024</li>
                                    <li><i class="fa fa-user mx-1"></i>Admin</li>
                                    <li><i class="fa fa-comments mx-1"></i>12 Comments</li>
                                </ul>
                            </div>
                            <div class="blog-share">
                                <div class="btn bg-primary"><i class="fa fa-share-alt"></i></div>
                                <div class="btn bg-secondary"><i class="fa fa-ellipsis-v"></i></div>
                            </div>
                            <p>Investigate how technology has empowered entrepreneurs to launch and scale their
                                businesses more efficiently, from e-commerce platforms and mobile apps to digital
                                payment systems and online marketing tools. Delve into the evolving landscape of
                                cybersecurity threats and the importance of robust cybersecurity measures for
                                safeguarding sensitive business data, maintaining customer trust, and mitigating cyber
                                risks. Businesses are leveraging these technologies to enhance operations, improve
                                efficiency, and drive innovation, the responsibility of businesses to use technology
                                ethically and responsibly.</p>
                            <div class="blog-quote"><i class="fa fa-quote-left"></i>
                                <p>Explore how businesses are undergoing digital transformation journeys to adapt to the
                                    digital age, streamline processes, and deliver enhanced customer experiences. Topics
                                    may include cloud computing, data analytics, and digital marketing strategies.
                                    Discuss the importance of data-driven decision-making processes in business,
                                    highlighting the use of big data analytics.</p>
                            </div>
                            <p>Consider the ethical and social implications of technological advancements in business,
                                including privacy concerns, algorithmic bias, digital divide issues, and the
                                responsibility of businesses to use technology ethically and responsibly. The importance
                                of data-driven decision-making processes in business, highlighting the use of big data
                                analytics, data visualization tools, and business intelligence platforms to extract
                                actionable insights and drive strategic outcomes.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="card blog-comment">
                        <div class="card-header pb-0 border-0">
                            <h4>Comments</h4>
                        </div>
                        <div class="card-body">
                            <ul class="comment-section">
                                <li>
                                    <div class="d-flex"><img src="{{ asset('assets/images/avtar/4.jpg') }}"
                                            alt="Generic placeholder image">
                                        <div class="flex-grow-1">
                                            <h6>Sophia Johnson </h6><span>( 12 May 2024 at 1:30AM ) <a class="ms-1"
                                                    href="#">reply</a></span>
                                            <p>The gig economy is changing the way we work and the nature of employment.
                                                It offers flexibility and opportunities for freelancers, but it also
                                                raises questions about job security and benefits. Ethical considerations
                                                are paramount when it comes to technology and business. Companies need
                                                to prioritize transparency, accountability, and responsible use of data
                                                to build trust with customers and stakeholders.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="replay">
                                    <div class="d-flex"><img src="{{ asset('assets/images/avtar/7.jpg') }}"
                                            alt="Generic placeholder image">
                                        <div class="flex-grow-1">
                                            <h6>Noah Johnson </h6><span>( 18 April 2024 at 5:25AM ) <a class="ms-1"
                                                    href="#">reply</a></span>
                                            <p>Cybersecurity is a major concern for businesses of all sizes. With the
                                                rise of cyber threats, investing in robust security measures is
                                                non-negotiable for protecting sensitive data and maintaining customer
                                                trust.</p>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="d-flex"><img src="{{ asset('assets/images/avtar/16.jpg') }}"
                                            alt="Generic placeholder image">
                                        <div class="flex-grow-1">
                                            <h6>James Martinez </h6><span>( 15 August 2024 at 4:15AM ) <a class="ms-1"
                                                    href="#">reply</a></span>
                                            <p>It's fascinating to see how businesses are leveraging technology to stay
                                                competitive in today's market. The innovations in AI and data analytics
                                                are truly game-changers, digital transformation is essential for
                                                businesses to thrive in the digital age. It's not just about adopting
                                                new technologies but also about reshaping organizational culture and
                                                processes.</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="card blog-contact">
                        <div class="card-header pb-0 border-0">
                            <h4>Leave Your Comment</h4>
                        </div>
                        <div class="card-body">
                            <form class="default-form">
                                <div class="row">
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <input class="form-control" id="name" type="text"
                                                placeholder="Enter your name" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input class="form-control" id="email" type="email"
                                                placeholder="Enter your email" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label for="emailid">Website</label>
                                            <input class="form-control" id="emailid" type="text"
                                                placeholder="Enter your website" required="">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="exampleFormControlTextarea1">Comment</label>
                                            <textarea class="form-control theme-scrollbar" id="exampleFormControlTextarea1" placeholder="Write your comment" rows="6"></textarea>
                                        </div><a class="btn btn-primary" href="#">Post Comment</a>
                                    </div>
                                </div>
                            </form>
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