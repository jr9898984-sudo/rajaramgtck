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
                                View Entity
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
                                            value="{{ isset($companyData) ? $companyData->company_name : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="company_id">Group Name:</label>

                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="entity_name" value="{{ isset($companyData) ? $companyData->entity_name : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="entity_name">Entity Name:</label>

                                    </div>


                                    <!-- Entity Type -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="entity_type_id" value="{{ isset($companyData) ? $companyData->company_type_name : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="entity_type_id">Entity Type:</label>

                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="pincode" value="{{ isset($companyData) ? $companyData->pincode : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="pincode">Pincode:</label>

                                    </div>

                                    <!-- State -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="entity_state_id" value="{{ isset($companyData) ? $companyData->state_name : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="entity_state_id">State:</label>

                                    </div>

                                    <!-- City -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="entity_city_id" value="{{ isset($companyData) ? $companyData->city_name : 'N/A' }}"
                                            readonly>
                                        <label class="required ps-4" for="entity_city_id">City:</label>

                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="lin_number" value="{{ isset($companyData) ? $companyData->lin_number : 'N/A' }}"
                                            readonly>
                                            <label for="lin_number" class="ps-4">LIN #:</label>

                                    </div>

                                    <!-- TAN -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="tan" value="{{ isset($companyData) ? $companyData->tan : 'N/A' }}"
                                            readonly>
                                            <label for="tan" class="ps-4">TAN:</label>

                                    </div>
                                
                                    <!-- Commencement Date -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date"
                                            class="form-control"
                                            id="commencement_date" value="{{ isset($companyData) ? $companyData->commencement_date : 'N/A' }}"
                                            readonly>
                                            <label for="commencement_date" class="ps-4">Operations Start date:</label>

                                    </div>
                            
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="nature_of_work"
                                            name="nature_of_work"
                                            placeholder="Nature of Work"
                                            value="{{ isset($companyData) ? $companyData->nature_of_work : old('nature_of_work') }}"
                                            readonly>
                                            <label for="nature_of_work" class="ps-4">Nature of Work:</label>

                                        @error('nature_of_work')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <!-- Entity Registered Address -->
                                <div class="form-floating col-md-4 mb-3">
                                        <textarea class="form-control" id="entity_reg_office_address"
                                            rows="1" readonly>{{ isset($companyData) ? $companyData->entity_reg_office_address : 'N/A' }}</textarea>

                                            <label class="required ps-4" for="entity_reg_office_address">Entity Registered Address:</label>

                                    </div>
                                </div>

                                <div class="row">
                                    <!-- GST Number -->
                                <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control" id="gst_number"
                                        value="{{ isset($companyData) && $companyData->gst_number ? $companyData->gst_number : 'N/A' }}" readonly>
                                        <label class="required ps-4" for="gst_number">GST Number:</label>

                                        <div class="text-center mt-2">
                                            @if(isset($companyData['gst_number']) && !empty($companyData['gst_number']))
                                                <a href="{{ route('downloadEntityGst', ['gst_number' => $companyData['gst_number']]) }}" target="_blank">
                                                    <img src="{{ $gst_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="GST Image" style="width: 50px; height: auto;">
                                                    <h6 class="mt-2">{{ 'gst_' . $companyData['gst_number'] }}</h6>
                                                </a>
                                            @else
                                                <img src="../assets/images/layouts/page-7/nofiles.png" class="img-fluid" alt="No GST Image" style="width: 50px; height: auto;">
                                                <h6 class="mt-2">No GST available</h6>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- ESIC Code Number -->
                                <div class="form-floating col-md-4 mb-3">
           

                                        <input type="text" class="form-control" id="esic_number"
                                        value="{{ isset($companyData) && $companyData->esic_number ? $companyData->esic_number : 'N/A' }}" readonly>
                                        <label for="esic_number" class="ps-4">ESIC Code Number:</label>

                                        <div class="text-center mt-2">
                                            @if(isset($companyData['esic_number']) && !empty($companyData['esic_number']))
                                                <a href="{{ route('downloadEntityEsic', ['esic_number' => $companyData['esic_number']]) }}" target="_blank">
                                                    <img src="{{ $esic_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="ESIC Image" style="width: 50px; height: auto;">
                                                    <h6 class="mt-2">{{ 'esic_' . $companyData['esic_number'] }}</h6>
                                                </a>
                                            @else
                                                <img src="../assets/images/layouts/page-7/nofiles.png" class="img-fluid" alt="No ESIC Image" style="width: 50px; height: auto;">
                                                <h6 class="mt-2">No ESIC available</h6>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- PF Code Number -->
                                <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control" id="pf_code_number"
                                        value="{{ isset($companyData) && $companyData->pf_code_number ? $companyData->pf_code_number : 'N/A' }}" readonly>
                                        <label for="pf_code_number" class="ps-4">PF Code Number:</label>

                                        <div class="text-center mt-2">
                                            @if(isset($companyData['pf_code_number']) && !empty($companyData['pf_code_number']))
                                                <a href="{{ route('downloadEntityPf', ['pf_code_number' => $companyData['pf_code_number']]) }}" target="_blank">
                                                    <img src="{{ $pf_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PF Image" style="width: 50px; height: auto;">
                                                    <h6 class="mt-2">{{ 'pf_' . $companyData['pf_code_number'] }}</h6>
                                                </a>
                                            @else
                                                <img src="../assets/images/layouts/page-7/nofiles.png" class="img-fluid" alt="No PF Image" style="width: 50px; height: auto;">
                                                <h6 class="mt-2">No PF available</h6>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- PAN -->
                                <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control" id="pan"
                                        value="{{ isset($companyData) && $companyData->pan ? $companyData->pan : 'N/A' }}" readonly>
                                        
                                        <label for="pan" class="ps-4">PAN:</label>

                                        <div class="text-center mt-2">
                                            @if(isset($companyData['pan']) && !empty($companyData['pan']))
                                                <a href="{{ route('downloadEntityPan', ['pan' => $companyData['pan']]) }}" target="_blank">
                                                    <img src="{{ $pan_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PAN Image" style="width: 50px; height: auto;">
                                                    <h6 class="mt-2">{{ 'pan_' . $companyData['pan'] }}</h6>
                                                </a>
                                            @else
                                                <img src="../assets/images/layouts/page-7/nofiles.png" class="img-fluid" alt="No PAN Image" style="width: 50px; height: auto;">
                                                <h6 class="mt-2">No PAN available</h6>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Incorporation Date -->
                                <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control" id="incorporation_date"
                                        value="{{ isset($companyData) && $companyData->incorporation_date ? $companyData->incorporation_date : 'N/A' }}" readonly>
                                        <label for="incorporation_date" class="ps-4">Incorporation Date:</label>

                                        <div class="text-center mt-2">
                                            @if(isset($companyData->incorporation_certificate_path) && !empty($companyData->incorporation_certificate_path))
                                                <a href="{{ route('downloadEntityIncorporationDocument', ['entity_name' => $companyData->entity_name]) }}" target="_blank">
                                                    <img src="{{ $incor_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="Incorporation Image" style="width: 50px; height: auto;">
                                                    <h6 class="mt-2">{{ 'incorporation_' . $companyData->entity_name }}</h6>
                                                </a>
                                            @else
                                                <img src="../assets/images/layouts/page-7/nofiles.png" class="img-fluid" alt="No Incorporation Image" style="width: 50px; height: auto;">
                                                <h6 class="mt-2">No Incorporation Document Uploaded</h6>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>

                                <!-- Submit Button -->
                                <div class="form-group text-center">
                                    
                                    <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/company-entity') }}'">Back</button>
                                </div>
                              
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>