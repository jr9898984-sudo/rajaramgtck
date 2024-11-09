<div class="content-page">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="row">
            <div class="col-sm-12">
                <div class="card bg-secondary">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ isset($edit) ? 'Edit Entity' : 'Add Entity' }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{ '/company-entity' }}" method="post" enctype="multipart/form-data">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="entity_id" value="{{ isset($companyData) ? $companyData->company_entity_id : 0 }}" >
                                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">

                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="company_id">Group Name:</label>
                                        <select class="form-control  @error('company_id') is-invalid @enderror"
                                            name="company_id" id="company_id"
                                            value="{{ isset($companyData) ? $companyData->company_id : old('company_id') }}">
                                            <option value="">Select company</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->company_id }}"
                                                    {{ isset($companyData) && $companyData->company_id == $company->company_id ? 'selected' : old('company_id') }}>
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('company_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_name">Entity Name:</label>
                                        <input type="text"
                                            class="form-control @error('entity_name') is-invalid @enderror"
                                            id="entity_name" name="entity_name" placeholder="Entity Name"
                                            value="{{ isset($companyData) ? $companyData->entity_name : old('entity_name') }}">
                                            @error('entity_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Director Name -->
                                    <div class="form-group col-md-4">
                                        <label for="director_name">Director Name:</label>
                                        <input type="text"
                                            class="form-control  @error('director_name') is-invalid @enderror"
                                            id="director_name" name="director_name" placeholder="Director Name"
                                            value="{{ isset($companyData) ? $companyData->director_name : old('director_name') }}">
                                            @error('director_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                     <div class="form-group col-md-4">
                                        <label class="required" for="entity_type_id">Entity Type:</label>
                                        <select class="form-control @error('entity_type_id') is-invalid @enderror"
                                            id="entity_type_id" name="entity_type_id" >
                                            <option value="">Select entity type</option>
                                            @foreach ($companies_types as $companyType)
                                            <option value="{{ $companyType->company_type_id }}"
                                                {{ (isset($companyData) && old('entity_type_id', $companyData->entity_type_id) == $companyType->company_type_id ? 'selected' : '') }}>
                                                {{ $companyType->company_type_name }}
                                            </option>

                                            @endforeach
                                        </select>
                                        @error('entity_type_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>




                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_state_id"> State:</label>
                                        <select class="form-control @error('entity_state_id') is-invalid @enderror"
                                            id="entity_state_id" name="entity_state_id">
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state_id }}"
                                                    {{(isset($companyData) && $companyData->entity_state_id == $state->state_id) || old('entity_state_id') == $state->state_id ? 'selected' : '' }}>
                                                    {{ $state->state_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('entity_state_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- <div class="form-group col-md-4">
                                        <label class="required" for="entity_city_id"> City:</label>
                                        <select class="form-control @error('entity_city_id') is-invalid @enderror"
                                            id="entity_city_id" name="entity_city_id">
                                            <option value="">Select City</option>
                                            @if (isset($cities))
                                                @foreach ($cities as $city)
                                                    <option value="{{ $city->city_id }}"
                                                        {{ old('entity_city_id') == $city->city_id ? 'selected' : '' }}>
                                                        {{ $city->city_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div> -->


                          <div class="form-group col-md-4">
                            <label class="required" for="entity_city_id">City:</label>
                            <select class="form-control @error('entity_city_id') is-invalid @enderror" id="entity_city_id" name="entity_city_id" >
                                <option value="">Select City</option>
                                @if(isset($cities))
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->city_id }}"
                                            {{ (old('entity_city_id') ?? $companyData->entity_city_id) == $city->city_id ? 'selected' : '' }}>
                                            {{ $city->city_name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('entity_city_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                        </div>









                                    <!-- Number of States -->


                                    <!-- Number of Branch Offices -->


                                    <!-- GST Number -->
                                    <!-- <div class="form-group col-md-4">
                                        <label class="required" for="gst_number">GST Number:</label>
                                        <input type="text"
                                            class="form-control  @error('gst_number') is-invalid @enderror"
                                            id="gst_number" name="gst_number" placeholder="GST Number"
                                            value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number') }}">
                                        <div id="gstError" class="text-dark" style="display: none;">Invalid GST Number
                                            format. The correct format is: 22AAAAA0000A1Z1</div>
                                            @error('gst_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> -->
                                    <!-- <div class="form-group col-md-4">
                                            <label for="gst_registered">GST Registered:</label>
                                            <select class="form-control" id="gst_registered" name="gst_registered">
                                                <option value="" disabled selected>Select an option</option>
                                                <option value="Yes" {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="No" {{ isset($companyData) && $companyData->gst_registered == 'No' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4" id="gst_number_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : 'none' }};">
                                            <label class="required" for="gst_number">GST Number:</label>
                                            <input type="text"
                                                class="form-control @error('gst_number') is-invalid @enderror"
                                                id="gst_number" name="gst_number" placeholder="GST Number"
                                                value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number') }}">
                                            <div id="gstError" class="text-dark" style="display: none;">
                                                Invalid GST Number format. The correct format is: 22AAAAA0000A1Z1
                                            </div>
                                            @error('gst_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-4" id="gst_file_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : 'none' }};">
                                            <label for="gst_file">Upload GST Document (PDF/DOC/Images, Max: 2MB)</label>
                                            <input type="file" class="form-control-file" id="gst_file" name="gst_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        </div> -->
                                        
  
                                        <div class="form-group col-md-4">
                                            <label for="gst_registered">GST Registered:</label>
                                            <select class="form-control" id="gst_registered" name="gst_registered" onchange="toggleGstFields()">
                                                <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                                <option value="Yes" {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="No" {{ isset($companyData) && $companyData->gst_registered == 'No' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4" id="gst_number_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : (old('gst_registered') == 'Yes' ? 'block' : 'none') }};">
                                            <label class="required" for="gst_number">GST Number:</label>
                                            <input type="text" class="form-control @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number" placeholder="GST Number"
                                                value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number') }}">
                                            <div id="gstError" class="text-dark" style="display: none;">
                                                Invalid GST Number format. The correct format is: 22AAAAA0000A1Z1
                                            </div>
                                            @error('gst_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-4" id="gst_file_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : (old('gst_registered') == 'Yes' ? 'block' : 'none') }};">
                                            <label for="gst_file">Upload GST Document (PDF/DOC/Images, Max: 2MB)</label>
                                            <input type="file" class="form-control-file" id="gst_file" name="gst_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                            
                                            @if(isset($companyData) && $companyData->gst_file)
                                                <div class="mt-2">
                                                    <strong>Current GST Document:</strong> 
                                                    <a href="{{ asset('storage/' . $companyData->gst_file) }}" target="_blank">{{ basename($companyData->gst_file) }}</a>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="card-body image-thumb">
    <div class="mb-4 text-center p-3 rounded iq-thumb">
        @if(isset($companyData['gst_number']) && !empty($companyData['gst_number']))
            <a href="{{ route('downloadEntityGst', ['gst_number' => $companyData['gst_number']]) }}" target="_blank">
                <img src="{{ $gst_doc_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="GST Image" />
                <h5 class="mt-2">
                    {{ 'gst_' . $companyData['gst_number'] }}
                </h5>
            </a>
      
        @endif
    </div>
</div>

                                        <div class="form-group col-md-4">
                                                <label for="esic_registered">ESIC Registered:</label>
                                                <select class="form-control" id="esic_registered" name="esic_registered" onchange="toggleEsicFields()">
                                                    <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                                    <option value="Yes" {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                    <option value="No" {{ isset($companyData) && $companyData->esic_registered == 'No' ? 'selected' : '' }}>No</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-4" id="esic_number_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : (old('esic_registered') == 'Yes' ? 'block' : 'none') }};">
                                                <label for="esic_number">ESIC Number:</label>
                                                <input type="text" class="form-control @error('esic_number') is-invalid @enderror" id="esic_number" name="esic_number" placeholder="ESIC Number"
                                                    value="{{ isset($companyData) ? $companyData->esic_number : old('esic_number') }}">
                                                <div id="esicError" class="text-dark" style="display: none;">Please enter a valid ESIC number in the format: XX123456789012345 (2 letters + 15 digits).</div>
                                                @error('esic_number')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-4" id="esic_file_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : (old('esic_registered') == 'Yes' ? 'block' : 'none') }};">
                                                <label for="esic_file">Upload ESIC Document (PDF/DOC/Images, Max: 2MB)</label>
                                                <input type="file" class="form-control-file" id="esic_file" name="esic_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                
                                                @if(isset($companyData) && $companyData->esic_file)
                                                    <div class="mt-2">
                                                        <strong>Current ESIC Document:</strong> 
                                                        <a href="{{ asset('storage/' . $companyData->esic_file) }}" target="_blank">{{ basename($companyData->esic_file) }}</a>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="card-body image-thumb">
                                                <div class="mb-4 text-center p-3 rounded iq-thumb">
                                                    @if(isset($companyData['esic_number']) && !empty($companyData['esic_number']))
                                                        <a href="{{ route('downloadEntityEsic', ['esic_number' => $companyData['esic_number']]) }}" target="_blank">
                                                            <img src="{{ $esic_doc_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="ESIC Image" />
                                                            <h5 class="mt-2">
                                                                {{ 'esic_' . $companyData['esic_number'] }}
                                                            </h5>
                                                        </a>
                                                   
                                                    @endif
                                                </div>
                                            </div>


                                           
                                                                    

                                                                        
                                                                        
                                      <div class="form-group col-md-4">
                                            <label for="pf_registered">PF Code Registered:</label>
                                            <select class="form-control" id="pf_registered" name="pf_registered" onchange="togglePfFields()">
                                                <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                                <option value="Yes" {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="No" {{ isset($companyData) && $companyData->pf_registered == 'No' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>



                                    <div class="form-group col-md-4" id="pf_code_number_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                                        <label for="pf_code_number">PF Code Number:</label>
                                        <input type="text" class="form-control @error('pf_code_number') is-invalid @enderror" id="pf_code_number" name="pf_code_number" placeholder="PF Code Number"
                                            value="{{ isset($companyData) ? $companyData->pf_code_number : old('pf_code_number') }}">
                                        <div id="pfCodeError" class="text-dark" style="display: none;">Invalid PF Code format. Correct format: AAABC1234567X1</div>
                                        @error('pf_code_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4" id="pf_file_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                                        <label for="pf_file">Upload PF Document (PDF/DOC/Images, Max: 2MB)</label>
                                        <input type="file" class="form-control-file" id="pf_file" name="pf_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        
                                        @if(isset($companyData) && $companyData->pf_file)
                                            <div class="mt-2">
                                                <strong>Current PF Document:</strong> 
                                                <a href="{{ asset('storage/' . $companyData->pf_file) }}" target="_blank">{{ basename($companyData->pf_file) }}</a>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="card-body image-thumb">
                                        <div class="mb-4 text-center p-3 rounded iq-thumb">
                                            @if(isset($companyData['pf_code_number']) && !empty($companyData['pf_code_number']))
                                                <a href="{{ route('downloadEntityPf', ['pf_code_number' => $companyData['pf_code_number']]) }}" target="_blank">
                                                    <img src="{{ $pf_doc_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="PF Image" />
                                                    <h5 class="mt-2">
                                                        {{ 'pf_' . $companyData['pf_code_number'] }}
                                                    </h5>
                                                </a>
                                           
                                            @endif
                                        </div>
                                    </div>



                       
                            <!-- <div class="form-group col-md-4">
                                    <label for="pan_registered">PAN Registered:</label>
                                    <select class="form-control" id="pan_registered" name="pan_registered" onchange="togglePanFields()">
                                        <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                        <option value="Yes" {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($companyData) && $companyData->pan_registered == 'No' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-4" id="pan_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                    <label for="pan">PAN:</label>
                                    <input maxlength="10" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}"
                                        title="Please enter valid PAN number. E.g. AAAAA9999A" type="text"
                                        class="form-control @error('pan') is-invalid @enderror" id="pan" name="pan" placeholder="PAN"
                                        value="{{ isset($companyData) ? $companyData->pan : old('pan') }}">
                                    <div id="panError" class="text-dark" style="display: none;">PAN format. Correct format: ABCDE1234F</div>
                                    @error('pan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4" id="pan_file_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                    <label for="pan_file">Upload PAN Document (PDF/DOC/Images, Max: 2MB)</label>
                                    <input type="file" class="form-control-file" id="pan_file" name="pan_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    
                                    @if(isset($companyData) && $companyData->pan_file)
                                        <div class="mt-2">
                                            <strong>Current PAN Document:</strong> 
                                            <a href="{{ asset('storage/' . $companyData->pan_file) }}" target="_blank">{{ basename($companyData->pan_file) }}</a>
                                        </div>
                                    @endif
                                </div> -->
                                <div class="form-group col-md-4">
                            <label for="pan_registered">PAN Registered:</label>
                            <select class="form-control" id="pan_registered" name="pan_registered" onchange="togglePanFields()">
                                <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                <option value="Yes" {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ isset($companyData) && $companyData->pan_registered == 'No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-4" id="pan_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                            <label for="pan">PAN:</label>
                            <input maxlength="10" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}"
                                title="Please enter valid PAN number. E.g. AAAAA9999A" type="text"
                                class="form-control @error('pan') is-invalid @enderror" id="pan" name="pan" placeholder="PAN"
                                value="{{ isset($companyData) ? $companyData->pan : old('pan') }}">
                            <div id="panError" class="text-dark" style="display: none;">PAN format. Correct format: ABCDE1234F</div>
                            @error('pan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-4" id="pan_file_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                            <label for="pan_file">Upload PAN Document (PDF/DOC/Images, Max: 2MB)</label>
                            <input type="file" class="form-control-file" id="pan_file" name="pan_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            
                            @if(isset($companyData) && $companyData->pan_file)
                                <div class="mt-2">
                                    <strong>Current PAN Document:</strong> 
                                    <a href="{{ asset('storage/' . $companyData->pan_file) }}" target="_blank">{{ basename($companyData->pan_file) }}</a>
                                </div>
                            @endif
                        </div>

                                            <div class="card-body image-thumb">
                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                @if(isset($companyData['pan']) && !empty($companyData['pan']))
                                    <a href="{{ route('downloadEntityPan', ['pan_card_number' => $companyData['pan']]) }}" target="_blank">
                                        <img src="{{ $pan_doc_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="PAN Image" />
                                        <h5 class="mt-2">
                                            {{ 'pan_' . $companyData['pan'] }}
                                        </h5>
                                    </a>
                              
                                @endif
                            </div>
                        </div>



                             

                                
                    
                                    <div class="form-group col-md-4">
                                        <label for="tan_registered">TAN Registered:</label>
                                        <select class="form-control" id="tan_registered" name="tan_registered" onchange="toggleTanFields()">
                                            <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                            <option value="Yes" {{ isset($companyData) && $companyData->tan_registered == 'Yes' ? 'selected' : (old('tan_registered') == 'Yes' ? 'selected' : '') }}>Yes</option>
                                            <option value="No" {{ isset($companyData) && $companyData->tan_registered == 'No' ? 'selected' : (old('tan_registered') == 'No' ? 'selected' : '') }}>No</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4" id="tan_field" style="display: {{ isset($companyData) && $companyData->tan_registered == 'Yes' ? 'block' : (old('tan_registered') == 'Yes' ? 'block' : 'none') }};">
                                        <label for="tan">TAN:</label>
                                        <input type="text"
                                            class="form-control @error('tan') is-invalid @enderror" id="tan"
                                            name="tan" placeholder="TAN"
                                            value="{{ isset($companyData) ? $companyData->tan : old('tan') }}">
                                        <div id="tanError" class="text-dark" style="display: none;">
                                            Invalid TAN format. Correct format: ABCD12345E
                                        </div>
                                        @error('tan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <div class="form-group col-md-4">
                                        <label for="lin_registered">LIN Registered:</label>
                                        <select class="form-control" id="lin_registered" name="lin_registered" onchange="toggleLinFields()">
                                            <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                            <option value="Yes" {{ isset($companyData) && $companyData->lin_registered == 'Yes' ? 'selected' : (old('lin_registered') == 'Yes' ? 'selected' : '') }}>Yes</option>
                                            <option value="No" {{ isset($companyData) && $companyData->lin_registered == 'No' ? 'selected' : (old('lin_registered') == 'No' ? 'selected' : '') }}>No</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4" id="lin_number_field" style="display: {{ isset($companyData) && $companyData->lin_registered == 'Yes' ? 'block' : (old('lin_registered') == 'Yes' ? 'block' : 'none') }};">
                                        <label for="lin_number">LIN #:</label>
                                        <input type="text"
                                            class="form-control @error('lin_number') is-invalid @enderror"
                                            id="lin_number" name="lin_number" placeholder="LIN"
                                            value="{{ isset($companyData) ? $companyData->lin_number : old('lin_number') }}">
                                        <div id="linError" class="text-dark" style="display: none;">
                                            Invalid LIN format. Correct format: L1234567
                                        </div>
                                        @error('lin_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>




                                    <!-- COI Date -->
                                    <div class="form-group col-md-4">
                                        <label for="incorporation_date">Incorporation Date:</label>
                                        <input type="date"
                                            class="form-control  @error('incorporation_date') is-invalid @enderror"
                                            id="incorporation_date" name="incorporation_date"
                                            value="{{ isset($companyData) ? $companyData->incorporation_date : old('incorporation_date') }}">
                                            @error('incorporation_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Commencement Date -->
                                    <div class="form-group col-md-4">
                                        <label for="commencement_date">Commencement Date:</label>
                                        <input type="date"
                                            class="form-control  @error('commencement_date') is-invalid @enderror"
                                            id="commencement_date" name="commencement_date"
                                            value="{{ isset($companyData) ? $companyData->commencement_date : old('commencement_date') }}">
                                            @error('commencement_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                        
                                    <div class="form-group col-md-4">
                                        <label for="no_of_directors">Number of Directors:</label>
                                        <input type="number"
                                            class="form-control @error('no_of_directors') is-invalid @enderror"
                                            id="no_of_directors" name="no_of_directors" placeholder="Number of Directors"

                                            value="{{ old('no_of_directors', $companyData->no_of_directors ?? '') }}"
                                             value="{{ old('no_of_directors', isset($companyData) ? $companyData->no_of_directors : '') }}">

                                        @error('no_of_directors')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- <div class="form-group col-md-4">
                                        <label for="no_of_directors">Number of Directors:</label>
                                        <input type="number"
                                            class="form-control @error('no_of_directors') is-invalid @enderror"
                                            id="no_of_directors" name="no_of_directors" placeholder="Number of Directors"
                                            value="{{ old('no_of_directors', isset($companyData) ? $companyData->no_of_directors : '') }}">
                                        
                                        @error('no_of_directors')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> -->

                                    <!-- <div class="form-group col-md-4">
                                        <label for="incorporation_doc_file">Upload Incorporation Document (PDF/DOC/Images, Max: 2MB)</label>
                                        <input type="file" class="form-control-file" id="incorporation_doc_file" name="incorporation_doc_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" >
                                    </div>  -->
                                   <!-- Check if we are editing an entity (i.e., $companyData exists) -->
                           <div class="form-group col-md-4" id="incorporation_file_field" style="display: block;">
    <label for="incorporation_doc_file">Upload Incorporation Document (PDF/DOC/Images, Max: 2MB)</label>
    <input type="file" class="form-control-file" id="incorporation_doc_file" name="incorporation_doc_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
    
    <!-- Display the current document and download link if exists (only in Edit Form) -->
    @if(isset($companyData) && $companyData->incorporation_certificate_path)
        <div class="mt-2">
            <strong>Current Incorporation Document:</strong> 
            <a href="{{ asset('storage/' . $companyData->incorporation_certificate_path) }}" target="_blank">{{ basename($companyData->incorporation_certificate_path) }}</a>
        </div>
    @endif
</div>

<!-- Display Incorporation Document Image (only if exists, i.e., in Edit Form) -->
@if(isset($companyData->incorporation_certificate_path) && !empty($companyData->incorporation_certificate_path))
    <div class="card-body image-thumb">
        <div class="mb-4 text-center p-3 rounded iq-thumb">
            <a href="{{ route('downloadEntityIncorporationDocument', ['doc_path' => $companyData->incorporation_certificate_path]) }}" target="_blank">
                <img src="{{ asset('storage/' . $companyData->incorporation_certificate_path) }}" class="img-fluid" alt="Incorporation Document Image" />
                <h5 class="mt-2">
                    {{ basename($companyData->incorporation_certificate_path) }}
                </h5>
            </a>
        </div>
    </div>
@else
    <!-- In Add Entity Form, display a default message or image (no document uploaded) -->
    <div class="card-body image-thumb">
        <div class="mb-4 text-center p-3 rounded iq-thumb">
            <img src="{{ asset('assets/images/layouts/page-7/default.png') }}" class="img-fluid" alt="Default Image" />
            <h5 class="mt-2">No Document Uploaded</h5>
        </div>
    </div>
@endif




                                    <div class="form-group col-md-4">
                                            <label for="nature_of_work">Nature of Work:</label>
                                            <input type="text" 
                                                class="form-control @error('nature_of_work') is-invalid @enderror" 
                                                id="nature_of_work" 
                                                name="nature_of_work" 
                                                placeholder="Nature of Work" 
                                                value="{{ isset($companyData) ? $companyData->nature_of_work : old('nature_of_work') }}">
                                            @error('nature_of_work')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                                <div class="form-group col-md-4">
                                        <label class="required" for="entity_reg_office_address">Entity Registered Address:</label>
                                        <textarea class="form-control @error('entity_reg_office_address') is-invalid @enderror"
                                            id="entity_reg_office_address" name="entity_reg_office_address"
                                            placeholder="Entity Registered Office Address"
                                            rows="2">{{ isset($companyData) ? $companyData->entity_reg_office_address : old('entity_reg_office_address') }}</textarea>
                                            @error('entity_reg_office_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                     








                                    <!-- Director Name -->

                                </div>

                                <!-- Submit Button -->
                                <button class="btn btn-primary bg-secondary" type="submit">Submit</button>
                                <button type="button" onclick="window.history.back();" class="btn btn-danger">Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('pan').addEventListener('input', function() {
        var panInput = this.value;
        var panError = document.getElementById('panError');

        // Regular expression for valid PAN format
        var panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;

        // Validate PAN as the user types
        if (panRegex.test(panInput)) {
            panError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            panError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });
   
    document.getElementById('tan').addEventListener('input', function() {
        var tanInput = this.value;
        var tanError = document.getElementById('tanError');

        // Regular expression for valid TAN format
        var tanRegex = /^[A-Z]{4}[0-9]{5}[A-Z]{1}$/;

        // Validate TAN as the user types
        if (tanRegex.test(tanInput)) {
            tanError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            tanError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });
    document.getElementById('tan_registered').addEventListener('change', function () {
        var tanField = document.getElementById('tan_field');
        if (this.value === 'Yes') {
            tanField.style.display = 'block';  // Show TAN if TAN Registered is "Yes"
        } else {
            tanField.style.display = 'none';   // Hide TAN if TAN Registered is "No"
        }
    });

    document.getElementById('lin_number').addEventListener('input', function() {
        var linInput = this.value;
        var linError = document.getElementById('linError');
        // Regular expression for valid LIN format (example: L1234567)
        var linRegex = /^[A-Z]{1}[0-9]{7}$/;

        // Validate LIN as the user types
        if (linRegex.test(linInput)) {
            linError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            linError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });

   
    // Event listener to toggle LIN Number field visibility based on LIN Registered selection
    document.getElementById('lin_registered').addEventListener('change', function () {
        var linField = document.getElementById('lin_number_field');
        if (this.value === 'Yes') {
            linField.style.display = 'block';  // Show LIN Number if LIN Registered is "Yes"
        } else {
            linField.style.display = 'none';   // Hide LIN Number if LIN Registered is "No"
        }
    });
    
    document.getElementById('pf_code_number').addEventListener('input', function() {
        var pfCodeInput = this.value;
        var pfCodeError = document.getElementById('pfCodeError');

        // Regular expression for valid PF Code format
        var pfCodeRegex = /^[A-Z]{2}[A-Z]{3}[0-9]{7}[A-Z0-9]{0,3}$/;

        // Validate PF Code as the user types
        if (pfCodeRegex.test(pfCodeInput)) {
            pfCodeError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            pfCodeError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });
    document.getElementById('pf_registered').addEventListener('change', function () {
        var pfCodeField = document.getElementById('pf_code_number_field');
        var pfFileField = document.getElementById('pf_file_field');
        
        if (this.value === 'Yes') {
            pfCodeField.style.display = 'block';    // Show PF Code field if PF Registered is "Yes"
            pfFileField.style.display = 'block';    // Show PF File Upload field
        } else {
            pfCodeField.style.display = 'none';     // Hide PF Code field if PF Registered is "No"
            pfFileField.style.display = 'none';     // Hide PF File Upload field
        }
    });
    document.getElementById('gst_number').addEventListener('input', function() {
        var gstInput = this.value;
        var gstError = document.getElementById('gstError');

        // Regular expression for valid GST Number format
        var gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;

        // Validate GST Number as the user types
        if (gstRegex.test(gstInput)) {
            gstError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            gstError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });
    function toggleGstFields() {
        var gstRegistered = document.getElementById("gst_registered").value;
        var gstNumberField = document.getElementById("gst_number_field");
        var gstFileField = document.getElementById("gst_file_field");

        if (gstRegistered === 'Yes') {
            gstNumberField.style.display = 'block';
            gstFileField.style.display = 'block';
        } else {
            gstNumberField.style.display = 'none';
            gstFileField.style.display = 'none';
        }
    }

    // Initialize the visibility of the fields when the page loads (in case of pre-selection)
    document.addEventListener("DOMContentLoaded", function() {
        toggleGstFields();
    });
    //  function toggleGstFields() {
    //     var gstRegistered = document.getElementById('gst_registered').value;
    //     var gstNumberField = document.getElementById('gst_number_field');
    //     var gstFileField = document.getElementById('gst_file_field');

    //     // Show fields if GST Registered is "Yes"
    //     if (gstRegistered === 'Yes') {
    //         gstNumberField.style.display = 'block';
    //         gstFileField.style.display = 'block';
    //     } else {
    //         gstNumberField.style.display = 'none';
    //         gstFileField.style.display = 'none';
    //     }
    // }

    // document.getElementById('gst_registered').addEventListener('change', toggleGstFields);

    // // Initial state based on saved data or default
    // window.addEventListener('DOMContentLoaded', function () {
    //     toggleGstFields();
    // });
   
    // function toggleEsicFields() {
    //     var esicRegistered = document.getElementById('esic_registered').value;
    //     var esicNumberField = document.getElementById('esic_number_field');
    //     var esicFileField = document.getElementById('esic_file_field');

    //     // Show fields if ESIC Registered is "Yes"
    //     if (esicRegistered === 'Yes') {
    //         esicNumberField.style.display = 'block';
    //         esicFileField.style.display = 'block';
    //     } else {
    //         esicNumberField.style.display = 'none';
    //         esicFileField.style.display = 'none';
    //     }
    // }

    // document.getElementById('esic_registered').addEventListener('change', toggleEsicFields);

    // // Initial state based on saved data or default
    // window.addEventListener('DOMContentLoaded', function () {
    //     toggleEsicFields();
    // });



    

//     document.getElementById('pan_registered').addEventListener('change', function () {
//     var panField = document.getElementById('pan_field');
//     if (this.value === 'Yes') {
//         panField.style.display = 'block';  // Show PAN field if PAN Registered is "Yes"
//     } else {
//         panField.style.display = 'none';   // Hide PAN field if PAN Registered is "No"
//     }
// });

// // Trigger the change event on page load to set the initial state
// window.addEventListener('DOMContentLoaded', function () {
//     document.getElementById('pan_registered').dispatchEvent(new Event('change'));
// });
// document.getElementById('pan_registered').addEventListener('change', function () {
//         var panField = document.getElementById('pan_field');
//         var panFileField = document.getElementById('pan_file_field');
        
//         if (this.value === 'Yes') {
//             panField.style.display = 'block';       // Show PAN field if PAN Registered is "Yes"
//             panFileField.style.display = 'block';   // Show PAN File Upload field
//         } else {
//             panField.style.display = 'none';        // Hide PAN field if PAN Registered is "No"
//             panFileField.style.display = 'none';    // Hide PAN File Upload field
//         }
//     });

function togglePanFields() {
        var panRegistered = document.getElementById("pan_registered").value;
        var panField = document.getElementById("pan_field");
        var panFileField = document.getElementById("pan_file_field");

        if (panRegistered === 'Yes') {
            panField.style.display = 'block';
            panFileField.style.display = 'block';
        } else {
            panField.style.display = 'none';
            panFileField.style.display = 'none';
        }
    }
    function toggleLinFields() {
        var linRegistered = document.getElementById("lin_registered").value;
        var linNumberField = document.getElementById("lin_number_field");

        if (linRegistered === 'Yes') {
            linNumberField.style.display = 'block';
        } else {
            linNumberField.style.display = 'none';
        }
    }

    // Initialize the visibility of the fields when the page loads (in case of pre-selection)
    document.addEventListener("DOMContentLoaded", function() {
        toggleLinFields();
    });
  
    function toggleTanFields() {
        var tanRegistered = document.getElementById("tan_registered").value;
        var tanField = document.getElementById("tan_field");

        if (tanRegistered === 'Yes') {
            tanField.style.display = 'block';
        } else {
            tanField.style.display = 'none';
        }
    }
    

    // Initialize the visibility of the fields when the page loads (in case of pre-selection)
    document.addEventListener("DOMContentLoaded", function() {
        toggleTanFields();
    });
    
    // Initialize the visibility of the fields when the page loads (in case of pre-selection)
    document.addEventListener("DOMContentLoaded", function() {
        togglePanFields();
    });


    
    function togglePfFields() {
        var pfRegistered = document.getElementById("pf_registered").value;
        var pfCodeNumberField = document.getElementById("pf_code_number_field");
        var pfFileField = document.getElementById("pf_file_field");

        if (pfRegistered === 'Yes') {
            pfCodeNumberField.style.display = 'block';
            pfFileField.style.display = 'block';
        } else {
            pfCodeNumberField.style.display = 'none';
            pfFileField.style.display = 'none';
        }
    }

    // Initialize the visibility of the fields when the page loads (in case of pre-selection)
    document.addEventListener("DOMContentLoaded", function() {
        togglePfFields();
    });
    function toggleEsicFields() {
        var esicRegistered = document.getElementById("esic_registered").value;
        var esicNumberField = document.getElementById("esic_number_field");
        var esicFileField = document.getElementById("esic_file_field");

        if (esicRegistered === 'Yes') {
            esicNumberField.style.display = 'block';
            esicFileField.style.display = 'block';
        } else {
            esicNumberField.style.display = 'none';
            esicFileField.style.display = 'none';
        }
    }

    // Initialize the visibility of the fields when the page loads (in case of pre-selection)
    document.addEventListener("DOMContentLoaded", function() {
        toggleEsicFields();
    });
    
                     


document.getElementById('esic_number').addEventListener('input', function() {
        var esicInput = this.value;
        var esicError = document.getElementById('esicError');

        // Regular expression for valid GST Number format
        var esicRegex = /^[A-Z]{2}\d{15}$/;

        // Validate GST Number as the user types
        if (esicRegex.test(esicInput)) {
            esicError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            esicError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });

    
    
                                         
                                          
         </script>
