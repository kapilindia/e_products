@extends('main.format.layout')
@section('content')

       <!-- Page Banner Start -->
        <div class="page-banner-area bgs-cover pt-25 pb-10" style="background-image: url( {{ asset('Main/images/background/banner-bg.png') }});">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="index.html">home</a></li>
                        <li class="breadcrumb-item active">Shop List Layout</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Banner End -->
        
        
        <!-- Shop Page Area start -->
        <section class="shop-page-area py-100">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-4">
                        <div class="main-sidebar shop-sidebar rmb-75">
                            <div class="widget widget-menu wow fadeInUp delay-0-2s">
                                <h6 class="widget-title">Category</h6>
                                <ul>
                                    <li><a href="shop-with-sidebar.html">Fashion <span>(10)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">Furniture <span>(12)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">Cosments <span>(10)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">Jewellry <span>(08)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">Kids Items <span>(05)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">Women <span>(11)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">Under Wear <span>(06)</span></a></li>
                                </ul>
                            </div>
                            <div class="widget widget-filter wow fadeInUp delay-0-2s">
                                <h6 class="widget-title">Filter by price</h6>
                                <div class="price-filter-wrap">
                                    <div class="price-slider-range"></div>
                                    <div class="btn-price">
                                        <button>Filter</button>
                                        <input type="text" id="price" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="widget widget-color wow fadeInUp delay-0-2s">
                                <h6 class="widget-title">Color</h6>
                                <ul>
                                    <li><a href="#"><span class="pink"></span> Pink</a></li>
                                    <li><a href="#"><span class="red"></span> Red</a></li>
                                    <li><a href="#"><span class="yellow"></span> Yellow</a></li>
                                    <li><a href="#"><span class="green"></span> Green</a></li>
                                    <li><a href="#"><span class="blue"></span> Blue</a></li>
                                </ul>
                            </div>
                            <div class="widget widget-menu wow fadeInUp delay-0-2s">
                                <h6 class="widget-title">Brands</h6>
                                <ul>
                                    <li><a href="shop-with-sidebar.html">Broughton <span>(20)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">Chivers <span>(09)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">Eagle Brand <span>(30)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">Borden <span>(15)</span></a></li>
                                    <li><a href="shop-with-sidebar.html">almara <span>(18)</span></a></li>
                                </ul>
                            </div>
                            <div class="widget widget-products wow fadeInUp delay-0-2s">
                                <h6 class="widget-title">Recent product</h6>
                                <ul>
                                    <li>
                                        <div class="image">
                                            <img src="{{ asset('Main/images/widgets/product1.png') }}" alt="Product">
                                        </div>
                                        <div class="content">
                                            <h6><a href="product-details.html">Man Towser</a></h6>
                                            <b>$42.00</b>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="image">
                                            <img src="{{ asset('Main/images/widgets/product2.png') }}" alt="Product">
                                        </div>
                                        <div class="content">
                                            <h6><a href="product-details.html">Cotton Shirt</a></h6>
                                            <b>$35.00</b>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="image">
                                            <img src="{{ asset('Main/images/widgets/product3.png') }}" alt="Product">
                                        </div>
                                        <div class="content">
                                            <h6><a href="product-details.html">Rolex Watch</a></h6>
                                            <b>$25.00</b>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-8">
                        <div class="shop-shorter rel z-3 mb-5">
                            <div class="sort-text mb-15">
                                Showing 15 of 120 results
                            </div>
                            <ul class="grid-list mb-15">
                                <li><a href="shop.html"><i class="far fa-border-all"></i></a></li>
                                <li><a href="shop-list.html" class="active"><i class="far fa-list-ul"></i></a></li>
                            </ul>
                            <div class="products-dropdown mb-15">
                                <span class="sort-by">Sort by: </span>
                                <select class="select">
                                    <option value="default" selected>Default Sorting</option>
                                    <option value="new">Latest</option>
                                    <option value="old">Oldest</option>
                                    <option value="hight-to-low">High To Low</option>
                                    <option value="low-to-high">Low To High</option>
                                </select>
                            </div>
                        </div>
                        <div class="product-item product-list wow fadeInUp delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product2.png') }}" alt="Product">
                            </div>
                            <div class="content">
                                <div class="ratting">
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                </div>
                                <h6><a href="product-details.html">Casual Men Short Pants</a></h6>
                                <div class="prices"><span> $24.00</span> <del> $29.00</del></div>
                                <hr>
                                <p>Interdum tempus neque senectus lacinia non lacus semper semper eleifend eros velentine Integer feugiat lacus maecenas sodales sodales dolor amerates forever column boy thunder bibendum for best dolarana metter sensonal.</p>
                                <div class="cart-btns">
                                    <a href="cart.html" class="theme-btn style-two"><i class="far fa-shopping-basket"></i> add to cart</a><br>
                                    <button><i class="far fa-heart"></i></button>
                                    <button><i class="far fa-sync"></i></button>
                                    <button><i class="far fa-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-item product-list wow fadeInUp delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product6.png') }}" alt="Product">
                            </div>
                            <div class="content">
                                <div class="ratting">
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                </div>
                                <h6><a href="product-details.html">Cotton Women Shirt</a></h6>
                                <div class="prices"><span> $35.00</span> <del> $49.00</del></div>
                                <hr>
                                <p>Interdum tempus neque senectus lacinia non lacus semper semper eleifend eros velentine Integer feugiat lacus maecenas sodales sodales dolor amerates forever column boy thunder bibendum for best dolarana metter sensonal.</p>
                                <div class="cart-btns">
                                    <a href="cart.html" class="theme-btn style-two"><i class="far fa-shopping-basket"></i> add to cart</a><br>
                                    <button><i class="far fa-heart"></i></button>
                                    <button><i class="far fa-sync"></i></button>
                                    <button><i class="far fa-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-item product-list wow fadeInUp delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product14.png') }}" alt="Product">
                            </div>
                            <div class="content">
                                <div class="ratting">
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                </div>
                                <h6><a href="product-details.html">Premium Nike Shoes</a></h6>
                                <div class="prices"><span> $232.00</span> <del> $329.00</del></div>
                                <hr>
                                <p>Interdum tempus neque senectus lacinia non lacus semper semper eleifend eros velentine Integer feugiat lacus maecenas sodales sodales dolor amerates forever column boy thunder bibendum for best dolarana metter sensonal.</p>
                                <div class="cart-btns">
                                    <a href="cart.html" class="theme-btn style-two"><i class="far fa-shopping-basket"></i> add to cart</a><br>
                                    <button><i class="far fa-heart"></i></button>
                                    <button><i class="far fa-sync"></i></button>
                                    <button><i class="far fa-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-item product-list wow fadeInUp delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product11.png') }}" alt="Product">
                            </div>
                            <div class="content">
                                <div class="ratting">
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                </div>
                                <h6><a href="product-details.html">Summer Man’s Normal Shirt</a></h6>
                                <div class="prices"><span> $54.00</span> <del> $65.00</del></div>
                                <hr>
                                <p>Interdum tempus neque senectus lacinia non lacus semper semper eleifend eros velentine Integer feugiat lacus maecenas sodales sodales dolor amerates forever column boy thunder bibendum for best dolarana metter sensonal.</p>
                                <div class="cart-btns">
                                    <a href="cart.html" class="theme-btn style-two"><i class="far fa-shopping-basket"></i> add to cart</a><br>
                                    <button><i class="far fa-heart"></i></button>
                                    <button><i class="far fa-sync"></i></button>
                                    <button><i class="far fa-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-item product-list wow fadeInUp delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product13.png') }}" alt="Product">
                            </div>
                            <div class="content">
                                <div class="ratting">
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                </div>
                                <h6><a href="product-details.html">Rolex Silver Casual Watch</a></h6>
                                <div class="prices"><span> $22.00</span> <del> $29.00</del></div>
                                <hr>
                                <p>Interdum tempus neque senectus lacinia non lacus semper semper eleifend eros velentine Integer feugiat lacus maecenas sodales sodales dolor amerates forever column boy thunder bibendum for best dolarana metter sensonal.</p>
                                <div class="cart-btns">
                                    <a href="cart.html" class="theme-btn style-two"><i class="far fa-shopping-basket"></i> add to cart</a><br>
                                    <button><i class="far fa-heart"></i></button>
                                    <button><i class="far fa-sync"></i></button>
                                    <button><i class="far fa-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-item product-list wow fadeInUp delay-0-2s">
                            <div class="image">
                                <img src="{{ asset('Main/images/products/product1.png') }}" alt="Product">
                            </div>
                            <div class="content">
                                <div class="ratting">
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                    <i class="fas fa-star-half-alt rated"></i>
                                </div>
                                <h6><a href="product-details.html">China Men Leather Bag</a></h6>
                                <div class="prices"><span> $24.00</span> <del> $29.00</del></div>
                                <hr>
                                <p>Interdum tempus neque senectus lacinia non lacus semper semper eleifend eros velentine Integer feugiat lacus maecenas sodales sodales dolor amerates forever column boy thunder bibendum for best dolarana metter sensonal.</p>
                                <div class="cart-btns">
                                    <a href="cart.html" class="theme-btn style-two"><i class="far fa-shopping-basket"></i> add to cart</a><br>
                                    <button><i class="far fa-heart"></i></button>
                                    <button><i class="far fa-sync"></i></button>
                                    <button><i class="far fa-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <ul class="pagination style-two">
                            <li class="page-item">
                                <a class="page-link" href="#">Previous</a>
                            </li>
                            <li class="page-item active">
                                <span class="page-link">
                                    1
                                    <span class="sr-only">(current)</span>
                                </span>
                            </li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!-- Shop Page Area end -->
        
        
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