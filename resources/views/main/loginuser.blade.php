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
                        <form action="{{route('login')}}" method="post" class="login-form bgc-lighter p-60">
                            <h4 class="title mb-10">Sign In</h4>
                           
                            <hr>
                            @csrf
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input id="email" type="email" name="email" placeholder="Enter Email" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input id="password" type="password" name="password" placeholder="Password" required>
                            </div>
                            <!-- <div class="form-group d-flex flex-wrap justify-content-between">
                                <div class="left">
                                    <input type="radio" id="remember">
                                    <label for="remember">Remember Me</label>
                                </div>
                                <div class="right">
                                    <b><a href="#">Forgot your password?</a></b>
                                </div>
                            </div> -->
                            <button class="theme-btn style-two w-100" type="submit">Register</button>
                            <div class="have-account mt-20">
                                <b>Don’t have an account? <a href="{{route('signup')}}">Sign In</a></b>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- LogIn Page Area start -->
@endsection
