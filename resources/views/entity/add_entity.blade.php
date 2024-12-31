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

<!-- This is where dynamic errors will be displayed -->
<div id="errorContainer"></div>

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
                                    <input type="hidden"  id = "form_name_value" name = "form_name_value" value = "{{ isset($edit) ? '1' : '0' }}">
                                    <div class="row">
                                        <!-- Group Name -->
                                        <x-company_hierarchy_dropdown
                                                        label="Group Names"
                                                        name="companySelect"
                                                        :options="$companies"
                                                        valueKey="company_id"
                                                        displayKey="company_name"
                                                        defaultOption="Select Group Name"
                                                        colSize="4"
                                                        :oldName="old('company_id', isset($companyData) ? $companyData->company_id : '')"
                                                    />

                                                    <div class="form-group col-md-4">
                                            <label class="required" for="entity_name">Entity Name<span class="requiredClass">*</span>:</label>
                                            <input type="text" class="form-control @error('entity_name') is-invalid @enderror" id="entity_name" name="entity_name" placeholder="Entity Name"
                                                value="{{ isset($companyData) ? $companyData->entity_name : old('entity_name') }}">
                                            @error('entity_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                            <div class="form-group col-md-4">
                                            <label class="required" for="entity_type_id">Entity Type<span class="requiredClass">*</span>:</label>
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
                                            <label class="required" for="entity_reg_office_address">Entity Registered Address<span class="requiredClass">*</span>:</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('entity_reg_office_address') is-invalid @enderror" 
                                                id="entity_reg_office_address" 
                                                name="entity_reg_office_address" 
                                                placeholder="Entity Registered Office Address" 
                                                value="{{ isset($companyData) ? $companyData->entity_reg_office_address : old('entity_reg_office_address') }}" 
                                                required 
                                            />
                                            @error('entity_reg_office_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                            <!-- Pin Code Input --> 
                                             <div class="form-group col-md-4">
                                                    <label class="required" for="pincode">Pin Code<span class="requiredClass">*</span>:</label>
                                                    <input 
                                                        type="text" 
                                                        class="form-control @error('pincode') is-invalid @enderror" 
                                                        id="entity_pincode" 
                                                        name="pincode" 
                                                        value="{{ old('pincode') ?? ($companyData->pincode ?? '') }}" 
                                                        maxlength="6" 
                                                        placeholder="Enter 6-digit Pincode"  data-pre-selected="{{ old('pincode') }}">
                                                    @error('pincode')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>



                                                            <x-company_hierarchy_dropdown
                                                                label="Entity State"
                                                                name="StatutoryStateSelect"
                                                                :options="[]"  
                                                                valueKey="state_id"
                                                                displayKey="state_name"
                                                                defaultOption="Select State Name"
                                                                colSize="4"
                                                                :disabled="true"
                                                                :oldName="old('StatutoryStateSelect', isset($companyData) ? $companyData->entity_state_id : '')"
                                                            />

                                                            <x-company_hierarchy_dropdown
                                                                label="Entity City"
                                                                name="StatutoryCitySelect"
                                                                :options="[]"  
                                                                valueKey="city_id"
                                                                displayKey="city_name"
                                                                defaultOption="Select City Name"
                                                                colSize="4"
                                                                :disabled="true"
                                                                :oldName="old('StatutoryCitySelect', isset($companyData) ? $companyData->entity_city_id : '')"
                                                            />



                                        <!-- TAN Registration -->
                                        <div class="form-group col-md-4">
                                            <label for="tan_registered">TAN Registered<span class="requiredClass">*</span>:</label>
                                            <select class="form-control" id="tan_registered"  name="tan_registered" onchange="toggleTanDocumentField()">
                                                <option value="{{old('tan_registered')}}" disabled {{ !isset($companyData) && old('tan_registered') === null ? 'selected' : '' }}>Select an option</option>
                                                <option value="Yes" {{ (isset($companyData) && $companyData->tan) || old('tan') ? 'selected' : '' }}>Yes</option>
                                                    <option value="No" {{ old('tan_registered', isset($companyData) && !$companyData->tan ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>


                                        <!-- TAN Field -->
                                        <div class="form-group col-md-4" id="tan_field" style="display: {{ isset($companyData) && $companyData->tan_registered == 'Yes' ? 'block' : (old('tan_registered') == 'Yes' ? 'block' : 'none') }};">
                                            <label for="tan">TAN<span class="requiredClass">*</span>:</label>
                                            <input type="text" class="form-control @error('tan') is-invalid @enderror" id="tan" name="tan" placeholder="ABCD12345E"
                                                value="{{ isset($companyData) ? $companyData->tan : old('tan') }}">
                                                <div class="invalid-feedback">Please provide a valid TAN Number.</div>
                                        </div>



                                        <div class="form-group col-md-4">
                                            <label for="lin_registered">LIN Registered<span class="requiredClass">*</span>:</label>
                                            <select class="form-control" id="lin_registered" name="lin_registered" onchange="toggleLinDocumentField()">
                                            <option value="{{old('lin_registered')}}" disabled {{ !isset($companyData) && old('lin_registered') === null ? 'selected' : '' }}>Select an option</option>
                                            <option value="Yes" {{ (isset($companyData) && $companyData->lin_number) || old('lin_number') ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ old('lin_registered', isset($companyData) && !$companyData->tan ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>


                                            <div class="form-group col-md-4" id="lin_number_field" style="display: {{ (isset($companyData) && $companyData->lin_registered == 'Yes') || old('lin_registered') == 'Yes' ? 'block' : 'none' }};">
                                                <label for="lin_number">LIN<span class="requiredClass">*</span>:</label>
                                                <input type="text" class="form-control @error('lin_number') is-invalid @enderror" id="lin_number" name="lin_number" placeholder="L1234567"
                                                    value="{{ isset($companyData) ? $companyData->lin_number : old('lin_number') }}">
                                                    <div class="invalid-feedback">Please provide a valid LIN Number.</div>

                                            </div>


                                            <!-- Commencement Date -->
                                            <div class="form-group col-md-4">
                                                <label for="commencement_date">Operations Start date<span class="requiredClass">*</span>:</label>
                                                <input type="date"
                                                    class="form-control  @error('commencement_date') is-invalid @enderror"
                                                    id="commencement_date" name="commencement_date"
                                                    value="{{ isset($companyData) ? $companyData->commencement_date : old('commencement_date') }}">
                                                @error('commencement_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>



                                            <!-- Nature of Work -->
                                            <div class="form-group col-md-4">
                                            <label for="nature_of_work"> Nature of work<span class="requiredClass">*</span>:</label>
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


                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                                <label for="gst_registered">GST Registered<span class="requiredClass">*</span>:</label>
                                                <select class="form-control" id="gst_registered" name="gst_registered" data-pre-selected="{{ old('gst_registered') }}" >
                                                    <option value="">Select an option</option>
                                                    <option value="Yes" {{ (isset($companyData) && $companyData->pf_code_number) || old('pf_code_number') ? 'selected' : '' }}>Yes</option>
                                                    <option value="No" {{ old('pf_registered', isset($companyData) && !$companyData->pf_code_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                </select>
                                            </div>

                                            <!-- GST Number Field -->
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="gst_number_field"
                                                style="display: {{ isset($companyData) && $companyData->gst_registered === 'Yes' ? 'block' : (old('gst_registered') === 'Yes' ? 'block' : 'none') }};">
                                                <label for="gst_number">GST Number<span class="requiredClass">*</span>:</label>
                                                <input type="text" class="form-control @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number"
                                                    placeholder="GST Number" value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number') }}">
                                                <input type="hidden" id="original_gst_number" value="{{ isset($companyData) ? $companyData->gst_number : '' }}">
                                                <div class="invalid-feedback">Please provide a valid GST Number.</div>
                                            </div>

                                            <!-- GST Document Upload -->
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="gst_document_field"
                                                style="display: {{ isset($companyData) && $companyData->gst_registered === 'Yes' ? 'block' : (old('gst_registered') === 'Yes' ? 'block' : 'none') }};">
                                                <label for="gst_document">Upload GST Document:</label>
                                                <input type="file" class="form-control-file @error('gst_document') is-invalid @enderror" id="gst_document" name="gst_document">
                                                <div class="invalid-feedback">Please upload the document.</div>
                                                @error('gst_document')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Existing GST Document (Edit View Only) -->
                                            @if(isset($companyData) && !empty($companyData['gst_number']))
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="update_gst_document_field">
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
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                                    <label for="esic_registered">ESIC Registered<span class="requiredClass">*</span>:</label>
                                                    <select class="form-control" id="esic_registered" name="esic_registered" onchange="toggleEsicDocumentField()">
                                                        <option value="">Select an option</option>
                                                        <option value="Yes" {{ (isset($companyData) && $companyData->esic_number) || old('esic_registered') === 'Yes' ? 'selected' : '' }}>Yes</option>
                                                        <option value="No" {{ old('esic_registered', isset($companyData) && !$companyData->esic_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>



                                            <!-- ESIC Number Field -->
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="esic_number_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : (old('esic_registered') == 'Yes' ? 'block' : 'none') }};">
                                                <label for="esic_number">ESIC Number<span class="requiredClass">*</span>:</label>
                                                <input type="text" class="form-control @error('esic_number') is-invalid @enderror" id="esic_number" name="esic_number" placeholder="GG999999999999999"
                                                    value="{{ isset($companyData) ? $companyData->esic_number : old('esic_number') }}">
                                                    <div class="invalid-feedback">Please provide a valid ESIC Number.</div>
                                                    <input type="hidden" id="original_esic_number" value="{{ isset($companyData) ? $companyData->esic_number : '' }}">
                                            </div>

                                            <!-- ESIC Document Upload -->
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="esic_document_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : (old('esic_registered') == 'Yes' ? 'block' : 'none') }};">
                                                <label for="esic_document">Upload ESIC Document:</label>
                                                <input type="file" class="form-control-file"  class="form-control @error('esic_document') is-invalid @enderror" id="esic_document" name="esic_document">
                                                <div class="invalid-feedback">Please upload the document.</div>
                                                @error('esic_document')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>



                                            @if(isset($companyData) && !empty($companyData['esic_number']))
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="update_esic_document_field"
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

                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                                        <label for="pf_registered">PF Code Registered<span class="requiredClass">*</span>:</label>
                                                        <select class="form-control" id="pf_registered" name="pf_registered" onchange="togglepfDocumentField()">
                                                            <option value="">Select an option</option>
                                                            <option value="Yes" {{ (isset($companyData) && $companyData->pf_code_number) || old('pf_code_number') ? 'selected' : '' }}>Yes</option>
                                                            <option value="No" {{ old('pf_registered', isset($companyData) && !$companyData->pf_code_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                        </select>
                                                    </div>

                                                    <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="pf_code_number_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                                                        <label for="pf_code_number">PF Code Number<span class="requiredClass">*</span>:</label>
                                                        <input type="text" class="form-control @error('pf_code_number') is-invalid @enderror" id="pf_code_number" name="pf_code_number" placeholder="AAABC1234567X1"
                                                            value="{{ isset($companyData) ? $companyData->pf_code_number : old('pf_code_number') }}">
                                                        <div id="pfCodeError" class="text-dark" style="display: none;">Invalid PF Code format. Correct format: AAABC1234567X1</div>
                                                        <div class="invalid-feedback">Please provide valid PF Number.</div>
                                                        <input type="hidden" id="original_pf_number" value="{{ isset($companyData) ? $companyData->pf_code_number : '' }}">
                                                        <div class="invalid-feedback">Please provide a valid PF code Number.</div>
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
                                                        <div class="invalid-feedback">Please upload the document.</div>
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
                                                    <label for="pan_registered">PAN Registered<span class="requiredClass">*</span>:</label>
                                                        <select class="form-control" id="pan_registered" name="pan_registered"  onchange="togglepanDocumentField()">

                                                            <option value="" >Select an option</option>
                                                            <option value="Yes" {{ (isset($companyData) && $companyData->pan) || old('pan') ? 'selected' : '' }}>Yes</option>

                                                            <option value="No" {{ old('pan_registered', isset($companyData) && !$companyData->pan ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                            </select>
                                                        </div>

                                                        <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="pan_code_number_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                                            <label for="pan">PAN Card Number<span class="requiredClass">*</span>:</label>
                                                            <input type="text" class="form-control @error('pan') is-invalid @enderror" id="pan" name="pan" placeholder="PAN Code Number"
                                                                value="{{ isset($companyData) ? $companyData->pan : old('pan') }}">
                                                            <div id="panCodeError" class="text-dark" style="display: none;">Invalid PAN Code format. Correct format: AAAAA1234A</div>
                                                            <div class="invalid-feedback">Please provide valid pan Number.</div>
                                                            <input type="hidden" id="original_pan_number" value="{{ isset($companyData) ? $companyData->pan : '' }}">

                                                        </div>


                                                        <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="pan_file_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                                                            <label for="pan_file">Upload PAN Document (PDF/DOC/Images, Max: 2MB)</label>
                                                            <input type="file"  class="form-control-file" class="form-control-file" id="pan_file" name="pan_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                            <div class="invalid-feedback">Please upload the document.</div>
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



                                                <!-- Incorporation Date Field -->
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="incorp_date_field" >
                                                    <label for="incorporation_date">Incorporation Date<span class="requiredClass">*</span>:</label>
                                                    <input type="date" class="form-control @error('incorporation_date') is-invalid @enderror" id="incorporation_date" name="incorporation_date"
                                                        value="{{ isset($companyData) ? $companyData->incorporation_date : old('incorporation_date') }}">
                                                        <input type="hidden" id="original_incorporation_number" value="{{ isset($companyData) ? $companyData->incorporation_date : '' }}">
                                                    @error('incorporation_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Incorporation Document Upload -->
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="incorp_file_field">
                                                    <label for="incorp_file">Upload Incorporation Document (PDF/DOC/Images, Max: 2MB)</label>
                                                    <input type="file" class="form-control-file" id="incorp_file" name="incorp_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                    <div class="invalid-feedback">Please upload the document.</div>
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
