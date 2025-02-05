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
                                {{ isset($edit) ? 'Edit Entity ' : 'Add Entity' }}
                            </h4>
                        </div>

    
                    <div class="card-body ">
                        <div class="new-user-info">
                        <div class="card-body">
                            <div class="new-user-info">
                                <form  id="companyEntityForm" action="{{ '/company-entity' }}" method="post" enctype="multipart/form-data">
                                    <!-- CSRF Token -->
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="entity_id" value="{{ isset($companyData) ? $companyData->company_entity_id : '0' }}">
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                                    <input type="hidden"  id = "form_name_value" name = "form_name_value" value = "{{ isset($edit) ? '1' : '0' }}">
                                    <div class="row">
                                        <!-- Group Name -->
                                        <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4">Group Name <span class="requiredClass">*</span></label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                        <div class="form-floating col-md-4 mb-3 inline-center">
                                            <input type="text" class="form-control @error('entity_name') is-invalid @enderror" id="entity_name" name="entity_name" placeholder="Entity Name"
                                                value="{{ isset($companyData) ? $companyData->entity_name : old('entity_name') }}">
                                                <label   class="ps-4" for="entity_name" class="labelpadding">Entity Name <span class="requiredClass">*</span></label>

                                            @error('entity_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-floating col-md-4 mb-3">

                                            <select class="form-control @error('entity_type_id') is-invalid @enderror" id="entity_type_id" name="entity_type_id">
                                                <option value="">Select entity type</option>
                                                @foreach ($companies_types as $companyType)
                                                    <option value="{{ $companyType->company_type_id }}"
                                                        {{ (old('entity_type_id') == $companyType->company_type_id || (isset($companyData) && !old('entity_type_id') && $companyData->entity_type_id == $companyType->company_type_id)) ? 'selected' : '' }}>
                                                        {{ $companyType->company_type_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="entity_type_id"  class="ps-4">Entity Type <span class="requiredClass">*</span></label>

                                            @error('entity_type_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>



                                                                              
                                        <div class="form-floating col-md-4 mb-3">

                                            <input 
                                                type="text" 
                                                class="form-control @error('entity_reg_office_address') is-invalid @enderror" 
                                                id="entity_reg_office_address" 
                                                name="entity_reg_office_address" 
                                                placeholder="Entity Registered Office Address" 
                                                value="{{ isset($companyData) ? $companyData->entity_reg_office_address : old('entity_reg_office_address') }}" 
                                                required 
                                            />
                                            <label for="entity_reg_office_address"  class="ps-4">Entity Registered Address <span class="requiredClass">*</span></label>

                                            @error('entity_reg_office_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                               

                                      @include('pincode.pincode')
                                   

 
                                        <!-- TAN Registration -->
                                                                                <!-- TAN Registered Dropdown -->
                                            <div class="form-floating col-md-4 mb-3">
                                                <select class="form-control" id="tan_registered" name="tan_registered" onchange="toggleTanDocumentField()">
                                                    <option value="" disabled {{ !isset($companyData) && old('tan_registered') === null ? 'selected' : '' }}>Select</option>
                                                    <option value="Yes" {{ (isset($companyData) && $companyData->tan) || old('tan') ? 'selected' : '' }}>Yes</option>
                                                    <option value="No" {{ old('tan_registered', isset($companyData) && !$companyData->tan ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>
                                                </select>
                                                <label for="tan_registered" class="ps-4">Do you have a TAN? <span class="requiredClass">*</span></label>
                                            </div>

                                            <!-- TAN Field (Initially Hidden If "No" is Selected) -->
                                            <div class="form-floating col-md-4 mb-3" id="tan_field" 
                                                style="display: {{ (isset($companyData) && $companyData->tan_registered == 'Yes') || old('tan_registered') == 'Yes' ? 'block' : 'none' }};">
                                                
                                                <input type="text" class="form-control @error('tan') is-invalid @enderror" 
                                                    id="tan" name="tan" placeholder="ABCD12345E"
                                                    value="{{ isset($companyData) ? $companyData->tan : old('tan') }}"
                                                    pattern="[A-Z]{4}[0-9]{5}[A-Z]{1}" maxlength="10"
                                                    oninput="this.value = this.value.toUpperCase();">
                                                
                                                <label for="tan" class="ps-4">TAN <span class="requiredClass">*</span></label>
                                                
                                                <div class="invalid-feedback">Please provide a valid TAN Number.</div>
                                            </div>





                                                                                    <!-- LIN Registered Dropdown -->
                                            <div class="form-floating col-md-4 mb-3">
                                                <select class="form-control" id="lin_registered" name="lin_registered" onchange="toggleLinDocumentField()">
                                                    <option value="" disabled {{ !isset($companyData) && old('lin_registered') === null ? 'selected' : '' }}>Select</option>
                                                    <option value="Yes" {{ (isset($companyData) && $companyData->lin_registered == 'Yes') || old('lin_registered') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                    <option value="No" {{ old('lin_registered', isset($companyData) && !$companyData->lin_registered ? 'No' : '') === 'No' ? 'selected' : '' }}>No</option>
                                                </select>
                                                <label for="lin_registered" class="ps-4">Do you have a LIN? <span class="requiredClass">*</span></label>
                                            </div>

                                            <!-- LIN Number Input Field (Hidden If "No" is Selected) -->
                                            <div class="form-floating col-md-4 mb-3" id="lin_number_field" 
                                                style="display: {{ (isset($companyData) && $companyData->lin_registered == 'Yes') || old('lin_registered') == 'Yes' ? 'block' : 'none' }};">
                                                
                                                <input type="text" class="form-control @error('lin_number') is-invalid @enderror" 
                                                    id="lin_number" name="lin_number" placeholder="L1234567"
                                                    value="{{ isset($companyData) ? $companyData->lin_number : old('lin_number') }}"
                                                    pattern="^[A-Z]{1}[0-9]{7}$" maxlength="8"
                                                    oninput="this.value = this.value.toUpperCase();">
                                                
                                                <label for="lin_number" class="ps-4">LIN <span class="requiredClass>*</span></label>
                                                
                                                <div class="invalid-feedback">Please provide a valid LIN Number (e.g., L1234567). </div>







                                            <div class="form-floating col-md-4 mb-3">

                                                <input type="date"
                                                    class="form-control  @error('commencement_date') is-invalid @enderror"
                                                    id="commencement_date" name="commencement_date"
                                                    value="{{ isset($companyData) ? $companyData->commencement_date : old('commencement_date') }}">
                                                    <label for="commencement_date"  class="ps-4">Operations Start date <span class="requiredClass">*</span></label>

                                                    @error('commencement_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>



                                            <!-- Nature of Work -->
                                     <div class="form-floating col-md-4 mb-3">

                                                <input type="text"
                                                    class="form-control @error('nature_of_work') is-invalid @enderror"
                                                    id="nature_of_work"
                                                    name="nature_of_work"
                                                    placeholder="Nature of Work"
                                                    value="{{ isset($companyData) ? $companyData->nature_of_work : old('nature_of_work') }}">
                                              
                                              
                                                    <label for="nature_of_work"  class="ps-4"> Nature of work <span class="requiredClass">*</span></label>

                                                    @error('nature_of_work')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>


                                            @if(isset($edit) && isset($companyData) && $companyData->gst_number)
                                           </div >
                                            <div class="row">
                                            @endif

                                                <div class="form-floating col-md-4 mb-3">

                                                <select class="form-control" id="gst_registered" name="gst_registered" data-pre-selected="{{ old('gst_registered') }}" >
                                                    <option value="">  </option>
                                                    <option value="Yes" {{ (isset($companyData) && $companyData->pf_code_number) || old('pf_code_number') ? 'selected' : '' }}>Yes</option>
                                                    <option value="No" {{ old('pf_registered', isset($companyData) && !$companyData->pf_code_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No </option>
                                                         
                                                </select>
                                                <label for="gst_registered" class="ps-4">Do you have a GST  ? <span class="requiredClass">*</span></label>
                                            </div>

                                            <!-- GST Number Field -->
                                            <!-- <div class="form-floating col-md-4 mb-3" id="gst_number_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : (old('gst_registered') == 'Yes' ? 'block' : 'none') }};">
                                                <input type="text" class="form-control @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number" placeholder="GG999999999999999"
                                                    value="{{ isset($companyData) ? $companyData->gst_number : old('esic_number') }}">
                                                    <div class="invalid-feedback">Please provide a valid ESIC Number.</div>
                                                    <input type="hidden" id="original_esic_number" value="{{ isset($companyData) ? $companyData->gst_number : '' }}">
                                                    <label for="gst_number"  class="ps-4">ESIC Number</label>

                                                </div> -->
                                                <div class="form-floating col-md-4 mb-3" id="gst_number_field" 
                                                    style="display: {{ (isset($companyData) && $companyData->gst_registered == 'Yes') || old('gst_registered') == 'Yes' ? 'block' : 'none' }};">
                                                    <input type="text" class="form-control @error('gst_number') is-invalid @enderror" 
                                                        id="gst_number" name="gst_number" placeholder="L1234567"
                                                        value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number') }}"
                                                        pattern="^[0-9]{2}[A-Z]{4}[0-9]{4}[A-Z]{1}[1-9]{1}[A-Z]{1}[0-9]{1}$" maxlength="14" required
                                                        oninput="this.value = this.value.toUpperCase();">
                                                    <label for="gst_number" class="ps-4">GST <span class="requiredClass">*</span></label>
                                                    <div class="invalid-feedback">Please provide a valid GST Number (e.g., 55RRRR4546T6T6).</div>
                                                </div>


                                            <!-- GST Document Upload -->
                                            <div class="form-floating col-md-4 mb-3" id="gst_document_field"
                                                style="display: {{ isset($companyData) && $companyData->gst_registered === 'Yes' ? 'block' : (old('gst_registered') === 'Yes' ? 'block' : 'none') }};">
                                                <input type="file" class="form-control @error('gst_document') is-invalid @enderror" id="gst_document" name="gst_document">

                                                <div class="invalid-feedback">Please upload the document . <span class="requiredClass">*</span></div>

                                                @error('gst_document')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Existing GST Document (Edit View Only) -->
                                            @if(isset($companyData) && !empty($companyData['gst_number']))
                                                <div class="form-floating col-md-4 mb-3" id="update_gst_document_field">
                                                    <a href="{{ route('downloadEntityGst', ['gst_number' => $companyData['gst_number']]) }}" target="_blank">
                                                        <img class="form-control-image" src="{{ $gst_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" 
                                                            alt="GST Document" style="width: 80px; height: auto;" ><span class="requiredClass">*</span>
                                                        <h6 class="mt-2">{{ 'gst_number_' . $companyData['gst_number'] }} </h6>
                                                    </a>
                                                </div>
                                            @endif
                                            @if(isset($edit) && isset($companyData) && $companyData->esic_number)

                                            </div>
                                            <div class  = "row">
                                            @endif

                                          <!-- ESIC Registration -->
                                            <div class="form-floating col-md-4 mb-3">
                                                    <select class="form-control" id="esic_registered" name="esic_registered" data-pre-selected="{{ old('esic_registered') }}" >
                                                    <option value=""></option>
                                                        <option value="Yes" {{ (isset($companyData) && $companyData->esic_number) || old('esic_registered') === 'Yes' ? 'selected' : '' }}>Yes</option>
                                                        <option value="No" {{ old('esic_registered', isset($companyData) && !$companyData->esic_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No </option>
                                                    </select>
                                                    <label for="esic_registered" class="ps-4">Do you have a ESIC  ? <span class="requiredClass">*</span></label>

                                                </div>


                                                <div class="form-floating col-md-4 mb-3" id="esic_number_field" 
                                                    style="display: {{ (isset($companyData) && $companyData->esic_registered == 'Yes') || old('esic_registered') == 'Yes' ? 'block' : 'none' }};">
                                                    <input type="text" class="form-control @error('esic_number') is-invalid @enderror" 
                                                        id="esic_number" name="esic_number" placeholder="GG999999999999999"
                                                        value="{{ isset($companyData) ? $companyData->esic_number : old('esic_number') }}"
                                                        pattern="^[A-Z]{2}\d{15}$"  maxlength="17" required
                                                        oninput="this.value = this.value.toUpperCase();">
                                                    <label for="esic_number" class="ps-4"> <span class="requiredClass">*</span>ESIC</label>
                                                    <div class="invalid-feedback">Please provide a valid ESIC Number (e.g., GG999999999999999).</div>
                                                </div>
                                           

                                            <!-- ESIC Document Upload -->
                                            <div class="form-floating col-md-4 mb-3" id="esic_document_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : (old('esic_registered') == 'Yes' ? 'block' : 'none') }};">
                                                <input type="file" class="form-control"  class="form-control @error('esic_document') is-invalid @enderror" id="esic_document" name="esic_document">
                                                <div class="invalid-feedback">Please upload the document. <span class="requiredClass">*</span></div>
                                                @error('esic_document')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>



                                            @if(isset($companyData) && !empty($companyData['esic_number']))
                                                <div class="form-floating col-md-4 mb-3" id="update_esic_document_field"
                                                    style="display: {{ $companyData->esic_registered == 'Yes' || old('esic_registered') == 'Yes' ? 'block' : 'none' }};">

                                                    <a href="{{ route('downloadEntityEsic', ['esic_number' => $companyData->esic_number]) }}" target="_blank">
                                                        <img src="{{ $esic_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }} "
                                                            class="img-fluid"
                                                            alt="ESIC Image"
                                                            style="width: 80px; height: auto;"/>
                                                        <h5 class="mt-2">
                                                            {{ 'esic_number_' . $companyData->esic_number }} <span class="requiredClass">*</span>
                                                        </h5>
                                                    </a>
                                                </div>
                                            @endif




                                            @if(isset($edit) && isset($companyData) && $companyData->pf_code_number)
                                                    </div>
                                                    <div class = "row">
                                                @endif

                                                <div class="form-floating col-md-4 mb-3">
                                                        <select class="form-control" id="pf_registered" name="pf_registered" data-pre-selected="{{ old('pf_registered') }}" >
                                                        <option value=""></option>
                                                        <option value="Yes" {{ (isset($companyData) && $companyData->pf_code_number) || old('pf_code_number') ? 'selected' : '' }}>Yes</option>
                                                            <option value="No" {{ old('pf_registered', isset($companyData) && !$companyData->pf_code_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No </option>

                                                        </select>
                                                        <label for="pf_registered" class="ps-4">Do you have a PF  ? <span class="requiredClass">*</span></label>

                                                    </div>

                                                   
                                                    <div class="form-floating col-md-4 mb-3" id="pf_code_number_field" 
                                                    style="display: {{ (isset($companyData) && $companyData->pf_registered == 'Yes') || old('pf_registered') == 'Yes' ? 'block' : 'none' }};">
                                                    <input type="text" class="form-control @error('pf_code_number') is-invalid @enderror" 
                                                        id="pf_code_number" name="pf_code_number" placeholder="AAABC1234567X1"
                                                        value="{{ isset($companyData) ? $companyData->pf_code_number : old('pf_code_number') }}"
                                                        pattern="^[A-Z]{2}[A-Z]{3}[0-9]{7}[A-Z0-9]{0,3}$"  maxlength="15" required
                                                        oninput="this.value = this.value.toUpperCase();">
                                                    <label for="pf_code_number" class="ps-4" > <span class="requiredClass">*</span>PF </label>
                                                    <div class="invalid-feedback">Please provide a valid PF Number (e.g., AAABC1234567X1).</div>
                                                </div>
                                           

                                                    <div class="form-floating col-md-4 mb-3" id="pf_file_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                                                        <input type="file" class="form-control" id="pf_file" name="pf_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                        @if(isset($companyData) && $companyData->pf_file)
                                                            <div class="mt-2">
                                                                <strong>Current PF Document:</strong> <span class="requiredClass">*</span>
                                                                <a href="{{ asset('storage/' . $companyData->pf_file) }}" target="_blank">{{ basename($companyData->pf_file) }}</a>
                                                            </div>
                                                        @endif
                                                        <div class="invalid-feedback">Please upload the document.</div>
                                                    </div>

                                                    @if(isset($companyData) && !empty($companyData['pf_code_number']))
                                                    <div class="form-floating col-md-4 mb-3">
                                                                    <a href="{{ route('downloadEntityPf', ['pf_code_number' => $companyData['pf_code_number']]) }}" target="_blank">
                                                                    <img src="{{ $pf_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PF  Image" style="width: 80px; height: auto;"/>
                                                                    <h5 class="mt-2">{{ 'pf_code_number_' . $companyData['pf_code_number'] }} <span class="requiredClass">*</span></h5>
                                                                    </a>
                                                                </div>
                                                            @endif

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <select class="form-control" id="pan_registered" name="pan_registered"   data-pre-selected="{{ old('pan_registered') }}" >

                                                        <option value=""></option>

                                                            <option value="Yes" {{ (isset($companyData) && $companyData->pan) || old('pan') ? 'selected' : '' }}>Yes</option>

                                                            <option value="No" {{ old('pan_registered', isset($companyData) && !$companyData->pan ? 'No' : null) === 'No' ? 'selected' : '' }}>No </option>

                                                            </select>
                                                            <label for="pan_registered"class="ps-4"  >Do you have a PAN  ? <span class="requiredClass">*</span></label>

                                                        </div>

                                                        <div class="form-floating col-md-4 mb-3" id="pan_code_number_field" 
                                                            style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                                            <input type="text" class="form-control @error('pan') is-invalid @enderror" 
                                                                id="pan" name="pan" placeholder="PAN Code Number"
                                                                value="{{ isset($companyData) ? $companyData->pan : old('pan') }}"
                                                                pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" maxlength="10" required 
                                                                oninput="this.value = this.value.toUpperCase();">
                                                            <div id="panCodeError" class="text-dark" style="display: none;">Invalid PAN Code format. Correct format: AAAAA1234A</div>
                                                            <div class="invalid-feedback">Please provide a valid PAN Number (e.g., AAAAA1234A). <span class="requiredClass">*</span></div>
                                                            <input type="hidden" id="original_pan_number" value="{{ isset($companyData) ? $companyData->pan : '' }}">
                                                            <label for="pan" class="ps-4">PAN Card Number</label>
                                                        </div>

                                                       
                                           


                                                        <div class="form-floating col-md-4 mb-3" id="pan_file_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                                            <input type="file"  class="form-control" class="form-control-file" id="pan_file" name="pan_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                            <div class="invalid-feedback">Please upload the document.</div>
                                                            @if(isset($companyData) && $companyData->pan_file)
                                                                <div class="mt-2">
                                                                    <strong>Current PAN Document:</strong> <span class="requiredClass">*</span>
                                                                    <a href="{{ asset('storage/' . $companyData->pan_file) }}" target="_blank">{{ basename($companyData->pan_file) }}</a>
                                                                </div>
                                                            @endif
                                                        </div>


                                                        @if(isset($companyData) && !empty($companyData['pan']))
                                                        <div class="form-floating col-md-4 mb-3">
                                                        <a href="{{ route('downloadEntityPan', ['pan' => $companyData['pan']]) }}" target="_blank">
                                                        <img src="{{ $pan_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PAN  Image" style="width: 80px; height: auto;"/>
                                                         <h5 class="mt-2">
                                                            {{ 'pan_' . $companyData['pan'] }}<span class="requiredClass">*</span>
                                                        </h5>
                                                    </a>
                                                </div>
                                                @endif
                                                @if(isset($edit) && isset($companyData) && $companyData->incorporation_date)

                                                    </div>
                                                    <div class  = "row">
                                                    @endif




                                                <!-- Incorporation Date Field -->
                                                <div class="form-floating col-md-4 mb-3" id="incorp_date_field">

                                                    <input type="date" class="form-control @error('incorporation_date') is-invalid @enderror" id="incorporation_date" name="incorporation_date"
                                                        value="{{ isset($companyData) ? $companyData->incorporation_date : old('incorporation_date') }}">
                                                        <input type="hidden" id="original_incorporation_number" value="{{ isset($companyData) ? $companyData->incorporation_date : '' }}">
                                                        <label for="incorporation_date"  class="ps-4">Incorporation Date <span class="requiredClass">*</span></label>

                                                        @error('incorporation_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>


                                                    <!-- Incorporation Document Upload -->
                                                    <div class="form-floating col-md-4 mb-3" id="incorp_file_field">
                                                        <input type="file" class="form-control @error('incorp_file') is-invalid @enderror" 
                                                            id="incorp_file" name="incorp_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" 
                                                            onchange="validateFileSize(this)">
                                                        
                                                        @error('incorp_file')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror

                                                        <!-- Display current incorporation document if it exists -->
                                                        @if(isset($companyData) && $companyData->incorp_file)
                                                            <div class="mt-2">
                                                                <strong>Current Incorporation Document:</strong>
                                                                <a href="{{ asset('storage/' . $companyData->incorp_file) }}" target="_blank">
                                                                    {{ basename($companyData->incorp_file) }}<span class="requiredClass">*</span>
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>


                                                            @if(isset($companyData) && !empty($companyData['incorporation_date']))
                                                        <div class="form-floating col-md-4 mb-3">

                                                            <a href="{{ route('downloadEntityIncorporationDocument', ['entity_name' => $companyData['entity_name']]) }}" target="_blank">
                                                            <img src="{{ $incor_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="Incorporation  Image" style="width: 80px; height: auto;"/>
                                                                <h5 class="mt-2">
                                                                    {{ 'incorporation_' . $companyData['entity_name'] }}<span class="requiredClass">*</span>
                                                                </h5>
                                                            </a>
                                                        </div>
                                                    </div>
                                                @endif
                                                </div>
                                    <!-- Submit Button -->
                                                 <br>
                                                <div class="form-group col-md-12 text-center ">
                                                    <button class="btn btn-primary bg-secondary" type="submit">Submit</button>
                                                   <a href="/company-entity"> <button type="button" class="btn btn-danger">Cancel</button></a>
                                                </div>
                                            </div>
                                            
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <style>
.requiredClass {
    color: red;
    font-weight: bold;
}
</style>
<script src="{{ asset('assets/js/select-compines.js') }}"></script>

<script src="{{ asset('assets/js/company-entity.js') }}"></script>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.6/jquery.inputmask.min.js"></script>

    <script src="{{ asset('assets/js/company-entity.js') }}"></script> 

    <script src="{{ asset('assets/js/pincode-apicall.js') }}"></script>
   
     @if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif 
 <!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($companyData) ? $companyData->company_id : ''));
let selectedEntityId = @json(old('entity', isset($branchData) ? $branchData->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($branchData) ? $branchData->branch_entity_id : ''));


</script>

