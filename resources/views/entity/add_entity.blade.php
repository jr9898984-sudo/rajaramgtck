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
                                        <div class="form-group col-md-4">

                                            <label class="required" for="company_id">Group Name<span class="requiredClass">*</span>:</label>
                                            <select class="form-control  @error('company_id') is-invalid @enderror" name="company_id" id="company_id">
                                                <option value="">Select Group Name</option>
                                                @foreach ($companies as $company)
                                                    <option value="{{ $company->company_id }}"
                                                    {{ isset($edit) ? (isset($companyData) && $companyData->company_id == $company->company_id ? 'selected' : (old('company_id') == $company->company_id ? 'selected' : '')) : (request('company_id') == $company->company_id ? 'selected' : (old('company_id') == $company->company_id ? 'selected' : '')) }}
                                                    >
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
                                            <textarea class="form-control @error('entity_reg_office_address') is-invalid @enderror" id="entity_reg_office_address" name="entity_reg_office_address"
                                                placeholder="Entity Registered Office Address" rows="1">{{ isset($companyData) ? $companyData->entity_reg_office_address : old('entity_reg_office_address') }}</textarea>
                                            @error('entity_reg_office_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                            <!-- Pin Code Input -->
                                            <div class="form-group col-md-4"><label class="required" for="entity_pincode">Pin Code<span class="requiredClass">*</span>:</label>
                                            <input type="text" class="form-control @error('entity_pincode') is-invalid @enderror" id="entity_pincode" name="entity_pincode" value="{{ old('entity_pincode') ?? ($companyData->entity_pincode ?? '') }}" maxlength="6" placeholder="Enter 6-digit Pincode">@error('entity_pincode')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                            <div class="form-group col-md-4"><label class="required" for="entity_state_id">State<span class="requiredClass">*</span>:</label><select class="form-control @error('entity_state_id') is-invalid @enderror" id="entity_state_id" name="entity_state_id"><option value=""  value="{{old('tan_registered')}}">Select State</option></select>@error('entity_state_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                            <div class="form-group col-md-4"><label class="required" for="entity_city_id">City<span class="requiredClass">*</span>:</label><select class="form-control @error('entity_city_id') is-invalid @enderror" id="entity_city_id" name="entity_city_id" ><option value="">Select City</option></select>@error('entity_city_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            


                                        
                                        <!-- TAN Registration -->
                                        <div class="form-group col-md-4">
                                            <label for="tan_registered">TAN Registered<span class="requiredClass">*</span>:</label>
                                            <select class="form-control" id="tan_registered"  name="tan_registered" onchange="toggleTanDocumentField()">
                                                <option value="{{old('tan_registered')}}" disabled {{ !isset($companyData) && old('tan_registered') === null ? 'selected' : '' }}>Select an option</option>
                                                <option value="Yes" {{ isset($companyData ) && $companyData->tan ? 'selected' : '' }}>Yes</option>
                                                <option value="No" {{ old('tan_registered') == 'No' ? 'selected' : '' }}>No</option>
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
                                                <option value="" disabled {{ old('lin_registered', isset($companyData) ? $companyData->lin_registered : null) === null ? 'selected' : '' }}>Select an option</option>
                                                <option value="Yes" {{ old('lin_registered', isset($companyData ) && $companyData->lin_number ? 'selected' : '') }}>Yes</option>
                                                <option value="No" {{ old('lin_registered', isset($companyData) &&  $companyData->lin_number == null) ? 'selected' : '' }}>No</option>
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


                                           <!-- GST Registration -->
                                        <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                            <label for="gst_registered">GST Registered<span class="requiredClass">*</span>:</label>
                                            <select class="form-control" id="gst_registered" name="gst_registered" data-pre-selected="{{old('gst_registered') }}" onchange="toggleGstDocumentField()">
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
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="gst_number_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : (old('gst_registered') == 'Yes' ? 'block' : 'none') }}">
                                                <label for="gst_number">GST Number<span class="requiredClass">*</span>:</label>
                                                <input type="text"  class="form-control @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number" placeholder="GST Number"
                                                    value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number') }}">
                                                    <input type="hidden" id="original_gst_number" value="{{ isset($companyData) ? $companyData->gst_number : '' }}">
                                                    <div class="invalid-feedback">Please provide a valid GST Number.</div>
                                            </div>

                                          <!-- GST Document Upload -->
                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="gst_document_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : (old('gst_registered') == 'Yes' ? 'block' : 'none') }};">
                                                <label for="gst_document">Upload GST Document:</label>



                                                <!-- File input for new document -->
                                                <input type="file"  class="form-control-file @error('gst_document') is-invalid @enderror" id="gst_document" name="gst_document">
                                                <div class="invalid-feedback">Please upload the document.</div>
                                                @error('gst_document')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>



                                            @if(isset($companyData) && !empty($companyData['gst_number']))

                                            <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id = "update_gst_document_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : (old('gst_registered') == 'Yes' ? 'block' : 'none') }};">

                                            <a href="{{ route('downloadEntityGst', ['gst_number' => $companyData['gst_number']]) }}" target="_blank">
                                                    <img class="form-control-image" src="{{ $gst_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" class="img-fluid" alt="GST Image"  style="width: 80px; height: auto;"/>
                                                    <h6 class="mt-2">
                                                        {{ 'gst_number_' . $companyData['gst_number'] }}
                                                    </h6>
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
                                                    <select class="form-control" id="esic_registered" name="esic_registered" onchange="toggleesicDocumentField()">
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
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}">
                                                <label for="incorp_registered">Incorporation Registered<span class="requiredClass">*</span>:</label>
                                                <select class="form-control" id="incorp_registered" name="incorp_registered" onchange="toggleincorDocumentField()">
                                                        <option value="">Select an option</option>
                                                        <option value="Yes" {{ (isset($companyData) && $companyData->incorporation_date) || old('incorporation_date') ? 'selected' : '' }}>Yes</option>
                                                        <option value="No" {{ old('incorp_registered', isset($companyData) && !$companyData->incorporation_date ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>

                                                </select>
                                                </div>


                                                <!-- Incorporation Date Field -->
                                                <div class="form-group col-md-{{ isset($edit) ? '3' : '4' }}" id="incorp_date_field" style="display: {{ isset($companyData) && $companyData->incorp_registered == 'Yes' ? 'block' : (old('incorp_registered') == 'Yes' ? 'block' : 'none') }}">
                                                    <label for="incorporation_date">Incorporation Date<span class="requiredClass">*</span>:</label>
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

<script>$(document).ready(function() {
    // Apply input masks and convert input to uppercase
    $('#pan').mask('AAAAA9999A', {
        translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
        placeholder: "AAAAA9999A"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#esic_number').mask('AA999999999999999', {
        translation: { '9': { pattern: /[0-9]/ }, 'A': { pattern: /[A-Za-z]/ } },
        placeholder: "YY677676767676767"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#gst_number').mask('99AAAA9999A9Z9', {
        translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
        placeholder: "XXAAAA9999A1Z9"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#tan').mask('AAAA99999A', {
        translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
        placeholder: "AAAAXXXXXA"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#lin_number').mask('A999999999', {
        translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
        placeholder: "AXXXXXXX"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#pf_code_number').mask('AAAAA9999999A', {
        translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
        placeholder: "AAAAAXXXXXXXA"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#entity_pincode').mask('000000', {
    translation: {
        '0': { pattern: /[0-9]/, optional: false }
    },
        placeholder: "______"  // Placeholder with underscores
    }).on('input', function() {
        // You can add any custom logic here if needed, such as validation
    });

    validateField('tan', 'tanError', /^[A-Z]{4}[0-9]{5}[A-Z]{1}$/);
    validateField('lin_number', 'linError', /^[A-Z]{1}[0-9]{7}$/);

});



let originalGstNumber = document.getElementById('gst_number')?.value;



function toggleGstDocumentField() {
    // Get the GST Registered dropdown and GST fields
    const gstRegisteredDropdown = document.getElementById('gst_registered');
    const gstDocumentField = document.getElementById('gst_document_field');
    const gstNumberField = document.getElementById('gst_number_field');
    const gstDocumentInput = document.getElementById('gst_document'); // GST Document input field
    const gstNumberInput = document.getElementById('gst_number');     // GST Number input field
    const updateGstDocumentField = document.getElementById('update_gst_document_field');

    // Show or hide the GST fields based on the selected value

    if (gstRegisteredDropdown?.value === 'Yes') {
        gstDocumentField.style.display = 'block';
        gstNumberField.style.display = 'block';
        updateGstDocumentField.style.display = 'block';
        gstNumberInput.setAttribute('required', 'required');
    } else {
        gstDocumentField.style.display = 'none';
        gstNumberField.style.display = 'none';
        updateGstDocumentField.style.display = 'none';
        gstDocumentInput.removeAttribute('required');
        gstNumberInput.removeAttribute('required');
    }
}

document.getElementById('gst_registered')?.addEventListener('change', toggleGstDocumentField);

toggleGstDocumentField();
// Function to check for GST document after form submission
function validateGstDocumentOnSubmit(event) {
    const gstRegisteredDropdown = document.getElementById('gst_registered');
    const gstNumberInput = document.getElementById('gst_number');
    const gstDocumentInput = document.getElementById('gst_document');
    const form_name_value = document.getElementById('form_name_value'); // Form type (Add/Edit)
   // Case 1: GST Registered is 'Yes', GST number changed, but GST document is not provided


   const gstNumberChanged = gstNumberInput.value !== originalGstNumber;

   if (gstRegisteredDropdown.value === 'Yes'  && form_name_value.value == '1' && gstNumberChanged && !gstDocumentInput.value) {
        event.preventDefault(); // Prevent form submission
        alert("Please upload the GST document due to the change in GST number.");
        gstDocumentInput.setAttribute('required', 'required'); // Set GST document as required
    }

    console.log(form_name_value);
    // Check if GST Registered is "Yes" and GST Number is entered but GST Document is missing
    if (gstRegisteredDropdown.value === 'Yes' && gstNumberInput.value && !gstDocumentInput.value) {
        event.preventDefault(); // Prevent form submission
        alert("Please upload the GST document.");
    }
}

// Add event listener to the form submit event
document.querySelector('form').addEventListener('submit', validateGstDocumentOnSubmit);



// let originalEsicNumber = document.getElementById('esic_number')?.value;

// function toggleEsicDocumentField() {
//     // Get the ESIC Registered dropdown and ESIC fields
//     const esicRegisteredDropdown = document.getElementById('esic_registered');
//     const esicDocumentField = document.getElementById('esic_document_field');
//     const esicNumberField = document.getElementById('esic_number_field');
//     const esicDocumentInput = document.getElementById('esic_document'); // ESIC Document input field
//     const esicNumberInput = document.getElementById('esic_number');     // ESIC Number input field
//     const updateEsicDocumentField = document.getElementById('update_esic_document_field'); // ESIC Document update field

//     const form_name_value = document.getElementById('form_name_value'); // Form type (Add/Edit)



//     // Check if the ESIC Registered dropdown value is 'Yes'
//     if (esicRegisteredDropdown?.value === 'Yes' ) {
//         esicDocumentField.style.display = 'block';
//         esicNumberField.style.display = 'block';
//         updateEsicDocumentField.style.display = 'block';

//         // Set ESIC document and number as required
//         esicNumberInput.setAttribute('required', 'required');
//     } else {
//         esicDocumentField.style.display = 'none';
//         esicNumberField.style.display = 'none';
//         updateEsicDocumentField.style.display = 'none';

//         // Remove required attributes for ESIC fields
//         esicDocumentInput.removeAttribute('required');
//         esicNumberInput.removeAttribute('required');
//     }
// }

// // Attach the toggle function to the ESIC Registered dropdown's change event
// document.getElementById('esic_registered')?.addEventListener('change', toggleEsicDocumentField);

// // Call the function once when the form loads to set the correct visibility (for editing)
// toggleEsicDocumentField();

// // Function to check for ESIC document after form submission
// function validateEsicDocumentOnSubmit(event) {
//     const esicRegisteredDropdown = document.getElementById('esic_registered');
//     const esicNumberInput = document.getElementById('esic_number');
//     const esicDocumentInput = document.getElementById('esic_document');

//     const form_name_value = document.getElementById('form_name_value'); // Form type (Add/Edit)

//     const esicNumberChanged = esicNumberInput.value !== originalEsicNumber;

//     if (esicRegisteredDropdown.value === 'Yes' && form_name_value.value == '1' && esicNumberChanged && !esicDocumentInput.value) {
//         event.preventDefault(); // Prevent form submission
//         alert("Please upload the ESIC document due to the change in ESIC number.");
//         esicDocumentInput.setAttribute('required', 'required'); // Set ESIC document as required
//     }

//     // Check if ESIC Registered is "Yes" and ESIC Number is entered but ESIC Document is missing
//     if (esicRegisteredDropdown.value === 'Yes' && form_name_value.value == '0' && esicNumberInput.value && !esicDocumentInput.value) {
//         event.preventDefault(); // Prevent form submission
//         alert("Please upload the ESIC document.");
//     }
// }

// // Attach the function to the form's submit event
// document.querySelector('form')?.addEventListener('submit', validateEsicDocumentOnSubmit);





function toggleTanDocumentField() {
    // Get the TAN Registered dropdown and TAN fields
    const tanRegisteredDropdown = document.getElementById('tan_registered');
    const tanNumberField = document.getElementById('tan_field');
// TAN Document input field

    // Show or hide the TAN fields based on the selected value
    if (tanRegisteredDropdown.value === 'Yes') {
        tanNumberField.style.display = 'block';
        tanNumberField.setAttribute('required', 'required'); // Set TAN number required // Set document required
    } else {
        tanNumberField.style.display = 'none';
        tanNumberField.removeAttribute('required'); // Remove TAN number required
    }
}
function toggleLinDocumentField() {
    // Get the LIN Registered dropdown and LIN fields
    const linRegisteredDropdown = document.getElementById('lin_registered');
    const linNumberField = document.getElementById('lin_number_field'); // LIN number field

    // Show or hide the LIN fields based on the selected value
    if (linRegisteredDropdown.value === 'Yes') {
        linNumberField.style.display = 'block';
        linNumberField.setAttribute('required', 'required'); // Set LIN number required
    } else {
        linNumberField.style.display = 'none';
        linNumberField.removeAttribute('required'); // Remove LIN number required
    }
}



function togglepanDocumentField() {
    // Get the GST Registered dropdown and GST fields
    const panRegisteredDropdown = document.getElementById('pan_registered');
    const panDocumentField = document.getElementById('pan_file_field');
    const panNumberField = document.getElementById('pan_code_number_field');
    const panDocumentInput = document.getElementById('pan_file'); // GST Document input field

    // Show or hide the GST fields based on the selected value
    if (panRegisteredDropdown.value === 'Yes') {
        panDocumentField.style.display = 'block';
        panNumberField.style.display = 'block';
    // Set GST number required
    } else {
        panDocumentField.style.display = 'none';
        panNumberField.style.display = 'none';
        panDocumentField.removeAttribute('required'); // Remove document required
        panNumberField.removeAttribute('required'); // Remove GST number required
    }
}

// Function to check for GST document after form submission
function validatepanDocumentOnSubmit(event) {
    const panRegisteredDropdown = document.getElementById('pan_registered');
    const panNumberInput = document.getElementById('pan');
    const DocumentInput = document.getElementById('pan_file');

    // Check if GST Registered is "Yes" and GST Number is entered but GST Document is missing
    if (panRegisteredDropdown.value === 'Yes'  && panNumberInput.value && !panDocumentInput.value) {
        event.preventDefault(); // Prevent form submission
        alert("Please upload the pan document.");
    }
}

// Add event listener to the form submit event
document.querySelector('form').addEventListener('submit', validatepanDocumentOnSubmit);




function toggleincorDocumentField() {
    // Get the GST Registered dropdown and GST fields
    const incorRegisteredDropdown = document.getElementById('incorp_registered');
    const incorDocumentField = document.getElementById('incorp_file_field');
    const incorNumberField = document.getElementById('incorp_date_field');
    const DocumentInput = document.getElementById('incorp_file'); // GST Document input field

    // Show or hide the GST fields based on the selected value
    if (incorRegisteredDropdown.value === 'Yes') {
        incorDocumentField.style.display = 'block';
        incorNumberField.style.display = 'block';
    // Set GST number required
    } else {
        incorDocumentField.style.display = 'none';
        incorNumberField.style.display = 'none';
        incorDocumentField.removeAttribute('required'); // Remove document required
        incorNumberField.removeAttribute('required'); // Remove GST number required
    }
}

// Function to check for GST document after form submission
function validateincorDocumentOnSubmit(event) {
    const incorRegisteredDropdown = document.getElementById('incorp_registered');
    const incorNumberInput = document.getElementById('incorp_date_field');
    const incorDocumentInput = document.getElementById('incorp_file');

    // Check if GST Registered is "Yes" and GST Number is entered but GST Document is missing
    if (incorRegisteredDropdown.value === 'Yes' && incorNumberInput.value && !incorDocumentInput.value) {
        event.preventDefault(); // Prevent form submission
        alert("Please upload the incorporation document.");
    }
}

// Add event listener to the form submit event
document.querySelector('form').addEventListener('submit', validateincorDocumentOnSubmit);




function togglepfDocumentField() {
    // Get the GST Registered dropdown and GST fields
    const pfRegisteredDropdown = document.getElementById('pf_registered');
    const pfDocumentField = document.getElementById('pf_file_field');
    const pfNumberField = document.getElementById('pf_code_number_field');
    const DocumentInput = document.getElementById('pf_file'); // GST Document input field

    // Show or hide the GST fields based on the selected value
    if (pfRegisteredDropdown.value === 'Yes') {
        pfDocumentField.style.display = 'block';
        pfNumberField.style.display = 'block';
    // Set GST number required
    } else {
        pfDocumentField.style.display = 'none';
        pfNumberField.style.display = 'none';
        pfDocumentField.removeAttribute('required'); // Remove document required
        pfNumberField.removeAttribute('required'); // Remove GST number required
    }
}

// Function to check for GST document after form submission
function validateincorDocumentOnSubmit(event) {
    const pfRegisteredDropdown = document.getElementById('pf_registered');
    const pfNumberInput = document.getElementById('pf_code_number');
    const pfDocumentInput = document.getElementById('pf_file');

    // Check if GST Registered is "Yes" and GST Number is entered but GST Document is missing
    if (pfRegisteredDropdown.value === 'Yes' && pfNumberInput.value && !pfDocumentInput.value) {
        event.preventDefault(); // Prevent form submission
        alert("Please upload the PF document.");
    }
}

// Add event listener to the form submit event
document.querySelector('form').addEventListener('submit', validatepfDocumentOnSubmit);

function toggleEsicDocumentField() {
    // Get the ESIC Registered dropdown and related fields
    const esicRegisteredDropdown = document.getElementById('esic_registered');
    const esicDocumentField = document.getElementById('esic_document_field');
    const esicNumberField = document.getElementById('esic_number_field');
    const esicDocumentInput = document.getElementById('esic_document');
    const esicNumberInput = document.getElementById('esic_number');

    // Check the value of ESIC Registered dropdown
    if (esicRegisteredDropdown.value === 'Yes') {
        // Show the ESIC document and number fields
        esicDocumentField.style.display = 'block';
        esicNumberField.style.display = 'block';

        // Make the fields required
        esicDocumentInput.setAttribute('required', 'required');
        esicNumberInput.setAttribute('required', 'required');
    } else {
        // Hide the ESIC document and number fields
        esicDocumentField.style.display = 'none';
        esicNumberField.style.display = 'none';

        // Remove the required attribute
        esicDocumentInput.removeAttribute('required');
        esicNumberInput.removeAttribute('required');
    }
}

// Alert when the ESIC number is entered or changed (only if 'Yes' is selected)
function alertOnEsicNumberChange() {
    const esicRegisteredDropdown = document.getElementById('esic_registered');
    const esicNumberInput = document.getElementById('esic_number');

    if (esicRegisteredDropdown.value === 'Yes' && esicNumberInput.value) {
        alert('You have entered or changed the ESIC number. Please ensure you upload the corresponding ESIC document.');
    }
}

// Event listener for dropdown change
document.getElementById('esic_registered').addEventListener('change', toggleEsicDocumentField);

// Event listener for ESIC number input change
document.getElementById('esic_number').addEventListener('input', alertOnEsicNumberChange);

// Initialize the toggle logic on page load
window.onload = toggleEsicDocumentField;


// function updateDirectorFields() {
//     const numDirectors = Math.min(5, Math.max(1, document.getElementById('no_of_directors').value)); // Ensure value is between 1 and 5
//     document.getElementById('no_of_directors').value = numDirectors; // Update input value to stay within the allowed range

//     for (let i = 1; i <= 5; i++) {
//         const directorField = document.getElementById('director-field-' + i);
//         if (i <= numDirectors) {
//             directorField.style.display = 'block';
//         } else {
//             directorField.style.display = 'none';
//         }
//     }
// }

// // Initialize the director fields based on the initial value
// updateDirectorFields();
// Define a global variable 
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Function to update the visibility of director name fields
        function updateDirectorFields() {
            const numDirectors = (document.getElementById('no_of_directors').value); // Ensure between 1 and 5
            document.getElementById('no_of_directors').value = numDirectors;  // Update input to stay within range

            // Loop through each of the 5 director fields
            for (let i = 1; i <= 5; i++) {
                const directorField = document.getElementById('director-field-' + i);
                const directorInput = document.getElementById('director_names_' + i);

                if (i <= numDirectors) {
                    // Show the director field if within the specified number
                    directorField.style.display = 'block';

                    // Ensure old values remain intact (if they exist)
                    if (directorInput) {
                        directorInput.value = directorInput.value || '';  // Retain old value if it exists
                    }
                } else {
                    // Hide the director field if beyond the specified number
                    directorField.style.display = 'none';
                }
            }
        }

        // Initial toggle based on current values
        updateDirectorFields();

        // Add event listeners for dynamic updating
        document.getElementById('no_of_directors').addEventListener('input', updateDirectorFields); // Use 'input' for live changes
    });


    $("#rowAdder").click(function () {
            newRowAdd =
                '<div id="row"> <div class="input-group m-3">' +
                '<div class="input-group-prepend">' +
                '<button class="btn btn-danger" id="DeleteRow" type="button">' +
                '<i class="bi bi-trash"></i> Delete</button> </div>' +
                '<input type="text" class="form-control m-input"> </div> </div>';

            $('#newinput').append(newRowAdd);
        });
        $("body").on("click", "#DeleteRow", function () {
            $(this).parents("#row").remove();
        })
</script>