<!DOCTYPE html>
<html lang="en" class="h-100">


<!-- Mirrored from techzaa.in/larkon/admin/auth-signin.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 07 Feb 2026 06:46:06 GMT -->
<head>
     <!-- Title Meta -->
     <meta charset="utf-8" />
     <title>Sign In | Larkon - Responsive Admin Dashboard Template</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="description" content="A fully responsive premium admin dashboard template" />
     <meta name="author" content="Techzaa" />
     <meta http-equiv="X-UA-Compatible" content="IE=edge" />

     <!-- App favicon -->
     <link rel="shortcut icon" href="{{  asset ('Admin/images/favicon.ico') }} ">

     <!-- Vendor css (Require in all Page) -->
     <link href="{{  asset ('Admin/css/vendor.min.css') }} " rel="stylesheet" type="text/css" />

     <!-- Icons css (Require in all Page) -->
     <link href="{{  asset ('Admin/css/icons.min.css') }} " rel="stylesheet" type="text/css" />

     <!-- App css (Require in all Page) -->
     <link href="{{  asset ('Admin/css/app.min.css') }} " rel="stylesheet" type="text/css" />

     <!-- Theme Config js (Require in all Page) -->
     <script src="{{  asset ('Admin/js/config.js') }} "></script>
</head>

<body class="h-100">
     <div class="d-flex flex-column h-100 p-3">
          <div class="d-flex flex-column flex-grow-1">
               <div class="row h-100">
                    <div class="col-xxl-7">
                         <div class="row justify-content-center h-100">
                              <div class="col-lg-6 py-lg-5">
                                   <div class="d-flex flex-column h-100 justify-content-center">
                                        <div class="auth-logo mb-4">
                                             <a href="index.html" class="logo-dark">
                                                  <img src="{{  asset ('Admin/images/logo-dark.png') }} " height="24" alt="logo dark">
                                             </a>

                                             <a href="index.html" class="logo-light">
                                                  <img src="{{  asset ('Admin/images/logo-light.png') }} " height="24" alt="logo light">
                                             </a>
                                        </div>
<!-- @if($errors->any())
@foreach($errors->all as $error)
@endforeach
@endif -->
                                        <h2 class="fw-bold fs-24">Sign In</h2>

                                        <!-- <p class="text-muted mt-1 mb-4">Enter your email address and password to access admin panel.</p> -->

                                        <div class="mb-5">
                                             <form action="{{ route('adminlogin') }}" method="post" class="authentication-form">
                                             @csrf     
                                                  <div class="mb-3">
                                                       <label class="form-label" for="example-email">Username</label>
                                                       <input type="text" id="example-email" name="name" class="form-control bg-" placeholder="Enter your username" value="{{old('Username')}}">
                                                       <span>@error('Username'){{ $message }} @enderror</span>
                                                  </div>
                                                  <div class="mb-3">
                                                       <!-- <a href="auth-password.html" class="float-end text-muted text-unline-dashed ms-1">Reset password</a> -->
                                                       <label class="form-label" for="example-password">Password</label>
                                                       <input type="text" id="example-password" name="password" class="form-control" placeholder="Enter your password"> 
                                                       <span>@error('password'){{ $message }} @enderror</span>
                                                  </div>
                                                  <!-- <div class="mb-3">
                                                       <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" id="checkbox-signin">
                                                            <label class="form-check-label" for="checkbox-signin">Remember me</label>
                                                       </div>
                                                  </div> -->

                                                  <div class="mb-1 text-center d-grid">
                                                       <button class="btn btn-soft-primary" type="submit">Sign In</button>
                                                  </div>
                                             </form>
                                            <!-- 
                                             <p class="mt-3 fw-semibold no-span">OR sign with</p>

                                             <div class="d-grid gap-2">
                                                  <a href="javascript:void(0);" class="btn btn-soft-dark"><i class="bx bxl-google fs-20 me-1"></i> Sign in with Google</a>
                                                  <a href="javascript:void(0);" class="btn btn-soft-primary"><i class="bx bxl-facebook fs-20 me-1"></i> Sign in with Facebook</a>
                                             </div> -->
                                        </div>

                                        <p class="text-danger text-center">Don't have an account? <a href="{{route('adsignup')}}" class="text-dark fw-bold ms-1">Sign Up</a></p>
                                   </div>
                              </div>
                         </div>
                    </div>

                    <div class="col-xxl-5 d-none d-xxl-flex">
                         <div class="card h-100 mb-0 overflow-hidden">
                              <div class="d-flex flex-column h-100">
                                   <img src="{{  asset ('Admin/images/small/img-10.jpg') }}" alt="" class="w-100 h-100">
                              </div>
                         </div>
                    </div>
               </div>
          </div>
     </div>

     <!-- Vendor Javascript (Require in all Page) -->
     <script src="{{  asset ('Admin/js/vendor.js') }} "></script>

     <!-- App Javascript (Require in all Page) -->
     <script src="{{  asset ('Admin/js/app.js') }} "></script>

</body>


<!-- Mirrored from techzaa.in/larkon/admin/auth-signin.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 07 Feb 2026 06:46:06 GMT -->
</html>