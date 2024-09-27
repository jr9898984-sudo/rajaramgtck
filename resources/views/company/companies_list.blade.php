
    <!-- Wrapper Start -->
    <div class="wrapper">
      <div class="content-page">
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm-12">
               <div class="card">
                   <div class="card-header d-flex justify-content-between">
                       <div class="header-title">
                           <h4 class="card-title">Company List</h4>
                       </div>
                   </div>
                   <div class="card-body">
                     <div class="row justify-content-between">
                         <div class="col-sm-6 col-md-6">
                             <div id="user_list_datatable_info" class="dataTables_filter">
                                 <form class="mr-3 position-relative">
                                     <div class="form-group mb-0">
                                         <input type="search" class="form-control" id="exampleInputSearch"
                                             placeholder="Search" aria-controls="user-list-table">
                                     </div>
                                 </form>
                             </div>
                         </div>
                         <div class="col-sm-6 col-md-6">
                             <div class="user-list-files d-flex">
                                 <a class="bg-primary" href="{{'/company/create'}}">
                                     Add new company
                                 </a>

                             </div>
                         </div>
                     </div>
                     <div class="card-body">
                           <div class="row justify-content-between">

                           <div class="table-responsive">
                              <table id="user-list-table" class="table table-striped table-bordered mt-4 " role="grid" aria-describedby="user-list-page-info">
                              <thead>
                                    <tr>
                                       <th scope="col">S.No</th>
                                       <th scope="col">Company Name</th>
                                       <th scope="col">View</th>
                                        <th scope="col">S.No</th>
                                        <th scope="col">Entity Name</th>
                                        <th scope="col">Location</th>
                                        <th scope="col" style="text-align: center";>View</th>
                                    </tr>
                              </thead>
                              <tbody>
                                    <tr>
                                       <td>1</td>
                                       <td>GreenTick HR Solutions</td>
                                       <td>
                                          <div class="flex align-items-center list-user-action">
                                          <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Eye" href="#"><i class="ri-eye-line"></i></a>

                                            <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit" href="#"><i class="ri-pencil-line"></i></a>

                                          </div>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td>2</td>
                                       <td>GreenTick HR Solutions</td>
                                       <td>
                                          <div class="flex align-items-center list-user-action">
                                            <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Eye" href="#"><i class="ri-eye-line"></i></a>

                                             <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit" href="#"><i class="ri-pencil-line"></i></a>
                                          </div>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td>3</td>
                                       <td>GreenTick HR Solutions</td>
                                       <td>
                                          <div class="flex align-items-center list-user-action">
                                          <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Eye" href="#"><i class="ri-eye-line"></i></a>

                                            <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit" href="#"><i class="ri-pencil-line"></i></a>
                                            </div>
                                       </td>
                                    </tr>


                              </tbody>
                              </table>
                           </div>


                           </div>
                     </div>
                  </div>
            </div>
         </div>
      </div>
      </div>
    </div>
    <!-- Wrapper End-->
    @extends('admin-footer-view')

<!-- End Footer -->

