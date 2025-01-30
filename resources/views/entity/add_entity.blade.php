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
                                        <label for="company"  class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                        <div class="form-floating col-md-4 mb-3 inline-center">
                                            <input type="text" class="form-control @error('entity_name') is-invalid @enderror" id="entity_name" name="entity_name" placeholder="Entity Name"
                                                value="{{ isset($companyData) ? $companyData->entity_name : old('entity_name') }}">
                                                <label   class="ps-4" for="entity_name" class="labelpadding">Entity Name</label>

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
                                            <label for="entity_type_id"  class="ps-4">Entity Type</label>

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
                                            <label for="entity_reg_office_address"  class="ps-4">Entity Registered Address</label>

                                            @error('entity_reg_office_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                               

                                      @include('pincode.pincode')
                                   

 
                                        <!-- TAN Registration -->
                                     <div class="form-floating col-md-4 mb-3 ">

                                            <select class="form-control " id="tan_registered"  name="tan_registered" onchange="toggleTanDocumentField()">                                                        

                                                <option value="{{old('tan_registered')}}" disabled {{ !isset($companyData) && old('tan_registered') === null ? 'selected' : '' }}> Do you have a TAN ?</option>
                                                <option value="Yes" {{ (isset($companyData) && $companyData->tan) || old('tan') ? 'selected' : '' }}>Yes</option>
                                                    <option value="No" {{ old('tan_registered', isset($companyData) && !$companyData->tan ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>


                                        <!-- TAN Field -->
                                        <div class="form-floating col-md-4 mb-3" id="tan_field" 
                                            style="display: {{ isset($companyData) && $companyData->tan_registered == 'Yes' ? 'block' : (old('tan_registered') == 'Yes' ? 'block' : 'none') }};">
                                            <input type="text" class="form-control @error('tan') is-invalid @enderror" 
                                                id="tan" name="tan" placeholder="ABCD12345E"
                                                value="{{ isset($companyData) ? $companyData->tan : old('tan') }}"
                                                pattern="[A-Z]{4}[0-9]{5}[A-Z]{1}" maxlength="10" required>
                                            <label for="tan" class="ps-4">TAN</label>
                                            <div class="invalid-feedback">Please provide a valid TAN Number.</div>
                                        </div>





                                        <div class="form-floating col-md-4 mb-3">
                                            <select class="form-control" id="lin_registered" name="lin_registered" onchange="toggleLinDocumentField()">
                                                <option value="" disabled {{ !isset($companyData) && old('lin_registered') === null ? 'selected' : '' }}>Do you have a LIN?</option>
                                                <option value="Yes" {{ (isset($companyData) && $companyData->lin_registered == 'Yes') || old('lin_registered') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="No" {{ old('lin_registered', isset($companyData) && !$companyData->lin_registered ? 'No' : '') === 'No' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>

                                        <div class="form-floating col-md-4 mb-3" id="lin_number_field" 
                                            style="display: {{ (isset($companyData) && $companyData->lin_registered == 'Yes') || old('lin_registered') == 'Yes' ? 'block' : 'none' }};">
                                            <input type="text" class="form-control @error('lin_number') is-invalid @enderror" 
                                                id="lin_number" name="lin_number" placeholder="L1234567"
                                                value="{{ isset($companyData) ? $companyData->lin_number : old('lin_number') }}"
                                                pattern="^[A-Z]{1}[0-9]{7}$" maxlength="8" required>
                                            <label for="lin_number" class="ps-4">LIN</label>
                                            <div class="invalid-feedback">Please provide a valid LIN Number (e.g., L1234567).</div>
                                        </div>





                                            <div class="form-floating col-md-4 mb-3">

                                                <input type="date"
                                                    class="form-control  @error('commencement_date') is-invalid @enderror"
                                                    id="commencement_date" name="commencement_date"
                                                    value="{{ isset($companyData) ? $companyData->commencement_date : old('commencement_date') }}">
                                                    <label for="commencement_date"  class="ps-4">Operations Start date</label>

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
                                              
                                              
                                                    <label for="nature_of_work"  class="ps-4"> Nature of work</label>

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
                                                    <option value="">  Do you have a GST  ?</option>
                                                    <option value="Yes" {{ (isset($companyData) && $companyData->pf_code_number) || old('pf_code_number') ? 'selected' : '' }}>Yes</option>
                                                    <option value="No" {{ old('pf_registered', isset($companyData) && !$companyData->pf_code_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                </select>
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
                                                pattern="^[0-9]{2}[A-Z]{4}[0-9]{4}[A-Z]{1}[1-9]{1}[A-Z]{1}[0-9]{1}$" maxlength="8" required>
                                            <label for="gst_number" class="ps-4">GST</label>
                                            <div class="invalid-feedback">Please provide a valid GST Number (e.g., GG999999999999999).</div>
                                        </div>

                                            <!-- GST Document Upload -->
                                            <div class="form-floating col-md-4 mb-3" id="gst_document_field"
                                                style="display: {{ isset($companyData) && $companyData->gst_registered === 'Yes' ? 'block' : (old('gst_registered') === 'Yes' ? 'block' : 'none') }};">
                                                <input type="file" class="form-control @error('gst_document') is-invalid @enderror" id="gst_document" name="gst_document">

                                                <div class="invalid-feedback">Please upload the document.</div>

                                                @error('gst_document')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Existing GST Document (Edit View Only) -->
                                            @if(isset($companyData) && !empty($companyData['gst_number']))
                                                <div class="form-floating col-md-4 mb-3" id="update_gst_document_field">
                                                    <a href="{{ route('downloadEntityGst', ['gst_number' => $companyData['gst_number']]) }}" target="_blank">
                                                        <img class="form-control-image" src="{{ $gst_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}"
                                                            alt="GST Document" style="width: 80px; height: auto;">
                                                        <h6 class="mt-2">{{ 'gst_number_' . $companyData['gst_number'] }}</h6>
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
                                                    <option value="">Do you have a ESIC ?</option>
                                                        <option value="Yes" {{ (isset($companyData) && $companyData->esic_number) || old('esic_registered') === 'Yes' ? 'selected' : '' }}>Yes</option>
                                                        <option value="No" {{ old('esic_registered', isset($companyData) && !$companyData->esic_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>



                                            <!-- ESIC Number Field -->
                                            <div class="form-floating col-md-4 mb-3" id="esic_number_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : (old('esic_registered') == 'Yes' ? 'block' : 'none') }};">
                                                <input type="text" class="form-control @error('esic_number') is-invalid @enderror" id="esic_number" name="esic_number" placeholder="GG999999999999999"
                                                    value="{{ isset($companyData) ? $companyData->esic_number : old('esic_number') }}">
                                                    <div class="invalid-feedback">Please provide a valid ESIC Number.</div>
                                                    <input type="hidden" id="original_esic_number" value="{{ isset($companyData) ? $companyData->esic_number : '' }}">
                                                    <label for="esic_number"  class="ps-4">ESIC Number</label>

                                                </div>

                                            <!-- ESIC Document Upload -->
                                            <div class="form-floating col-md-4 mb-3" id="esic_document_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : (old('esic_registered') == 'Yes' ? 'block' : 'none') }};">
                                                <input type="file" class="form-control"  class="form-control @error('esic_document') is-invalid @enderror" id="esic_document" name="esic_document">
                                                <div class="invalid-feedback">Please upload the document.</div>
                                                @error('esic_document')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>



                                            @if(isset($companyData) && !empty($companyData['esic_number']))
                                                <div class="form-floating col-md-4 mb-3" id="update_esic_document_field"
                                                    style="display: {{ $companyData->esic_registered == 'Yes' || old('esic_registered') == 'Yes' ? 'block' : 'none' }};">

                                                    <a href="{{ route('downloadEntityEsic', ['esic_number' => $companyData->esic_number]) }}" target="_blank">
                                                        <img src="{{ $esic_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}"
                                                            class="img-fluid"
                                                            alt="ESIC Image"
                                                            style="width: 80px; height: auto;"/>
                                                        <h5 class="mt-2">
                                                            {{ 'esic_number_' . $companyData->esic_number }}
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
                                                        <option value="">Do you have a PF code?</option>
                                                        <option value="Yes" {{ (isset($companyData) && $companyData->pf_code_number) || old('pf_code_number') ? 'selected' : '' }}>Yes</option>
                                                            <option value="No" {{ old('pf_registered', isset($companyData) && !$companyData->pf_code_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                        </select>
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3" id="pf_code_number_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                                                        <input type="text" class="form-control @error('pf_code_number') is-invalid @enderror" id="pf_code_number" name="pf_code_number" placeholder="AAABC1234567X1"
                                                            value="{{ isset($companyData) ? $companyData->pf_code_number : old('pf_code_number') }}">
                                                        <div id="pfCodeError" class="text-dark" style="display: none;">Invalid PF Code format. Correct format: AAABC1234567X1</div>
                                                        <div class="invalid-feedback">Please provide valid PF Number.</div>
                                                        <input type="hidden" id="original_pf_number" value="{{ isset($companyData) ? $companyData->pf_code_number : '' }}">
                                                        <label for="pf_code_number"  class="ps-4">PF Code Number</label>

                                                        <div class="invalid-feedback">Please provide a valid PF code Number.</div>
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3" id="pf_file_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                                                        <input type="file" class="form-control" id="pf_file" name="pf_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                        @if(isset($companyData) && $companyData->pf_file)
                                                            <div class="mt-2">
                                                                <strong>Current PF Document:</strong>
                                                                <a href="{{ asset('storage/' . $companyData->pf_file) }}" target="_blank">{{ basename($companyData->pf_file) }}</a>
                                                            </div>
                                                        @endif
                                                        <div class="invalid-feedback">Please upload the document.</div>
                                                    </div>

                                                    @if(isset($companyData) && !empty($companyData['pf_code_number']))
                                                    <div class="form-floating col-md-4 mb-3">
                                                                    <a href="{{ route('downloadEntityPf', ['pf_code_number' => $companyData['pf_code_number']]) }}" target="_blank">
                                                                    <img src="{{ $pf_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PF  Image" style="width: 80px; height: auto;"/>
                                                                    <h5 class="mt-2">{{ 'pf_code_number_' . $companyData['pf_code_number'] }}</h5>
                                                                    </a>
                                                                </div>
                                                            @endif

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <select class="form-control" id="pan_registered" name="pan_registered"   data-pre-selected="{{ old('pan_registered') }}" >

                                                        <option value="">Do you have a PAN Card?</option>

                                                            <option value="Yes" {{ (isset($companyData) && $companyData->pan) || old('pan') ? 'selected' : '' }}>Yes</option>

                                                            <option value="No" {{ old('pan_registered', isset($companyData) && !$companyData->pan ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                            </select>
                                                        </div>

                                                        <div class="form-floating col-md-4 mb-3" id="pan_code_number_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                                            <input type="text" class="form-control @error('pan') is-invalid @enderror" id="pan" name="pan" placeholder="PAN Code Number"
                                                                value="{{ isset($companyData) ? $companyData->pan : old('pan') }}">
                                                            <div id="panCodeError" class="text-dark" style="display: none;">Invalid PAN Code format. Correct format: AAAAA1234A</div>
                                                            <div class="invalid-feedback">Please provide valid pan Number.</div>
                                                            <input type="hidden" id="original_pan_number" value="{{ isset($companyData) ? $companyData->pan : '' }}">
                                                            <label for="pan" class="ps-4">PAN Card Number</label>


                                                        </div>


                                                        <div class="form-floating col-md-4 mb-3" id="pan_file_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                                            <input type="file"  class="form-control" class="form-control-file" id="pan_file" name="pan_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                            <div class="invalid-feedback">Please upload the document.</div>
                                                            @if(isset($companyData) && $companyData->pan_file)
                                                                <div class="mt-2">
                                                                    <strong>Current PAN Document:</strong>
                                                                    <a href="{{ asset('storage/' . $companyData->pan_file) }}" target="_blank">{{ basename($companyData->pan_file) }}</a>
                                                                </div>
                                                            @endif
                                                        </div>


                                                        @if(isset($companyData) && !empty($companyData['pan']))
                                                        <div class="form-floating col-md-4 mb-3">
                                                        <a href="{{ route('downloadEntityPan', ['pan' => $companyData['pan']]) }}" target="_blank">
                                                        <img src="{{ $pan_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PAN  Image" style="width: 80px; height: auto;"/>
                                                         <h5 class="mt-2">
                                                            {{ 'pan_' . $companyData['pan'] }}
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
                                                        <label for="incorporation_date"  class="ps-4">Incorporation Date</label>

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
                                                                    {{ basename($companyData->incorp_file) }}
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>


                                                            @if(isset($companyData) && !empty($companyData['incorporation_date']))
                                                        <div class="form-floating col-md-4 mb-3">

                                                            <a href="{{ route('downloadEntityIncorporationDocument', ['entity_name' => $companyData['entity_name']]) }}" target="_blank">
                                                            <img src="{{ $incor_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="Incorporation  Image" style="width: 80px; height: auto;"/>
                                                                <h5 class="mt-2">
                                                                    {{ 'incorporation_' . $companyData['entity_name'] }}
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
                                    <script src="{{ asset('assets/js/company-entity.js') }}"></script>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.6/jquery.inputmask.min.js"></script>

    <!-- <script src="{{ asset('assets/js/company-entity.js') }}"></script> 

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

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
<script>document.addEventListener("DOMContentLoaded", function () {
    let tanInput = document.getElementById("tan");

    if (tanInput) {
        tanInput.addEventListener("input", function () {
            this.value = this.value.toUpperCase(); // Convert to uppercase
            
            // Allow only the correct pattern while typing
            let regex = /^[A-Z]{0,4}[0-9]{0,5}[A-Z]{0,1}$/;

            if (!regex.test(this.value)) {
                this.value = this.value.slice(0, -1); // Remove last invalid character
            }
        });

        // Prevent invalid submission
        tanInput.addEventListener("blur", function () {
            let regexFull = /^[A-Z]{4}[0-9]{5}[A-Z]{1}$/;
            if (!regexFull.test(this.value)) {
                this.setCustomValidity("Please enter a valid TAN (e.g., ABCD12345E).");
            } else {
                this.setCustomValidity(""); // Reset error
            }
        });
    }
});
document.addEventListener("DOMContentLoaded", function () {
    // Function to toggle LIN field visibility based on selection
    function toggleLinDocumentField() {
        const linRegistered = document.getElementById("lin_registered").value;
        const linNumberField = document.getElementById("lin_number_field");

        if (linRegistered === "Yes") {
            linNumberField.style.display = "block";  // Show LIN number field
        } else {
            linNumberField.style.display = "none";  // Hide LIN number field
        }
    }

    // Call the function on page load to set the initial state based on the value
    toggleLinDocumentField();

    // LIN Number Input: Convert to uppercase and apply regex validation
    let linInput = document.getElementById("lin_number");

    if (linInput) {
        linInput.addEventListener("input", function () {
            this.value = this.value.toUpperCase(); // Convert to uppercase
            
            // Allow only the correct pattern while typing
            let regex = /^[A-Z]{0,1}[0-9]{0,7}$/;

            if (!regex.test(this.value)) {
                this.value = this.value.slice(0, -1); // Remove last invalid character
            }
        });

        // Prevent invalid submission
        linInput.addEventListener("blur", function () {
            let regexFull = /^[A-Z]{1}[0-9]{7}$/;
            if (!regexFull.test(this.value)) {
                this.setCustomValidity("Please enter a valid LIN (e.g., L1234567).");
            } else {
                this.setCustomValidity(""); // Reset error
            }
        });
    }
});
document.addEventListener("DOMContentLoaded", function () {
    let gstInput = document.getElementById("gst_number");

    if (gstInput) {
        gstInput.addEventListener("input", function () {
            this.value = this.value.toUpperCase(); // Convert to uppercase
            
            // Allow only the correct pattern while typing
            let regex =  /^[0-9]{0,2}[A-Z]{0,4}[0-9]{0,4}[A-Z]{0,1}[1-9]{0,1}[A-Z]{0,1}[0-9]{0,1}$/;

            if (!regex.test(this.value)) {
                this.value = this.value.slice(0, -1); // Remove last invalid character
            }
        });

        // Prevent invalid submission
        gstInput.addEventListener("blur", function () {
            let regexFull = /^[0-9]{0,2}[A-Z]{0,4}[0-9]{0,4}[A-Z]{0,1}[1-9]{0,1}[A-Z]{0,1}[0-9]{0,1}$/;
            if (!regexFull.test(this.value)) {
                this.setCustomValidity("Please enter a valid TAN (e.g., GG999999999999999).");
            } else {
                this.setCustomValidity(""); // Reset error
            }
        });
    }
});
</script>