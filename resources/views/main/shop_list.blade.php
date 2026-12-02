@extends('main.format.layout')
@section('content')

       <!-- Page Banner Start -->
        <div class="page-banner-area bgs-cover pt-25 pb-10" style="background-image: url( {{ asset('Main/images/background/banner-bg.png') }}') }} );">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="index.html">home</a></li>
                        <li class="breadcrumb-item active">Shop Grid Layout</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Banner End -->
        
        
        <!-- Shop Page Area start -->
        <section class="shop-page-area py-100">
            <div class="container">
                <div class="shop-shorter rel z-3 mb-5">
                    <div class="sort-text mb-15">
                        Showing 15 of 120 results
                    </div>
                    <ul class="grid-list mb-15">
                        <li><a href="shop.html" class="active"><i class="far fa-border-all"></i></a></li>
                        <li><a href="shop-list.html"><i class="far fa-list-ul"></i></a></li>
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
                    <div class="col-xl-3 col-lg-4 col-sm-6">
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
                    <div class="col-xl-3 col-lg-4 col-sm-6">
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
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-6s">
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
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="product-item wow fadeInUp delay-0-8s">
                            <div class="image">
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