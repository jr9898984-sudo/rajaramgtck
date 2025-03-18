<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
      
            <!-- Card Container -->
            <div class="row justify-content-center">
                <div class="col-sm-12">
                    <div class="card shadow-lg border-0 rounded-lg mt-5">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">
                                View Branch
                            </h4>
                        </div>

                    <div class="card-body ">
                        <div class="new-user-info">
                            <form action="{{ '/company-entity' }}" method="post">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <div class="row">
                                    <!-- Company List -->
                                    
                        

                            <div class="row">
                                                
                                <!-- Company List -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control" id="company_id"
                                        value="{{ isset($branchData) ? $branchData->company_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="company_id">Company List:</label>

                                </div>

                                <!-- Entity Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="entity_name" value="{{ isset($branchData) ? $branchData->entity_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="entity_name">Entity Name:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="location_code" value="{{ isset($branchData) ? $branchData->location_code : 'N/A' }}"
                                        readonly>
                                        <label for="location_code" class="ps-4">Location Code:</label>

                                </div>

                                <!-- Director Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_name" value="{{ isset($branchData) ? $branchData->branch_name : 'N/A' }}"
                                        readonly>
                                        <label for="branch_name" class="ps-4">Branch Name:</label>

                                </div>
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_prefix" value="{{ isset($branchData) ? $branchData->branch_prefix : 'N/A' }}"
                                        readonly>
                                        <label for="branch_prefix" class="ps-4">Branch Short Name:</label>

                                </div>
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_manager" value="{{ isset($branchData) ? $branchData->branch_manager : 'N/A' }}"
                                        readonly>
                                        <label for="branch_manager" class="ps-4">Name of Branch Manager :</label>

                                </div>
                        
                            
                            

                                <!-- State -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_state_id" value="{{ isset($branchData) ? $branchData->state_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_state_id"> Branch State:</label>

                                </div>

                                <!-- City -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_city_id" value="{{ isset($branchData) ? $branchData->city_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_city_id"> Branch City:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_address" value="{{ isset($branchData) ? $branchData->branch_address : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_address"> Branch Address:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_category_id" value="{{ isset($branchData) ? $branchData->service_type_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_category_id"> Branch Category:</label>

                                </div>



                                <!-- Commencement Date -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="date"
                                        class="form-control"
                                        id="commencement_date" value="{{ isset($branchData) ? $branchData->commencement_date : 'N/A' }}"
                                        readonly>
                                        <label for="commencement_date" class="ps-4">Commencement Date:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="emp_name" value="{{ isset($branchData) ? $branchData->emp_name : 'N/A' }}"
                                        readonly>
                                        <label for="emp_name" class="ps-4">Name of the Employer:</label>

                                </div>

                                
                                                

                                <!-- Mobile Number (mobile_number) -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="mobile_number" value="{{ isset($branchData) ? $branchData->mobile_number : 'N/A' }}"
                                        readonly>
                                        <label for="mobile_number" class="ps-4">Mobile Number:</label>

                                </div>

                                <!-- Employee Email (emp_mail) -->
                                <div class="form-floating col-md-4 mb-3">
                                <input type="email" class="form-control" id="	Emp_mail"  value="{{ $branchData->	Emp_mail ?? 'N/A' }}" readonly>
                                <label for="Emp_mail" class="ps-4">Employer Email:</label>
                
                            </div>

                            <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="registration_date" value="{{ isset($branchData) ? $branchData->registration_date : 'N/A' }}"
                                        readonly>
                                        <label for="registration_date" class="ps-4">Registration Date:</label>

                                </div>



                            <!-- PF Code Number -->
                            <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control" id="reg_no"
                                    value="{{ isset($branchData) && $branchData->reg_no ? $branchData->reg_no : 'N/A' }}" readonly>
                                    <label for="reg_no" class="ps-4">S&E Registration Number:</label>



                                    <div class="text-center mt-2">
                                @if(isset($branchData['registration_date']) && !empty($branchData['reg_no'] && !empty($branchData['se_doc_path'])))
                                            <a href="{{ route('downloadBranchSe', ['registration_date' => $branchData['registration_date']]) }}" target="_blank">
                                                <img src="{{ $se_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PF Image" style="width: 50px; height: auto;">
                                                <h6 class="mt-2">{{ 'S&E_' . $branchData['reg_no'] }}</h6>
                                            </a>
                                        @else
                                            <img src="../assets/images/layouts/page-7/nofiles.png" class="img-fluid" alt="No PF Image" style="width: 50px; height: auto;">
                                            <h6 class="mt-2">No S&E available</h6>
                                        @endif
                                    </div>
                                </div>

                                    <!-- GST Number -->
                                <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control" id="lwf_number"
                                        value="{{ isset($branchData) && $branchData->lwf_number ? $branchData->lwf_number : 'N/A' }}" readonly>
                                        <label class="required ps-4" for="lwf_number">LWF Number:</label>

                                        <div class="text-center mt-2">
                                            @if(isset($branchData['lwf_number']) && !empty($branchData['lwf_number'])&& !empty($branchData['lwf_doc_path']))
                                            <a href="{{ route('downloadBranchLwf', ['lwf_number' => $branchData['lwf_number']]) }}" target="_blank">
                                                <img src="{{ $lwf_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PF Image" style="width: 50px; height: auto;">
                                                <h6 class="mt-2">{{ 'LWF_' . $branchData['lwf_number'] }}</h6>
                                            </a>
                                        @else
                                            <img src="../assets/images/layouts/page-7/nofiles.png" class="img-fluid" alt="No PF Image" style="width: 50px; height: auto;">
                                            <h6 class="mt-2">No LWF available</h6>
                                        @endif
                                        </div>
                                    </div>

                                    <!-- ESIC Code Number -->
                                <div class="form-floating col-md-4 mb-3">

                                        <input type="text" class="form-control" id="pt_number"
                                        value="{{ isset($branchData) && $branchData->pt_number ? $branchData->pt_number : 'N/A' }}" readonly>
                                        <label for="pt_number" class="ps-4">PT Number:</label>

                                        <div class="text-center mt-2">
                                            @if(isset($branchData['pt_number']) && !empty($branchData['pt_number']) && !empty($branchData['pt_doc_path']))
                                                <a href="{{ route('downloadBranchPt', ['pt_number' => $branchData['pt_number']]) }}" target="_blank">
                                                    <img src="{{ $pt_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PF Image" style="width: 50px; height: auto;">
                                                    <h6 class="mt-2">{{ 'PT_' . $branchData['pt_number'] }}</h6>
                                                </a>
                                            @else
                                                <img src="../assets/images/layouts/page-7/nofiles.png" class="img-fluid" alt="No PF Image" style="width: 50px; height: auto;">
                                                <h6 class="mt-2">No PT available</h6>
                                            @endif
                                        </div>

                                </div>

                            </div>       

                    </div>
                </div>
                <div class="form-group text-center">
                                                            
                <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/branch') }}'">Back</button>
             </div>
                              

          </form>
        </div>
     </div>
    </div>
   </div>
  </div>
  </div>
</div>