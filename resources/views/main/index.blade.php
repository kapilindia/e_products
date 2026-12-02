 @extends('main.format.layout')
 @section('content')

 <!-- Slider Section Start -->
        <section class="main-slider-area bgc-lighter rel z-1">
           <div class="main-slider-active">
                <div class="slider-item">
                    <div class="container">
                        <div class="row gap-50 align-items-center">
                            <div class="col-lg-4">
                                <div class="slider-left-content">
                                    <span class="offer-text"><span class="badge">Offer price</span>Upto 50% Off</span>
                                    <h1>perfect Collection fashion</h1>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="slider-middle-image rmt-65">
                                    <img src="{{ asset('Main/images/slider/slide-middle.jpg') }}" alt="Slider">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="slider-right-content rmt-65">
                                    <h3>Explore the world of stylish collection</h3>
                                    <p>Outfits that will make you comfortably beautiful</p>
                                    <a href="shop.html" class="theme-btn">Shop now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slider-item">
                    <div class="container">
                        <div class="row gap-50 align-items-center">
                            <div class="col-lg-4">
                                <div class="slider-left-content">
                                    <span class="offer-text"><span class="badge">Offer price</span>Upto 50% Off</span>
                                    <h1>perfect Collection fashion</h1>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="slider-middle-image rmt-65">
                                    <img src="{{ asset('Main/images/slider/slide-middle.jpg') }}" alt="Slider">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="slider-right-content rmt-65">
                                    <h3>Explore the world of stylish collection</h3>
                                    <p>Outfits that will make you comfortably beautiful</p>
                                    <a href="shop.html" class="theme-btn">Shop now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
           </div>
        </section>
        <!-- Slider Section End -->
        
       
        <!-- Product Category Area start -->
        <section class="category-area pt-30">
            <div class="container-fluid">
                <div class="row gap-20">
                    <div class="col-xl-6">
                        <div class="category-item wow fadeInUp delay-0-2s">
                            <img src="{{ asset('Main/images/category/category1.jpg') }}" alt="Category">
                            <div class="category-content top-right">
                                <h5>Gents Collection</h5>
                                <a class="btn-style-two" href="shop.html">Shop now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="row gap-20">
                            <div class="col-sm-6">
                                <div class="category-item wow fadeInUp delay-0-4s">
                                    <img src="{{ asset('Main/images/category/category2.jpg') }}" alt="Category">
                                    <div class="category-content">
                                        <h5>Kid’s Fashion</h5>
                                        <a class="btn-style-two" href="shop.html">Shop now</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="category-item wow fadeInUp delay-0-6s">
                                    <img src="{{ asset('Main/images/category/category3.jpg') }}" alt="Category">
                                    <div class="category-content">
                                        <h5>Girl’s Fashion</h5>
                                        <a class="btn-style-two" href="shop.html">Shop now</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="category-item wow fadeInUp delay-0-8s">
                                    <img src="{{ asset('Main/images/category/category4.jpg') }}" alt="Category">
                                    <div class="category-content top-right">
                                        <h5>Kid’s Fashion</h5>
                                        <a class="btn-style-two" href="shop.html">Shop now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Product Category Area end -->
   
       
        <!-- Product Area start -->
        <section class="products-area pt-80 pb-70">
            <div class="container">
                <div class="section-title text-center mb-50 wow fadeInUp delay-0-2s">
                    <h2>Browse Products</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-2s">
                            <div class="image">
                                <div class="badges">
                                    <span class="bgc-primary">-20%</span>
                                </div>
                                <img src="{{ asset('Main/images/products/product1.png') }}" alt="Product">
                                <div class="social-style-two">
                                    <a href="#"><i class="far fa-shopping-cart"></i></a>
                                    <a href="#"><i class="far fa-heart"></i></a>
                                    <a href="#"><i class="far fa-eye"></i></a>
                                    <a href="#"><i class="far fa-star"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <a href="#" class="category">Accessories</a>
                                <h6><a href="product-details.html">China Ladies Lether Bag</a></h6>
                                <div class="prices"><span> $55.00</span> <del> $20.00</del></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-4s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product2.png') }}" alt="Product">
                                <div class="social-style-two">
                                    <a href="#"><i class="far fa-shopping-cart"></i></a>
                                    <a href="#"><i class="far fa-heart"></i></a>
                                    <a href="#"><i class="far fa-eye"></i></a>
                                    <a href="#"><i class="far fa-star"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <a href="#" class="category">Men’s Fashion</a>
                                <h6><a href="product-details.html">Casual Men Short Pants</a></h6>
                                <div class="prices"><span>$24.00</span> <del> $29.00</del></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-6s">
                            <div class="image">
                                <div class="badges">
                                    <span class="bgc-primary">-30%</span>
                                    <span class="bgc-black">hot</span>
                                </div>
                                <img src="{{ asset('Main/images/products/product3.png') }}" alt="Product">
                                <div class="social-style-two">
                                    <a href="#"><i class="far fa-shopping-cart"></i></a>
                                    <a href="#"><i class="far fa-heart"></i></a>
                                    <a href="#"><i class="far fa-eye"></i></a>
                                    <a href="#"><i class="far fa-star"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <a href="#" class="category">Accessories</a>
                                <h6><a href="product-details.html">Polo shirt sleeveless</a></h6>
                                <div class="prices"><span> $35.00</span> <del> $40.00</del></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-8s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product4.png') }}" alt="Product">
                                <div class="social-style-two">
                                    <a href="#"><i class="far fa-shopping-cart"></i></a>
                                    <a href="#"><i class="far fa-heart"></i></a>
                                    <a href="#"><i class="far fa-eye"></i></a>
                                    <a href="#"><i class="far fa-star"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <a href="#" class="category">Cloth Fashion</a>
                                <h6><a href="product-details.html">Pink Adidas Sweater</a></h6>
                                <div class="prices"><span> $42.00</span> <del> $50.00</del></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product5.png') }}" alt="Product">
                                <div class="social-style-two">
                                    <a href="#"><i class="far fa-shopping-cart"></i></a>
                                    <a href="#"><i class="far fa-heart"></i></a>
                                    <a href="#"><i class="far fa-eye"></i></a>
                                    <a href="#"><i class="far fa-star"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <a href="#" class="category">Casual Dress</a>
                                <h6><a href="product-details.html">Dresses Trendy Design</a></h6>
                                <div class="prices"><span> $37.00</span> <del> $40.00</del></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-4s">
                            <div class="image">
                                <div class="badges">
                                    <span class="bgc-primary">sale</span>
                                </div>
                                <img src="{{ asset('Main/images/products/product6.png') }}" alt="Product">
                                <div class="social-style-two">
                                    <a href="#"><i class="far fa-shopping-cart"></i></a>
                                    <a href="#"><i class="far fa-heart"></i></a>
                                    <a href="#"><i class="far fa-eye"></i></a>
                                    <a href="#"><i class="far fa-star"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <a href="#" class="category">Men’s Fashion</a>
                                <h6><a href="product-details.html">Women dress shirt</a></h6>
                                <div class="prices"><span> $28.00</span> <del> $29.00</del></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-6s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product7.png') }}" alt="Product">
                                <div class="social-style-two">
                                    <a href="#"><i class="far fa-shopping-cart"></i></a>
                                    <a href="#"><i class="far fa-heart"></i></a>
                                    <a href="#"><i class="far fa-eye"></i></a>
                                    <a href="#"><i class="far fa-star"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <a href="#" class="category">Kid’s Shoe</a>
                                <h6><a href="product-details.html">Baby Nike Cotton Shoe</a></h6>
                                <div class="prices"><span> $15.00</span> <del> $20.00</del></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-8s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product8.png') }}" alt="Product">
                                <div class="social-style-two">
                                    <a href="#"><i class="far fa-shopping-cart"></i></a>
                                    <a href="#"><i class="far fa-heart"></i></a>
                                    <a href="#"><i class="far fa-eye"></i></a>
                                    <a href="#"><i class="far fa-star"></i></a>
                                </div>
                            </div>
                            <div class="content">
                                <a href="#" class="category">Cloth Fashion</a>
                                <h6><a href="product-details.html">White Nike Gulf Cap</a></h6>
                                <div class="prices"><span> $23.00</span> <del> $30.00</del></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Product Area end -->
  
        
        <!-- Sale Offer Area start -->
        <section class="sale-offer-area bgs-cover py-85" style="background-image: url({{ asset('Main/images/offers/sales-offer-bg.jpg') }});">
            <div class="container container-1440">
                <div class="row align-items-center">
                    <div class="col-lg-3 wow fadeInLeft delay-0-4s">
                        <div class="sale-offer-left rmb-70">
                            <img src="{{ asset('Main/images/offers/sale-offer-left.jpg') }}" alt="Offer">
                        </div>
                    </div>
                    <div class="col-lg-3 col-6 col-small">
                        <div class="sale-text wow fadeInLeft delay-0-2s">
                            <span>sale</span>
                            <span>sale</span>
                            <span>sale</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6 col-small wow fadeInRight delay-0-2s">
                        <div class="sale-offer-details">
                            <h4>up to</h4>
                            <div class="percent-text">
                                <span class="percentage">50%</span>
                                <span class="after">off</span>
                            </div>
                            <h5>Use code: <span>92V8Ck20</span></h5>
                            <a href="shop.html" class="theme-btn style-two">explore now</a>
                        </div>
                    </div>
                    <div class="col-lg-3 wow fadeInRight delay-0-4s">
                        <div class="sale-offer-right rmt-70">
                            <img src="{{ asset('Main/images/offers/sale-offer-right.jpg') }}" alt="Offer">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sale Offer Area end -->
        
        
        <!-- Popular Product Area start -->
        <section class="popular-products-area pt-95 pb-70">
            <div class="container">
                <div class="section-title text-center mb-50 wow fadeInUp delay-0-2s">
                    <h2>Popular Products</h2>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="popular-product-offer" style="background-image: url({{ asset('Main/images/offers/popular-product1.jpg') }});">
                            <div class="content ms-auto wow fadeInUp delay-0-2s">
                                <span class="sub-title">New Arrivals</span>
                                <h3>Trendy flexible shopping</h3>
                                <a href="shop.html" class="theme-btn style-three">shop now</a>
                            </div>
                        </div>
                        <div class="popular-product-offer" style="background-image: url({{ asset('Main/images/offers/popular-product2.jpg') }});">
                            <div class="content wow fadeInUp delay-0-2s">
                                <span class="sub-title">hot products</span>
                                <h3>summer shirt for men’s fashion</h3>
                                <a href="shop.html" class="theme-btn style-three">shop now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="product-item wow fadeInUp delay-0-2s">
                                    <div class="image">
                                        <img src="{{ asset('Main/images/products/product9.png') }}" alt="Product">
                                        <div class="social-style-two">
                                            <a href="#"><i class="far fa-shopping-cart"></i></a>
                                            <a href="#"><i class="far fa-heart"></i></a>
                                            <a href="#"><i class="far fa-eye"></i></a>
                                            <a href="#"><i class="far fa-star"></i></a>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Men’s Fashion</a>
                                        <h6><a href="product-details.html">Casual Pants For Men</a></h6>
                                        <div class="prices"><span> $30.00</span> <del> $40.00</del></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="product-item wow fadeInUp delay-0-4s">
                                    <div class="image">
                                        <div class="badges">
                                            <span class="bgc-primary">-30%</span>
                                        </div>
                                        <img src="{{ asset('Main/images/products/product10.png') }}" alt="Product">
                                        <div class="social-style-two">
                                            <a href="#"><i class="far fa-shopping-cart"></i></a>
                                            <a href="#"><i class="far fa-heart"></i></a>
                                            <a href="#"><i class="far fa-eye"></i></a>
                                            <a href="#"><i class="far fa-star"></i></a>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Cloth Fashion</a>
                                        <h6><a href="product-details.html">Pink Adidas Sweater</a></h6>
                                        <div class="prices"><span> $42.00</span> <del> $50.00</del></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="product-item wow fadeInUp delay-0-2s">
                                    <div class="image">
                                        <div class="badges">
                                            <span class="bgc-primary">-30%</span>
                                            <span class="bgc-black">hot</span>
                                        </div>
                                        <img src="{{ asset('Main/images/products/product11.png') }}" alt="Product">
                                        <div class="social-style-two">
                                            <a href="#"><i class="far fa-shopping-cart"></i></a>
                                            <a href="#"><i class="far fa-heart"></i></a>
                                            <a href="#"><i class="far fa-eye"></i></a>
                                            <a href="#"><i class="far fa-star"></i></a>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Kid’s Shoe</a>
                                        <h6><a href="product-details.html">Baby Nike Cotton Shoe</a></h6>
                                        <div class="prices"><span> $15.00</span> <del> $20.00</del></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="product-item wow fadeInUp delay-0-4s">
                                    <div class="image">
                                        <div class="badges">
                                            <span class="bgc-primary">-30%</span>
                                            <span class="bgc-black">hot</span>
                                        </div>
                                        <img src="{{ asset('Main/images/products/product12.png') }}" alt="Product">
                                        <div class="social-style-two">
                                            <a href="#"><i class="far fa-shopping-cart"></i></a>
                                            <a href="#"><i class="far fa-heart"></i></a>
                                            <a href="#"><i class="far fa-eye"></i></a>
                                            <a href="#"><i class="far fa-star"></i></a>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Cloth Fashion</a>
                                        <h6><a href="product-details.html">Polo Cotton Soft T-Shirt</a></h6>
                                        <div class="prices"><span> $23.00</span> <del> $30.00</del></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Popular Product Area end -->
        
        
        <!-- Count Down Offer Area start -->
        <section class="countdown-offer-area bgs-cover" style="background-image: url({{ asset('Main/images/offers/countdown-offer-bg.jpg') }});">
            <div class="row justify-content-center">
                <div class="col-xl-5 col-lg-8 col-md-10">
                    <div class="countdown-offer-inner p-100 bgs-cover text-center" style="background-image: url({{ asset('Main/images/offers/countdown-bg.png') }});">
                        <div class="section-title mb-25 wow fadeInUp delay-0-2s">
                            <span class="sub-title mb-15">up to 25% off</span>
                            <h2>Deals Of the Day</h2>
                            <p>Sociis malesuada cursus laoreet varius over sociosqu mauris sapien duilery casual scelerisque ligula maecenas</p>
                        </div>
                        <ul class="count-down mb-35 wow fadeInUp delay-0-4s" data-date="Jan 31, 2023 00:00:00">
                            <li><span id="days">23</span>days</li>
                            <li><span id="hours">30</span>Hrs</li>
                            <li><span id="minutes">50</span>Mins</li>
                            <li><span id="seconds">40</span>Secs</li>
                        </ul>
                        <a href="shop.html" class="theme-btn style-three wow fadeInUp delay-0-5s">Shop Now</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Count Down Offer Area end -->
        
        
        <!-- New and Top Area start -->
        <section class="new-top-collection pt-95 pb-70">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-md-6">
                        <div class="new-collection mb-30 wow fadeInUp delay-0-2s">
                            <h5 class="title text-uppercase mb-30">New collection</h5>
                            <div class="new-top-products">
                                <div class="product-item style-two">
                                    <div class="image">
                                        <img src="{{ asset('Main/images/products/product-two1.png') }}" alt="Product">
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Underwear</a>
                                        <h6><a href="product-details.html">Striped textile boxer</a></h6>
                                        <div class="prices"><span> $15.00</span> <del> $20.00</del></div>
                                    </div>
                                </div>
                                <div class="product-item style-two">
                                    <div class="image">
                                        <img src="{{ asset('Main/images/products/product-two2.png') }}" alt="Product">
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Clothing</a>
                                        <h6><a href="product-details.html">Men’s Fabric T-Shirts</a></h6>
                                        <div class="prices"><span> $20.00</span> <del> $30.00</del></div>
                                    </div>
                                </div>
                                <div class="product-item style-two">
                                    <div class="image">
                                        <img src="{{ asset('Main/images/products/product-two3.png') }}" alt="Product">
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Accessories</a>
                                        <h6><a href="product-details.html">watch with a silver</a></h6>
                                        <div class="prices"><span> $54.00</span> <del> $60.00</del></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="new-collection mb-30 wow fadeInUp delay-0-4s">
                            <h5 class="title text-uppercase mb-30">Monthly Top</h5>
                            <div class="new-top-products">
                                <div class="product-item style-two">
                                    <div class="image">
                                        <img src="{{ asset('Main/images/products/product-two4.png') }}" alt="Product">
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Clothing</a>
                                        <h6><a href="product-details.html">Fashion Girls Clothe</a></h6>
                                        <div class="prices"><span> $25.00</span> <del> $28.00</del></div>
                                    </div>
                                </div>
                                <div class="product-item style-two">
                                    <div class="image">
                                        <img src="{{ asset('Main/images/products/product-two5.png') }}" alt="Product">
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Exercise</a>
                                        <h6><a href="product-details.html">Sports Track Pants</a></h6>
                                        <div class="prices"><span> $12.00</span> <del> $20.00</del></div>
                                    </div>
                                </div>
                                <div class="product-item style-two">
                                    <div class="image">
                                        <img src="{{ asset('Main/images/products/product-two6.png') }}" alt="Product">
                                    </div>
                                    <div class="content">
                                        <a href="#" class="category">Kid’s Shoe</a>
                                        <h6><a href="product-details.html">premium Nike Shoes </a></h6>
                                        <div class="prices"><span> $25.00</span> <del> $30.00</del></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="cta-offer p-40 text-center mb-30 wow fadeInUp delay-0-6s" style="background-image: url({{ asset('Main/images/offers/cta-offer-bg.jpg') }});">
                            <div class="section-title mb-25">
                                <span class="sub-title mb-15">Spring offer</span>
                                <h3>Save upto 50% this month</h3>
                            </div>
                            <a href="shop.html" class="theme-btn style-three">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- New and Top Area end -->
        
        
        <!-- instagram Gallery Area start -->
        <section class="instagram-gallery-area">
            <div class="container-fluid">
               <div class="section-title text-center mb-50 wow fadeInUp delay-0-2s">
                   <h2>shop instagram</h2>
               </div>
                <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-2 row-cols-small justify-content-center">
                    <div class="col">
                        <div class="instagram-item wow fadeInUp delay-0-2s">
                            <img src="{{ asset('Main/images/instagram/instagram1.jpg') }}" alt="Instagram">
                            <a class="instagram-btn" href="#"><i class="fab fa-instagram"></i> @elena</a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="instagram-item wow fadeInUp delay-0-3s">
                            <img src="{{ asset('Main/images/instagram/instagram2.jpg') }}" alt="Instagram">
                            <a class="instagram-btn" href="#"><i class="fab fa-instagram"></i> @elena</a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="instagram-item wow fadeInUp delay-0-4s">
                            <img src="{{ asset('Main/images/instagram/instagram3.jpg') }}" alt="Instagram">
                            <a class="instagram-btn" href="#"><i class="fab fa-instagram"></i> @elena</a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="instagram-item wow fadeInUp delay-0-5s">
                            <img src="{{ asset('Main/images/instagram/instagram4.jpg') }}" alt="Instagram">
                            <a class="instagram-btn" href="#"><i class="fab fa-instagram"></i> @elena</a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="instagram-item wow fadeInUp delay-0-6s">
                            <img src="{{ asset('Main/images/instagram/instagram5.jpg') }}" alt="Instagram">
                            <a class="instagram-btn" href="#"><i class="fab fa-instagram"></i> @elena</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- instagram Gallery Area end -->
        
        
        <!-- contact info Area start -->
        <section class="contact-info-area pt-70">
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
        
        
        <!-- journal Area start -->
        <section class="journal-area pt-100">
            <div class="container">
               <div class="section-title text-center mb-50">
                   <h2>Popular journal</h2>
               </div>
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-md-6">
                        <div class="journal-item style-three wow fadeInUp delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/blog/journal1.jpg') }}" alt="journal">
                            </div>
                            <div class="content">
                                <ul class="blog-meta">
                                    <li><a href="#">Backpack</a></li>
                                    <li><a href="#">06 aug 2022</a></li>
                                </ul>
                                <h6><a href="blog-details.html">congue sociosqu be tempor lectus maur tellus</a></h6>
                                <a href="blog-details.html" class="read-more">Read more</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="journal-item style-two wow fadeInUp delay-0-4s">
                            <div class="image">
                                <img src="{{ asset('Main/images/blog/journal2.jpg') }}" alt="journal">
                            </div>
                            <div class="content">
                                <ul class="blog-meta">
                                    <li><a href="#">Backpack</a></li>
                                    <li><a href="#">06 aug 2022</a></li>
                                </ul>
                                <h6><a href="blog-details.html">pulvinar ridiculus risus leo elit Nulla ornare</a></h6>
                                <a href="blog-details.html" class="read-more">Read more</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="row justify-content-center">
                            <div class="col-xl-12 col-md-6">
                                <div class="journal-item wow fadeInUp delay-0-6s">
                                    <div class="content">
                                        <ul class="blog-meta">
                                            <li><a href="#">Backpack</a></li>
                                            <li><a href="#">06 aug 2022</a></li>
                                        </ul>
                                        <h6><a href="blog-details.html">Senectus Augue sociosqu be Ultrices sociosqu</a></h6>
                                        <a href="blog-details.html" class="read-more">Read more</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12 col-md-6">
                                <div class="journal-item wow fadeInUp delay-0-7s">
                                    <div class="content">
                                        <ul class="blog-meta">
                                            <li><a href="#">Backpack</a></li>
                                            <li><a href="#">06 aug 2022</a></li>
                                        </ul>
                                        <h6><a href="blog-details.html">Donec ultricies do habitasse netus ten dignissim</a></h6>
                                        <a href="blog-details.html" class="read-more">Read more</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12 col-md-6">
                                <div class="journal-item wow fadeInUp delay-0-8s">
                                    <div class="content">
                                        <ul class="blog-meta">
                                            <li><a href="#">Backpack</a></li>
                                            <li><a href="#">06 aug 2022</a></li>
                                        </ul>
                                        <h6><a href="blog-details.html">Feugiat hac nec felis aenean urna purus facilisi</a></h6>
                                        <a href="blog-details.html" class="read-more">Read more</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- journal Area end -->
        
        
        <!-- Client Logo Area start -->
        <div class="client-logo-area py-70">
            <div class="container">
                <div class="client-logo-wrap">
                    <div class="client-logo-item wow fadeInUp delay-0-2s">
                        <a href="#"><img src="{{ asset('Main/images/client-logo/client-logo1.png') }}" alt="Client Logo"></a>
                    </div>
                    <div class="client-logo-item wow fadeInUp delay-0-3s">
                        <a href="#"><img src="{{ asset('Main/images/client-logo/client-logo2.png') }}" alt="Client Logo"></a>
                    </div>
                    <div class="client-logo-item wow fadeInUp delay-0-4s">
                        <a href="#"><img src="{{ asset('Main/images/client-logo/client-logo3.png') }}" alt="Client Logo"></a>
                    </div>
                    <div class="client-logo-item wow fadeInUp delay-0-5s">
                        <a href="#"><img src="{{ asset('Main/images/client-logo/client-logo4.png') }}" alt="Client Logo"></a>
                    </div>
                    <div class="client-logo-item wow fadeInUp delay-0-6s">
                        <a href="#"><img src="{{ asset('Main/images/client-logo/client-logo5.png') }}" alt="Client Logo"></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Client Logo Area end -->

        @endsection