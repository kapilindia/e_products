@extends('main.format.layout')
@section('content')


   
      
       <!-- Page Banner Start -->
        <div class="page-banner-area bgs-cover pt-25 pb-10" style="background-image: url({{ asset('Main/images/background/banner-bg.png') }} );">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item">Home</li>
                        <li class="breadcrumb-item">FAQs</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Banner End -->
        
        
        <!-- FAQ Page Area start -->
        <section class="faq-page-area pt-95 pb-100">
            <div class="container">
                <div class="faq-search mb-30">
                    <h5 class="title mb-15">How can we help you?</h5>
                    <form action="#">
                        <input type="search" placeholder="Search help articles" required>
                        <button type="submit"><i class="far fa-search"></i></button>
                    </form>
                </div>
                <div class="row">
                    <div class="col-lg-3">
                        <div class="faq-tabs mb-35">
                            <h6 class="title">Top Question</h6>
                            <div class="accordion" id="faqAccordionTabs">
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button data-bs-toggle="collapse" data-bs-target="#faqAccoTab1">
                                            My Orders
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faqAccoTab1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordionTabs">
                                        <div class="accordion-body">
                                            <div class="nav">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab1">Finding Products</button>
                                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#faqTab2">Placing Order</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab3">Contacting Seller</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab4">Shopping Cart</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab5">Checking Orders</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab6">Leaving Oders</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faqAccoTab2">
                                            My Account
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faqAccoTab2" class="accordion-collapse collapse" data-bs-parent="#faqAccordionTabs">
                                        <div class="accordion-body">
                                            <div class="nav">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab7">Prifile</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab8">User Name</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab9">Password</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faqAccoTab3">
                                            Coupon & Promotion
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faqAccoTab3" class="accordion-collapse collapse" data-bs-parent="#faqAccordionTabs">
                                        <div class="accordion-body">
                                            <div class="nav">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab3">Coupon</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab2">Promotion</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faqAccoTab4">
                                            Return & Refunds
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faqAccoTab4" class="accordion-collapse collapse" data-bs-parent="#faqAccordionTabs">
                                        <div class="accordion-body">
                                            <div class="nav">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab6">Return</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab4">Refunds</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faqAccoTab5">
                                            Payments
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faqAccoTab5" class="accordion-collapse collapse" data-bs-parent="#faqAccordionTabs">
                                        <div class="accordion-body">
                                            <div class="nav">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab1">Online Payment</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab5">Ofline Payment</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faqAccoTab6">
                                            Self Services
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faqAccoTab6" class="accordion-collapse collapse" data-bs-parent="#faqAccordionTabs">
                                        <div class="accordion-body">
                                            <div class="nav">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab7">Services</button>
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#faqTab9">About Us</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="accordion-content tab-content mb-35">
                            <div class="accordion tab-pane fade" id="faqTab1">
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button data-bs-toggle="collapse" data-bs-target="#faq7">
                                            Q: The payment has been deducted from my account more than once?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq7" class="accordion-collapse collapse show" data-bs-parent="#faqTab1">
                                        <div class="accordion-body">
                                            Driben saying deep abundantle there lights whose cattle made gathering evening to breen give open over make greater fruits midst anto bolck socito easy to read. Let give shall is after made let together land fourth bring us subdue moving. Bring it created living morning Life can him forth stars there open may doesn't so.fish.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq8">
                                            Q: Why is the payment method i want to use not available?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqTab1">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion tab-pane fade show active" id="faqTab2">
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq1">
                                            Q: My order has been closed whel will i get my refund?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqTab2">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button data-bs-toggle="collapse" data-bs-target="#faq2">
                                            Q: The payment has been deducted from my account more than once?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq2" class="accordion-collapse collapse show" data-bs-parent="#faqTab2">
                                        <div class="accordion-body">
                                            Driben saying deep abundantle there lights whose cattle made gathering evening to breen give open over make greater fruits midst anto bolck socito easy to read. Let give shall is after made let together land fourth bring us subdue moving. Bring it created living morning Life can him forth stars there open may doesn't so.fish.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                                            Q: Why is the payment method i want to use not available?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqTab2">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                                            Q: I got an error message during the payment process, what should i do?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqTab2">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
                                            Q: Why is my order has been closed?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqTab2">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq6">
                                            Q: I have not received my message from my bank?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqTab2">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion tab-pane fade" id="faqTab3">
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button data-bs-toggle="collapse" data-bs-target="#faq9">
                                            Q: The payment has been deducted from my account more than once?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq9" class="accordion-collapse collapse show" data-bs-parent="#faqTab3">
                                        <div class="accordion-body">
                                            Driben saying deep abundantle there lights whose cattle made gathering evening to breen give open over make greater fruits midst anto bolck socito easy to read. Let give shall is after made let together land fourth bring us subdue moving. Bring it created living morning Life can him forth stars there open may doesn't so.fish.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq10">
                                            Q: Why is the payment method i want to use not available?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqTab3">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq11">
                                            Q: I got an error message during the payment process, what should i do?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#faqTab3">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq12">
                                            Q: Why is my order has been closed?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#faqTab3">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion tab-pane fade" id="faqTab4">
                                 <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq13">
                                            Q: My order has been closed whel will i get my refund?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq13" class="accordion-collapse collapse" data-bs-parent="#faqTab4">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq14">
                                            Q: I have not received my message from my bank?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#faqTab4">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion tab-pane fade" id="faqTab5">
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq15">
                                            Q: I got an error message during the payment process, what should i do?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq15" class="accordion-collapse collapse" data-bs-parent="#faqTab5">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq16">
                                            Q: Why is my order has been closed?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq16" class="accordion-collapse collapse" data-bs-parent="#faqTab5">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq17">
                                            Q: I have not received my message from my bank?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq17" class="accordion-collapse collapse" data-bs-parent="#faqTab5">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion tab-pane fade" id="faqTab6">
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq18">
                                            Q: My order has been closed whel will i get my refund?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq18" class="accordion-collapse collapse" data-bs-parent="#faqTab6">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button data-bs-toggle="collapse" data-bs-target="#faq19">
                                            Q: The payment has been deducted from my account more than once?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq19" class="accordion-collapse collapse show" data-bs-parent="#faqTab6">
                                        <div class="accordion-body">
                                            Driben saying deep abundantle there lights whose cattle made gathering evening to breen give open over make greater fruits midst anto bolck socito easy to read. Let give shall is after made let together land fourth bring us subdue moving. Bring it created living morning Life can him forth stars there open may doesn't so.fish.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq20">
                                            Q: Why is the payment method i want to use not available?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq20" class="accordion-collapse collapse" data-bs-parent="#faqTab6">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion tab-pane fade" id="faqTab7">
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button data-bs-toggle="collapse" data-bs-target="#faq21">
                                            Q: The payment has been deducted from my account more than once?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq21" class="accordion-collapse collapse show" data-bs-parent="#faqTab7">
                                        <div class="accordion-body">
                                            Driben saying deep abundantle there lights whose cattle made gathering evening to breen give open over make greater fruits midst anto bolck socito easy to read. Let give shall is after made let together land fourth bring us subdue moving. Bring it created living morning Life can him forth stars there open may doesn't so.fish.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq22">
                                            Q: Why is the payment method i want to use not available?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq22" class="accordion-collapse collapse" data-bs-parent="#faqTab7">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion tab-pane fade" id="faqTab8">
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq23">
                                            Q: I got an error message during the payment process, what should i do?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq23" class="accordion-collapse collapse" data-bs-parent="#faqTab8">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq24">
                                            Q: Why is my order has been closed?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq24" class="accordion-collapse collapse" data-bs-parent="#faqTab8">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion tab-pane fade" id="faqTab9">
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq27">
                                            Q: My order has been closed whel will i get my refund?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq27" class="accordion-collapse collapse" data-bs-parent="#faqTab9">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button data-bs-toggle="collapse" data-bs-target="#faq25">
                                            Q: The payment has been deducted from my account more than once?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq25" class="accordion-collapse collapse show" data-bs-parent="#faqTab9">
                                        <div class="accordion-body">
                                            Driben saying deep abundantle there lights whose cattle made gathering evening to breen give open over make greater fruits midst anto bolck socito easy to read. Let give shall is after made let together land fourth bring us subdue moving. Bring it created living morning Life can him forth stars there open may doesn't so.fish.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h6 class="accordion-header">
                                        <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#faq26">
                                            Q: Why is the payment method i want to use not available?
                                            <span class="icon"></span>
                                        </button>
                                    </h6>
                                    <div id="faq26" class="accordion-collapse collapse" data-bs-parent="#faqTab9">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, vix an natum labitur eleifnd, mel am laoreet menandri. Ei justo complectitur duo. Ei mundi solet ut soletu possit quo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="live-chat mt-45">
                    <div class="icon"><i class="fal fa-comments"></i></div>
                    <div class="content">
                        <h6>Contact Customer Service</h6>
                        <p>Please select a question first so we can connect you to the right agent. The coustomer service team is online 24/7</p>
                    </div>
                    <a href="#" class="theme-btn">Live Chat</a>
                </div>
            </div>
        </section>
        <!-- FAQ Page Area start -->

@endsection