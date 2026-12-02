@extends('main.format.layout')
@section('content')
<!-- Page Banner Start -->
        <div class="page-banner-area bgs-cover pt-25 pb-10" style="background-image: url( {{ asset('Main/images/background/banner-bg.png') }} );">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="index.html">home</a></li>
                        <li class="breadcrumb-item active">About</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Banner End -->
        
        
        <!-- About area start -->
        <section class="about-area pt-100 mb-45">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <div class="about-content mb-55 wow fadeInLeft delay-0-2s">
                            <div class="section-title mb-25">
                                <h2>Make best creations Shop with us</h2>
                            </div>
                            <p>Ornare iaculis iaculis tincidunt velit liquet commodo turpis orc rhoncus tellus suspendisse phasellus consequat laoreet conubia interdum purus tempor ridiculus nullam libero aptent hendrerit nulla</p>
                            <div class="info-item style-four mt-35">
                                <div class="icon">
                                    <i class="flaticon-package-box"></i>
                                </div>
                                <div class="content">
                                    <h6>Fast Delivery</h6>
                                    <p>Sociis vehicula end fringilla bibendum integer praesen consequat odio amet praesent lectus blandit venenatis</p>
                                </div>
                            </div>
                            <div class="info-item style-four">
                                <div class="icon">
                                    <i class="flaticon-24-hours"></i>
                                </div>
                                <div class="content">
                                    <h6>24/7 Support</h6>
                                    <p>Lectus suspendise ante bed ultricies tellus consequat integer eros nostra eget pede quisque curae placerat</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="about-images mb-55 wow fadeInRight delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/about/about1.jpg') }}" alt="About">
                            </div>
                            <div class="image">
                                <img src="{{ asset('Main/images/about/about2.jpg') }}" alt="About">
                            </div>
                            <div class="logo">
                                <img src="{{ asset('Main/images/about/guarantee.jpg') }}" alt="Guarantee">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--About area end -->
        
        
        <!-- Work Process area start -->
        <section class="work-process-area pt-100 pb-45 bgc-lighter">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-7 col-lg-10">
                        <div class="section-title text-center mb-70 wow fadeInUp delay-0-2s">
                            <h2>You can buy our products with your budget</h2>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-between">
                    <div class="col-lg-3 col-md-4">
                        <div class="work-process-item wow fadeInUp delay-0-2s">
                            <div class="icon" data-number="01">
                                <i class="flaticon-harvest"></i>
                            </div>
                            <h4>Choose product</h4>
                            <p>Rhoncus ante dictumst proinent nostra vulputate sociis cras ads curabitur massen tempusc cursus nulla</p>
                        </div>
                    </div>
                    <div class="col-lg-1 d-none d-lg-block">
                        <div class="work-process-arrow">
                            <i class="flaticon-3d-forward-arrow"></i>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <div class="work-process-item wow fadeInUp delay-0-4s">
                            <div class="icon" data-number="02">
                                <i class="flaticon-placeholder"></i>
                            </div>
                            <h4>Address details</h4>
                            <p>Rhoncus ante dictumst proinent nostra vulputate sociis cras ads curabitur massen tempusc cursus nulla</p>
                        </div>
                    </div>
                    <div class="col-lg-1 d-none d-lg-block">
                        <div class="work-process-arrow">
                            <i class="flaticon-3d-forward-arrow"></i>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <div class="work-process-item wow fadeInUp delay-0-6s">
                            <div class="icon" data-number="03">
                                <i class="flaticon-smile"></i>
                            </div>
                            <h4>enjoy products</h4>
                            <p>Rhoncus ante dictumst proinent nostra vulputate sociis cras ads curabitur massen tempusc cursus nulla</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Work Process area end -->
        
        
        <!-- Mission Vision area start -->
        <section class="mission-vision-area pt-100 mb-45">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <div class="mission-vision-image mb-55 wow fadeInLeft delay-0-2s">
                            <img src="{{ asset('Main/images/about/mission-vision.jpg') }}" alt="Mission Vision">
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="mission-vision-content mb-55 wow fadeInRight delay-0-2s">
                            <div class="section-title mb-30">
                                <h2>Supplying original brand product</h2>
                            </div>
                            <div class="nav tab-btn-one">
                                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#vissionMision1">why choose us</button>
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#vissionMision2">Mission & Vision</button>
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#vissionMision3">about company</button>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="vissionMision1">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="info-item style-three">
                                                <div class="icon">
                                                    <i class="flaticon-grocery"></i>
                                                </div>
                                                <div class="content">
                                                    <h5>Qualityful Product</h5>
                                                    <p>Faucibus tellus dictumst curabitur dis dipiscing etiam erose</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="info-item style-three">
                                                <div class="icon">
                                                    <i class="flaticon-gift-box"></i>
                                                </div>
                                                <div class="content">
                                                    <h5>Daily Discount</h5>
                                                    <p>Faucibus tellus dictumst curabitur dis dipiscing etiam erose</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="info-item style-three">
                                                <div class="icon">
                                                    <i class="flaticon-refund-1"></i>
                                                </div>
                                                <div class="content">
                                                    <h5>Easy to Return</h5>
                                                    <p>Faucibus tellus dictumst curabitur dis dipiscing etiam erose</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="info-item style-three">
                                                <div class="icon">
                                                    <i class="flaticon-handshake"></i>
                                                </div>
                                                <div class="content">
                                                    <h5>100% Satisfaction</h5>
                                                    <p>Faucibus tellus dictumst curabitur dis dipiscing etiam erose</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade pt-30" id="vissionMision2">
                                    <p>Consectetur adipisicing elit. Minus, quibusdam sed, alias harum reprehenderit temporibus dicta dolorem, consequatur officia dolores voluptates labore! Optio deserunt cum sit illo iure, sed dicta doloribus eos nostrum consectetur modi, culpa obcaecati! Iusto unde nulla quod ex dolore,</p>
                                    <p>Labore beatae optio explicabo, odio voluptates perspiciatis, eaque tenetur nostrum pariatur possimus ea modi, enim cumque cum architecto aliquam blanditiis, in veniam. Ea sint odio, veritatis. suscipit laudantium animi veritatis dolor, quidem repellendus doloremque cum similique, in temporibus illo ut repudiandae. Sint vel expedita mollitia voluptatibus, alias molestias nemo iusto maxime, libero perspiciatis et excepturi.</p>
                                </div>
                                <div class="tab-pane fade pt-30" id="vissionMision3">
                                    <p>Tempore minus repellat veritatis accusantium eos explicabo, et dignissimos nihil totam, molestiae quo ducimus officiis repellendus, quia iure officia sunt. a facilis dicta rerum ipsum odio sapiente nobis provident explicabo libero pariatur ullam eius, natus deleniti delectus! Doloremque repellat, quisquam deleniti sunt nam sequi blanditiis possimus, perspiciatis quibusdam nihil vel fuga autem totam recusandae dolor.</p>
                                    <p>Non voluptatem, voluptas iusto sit omnis eum fugiat explicabo voluptates aspernatur similique asperiores delectus maiores ut nam impedit earum animi molestiae! Ullam, iste inventore laborum consequuntur quidem enim laboriosam consectetur commodi dolore delectus ratione quos hic libero qui, cupiditate nesciunt harum maiores officia repudiandae incidunt aliquam quisquam veniam sequi!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Miission Vvision area end -->
        
        
        <!-- Testimonials area start -->
        <section class="testimonials-area py-100 bgc-lighter">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-7 col-lg-10">
                        <div class="section-title text-center mb-50 wow fadeInUp delay-0-2s">
                            <h2>happy customer feedback about our brand</h2>
                        </div>
                    </div>
                </div>
                <div class="testimonials-active">
                    <div class="testimonial-item wow fadeInUp delay-0-2s">
                        <div class="author">
                            <img src="{{ asset('Main/images/testimonials/author1.jpg') }}" alt="Author">
                        </div>
                        <div class="ratting">
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star-half-alt rated"></i>
                            <i class="fas fa-star-half-alt rated"></i>
                        </div>
                        <div class="text">Dictum orna ullamcorper justo consequat suscipit suscipit litora curabitur and tristique fermentum magnis posuere</div>
                        <h5>Daniel b. Richard</h5>
                        <span class="designation">Project Manager</span>
                    </div>
                    <div class="testimonial-item wow fadeInUp delay-0-4s">
                        <div class="author">
                            <img src="{{ asset('Main/images/testimonials/author2.jpg') }}" alt="Author">
                        </div>
                        <div class="ratting">
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star-half-alt rated"></i>
                            <i class="fas fa-star-half-alt rated"></i>
                        </div>
                        <div class="text">Dictum orna ullamcorper justo consequat suscipit suscipit litora curabitur and tristique fermentum magnis posuere</div>
                        <h5>Norman Fewell</h5>
                        <span class="designation">Senior Executive</span>
                    </div>
                    <div class="testimonial-item wow fadeInUp delay-0-6s">
                        <div class="author">
                            <img src="{{ asset('Main/images/testimonials/author3.jpg') }}" alt="Author">
                        </div>
                        <div class="ratting">
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star-half-alt rated"></i>
                            <i class="fas fa-star-half-alt rated"></i>
                        </div>
                        <div class="text">Dictum orna ullamcorper justo consequat suscipit suscipit litora curabitur and tristique fermentum magnis posuere</div>
                        <h5>Daniel b. Richard</h5>
                        <span class="designation">Project Manager</span>
                    </div>
                    <div class="testimonial-item wow fadeInUp delay-0-2s">
                        <div class="author">
                            <img src="{{ asset('Main/images/testimonials/author4.jpg') }}" alt="Author">
                        </div>
                        <div class="ratting">
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star rated"></i>
                            <i class="fas fa-star-half-alt rated"></i>
                            <i class="fas fa-star-half-alt rated"></i>
                        </div>
                        <div class="text">Dictum orna ullamcorper justo consequat suscipit suscipit litora curabitur and tristique fermentum magnis posuere</div>
                        <h5>Norman Fewell</h5>
                        <span class="designation">Senior Executive</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- Testimonials area end -->
        
        
        <!-- Video Area start -->
        <section class="video-section-area">
            <div class="container container-1620">
                <div class="video-section-inner text-center bgs-cover pt-160 pb-135 p-15 br-10" style="background-image: url({{ asset('Main/images/video/video-bg.jpg') }});">
                    <div class="row justify-content-center">
                        <div class="col-xl-6 col-lg-10 wow fadeInUp delay-0-2s">
                            <a href="https://www.youtube.com/watch?v=9Y7ma241N8k" class="mfp-iframe video-play"><i class="fas fa-play"></i></a>
                            <div class="section-title text-white mt-30">
                                <h2>We are committed to making your shopping experience the world best</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Video Area end -->
        
        
        <!-- Team Area start -->
        <section class="team-area pt-100 pb-65">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-lg-7 col-md-10">
                        <div class="section-title text-center mb-50 wow fadeInUp delay-0-2s">
                            <h2>Professional expert team leader</h2>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="team-item wow fadeInUp delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/team/team1.jpg') }}" alt="Team">
                                <div class="social-style-two">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-youtube"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <h5>Daisy W. Peyton</h5>
                                <span class="designation">CO - Founder</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="team-item wow fadeInUp delay-0-4s">
                            <div class="image">
                                <img src="{{ asset('Main/images/team/team2.jpg') }}" alt="Team">
                                <div class="social-style-two">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-youtube"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <h5>Elizabeth Richards</h5>
                                <span class="designation">Senior Designer</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="team-item wow fadeInUp delay-0-6s">
                            <div class="image">
                                <img src="{{ asset('Main/images/team/team3.jpg') }}" alt="Team">
                                <div class="social-style-two">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-youtube"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <h5>Emanuel Hubbard</h5>
                                <span class="designation">Digital Marketer</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="team-item wow fadeInUp delay-0-8s">
                            <div class="image">
                                <img src="{{ asset('Main/images/team/team4.jpg') }}" alt="Team">
                                <div class="social-style-two">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-youtube"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <h5>Jameson Stanley</h5>
                                <span class="designation">CO - Founder</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Team Area end -->
        
        
        <!-- contact info Area start -->
        <section class="contact-info-area pb-100">
            <div class="container">
                <div class="info-wrap">
                    <div class="row justify-content-center">
                        <div class="col-xl-3 col-md-6">
                            <div class="info-item wow fadeInUp delay-0-2s">
                                <div class="icon">
                                    <i class="flaticon-delivery-truck"></i>
                                </div>
                                <div class="content">
                                    <h6>Delivery</h6>
                                    <p>Free shipping on your order up to $300</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="info-item wow fadeInUp delay-0-4s">
                                <div class="icon">
                                    <i class="flaticon-return-box"></i>
                                </div>
                                <div class="content">
                                    <h6>Return</h6>
                                    <p>Congue on imperdiet raes quisque faucibu</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="info-item wow fadeInUp delay-0-6s">
                                <div class="icon">
                                    <i class="flaticon-credit-cards"></i>
                                </div>
                                <div class="content">
                                    <h6>Payment</h6>
                                    <p>Congue on imperdiet raes quisque faucibu</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="info-item wow fadeInUp delay-0-8s">
                                <div class="icon">
                                    <i class="flaticon-headphones"></i>
                                </div>
                                <div class="content">
                                    <h6>support</h6>
                                    <p>Congue on imperdiet raes quisque faucibu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact info Area end -->
        
@endsection