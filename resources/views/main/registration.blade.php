@extends('main.format.layout')
@section('content')
       <!-- Page Banner Start -->
        <div class="page-banner-area bgs-cover pt-25 pb-10" style="background-image: url( {{ asset ('Main/images/background/banner-bg.png') }} );">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="index.html">home</a></li>
                        <li class="breadcrumb-item"><a href="#">Login</a></li>
                        <li class="breadcrumb-item active">Register</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Banner End -->
        
        
        <!-- LogIn Page Area start -->
        <section class="faq-page-area pt-95 pb-100">
            <div class="container">
                <div class="row gap-0 justify-content-center align-items-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="login-image">
                            <img src="{{ asset('Main/images/background/login.jpg') }}" alt="Login">
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <form action="{{route('register')}}" method="post" class="login-form bgc-lighter p-60">
                            <h4 class="title mb-10">Sign Up</h4>
                           
                            <hr>
                            @csrf
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" id="name"  name="name"  placeholder="Enter Name" value="" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email"  name="email" placeholder="Enter Email" value="" required>
                            </div>
                            <div class="form-group">
                                <label for="mobile">Phone</label>
                                <input type="number" id="mobile"  name="mobile"  placeholder="Email Mobile" value="" required>
                            </div>                            
                            <div class="form-group">
                                <label for="text">Address</label>
                                <input type="text" id="address"  name="address"  placeholder="Enter Address" value="" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password"  placeholder="Enter Password" value="" required>
                            </div>                                                                                                                

                            <!-- <div class="form-group d-flex flex-wrap justify-content-between">
                                <div class="left">
                                    <in put type="radio" id="remember">
                                    <label for="remember">Remember Me</label>
                                </div>
                                <div class="right">
                                    <b><a href="#">Forgot your password?</a></b>
                                </div>
                            </div> -->
                            <button class="theme-btn style-two w-100" type="submit">Register</button>
                            <div class="have-account mt-20">
                                <b>Don’t have an account? <a href="{{route('signin')}}">Sign In</a></b>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- LogIn Page Area start -->
@endsection
