<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from tentaz.com/html/elena/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 06 Feb 2026 06:41:18 GMT -->
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>Elena - Multipurpose Ecommerce HTML Template || Home</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" href="{{ asset('Main/images/favicon.png') }}" type="image/x-icon">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&amp;family=Roboto:wght@400;500;600&amp;display=swap" rel="stylesheet">
    
    <!-- Flaticon -->
    <link rel="stylesheet" href="{{ asset('Main/css/flaticon.min.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('Main/css/fontawesome-5.14.0.min.css') }}">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('Main/css/bootstrap.min.css') }}">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="{{ asset('Main/css/magnific-popup.min.css') }}">
    <!-- Nice Select -->
    <link rel="stylesheet" href="{{ asset('Main/css/nice-select.min.css') }}">
    <!-- Type Writer -->
    <link rel="stylesheet" href="{{ asset('Main/css/jquery.animatedheadline.css') }}">
    <!-- Animate -->
    <link rel="stylesheet" href="{{ asset('Main/css/animate.min.css') }}">
    <!-- Slick -->
    <link rel="stylesheet" href="{{ asset('Main/css/slick.min.css') }}">
    <!-- Main Style -->
    <link rel="stylesheet" href="{{ asset('Main/css/style.css') }}">
    
</head>
<body class="home-one">
    <div class="page-wrapper">

        <!-- Preloader -->
        <div class="preloader"></div>

        <!-- main header -->
        <header class="main-header header-one">
           
           <!--Header Top-->
            <div class="header-top bgc-black text-white">
                <div class="container">
                    <div class="header-top-inner">
                       <ul>
                           <li><i class="fal fa-phone-alt"></i> <a href="callto:+2(555)6305200">+2 (555) 630 5200</a></li>
                           <li><i class="fal fa-envelope-open-text"></i> <a href="mailto:info@ellemart.com">info@ellemart.com</a></li>
                           <li><i class="far fa-map-marker-alt"></i> <span>Store Location</span></li>
                           <li><i class="far fa-truck-container"></i> <span>Track Order</span></li>
                       </ul>
                    </div>
                </div>
            </div>
           
           <!--Header Middle-->
           <div class="header-middle clearfix">
               <div class="container">
                   <div class="header-middle-inner">
                       <form action="#" class="search-form">
                           <input type="search" placeholder="Search keyword...">
                           <button type="submit"><i class="far fa-search"></i></button>
                       </form>
                       <div class="logo">
                           <a href="index.html"><img src="{{ asset('Main/images/logos/logo.png') }}" alt="Logo"></a>
                       </div>
                       <div class="middle-right">
                            <select name="currency-select" class="select">
                                <option value="USD">USD</option>
                                <option value="euro">euro</option>
                                <option value="Taka">Taka</option>
                                <option value="Rial">Rial</option>
                                <option value="Rupie">Rupie</option>
                            </select>
                            <ul>
                                <li><a href="#"><i class="far fa-heart"></i> Wishlist <b>(0)</b></a></li>
                                <li><a href="#"><i class="far fa-shopping-basket"><span>0</span></i> Cart <b>($0.00)</b></a></li>
                            </ul>
                       </div>
                   </div>
               </div>
           </div>
           
            <!--Header-Upper-->
            <div class="header-upper pt-10">
                <div class="container clearfix">
                    <div class="header-inner rel d-flex flex-wrap align-items-center">
                        <div class="nav-outer clearfix">
                            <!-- Main Menu -->
                            <nav class="main-menu navbar-expand-lg">
                                <div class="navbar-header">
                                   <div class="mobile-logo">
                                       <a href="index.html">
                                            <img src="{{ asset('Main/images/logos/logo.png') }}"  alt="Logo" title="Logo">
                                       </a>
                                   </div>
                                   
                                    <!-- Toggle Button -->
                                    <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target=".navbar-collapse">
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                    </button>
                                </div>

                                <div class="navbar-collapse collapse clearfix">
                                    <ul class="navigation clearfix">

                                        <li><a href="{{ url('/') }}">Home</a></li>
                                        <li><a href="{{ route('about_us') }}">About</a></li>
                                        <li><a href="{{ route('faqes') }}">Faq</a></li>
                                        <li><a href="{{ route('ourproduct') }}">SHOP1</a></li>
                                        <li><a href="{{ route('shopproduct') }}">SHOP2</a></li>
                                        <li><a href="{{ route('signup') }}">Sign Up</a></li>
                                        <li><a href="{{ route('signin') }}">Sign In</a></li>                                        

                                    </ul>
                                </div>

                            </nav>
                            <!-- Main Menu End-->
                        </div>

                        <!-- Menu Button -->
                        <div class="menu-right">
                           <ul>
                               <li><a href="#"><i class="far fa-star-half-alt"></i> Flat 20% cashback for first order</a></li>
                               <li><a href="#"><i class="far fa-user"></i> Login / Register</a></li>
                           </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Header Upper-->
        </header>
       



        @yield('content')






          <!-- footer area start -->
        <footer class="main-footer footer-one pt-150 bgc-black text-white">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-7 pe-md-5 order-lg-3">
                        <div class="footer-widget widget_about">
                           <div class="footer-logo mb-20">
                               <a href="index.html"><img src="{{ asset('Main/images/logos/logo-white.png') }}" alt="White Logo"></a>
                           </div>
                            <p>Dolor aliqua scelerisque interdum tellus conubia erated buritend name toward the gentle</p>
                            <div class="social-style-one pt-5">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-youtube"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="footer-widget widget_newsletter">
                            <p>Subscribe by email for daily update</p>
                            <form action="#">
                                <input type="email" placeholder="Enter email..." required>
                                <button class="theme-btn">Subscribe</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-5 col-6 order-lg-1">
                        <div class="footer-widget widget_nav_menu">
                            <h6 class="footer-title">Category</h6>
                            <ul class="list-style-two">
                                <li><a href="blog.html">Men’s Fashion</a></li>
                                <li><a href="blog.html">Baby Corner</a></li>
                                <li><a href="blog.html">Girl’s Fashion</a></li>
                                <li><a href="blog.html">Kids Toy</a></li>
                                <li><a href="blog.html">Under Wear</a></li>
                                <li><a href="blog.html">Fashion Dress</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-7 col-6 order-lg-2">
                        <div class="footer-widget widget_nav_menu">
                            <h6 class="footer-title">info</h6>
                            <ul class="list-style-two">
                                <li><a href="login.html">My Account</a></li>
                                <li><a href="login.html">Login/Register</a></li>
                                <li><a href="cart.html">Wishlist</a></li>
                                <li><a href="about.html">About Us</a></li>
                                <li><a href="contact.html">Careers</a></li>
                                <li><a href="cart.html">Order History</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-5 col-sm-6 order-lg-4">
                        <div class="footer-widget widget_nav_menu">
                            <h6 class="footer-title">Support</h6>
                            <ul class="list-style-two">
                                <li><a href="contact.html">Contact Us</a></li>
                                <li><a href="contact.html">Redeem Voucher</a></li>
                                <li><a href="contact.html">Support</a></li>
                                <li><a href="cart.html">Order Track</a></li>
                                <li><a href="contact.html">Affiliate</a></li>
                                <li><a href="about.html">Policies & Rules</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 order-lg-5">
                        <div class="footer-widget widget_contact_info">
                            <h6 class="footer-title">contact</h6>
                            <ul>
                                <li><i class="fal fa-map-marker-check"></i> 25 Southside Angeles on California</li>
                                <li><i class="fal fa-phone-plus"></i> <a href="callto:+025205265365">+02 (520) 5265 365</a></li>
                                <li><i class="fal fa-envelope-open-text"></i> <a href="mailto:example@elena.com">example@elena.com</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom mt-55 pt-30 pb-20">
                <div class="container">
                    <div class="footer-bottom-inner">
                        <div class="copyright-text mb-10">
                            <p>Copyright © 2022 <a href="index.html">Elena</a>. All Rights Reserved</p>
                        </div>
                        <div class="payment-method mb-10">
                            <img src="{{ asset('Main/images/footer/payment-method.png') }}" alt="Payment Methods">
                        </div>
                        <ul class="copyright-menu mb-10">
                            <li><a href="about.html">Store Location</a></li>
                            <li><a href="about.html">Privacy</a></li>
                            <li><a href="about.html">All Departments</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
        <!-- footer area end -->
        
        
        <!-- Scroll Top Button -->
        <button class="scroll-top scroll-to-target" data-target="html"><span class="fas fa-angle-double-up"></span></button>

    </div>
    <!--End pagewrapper-->
   
    
    <!-- Jquery -->
    <script src="{{ asset('Main/js/jquery-3.6.0.min.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('Main/js/bootstrap.min.js') }}"></script>
    <!-- Appear Js -->
    <script src="{{ asset('Main/js/appear.min.js') }}"></script>
    <!-- Slick -->
    <script src="{{ asset('Main/js/slick.min.js') }}"></script>
    <!-- Magnific Popup -->
    <script src="{{ asset('Main/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- Nice Select -->
    <script src="{{ asset('Main/js/jquery.nice-select.min.js') }}"></script>
    <!-- Image Loader -->
    <script src="{{ asset('Main/js/imagesloaded.pkgd.min.js') }}"></script>
    <!-- Type Writer -->
    <script src="{{ asset('Main/js/jquery.animatedheadline.min.js') }}"></script>
    <!-- Circle Progress -->
    <script src="{{ asset('Main/js/circle-progress.min.js') }}"></script>
    <!-- Isotope -->
    <script src="{{ asset('Main/js/isotope.pkgd.min.js') }}"></script>
    <!--  WOW Animation -->
    <script src="{{ asset('Main/js/wow.min.js') }}"></script>
    <!-- Custom script -->
    <script src="{{ asset('Main/js/script.js') }}"></script>

</body>

<!-- Mirrored from tentaz.com/html/elena/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 06 Feb 2026 06:41:27 GMT -->
</html>