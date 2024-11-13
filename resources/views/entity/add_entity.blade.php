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
                        <div class="card-body bg-primary">
                            <div class="new-user-info">
                                <form  id="companyEntityForm" action="{{ '/company-entity' }}" method="post" enctype="multipart/form-data">
                                    <!-- CSRF Token -->
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="entity_id" value="{{ isset($companyData) ? $companyData->company_entity_id : '0' }}">
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                                    <input type="hidden" name = "form_name_value" value = "{{ isset($edit) ? '1' : '0' }}">
                                    <div class="row">
                                        <!-- Group Name -->
                                        <div class="form-group col-md-4">
                                            <label class="required" for="company_id">Group Name:</label>
                                            <select class="form-control  @error('company_id') is-invalid @enderror" name="company_id" id="company_id">
                                                <option value="">Select company</option>
                                                @foreach ($companies as $company)
                                                    <option value="{{ $company->company_id }}"
                                                        {{ isset($companyData) && $companyData->company_id == $company->company_id ? 'selected' : (old('company_id') == $company->company_id ? 'selected' : '') }}>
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
                                            <input type="text" class="form-control @error('entity_name') is-invalid @enderror" id="entity_name" name="entity_name" placeholder="Entity Name"
                                                value="{{ isset($companyData) ? $companyData->entity_name : old('entity_name') }}">
                                            @error('entity_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    
                                        <div class="form-group col-md-4">
                                            <label class="required" for="entity_type_id">Entity Type:</label>
                                            <select class="form-control @error('entity_type_id') is-invalid @enderror" id="entity_type_id" name="entity_type_id">
                                                <option value="">Select entity type</option>
                                                @foreach ($companies_types as $companyType)
                                                    <option value="{{ $companyType->company_type_id }}"
                                                        {{ (old('entity_type_id') == $companyType->company_type_id || (isset($companyData) && !old('entity_type_id') && $companyData->entity_type_id == $companyType->company_type_id)) ? 'selected' : '' }}>
                                                        {{ $companyType->company_type_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('entity_type_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>


                                        <!-- Registered Address -->
                                        <div class="form-group col-md-4">
                                            <label class="required" for="entity_reg_office_address">Entity Registered Address:</label>
                                            <textarea class="form-control @error('entity_reg_office_address') is-invalid @enderror" id="entity_reg_office_address" name="entity_reg_office_address"
                                                placeholder="Entity Registered Office Address" rows="1">{{ isset($companyData) ? $companyData->entity_reg_office_address : old('entity_reg_office_address') }}</textarea>
                                            @error('entity_reg_office_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- State Selection -->
                                        <div class="form-group col-md-4">
                                            <label class="required" for="entity_state_id">State:</label>
                                            <select class="form-control @error('entity_state_id') is-invalid @enderror" id="entity_state_id" name="entity_state_id">
                                                <option value="">Select State</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ $state->state_id }}"
                                                        {{ (isset($companyData) && $companyData->entity_state_id == $state->state_id) || old('entity_state_id') == $state->state_id ? 'selected' : '' }}>
                                                        {{ $state->state_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('entity_state_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- City Selection -->
                                        <div class="form-group col-md-4">
                                            <label class="required" for="entity_city_id">City:</label>
                                            <select class="form-control @error('entity_city_id') is-invalid @enderror" id="entity_city_id" name="entity_city_id">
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

                                        <!-- Director Name -->
                                        <div class="form-group col-md-4">
                                            <label for="director_name">Director Name:</label>
                                            <input type="text" class="form-control @error('director_name') is-invalid @enderror" id="director_name" name="director_name" placeholder="Director Name"
                                                value="{{ isset($companyData) ? $companyData->director_name : old('director_name') }}">
                                            @error('director_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div><!-- TAN Registration -->
                                        <div class="form-group col-md-4">
                                            <label for="tan_registered">TAN Registered:</label>
                                            <select class="form-control" id="tan_registered" name="tan_registered" onchange="toggleTanFields()">
                                                <option value="" disabled {{ !isset($companyData) && old('tan_registered') === null ? 'selected' : '' }}>Select an option</option>
                                                <option value="Yes" {{ old('tan_registered', isset($companyData ) && $companyData->tan ? 'selected' : '') }}>Yes</option>
                                                <option value="No" {{ old('tan_registered', isset($companyData) &&  $companyData->tan == null) ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>


                                        <!-- TAN Field -->
                                        <div class="form-group col-md-4" id="tan_field" style="display: {{ isset($companyData) && $companyData->tan_registered == 'Yes' ? 'block' : 'none' }}">
                                            <label for="tan">TAN:</label>
                                            <input type="text" class="form-control @error('tan') is-invalid @enderror" id="tan" name="tan" placeholder="ABCD12345E"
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
                                                <option value="" disabled {{ old('lin_registered', isset($companyData) ? $companyData->lin_registered : null) === null ? 'selected' : '' }}>Select an option</option>
                                                <option value="Yes" {{ old('lin_registered', isset($companyData ) && $companyData->lin_number ? 'selected' : '') }}>Yes</option>
                                                <option value="No" {{ old('lin_registered', isset($companyData) &&  $companyData->lin_number == null) ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>


                                            <div class="form-group col-md-4" id="lin_number_field" style="display: {{ (isset($companyData) && $companyData->lin_registered == 'Yes') || old('lin_registered') == 'Yes' ? 'block' : 'none' }};">
                                                <label for="lin_number">LIN #:</label>
                                                <input type="text" class="form-control @error('lin_number') is-invalid @enderror" id="lin_number" name="lin_number" placeholder="L1234567"
                                                    value="{{ isset($companyData) ? $companyData->lin_number : old('lin_number') }}">
                                                <div id="linError" class="text-dark" style="display: none;">
                                                    Invalid LIN format. Correct format: L1234567
                                                </div>
                                                @error('lin_number')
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

                                            <!-- Number of Directors -->
                                            <div class="form-group col-md-4">
                                                <label for="no_of_directors">Number of Directors:</label>
                                                <input type="number"
                                                    class="form-control @error('no_of_directors') is-invalid @enderror"
                                                    id="no_of_directors" name="no_of_directors" placeholder="Number of Directors"
                                                    value="{{ old('no_of_directors', $companyData->no_of_directors ?? '') }}">
                                                @error('no_of_directors')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Nature of Work -->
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

                                        
                                            @if(isset($edit) && isset($companyData) && $companyData->gst_number)
                                            </div >
                                            <div class="row">
                                            @endif


                                           <!-- GST Registration -->
                                        <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                            <label for="gst_registered">GST Registered:</label>
                                            <select class="form-control" id="gst_registered" name="gst_registered" onchange="toggleGstFields()">
                                                <option value="" >
                                                    Select an option
                                                </option>
                                                <option value="Yes" {{ old('gst_registered') == 'Yes' || (isset($companyData) && $companyData->gst_number) ? 'selected' : '' }}>
                                                    Yes
                                                </option>
                                                <option value="No" {{ old('gst_registered', isset($companyData) && !$companyData->gst_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>
                                                No
                                                </option>
                                            </select>
                                        </div>



                                            <!-- GST Number Field -->
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="gst_number_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : 'none' }}">
                                                <label for="gst_number">GST Number:</label>
                                                <input type="text"  class="form-control @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number" placeholder="GST Number"
                                                    value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number') }}">
                                                    <input type="hidden" id="original_gst_number" value="{{ isset($companyData) ? $companyData->gst_number : '' }}">
                                                @error('gst_number')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- GST Document Upload -->
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="gst_document_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : 'none' }}">
                                                <label for="gst_document">Upload GST Document:</label>
                                                <input type="file"  class="form-control-file" class="form-control @error('gst_document') is-invalid @enderror" id="gst_document" name="gst_document">
                                                @error('gst_document')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            
                                            @if(isset($companyData) && !empty($companyData['gst_number']))
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                            <a href="{{ route('downloadEntityGst', ['gst_number' => $companyData['gst_number']]) }}" target="_blank">
                                                    <img src="{{ $gst_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="GST Image"  style="width: 80px; height: auto;"/>
                                                    <h5 class="mt-2">
                                                        {{ 'gst_number_' . $companyData['gst_number'] }}
                                                    </h5>
                                                </a>
                                            </div>
                                            @endif
                                            @if(isset($edit) && isset($companyData) && $companyData->esic_number)

                                            </div>
                                            <div class  = "row">
                                            @endif
                                    
                                          <!-- ESIC Registration -->
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                                    <label for="esic_registered">ESIC Registered:</label>
                                                    <select class="form-control" id="esic_registered" name="esic_registered" onchange="toggleEsicFields()">
                                                        <option value="">Select an option</option>
                                                        <option value="Yes" {{ (isset($companyData) && $companyData->esic_number) || old('esic_registered') === 'Yes' ? 'selected' : '' }}>Yes</option>
                                                        <option value="No" {{ old('esic_registered', isset($companyData) && !$companyData->esic_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>



                                            <!-- ESIC Number Field -->
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="esic_number_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : 'none' }}">
                                                <label for="esic_number">ESIC Number:</label>
                                                <input type="text" class="form-control @error('esic_number') is-invalid @enderror" id="esic_number" name="esic_number" placeholder="GG999999999999999"
                                                    value="{{ isset($companyData) ? $companyData->esic_number : old('esic_number') }}">
                                                    <input type="hidden" id="original_esic_number" value="{{ isset($companyData) ? $companyData->esic_number : '' }}">
                                                @error('esic_number')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- ESIC Document Upload -->
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="esic_document_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : 'none' }}">
                                                <label for="esic_document">Upload ESIC Document:</label>
                                                <input type="file" class="form-control-file"  class="form-control @error('esic_document') is-invalid @enderror" id="esic_document" name="esic_document">
                                                @error('esic_document')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            @if(isset($companyData['esic_number']))

                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="update_esic_document_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : 'none' }}">
                                                    <a href="{{ route('downloadEntityEsic', ['esic_number' => $companyData['esic_number']]) }}" target="_blank">
                                                    <img src="{{ $esic_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="ESIC  Image" style="width: 80px; height: auto;"/>     
                                                           <h5 class="mt-2" >
                                                            {{ 'esic_number_' . $companyData['esic_number'] }}
                                                        </h5>
                                                    </a>
                                                </div>
                                             @endif


                                            @if(isset($edit) && isset($companyData) && $companyData->pf_code_number)
                                                    </div>
                                                    <div class = "row">
                                                @endif

                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                                        <label for="pf_registered">PF Code Registered:</label>
                                                        <select class="form-control" id="pf_registered" name="pf_registered" onchange="togglePfFields()">
                                                            <option value="">Select an option</option>
                                                            <option value="Yes" {{ (isset($companyData) && $companyData->pf_code_number) || old('pf_code_number') ? 'selected' : '' }}>Yes</option>
                                                            <option value="No" {{ old('pf_registered', isset($companyData) && !$companyData->pf_code_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                        </select>
                                                    </div>

                                                    <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="pf_code_number_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                                                        <label for="pf_code_number">PF Code Number:</label>
                                                        <input type="text" class="form-control @error('pf_code_number') is-invalid @enderror" id="pf_code_number" name="pf_code_number" placeholder="AAABC1234567X1"
                                                            value="{{ isset($companyData) ? $companyData->pf_code_number : old('pf_code_number') }}">
                                                        <div id="pfCodeError" class="text-dark" style="display: none;">Invalid PF Code format. Correct format: AAABC1234567X1</div>
                                                        <div class="invalid-feedback">Please provide valid PF Number.</div>
                                                        <input type="hidden" id="original_pf_number" value="{{ isset($companyData) ? $companyData->pf_code_number : '' }}">
                                                        @error('pf_code_number')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="pf_file_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                                                        <label for="pf_file">Upload PF Document (PDF/DOC/Images, Max: 2MB)</label>
                                                        <input type="file" class="form-control-file" id="pf_file" name="pf_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                        @if(isset($companyData) && $companyData->pf_file)
                                                            <div class="mt-2">
                                                                <strong>Current PF Document:</strong>
                                                                <a href="{{ asset('storage/' . $companyData->pf_file) }}" target="_blank">{{ basename($companyData->pf_file) }}</a>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    @if(isset($companyData) && !empty($companyData['pf_code_number']))
                                                        <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                                            <a href="{{ route('downloadEntityPf', ['pf_code_number' => $companyData['pf_code_number']]) }}" target="_blank">
                                                            <img src="{{ $pf_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="PF  Image" style="width: 80px; height: auto;"/>    
                                                            <h5 class="mt-2">{{ 'pf_code_number_' . $companyData['pf_code_number'] }}</h5>
                                                            </a>
                                                        </div>
                                                    @endif

                                                    <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                                    <label for="pan_registered">PAN Registered:</label>
                                                        <select class="form-control" id="pan_registered" name="pan_registered">
                                                
                                                            <option value="" >Select an option</option>
                                                            <option value="Yes" {{ (isset($companyData) && $companyData->pan) || old('pan') ? 'selected' : '' }}>Yes</option>
                                                                    
                                                            <option value="No" {{ old('pan_registered', isset($companyData) && !$companyData->pan ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                            </select>
                                                        </div>

                                                        <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="pan_code_number_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                                            <label for="pan">PAN Card Number:</label>
                                                            <input type="text" class="form-control @error('pan') is-invalid @enderror" id="pan" name="pan" placeholder="PAN Code Number"
                                                                value="{{ isset($companyData) ? $companyData->pan : old('pan') }}">
                                                            <div id="panCodeError" class="text-dark" style="display: none;">Invalid PAN Code format. Correct format: AAAAA1234A</div>
                                                            <div class="invalid-feedback">Please provide valid pan Number.</div>
                                                            <input type="hidden" id="original_pan_number" value="{{ isset($companyData) ? $companyData->pan : '' }}">
                                                            @error('pan')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>

                                                        <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="pan_file_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                                            <label for="pan_file">Upload PAN Document (PDF/DOC/Images, Max: 2MB)</label>
                                                            <input type="file"  class="form-control-file" class="form-control-file" id="pan_file" name="pan_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">

                                                            @if(isset($companyData) && $companyData->pan_file)
                                                                <div class="mt-2">
                                                                    <strong>Current PAN Document:</strong>
                                                                    <a href="{{ asset('storage/' . $companyData->pan_file) }}" target="_blank">{{ basename($companyData->pan_file) }}</a>
                                                                </div>
                                                            @endif
                                                        </div>

                                        
                                                        @if(isset($companyData) && !empty($companyData['pan']))
                                                        <div class="form-group col-md-3">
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

                                                <!-- Incorporation Registered Dropdown -->
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                                <label for="incorp_registered">Incorporation Registered:</label>
                                                <select class="form-control" id="incorp_registered" name="incorp_registered" onchange="toggleIncorpFields()">
                                                        <option value="">Select an option</option>
                                                        <option value="Yes" {{ (isset($companyData) && $companyData->incorporation_date) || old('incorporation_date') ? 'selected' : '' }}>Yes</option>
                                                        <option value="No" {{ old('incorp_registered', isset($companyData) && !$companyData->incorporation_date ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                </select>
                                                </div>


                                                <!-- Incorporation Date Field -->
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="incorp_date_field" style="display: {{ isset($companyData) && $companyData->incorp_registered == 'Yes' ? 'block' : (old('incorp_registered') == 'Yes' ? 'block' : 'none') }}">
                                                    <label for="incorporation_date">Incorporation Date:</label>
                                                    <input type="date" class="form-control @error('incorporation_date') is-invalid @enderror" id="incorporation_date" name="incorporation_date"
                                                        value="{{ isset($companyData) ? $companyData->incorporation_date : old('incorporation_date') }}">
                                                        <input type="hidden" id="original_incorporation_number" value="{{ isset($companyData) ? $companyData->incorporation_date : '' }}">
                                                    @error('incorporation_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Incorporation Document Upload -->
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="incorp_file_field" style="display: {{ isset($companyData) && $companyData->incorp_registered == 'Yes' ? 'block' : (old('incorp_registered') == 'Yes' ? 'block' : 'none') }}">
                                                    <label for="incorp_file">Upload Incorporation Document (PDF/DOC/Images, Max: 2MB)</label>
                                                    <input type="file" class="form-control-file" id="incorp_file" name="incorp_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">

                                                    @if(isset($companyData) && $companyData->incorp_file)
                                                        <div class="mt-2">
                                                            <strong>Current Incorporation Document:</strong>
                                                            <a href="{{ asset('storage/' . $companyData->incorp_file) }}" target="_blank">{{ basename($companyData->incorp_file) }}</a>
                                                            
                                                        </div>
                                                    @endif
                                                </div>

                                                            @if(isset($companyData) && !empty($companyData['incorporation_date']))
                                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">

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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
$(document).ready(function() {
    // Apply input masks and convert input to uppercase
    $('#pan').mask('AAAAA9999A', {
        translation: {
            'A': { pattern: /[A-Za-z]/ },  // Only uppercase letters
            '9': { pattern: /[0-9]/ }      // Only digits
        },
        placeholder: "AAAAA9999A"
    }).on('input', function() {
        this.value = this.value.toUpperCase();  // Convert input to uppercase
    });

    $('#esic_number').mask('AA999999999999999', {
        translation: { '9': { pattern: /[0-9]/ }, 
                    'A': { pattern: /[A-Za-z]/ }
                },  // Only digits
        placeholder: "YY677676767676767"
    }).on('input', function() {
        this.value = this.value.toUpperCase();  // Optional for numeric fields
    });

    $('#gst_number').mask('99AAAA9999A9Z9', {
        translation: {
            'A': { pattern: /[A-Za-z]/ },  // Letters (both uppercase)
            '9': { pattern: /[0-9]/ }      // Digits (0-9)
        },
        placeholder: "XXAAAA9999A1Z9"
    }).on('input', function() {
        this.value = this.value.toUpperCase();  // Convert input to uppercase
    });

    // Function to toggle the "required" attribute based on selection
    function toggleRequiredField(selectId, fieldId) {
        var selectedValue = $(selectId).val();
        if (selectedValue === 'Yes') {
            $(fieldId).prop('required', true);  // Make the field required
        } else {
            $(fieldId).prop('required', false); // Remove the required attribute
        }
    }

    // Function to toggle visibility of fields based on selection
    function toggleFields(selectId, toggleElementIds) {
        var isRegistered = $(selectId).val() == 'Yes';
        toggleElementIds.forEach(function(id) {
            $(id).toggle(isRegistered);  // Toggle visibility
        });
    }

    // Initialize visibility and required field status based on selected values
    function initializeFieldVisibility() {
        // Toggle visibility of fields based on the registered status
        toggleFields('#tan_registered', ['#tan_field']);
        toggleFields('#gst_registered', ['#gst_number_field', '#gst_document_field']);
        toggleFields('#lin_registered', ['#lin_number_field']);
        toggleFields('#esic_registered', ['#esic_number_field', '#esic_document_field']);
        toggleFields('#esic_registered', ['#update_esic_document_field', '#update_esic_document_field']);

        toggleFields('#pf_registered', ['#pf_code_number_field', '#pf_file_field']);
        toggleFields('#pan_registered', ['#pan_code_number_field', '#pan_file_field']);
        toggleFields('#incorp_registered', ['#incorp_date_field', '#incorp_file_field']);

        // Initialize required fields based on selection
        toggleRequiredField('#gst_registered', '#gst_number');
        toggleRequiredField('#esic_registered', '#esic_number');
        toggleRequiredField('#pf_registered', '#pf_code_number');
        toggleRequiredField('#pan_registered', '#pan');
    }

    // Trigger the visibility and required field status when the selection changes
    $('#tan_registered, #gst_registered, #lin_registered, #esic_registered, #pf_registered, #pan_registered, #incorp_registered').change(function() {
        initializeFieldVisibility();
    });

    // Initialize visibility and required field status on page load
    initializeFieldVisibility();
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
    function handleFormSubmit(form) {
    form.addEventListener('submit', function(event) {
        // Check for validity before submission
        if (!form.checkValidity()) {
            event.preventDefault(); // Prevent form submission
            event.stopPropagation(); // Stop further event propagation
            // Optional: alert the user
            // alert("Please fill out all required fields correctly.");
        }
        form.classList.add('was-validated'); // Add validation class
    });
}



</script>