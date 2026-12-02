@extends('main.format.layout')
@section('content')
       <!-- Page Banner Start -->
        <div class="page-banner-area bgs-cover pt-25 pb-10" style="background-image: url({{ asset('Main/images/background/banner-bg.png') }}') }});">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="index.html">home</a></li>
                        <li class="breadcrumb-item active">Shopping Cart</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Banner End -->
        
        
        <!-- Shopping Cart Area start -->
        <section class="shopping-cart-area pt-100 pb-65 rel z-1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="cart-table mb-35 wow fadeInLeft delay-0-2s">
                            <table>
                                <thead>
                                    <tr>
                                        <th colspan="2">Products</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="image">
                                                <img src="{{ asset('Main/images/products/cart1.png') }}" alt="Product">
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="title">Polo shirt sleeveless</h6>
                                            <b>$35.00</b>
                                        </td>
                                        <td>
                                            <div class="quantity-input">
                                                <button class="quantity-down">-</button>
                                                <input type="text" value="01" name="quantity">
                                                <button class="quantity-up">+</button>
                                            </div>
                                        </td>
                                        <td>
                                            <b class="price">$35.00</b>
                                            <button type="button" class="close"><i class="far fa-trash-alt"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="image">
                                                <img src="{{ asset('Main/images/products/cart2.png') }}" alt="Product">
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="title">Cotton Women Shirt</h6>
                                            <b>$55.00</b>
                                        </td>
                                        <td>
                                            <div class="quantity-input">
                                                <button class="quantity-down">-</button>
                                                <input type="text" value="02" name="quantity">
                                                <button class="quantity-up">+</button>
                                            </div>
                                        </td>
                                        <td>
                                            <b class="price">$110.00</b>
                                            <button type="button" class="close"><i class="far fa-trash-alt"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="image">
                                                <img src="{{ asset('Main/images/products/cart3.png') }}" alt="Product">
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="title">Man Cotton Soft Shirt</h6>
                                            <b>$65.00</b>
                                        </td>
                                        <td>
                                            <div class="quantity-input">
                                                <button class="quantity-down">-</button>
                                                <input type="text" value="01" name="quantity">
                                                <button class="quantity-up">+</button>
                                            </div>
                                        </td>
                                        <td>
                                            <b class="price">$65.00</b>
                                            <button type="button" class="close"><i class="far fa-trash-alt"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="update-shopping pt-5">
                                <a href="shop.html" class="theme-btn style-two mt-15">update cart</a>
                                <a href="shop.html" class="theme-btn mt-15">continue shipping</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="cart-total mb-35 wow fadeInRight delay-0-2s">
                            <h5 class="title">cart total</h5>
                            <table>
                                <tbody>
                                    <tr>
                                        <td>Subtotal</td>
                                        <td>$160.00</td>
                                    </tr>
                                    <tr>
                                        <td>Shipping</td>
                                        <td>$60.00</td>
                                    </tr>
                                    <tr>
                                        <td>Incl. Vat</td>
                                        <td>$20.00</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Value</strong></td>
                                        <td><b class="price">$240.00</b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <img src="{{ asset('Main/images/footer/payment-method.png') }}" alt="">
                            <div class="form-group mt-30 d-flex">
                                <input id="conditions" type="checkbox">
                                <label for="conditions">I agree with the tearms & conditons</label>
                            </div>
                            <a href="checkout.html" class="theme-btn style-two w-100">Proceed To Checkout</a>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-45">
                    <div class="col-lg-5 col-md-6">
                        <div class="shipping-calculate mb-35 wow fadeInRight delay-0-2s">
                            <h6 class="title">Shipping Calculate</h6>
                            <form action="#">
                                <div class="form-group">
                                    <label for="country">Country</label>
                                    <select name="country" id="country" class="select">
                                        <option value="usa">United States</option>
                                        <option value="uk">United Kingdom</option>
                                        <option value="uae">United Arab Emirates</option>
                                        <option value="bd">Bangladesh</option>
                                        <option value="india">India</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="state">State</label>
                                    <select name="state" id="state" class="select">
                                        <option value="NY">New York</option>
                                        <option value="california">California</option>
                                        <option value="NJ">New Jersey</option>
                                        <option value="NM">New Mexico</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="postal-code">Postal Code</label>
                                    <input id="postal-code" type="text" placeholder="Zip Code">
                                </div>
                                <button class="theme-btn style-two mt-5 w-100" type="submit">calculate shipping</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5 col-md-6 offset-lg-1">
                        <div class="cart-note mb-35 wow fadeInLeft delay-0-2s">
                            <form action="#">
                                <h6 class="title">Cart Note</h6>
                                <div class="form-group">
                                    <label for="note">Note</label>
                                    <textarea name="note" id="note" rows="5" placeholder="Special instruction..."></textarea>
                                </div>
                                <h6 class="title">Coupon Code</h6>
                                <label for="code">code</label>
                                <div class="form-group coupon">
                                    <input id="code" type="text" placeholder="Coupon code">
                                    <button class="theme-btn" type="submit">Apply code</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Shopping Cart Area start -->

        
       
        <!-- Realted Product Area start -->
        <section class="related-products-area pb-100">
            <div class="container">
                <div class="section-title text-center mb-50 wow fadeInUp delay-0-2s">
                    <h2>related Products</h2>
                </div>
                <div class="related-product-slider">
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
                    <div class="product-item wow fadeInUp delay-0-4s">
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
                            <a href="#" class="category">Men’s Fashion</a>
                            <h6><a href="product-details.html">Casual Men Short Pants</a></h6>
                            <div class="prices"><span>$24.00</span> <del> $29.00</del></div>
                        </div>
                    </div>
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
            </div>
        </section>
        <!-- Realted Product Area end -->

@endsection