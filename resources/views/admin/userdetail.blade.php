@extends('admin.format.layout')
@section('content')

          <div>

               <div class="page-content">

                    <!-- Start Container Fluid -->
                    <div class="container-xxl">


                         <div class="row">
                              <div class="col-lg-4">
                                   <div class="card overflow-hidden">
                                        <div class="card-body">
                                             <div class="bg-primary profile-bg rounded-top p-5 position-relative mx-n3 mt-n3">
                                                  <img src="assets/images/users/avatar-2.jpg" alt="" class="avatar-lg border border-light border-3 rounded-circle position-absolute top-100 start-0 translate-middle ms-5">
                                             </div>
                                             <div class="mt-4 pt-3">
                                                  <h4 class="mb-1"> {{ $userrecord->name }}<i class="bx bxs-badge-check text-success align-middle"></i></h4>
                                                  <div class="mt-2">
                                                       <!-- <a href="#!" class="link-primary fs-15"></a> -->
                                                       <p class="fs-15 mb-1 mt-1"><span class="text-dark fw-semibold">Email : </span> {{ $userrecord->email }}</p>
                                                       <p class="fs-15 mb-0 mt-1"><span class="text-dark fw-semibold">Phone : </span> {{ $userrecord->phone }}</p>
                                                  </div>
                                             </div>
                                        </div>
                                        <div class="card-footer border-top gap-1 hstack">
                                             <a href="#!" class="btn btn-primary w-100">Send Message</a>
                                             <a href="#!" class="btn btn-light w-100">Analytics</a>
                                             <a href="#!" class="btn btn-soft-dark d-inline-flex align-items-center justify-content-center rounded avatar-sm"><i class='bx bx-edit-alt fs-18'></i></a>
                                        </div>
                                   </div>

                                   <div class="card">
                                        <div class="card-header d-flex align-items-center justify-content-between">
                                             <div>
                                                  <h4 class="card-title">Customer Details</h4>
                                             </div>
                                             <div>
                                                  <span class="badge bg-success-subtle text-success px-2 py-1">Active User</span>
                                             </div>

                                        </div>
                                        <div class="card-body py-2">
                                             <div class="table-responsive">
                                                  <table class="table mb-0">
                                                       <tbody>
                                                            <tr>
                                                                 <td class="px-0">
                                                                      <p class="d-flex mb-0 align-items-center gap-1 fw-semibold text-dark">Account ID : </p>
                                                                 </td>
                                                                 <td class="text-dark fw-medium px-0">#AC-278699</td>
                                                            </tr>
                                                            <tr>
                                                                 <td class="px-0">
                                                                      <p class="d-flex mb-0 align-items-center gap-1 fw-semibold text-dark"> Invoice Email : </p>
                                                                 </td>
                                                                 <td class="text-dark fw-medium px-0">michaelaminer@dayrep.com</td>
                                                            </tr>
                                                            <tr>
                                                                 <td class="px-0">
                                                                      <p class="d-flex mb-0 align-items-center gap-1 fw-semibold text-dark"> Delivery Address : </p>
                                                                 </td>
                                                                 <td class="text-dark fw-medium px-0">62, rue des Nations Unies 22000 SAINT-BRIEUC</td>
                                                            </tr>
                                                            <tr>
                                                                 <td class="px-0">
                                                                      <p class="d-flex mb-0 align-items-center gap-1 fw-semibold text-dark"> Language : </p>
                                                                 </td>
                                                                 <td class="text-dark fw-medium px-0">English</td>
                                                            </tr>
                                                            <tr>
                                                                 <td class="px-0">
                                                                      <p class="d-flex mb-0 align-items-center gap-1 fw-semibold text-dark"> Latest Invoice Id : </p>
                                                                 </td>
                                                                 <td class="text-dark fw-medium px-0">#INV2540</td>
                                                            </tr>

                                                       </tbody>
                                                  </table>
                                             </div>
                                        </div>
                                   </div>

                              </div>

                              <div class="col-lg-8">
                                   <div class="row">
                                        <div class="col-lg-4">
                                             <div class="card">
                                                  <div class="card-body">
                                                       <div class="d-flex align-items-center justify-content-between">
                                                            <div>
                                                                 <h4 class="card-title mb-2 d-flex align-items-center gap-2">Total Invoice</h4>
                                                                 <p class="text-muted fw-medium fs-22 mb-0">234</p>
                                                            </div>
                                                            <div>
                                                                 <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                                                      <iconify-icon icon="solar:bill-list-bold-duotone" class="fs-32 text-primary avatar-title"></iconify-icon>
                                                                 </div>
                                                            </div>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                        <div class="col-lg-4">
                                             <div class="card">
                                                  <div class="card-body">
                                                       <div class="d-flex align-items-center justify-content-between">
                                                            <div>
                                                                 <h4 class="card-title mb-2 d-flex align-items-center gap-2">Total Order</h4>
                                                                 <p class="text-muted fw-medium fs-22 mb-0">219</p>
                                                            </div>
                                                            <div>
                                                                 <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                                                      <iconify-icon icon="solar:box-bold-duotone" class="fs-32 text-primary avatar-title"></iconify-icon>
                                                                 </div>
                                                            </div>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                        <div class="col-lg-4">
                                             <div class="card">
                                                  <div class="card-body">
                                                       <div class="d-flex align-items-center justify-content-between">
                                                            <div>
                                                                 <h4 class="card-title mb-2 d-flex align-items-center gap-2">Total Expense</h4>
                                                                 <p class="text-muted fw-medium fs-22 mb-0">$2,189</p>
                                                            </div>
                                                            <div>
                                                                 <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                                                      <iconify-icon icon="solar:chat-round-money-bold-duotone" class="fs-32 text-primary avatar-title"></iconify-icon>
                                                                 </div>
                                                            </div>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>

                                   <div class="card">
                                        <div class="card-header">
                                             <h4 class="card-title">Transaction History</h4>
                                        </div>
                                        <div class="card-body">
                                             <div class="table-responsive">
                                                  <table class="table align-middle mb-0 table-hover table-centered">
                                                       <thead class="bg-light-subtle">
                                                            <tr>
                                                                 <th>Invoice ID</th>
                                                                 <th>Status</th>
                                                                 <th>Total Amount</th>
                                                                 <th>Due Date</th>
                                                                 <th>Payment Method</th>
                                                            </tr>
                                                       </thead>
                                                       <tbody>
                                                            <tr>
                                                                 <td><a href="javascript: void(0);" class="text-body">#INV2540</a> </td>
                                                                 <td> <span class="badge bg-success-subtle text-success py-1 px-2">Completed</span> </td>
                                                                 <td> $421.00 </td>
                                                                 <td> 07 Jan, 2023</td>
                                                                 <td> Mastercard </td>
                                                            </tr>

                                                            <tr>
                                                                 <td><a href="javascript: void(0);" class="text-body">#INV3924</a> </td>
                                                                 <td> <span class="badge bg-danger-subtle text-danger px-2 py-1">Cancel</span> </td>
                                                                 <td> $736.00 </td>
                                                                 <td> 03 Dec, 2023</td>
                                                                 <td> Visa </td>
                                                            </tr>

                                                            <tr>
                                                                 <td><a href="javascript: void(0);" class="text-body">#INV5032</a> </td>
                                                                 <td>
                                                                      <span class="badge bg-success-subtle text-success py-1 px-2">Completed</span>
                                                                 </td>
                                                                 <td> $347.00</td>
                                                                 <td> 28 Sep, 2023 </td>
                                                                 <td> Paypal </td>
                                                            </tr>
                                                            <tr>
                                                                 <td><a href="javascript: void(0);" class="text-body">#INV1695</a> </td>
                                                                 <td><span class="badge bg-primary-subtle text-primary py-1 px-2">Pending</span></td>
                                                                 <td> $457.00 </td>
                                                                 <td>10 Aug, 2023</td>
                                                                 <td> Mastercard</td>
                                                            </tr>
                                                            <tr>
                                                                 <td><a href="javascript: void(0);" class="text-body">#INV8473</a> </td>
                                                                 <td> <span class="badge bg-success-subtle text-success px-2 py-1 ">Completed</span></td>
                                                                 <td> $414.00</td>
                                                                 <td> 22 May, 2023 </td>
                                                                 <td> Visa</td>
                                                            </tr>
                                                       </tbody>
                                                  </table>
                                             </div>
                                        </div>
                                        <div class="card-footer border-top">
                                             <ul class="pagination pagination-rounded m-0 justify-content-end">
                                                  <li class="page-item">
                                                       <a href="#" class="page-link"><i class="bx bx-left-arrow-alt"></i></a>
                                                  </li>
                                                  <li class="page-item active">
                                                       <a href="#" class="page-link">1</a>
                                                  </li>
                                                  <li class="page-item">
                                                       <a href="#" class="page-link">2</a>
                                                  </li>
                                                  <li class="page-item">
                                                       <a href="#" class="page-link">3</a>
                                                  </li>
                                                  <li class="page-item">
                                                       <a href="#" class="page-link"><i class="bx bx-right-arrow-alt"></i></a>
                                                  </li>
                                             </ul>
                                        </div>
                                   </div>
               
                              </div>
                         </div>


                    </div>
                    <!-- End Container Fluid -->

                    <!-- ========== Footer Start ========== -->
                    <footer class="footer">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 text-center">
                                    <script>document.write(new Date().getFullYear())</script> &copy; Larkon. Crafted by <iconify-icon icon="iconamoon:heart-duotone" class="fs-18 align-middle text-danger"></iconify-icon> <a
                                        href="https://1.envato.market/techzaa" class="fw-bold footer-text" target="_blank">Techzaa</a>
                                </div>
                            </div>
                        </div>
                    </footer>
                    <!-- ========== Footer End ========== -->

               </div>
               <!-- ==================================================== -->
               <!-- End Page Content -->
               <!-- ==================================================== -->

          </div>

@endsection
