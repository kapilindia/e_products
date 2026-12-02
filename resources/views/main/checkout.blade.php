@extends('main.format.layout')
@section('content')

       <!-- Page Banner Start -->
        <div class="page-banner-area bgs-cover pt-25 pb-10" style="background-image: url({{ asset('Main/images/background/banner-bg.png') }});">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="index.html">home</a></li>
                        <li class="breadcrumb-item active">Checkout</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Banner End -->
        
        
        <!-- Checkout Page Area start -->
        <section class="checkout-page-area pt-100 pb-45 rel z-1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="billing-address mb-35">
                            <div class="click-for-login mb-30">
                                <i class="far fa-house-user"></i> Returning Customer? <a href="login.html">Click here to login</a>
                            </div>
                            <h5 class="title">Billing Address</h5>
                            <form class="pt-10" action="#">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group wow fadeInUp delay-0-2s">
                                            <label for="first-name">First Name</label>
                                            <input id="first-name" type="text" placeholder="Your Name" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group wow fadeInUp delay-0-3s">
                                            <label for="last-name">Last Name</label>
                                            <input id="last-name" type="text" placeholder="Your Name" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group wow fadeInUp delay-0-4s">
                                            <label for="email">Email</label>
                                            <input id="email" type="email" placeholder="Email Here" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group wow fadeInUp delay-0-5s">
                                            <label for="phone">Phone</label>
                                            <input id="phone" type="text" placeholder="Number" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group wow fadeInUp delay-0-6s">
                                            <label for="company">Company</label>
                                            <input id="company" type="text" placeholder="Company Name (optional)">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group wow fadeInUp delay-0-7s">
                                            <label for="address">Address</label>
                                            <input class="mb-20" id="address" type="text" placeholder="Street Address">
                                            <input type="text" placeholder="Apartment, Suite, Unit (Optional)">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group wow fadeInUp delay-0-8s">
                                            <label for="country">Country</label>
                                            <input id="country" type="text" placeholder="England" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group wow fadeInUp delay-0-9s">
                                            <label for="sate">State</label>
                                            <input id="sate" type="text" placeholder="London" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group wow fadeInUp delay-0-2s">
                                            <label for="city">City</label>
                                            <input id="city" type="text" placeholder="London" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group wow fadeInUp delay-0-4s">
                                            <label for="postcode">Postcode</label>
                                            <input id="postcode" type="text" placeholder="3900" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group d-flex flex-wrap mb-3 mt-5">
                                            <div class="me-3">
                                                <input type="checkbox" id="create-account">
                                                <label for="create-account">Create An Account?</label>
                                            </div>
                                            <div>
                                                <input type="checkbox" id="ship-address">
                                                <label for="ship-address">Ship To Defferent Addess?</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group wow fadeInUp delay-0-6s">
                                            <label for="order-note">Order Notes</label>
                                            <textarea name="order-note" id="order-note" rows="4" placeholder="Note about your orders..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="order-summery mb-35">
                            <h5 class="mb-25">Order Summery</h5>
                            <div class="order-summery-item wow fadeInUp delay-0-2s">
                                <div class="image">
                                    <img src="{{ asset('Main/images/products/cart1.png') }}" alt="Product">
                                </div>
                                <h6>Polo shirt sleeveless</h6>
                                <span class="price">$350.00</span>
                            </div>
                            <div class="order-summery-item wow fadeInUp delay-0-2s">
                                <div class="image">
                                    <img src="{{ asset('Main/images/products/cart2.png') }}" alt="Product">
                                </div>
                                <h6>Polo shirt sleeveless</h6>
                                <span class="price">$350.00</span>
                            </div>
                            <div class="form-group coupon">
                                <input id="code" type="text" placeholder="Discount Code">
                                <button class="theme-btn" type="submit">Apply code</button>
                            </div>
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
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item wow fadeInUp delay-0-2s">
                                    <h6 class="accordion-header" id="headingOne">
                                        <button data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-controls="collapseOne">
                                            Direct Bank Transfer
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Driben saying deep abundantle there lights whose cattle made gathering evening to breen give open over make greater fruits midst anto bolck socito easy to read.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item wow fadeInUp delay-0-2s">
                                    <h6 class="accordion-header" id="headingTwo">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-controls="collapseTwo">
                                            Check Payment
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item wow fadeInUp delay-0-2s">
                                    <h6 class="accordion-header" id="headingThree">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-controls="collapseThree">
                                            Paypal
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="checkout.html" class="theme-btn w-100 wow fadeInUp delay-0-2s">place order</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Checkout Page Area start -->

@endsection