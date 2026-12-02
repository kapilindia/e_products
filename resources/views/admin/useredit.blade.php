@extends('admin.format.layout')
@section('content')

          <div class="page-content">

               <!-- Start Container Fluid -->
               <div class="container-xxl">

                    <div class="row">
                         <form method="post" action="{{ route('Update' , $userrecord->id) }}">
                            @csrf
                         <div class="col-xl-9 col-lg-8 ">
                       
                              <div class="card">
                                   <div class="card-header">
                                        <h4 class="card-title">User Information</h4>
                                   </div>
                                    
                                   <div class="card-body">
                                        <div class="row">
              
                                             <div class="col-lg-6">
                                                       <label for="seller-location" class="form-label">Name</label>
                                                       <div class="input-group mb-3">
                                                            <span class="input-group-text fs-20"><iconify-icon icon="solar:user-bold" class="fs-18"></iconify-icon></span>
                                                            <input type="text"  name="name" class="form-control" placeholder="Add Address" value="{{ $userrecord->name }}">
                                                       </div>
                                              
                                             </div>              
                                             <div class="col-lg-6">
                                         
                                                       <label for="seller-location" class="form-label">Address</label>
                                                       <div class="input-group mb-3">
                                                            <span class="input-group-text fs-20"><iconify-icon icon="solar:point-on-map-bold-duotone" class="fs-18"></iconify-icon></span>
                                                            <input type="text"  name="address" class="form-control" placeholder="Add Address" value="{{ $userrecord->address }}">
                                                       </div>
                                              
                                             </div>
                                             <div class="col-lg-6">
                                                 
                                                       <label for="seller-email" class="form-label">Email</label>
                                                       <div class="input-group mb-3">
                                                            <span class="input-group-text fs-20"><iconify-icon icon="solar:letter-bold-duotone" class="fs-18"></iconify-icon></span>
                                                            <input type="email"  name="email" class="form-control" placeholder="Add Email" value="{{ $userrecord->email }}">
                                                       </div>
                                                  
                                             </div>
                                             <div class="col-lg-6">
                                                  
                                                       <label for="seller-number" class="form-label">Phone Number</label>
                                                       <div class="input-group mb-3">
                                                            <span class="input-group-text fs-20"><iconify-icon icon="solar:outgoing-call-rounded-bold-duotone" class="fs-20"></iconify-icon></span>
                                                            <input type="text"   name="mobile" class="form-control" placeholder="Phone number" value="{{ $userrecord->phone }}">
                                                       </div>
                                                  
                                             </div>
                 
                                        </div>
                                   </div>
                              </div>
  
                              <div class="p-3 bg-light mb-3 rounded">
                                   <div class="row justify-content-end g-2">
                                        <div class="col-lg-2">
                                             <button type="submit" class="btn btn-outline-secondary w-100">Save Change</button>
                                        </div>
                                        <div class="col-lg-2">
                                             <a href="{{ route('List')}}" class="btn btn-primary w-100">Cancel</a>
                                        </div>
                                   </div>
                              </div>
                         </div>
                         </form>
                    </div>



               </div>
               <!-- End Container Fluid -->

               <!-- ========== Footer Start ========== -->
               <footer class="footer">
                    <div class="container-fluid">
                         <div class="row">
                              <div class="col-12 text-center">
                                   <script>document.write(new Date().getFullYear())</script> &copy; Larkon. Crafted by <iconify-icon icon="iconamoon:heart-duotone" class="fs-18 align-middle text-danger"></iconify-icon> <a href="https://1.envato.market/techzaa" class="fw-bold footer-text" target="_blank">Techzaa</a>
                              </div>
                         </div>
                    </div>
               </footer>
               <!-- ========== Footer End ========== -->

          </div>
@endsection