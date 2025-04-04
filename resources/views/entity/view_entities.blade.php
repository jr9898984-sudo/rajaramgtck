<div class="wrapper">
<div class="overlay" id="overlay">
        <div class="iframe-container">
            <button class="close-btn" onclick="closeIframe()">✖ Close</button>
            <iframe id="iframe" src=""></iframe>
        </div>
    </div>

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
                            <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/company-entity') }}'">Back</button>

                        </div>


                        <div class="card-body ">
                            <div class="new-user-info">
                            <form id="companyEntityForm"  enctype="multipart/form-data">
                            <!-- CSRF Token -->
                                    <input type="hidden" name="viewform" value="1">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="entity_id" value="{{ isset($companyData) ? $companyData->company_entity_id : '0' }}">
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                                    <input type="hidden"  id = "form_name_value" name = "form_name_value" value = "{{ isset($edit) ? '1' : '0' }}">
                                    <div class="row">
                                        <!-- Group Name -->
                                        <div class="row">
                                        <div class="form-floating col-md-4 mb-3">
                                                <input type="text" class="form-control" id="company_id" 
                                                    value="{{ $companyData->company_name ?? 'N/A' }}" readonly>
                                                    <input type="hidden" name="company" value="{{ $companyData->company_id ?? '' }}">

                                                <label for="company_id" class="ps-4">Group Name <span class="requiredClass">*</span></label>
                                        </div>
                                        <div class="form-floating col-md-4 mb-3 inline-center">
                                            <input type="text" class="form-control" id="entity_name" name="entity_name" placeholder="Entity Name"
                                                value="{{ isset($companyData) ? $companyData->entity_name : old('entity_name') }}" readonly>
                                            <label class="ps-4" for="entity_name">Entity Name <span class="requiredClass">*</span></label>
                                        </div>

                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" id="entity_type_id" class="form-control" 
                                                value="{{ isset($companyData) ? $companyData->company_type_name : old('entity_type_id') }}" readonly>
                                            <label for="entity_type_id" class="ps-4">Entity Type <span class="requiredClass">*</span></label>
                                            <input type="hidden" name="entity_type_id" value="{{ $companyData->entity_type_id ?? '' }}">

                                        </div>


                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="entity_reg_office_address" name="entity_reg_office_address" placeholder="Entity Registered Office Address"
                                                value="{{ isset($companyData) ? $companyData->entity_reg_office_address : old('entity_reg_office_address') }}" readonly />
                                            <label for="entity_reg_office_address" class="ps-4">Entity Registered Address <span class="requiredClass">*</span></label>
                                        </div>

                                        @include('pincode.pincode')
                                            <!-- TAN Registered (Automatically Set Based on TAN Number) -->
                                            <div class="form-floating col-md-4 mb-3">
                                                <input type="text" id="tan_registered" name="tan_registered" class="form-control"
                                                    value="{{ isset($companyData) && $companyData->tan ? 'Yes' : 'No' }}" readonly>
                                                <label for="tan_registered" class="ps-4">Do you have a TAN? <span class="requiredClass">*</span></label>
                                            </div>

                                            <!-- TAN Number Field (Displayed Only if TAN is Present) -->
                                            <div class="form-floating col-md-4 mb-3" id="tan_field"
                                                style="display: {{ isset($companyData) && $companyData->tan ? 'block' : 'none' }};">
                                                <input type="text" class="form-control" id="tan" name="tan" placeholder="ABCD12345E"
                                                    value="{{ isset($companyData) ? $companyData->tan : old('tan') }}"
                                                    pattern="[A-Z]{4}[0-9]{5}[A-Z]{1}" maxlength="10"
                                                    oninput="this.value = this.value.toUpperCase();" readonly>
                                                <label for="tan" class="ps-4">TAN <span class="requiredClass">*</span></label>
                                            </div>

                                            <!-- LIN Registered (Automatically Set Based on LIN Number) -->
                                            <div class="form-floating col-md-4 mb-3">
                                                <input type="text" id="lin_registered" name="lin_registered" class="form-control"
                                                    value="{{ isset($companyData) && $companyData->lin_number ? 'Yes' : 'No' }}" readonly>
                                                <label for="lin_registered" class="ps-4">Do you have a LIN? <span class="requiredClass">*</span></label>
                                            </div>

                                            <!-- LIN Number Field (Displayed Only if LIN is Present) -->
                                            <div class="form-floating col-md-4 mb-3" id="lin_number_field"
                                                style="display: {{ isset($companyData) && $companyData->lin_number ? 'block' : 'none' }};">
                                                <input type="text" class="form-control" id="lin_number" name="lin_number" placeholder="L1234567"
                                                    value="{{ isset($companyData) ? $companyData->lin_number : old('lin_number') }}"
                                                    pattern="^[A-Z]{1}[0-9]{7}$" maxlength="8"
                                                    oninput="this.value = this.value.toUpperCase();" readonly>
                                                <label for="lin_number" class="ps-4">LIN <span class="requiredClass">*</span></label>
                                            </div>


                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="date" class="form-control" id="commencement_date" name="commencement_date"
                                                value="{{ isset($companyData) ? $companyData->commencement_date : old('commencement_date') }}" readonly>
                                            <label for="commencement_date" class="ps-4">Operations Start date <span class="requiredClass">*</span></label>
                                        </div>

                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="nature_of_work" name="nature_of_work"
                                                placeholder="Nature of Work"
                                                value="{{ isset($companyData) ? $companyData->nature_of_work : old('nature_of_work') }}" readonly>
                                            <label for="nature_of_work" class="ps-4">Nature of work <span class="requiredClass">*</span></label>
                                        </div>

                                        @php
                                            $incorpField = [
                                                'label' => 'Incorporation Date',
                                                'field' => 'incorporation_date',
                                                'file_label' => 'Incorporation File',
                                                'is_date' => true
                                            ];

                                            $fieldValue = isset($companyData) && !empty($companyData->{$incorpField['field']}) ? $companyData->{$incorpField['field']} : '';
                                            if (!empty($incorpField['is_date']) && $fieldValue) {
                                                $fieldValue = \Carbon\Carbon::parse($fieldValue)->format('Y-m-d');
                                            }

                                            $fileData = $latestFiles['incorp_file'] ?? null;
                                            $fileUrl = $fileData['url'] ?? null;
                                            $imagePath = $fileData['imageurlpath'] ?? null;
                                            $fileName = $fileUrl ? $incorpField['file_label'] : 'No ' . $incorpField['file_label'];
                                        @endphp

                                        <div class="row">
                                            <!-- Incorporation Date Field -->
                                            <div class="form-floating col-md-4 mb-3">
                                                <input type="date" class="form-control" id="incorporation_date" name="{{ $incorpField['field'] }}" value="{{ $fieldValue }}" disabled>
                                                <label for="incorporation_date">{{ $incorpField['label'] }}</label>
                                            </div>

                                            <!-- File Upload & Preview Section -->
                                            <div class="col-md-4 mb-3 text-center">
                                                <div id="incorp_file_label">
                                                    <label class="form-label">
                                                        <h6 class="mt-2">{{ $fileName }}</h6>
                                                    </label>
                                                </div>
                                                <input type="file" class="form-control d-none" id="incorp_file_upload" name="incorp_file">
                                                <div class="file-preview" id="incorp_file_preview">
                                                    @if ($fileUrl)
                                                        <div onclick="getS3FileUrl('{{ $fileUrl }}')">
                                                            @if ($imagePath)
                                                                <img src="{{ asset($imagePath) }}" class="img-fluid" alt="{{ $incorpField['file_label'] }}" style="width: 50px; height: auto;">
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Edit & Cancel Buttons -->
                                            <div class="col-md-2 mb-3 text-center">
                                            <button type="button" class="btn btn-dark" id="incorp_edit_btn" onclick="toggleIncorEditMode()">Edit</button>
                                            <button type="button" class="btn btn-success me-2 d-none" id="incorp_update_btn" onclick="updateField('incorporation_date')">Update</button>
                                            <button type="button" class="btn btn-danger me-2  d-none" id="incorp_cancel_btn" onclick="cancelIncorEdit()">Cancel</button>
                                        </div>

                                        </div>

                                        @php
                                            $entityFields = [
                                                'pan_file' => ['label' => 'PAN Number', 'field' => 'pan', 'field1' => 'pan_registered', 'file_label' => 'PAN FILE'],
                                                'gst_document' => ['label' => 'GST Number', 'field' => 'gst_number', 'field1' => 'gst_registered', 'file_label' => 'GST FILE'],
                                                'pf_file' => ['label' => 'PF Number', 'field' => 'pf_code_number', 'field1' => 'pf_registered', 'file_label' => 'PF FILE'],
                                                'esic_document' => ['label' => 'ESIC Number', 'field' => 'esic_number', 'field1' => 'esic_registered', 'file_label' => 'ESIC FILE']
                                            ];
                                        @endphp

                                        @foreach ($entityFields as $fileKey => $field)
                                            @php
                                                $fieldValue = isset($companyData) && !empty($companyData->{$field['field']}) ? $companyData->{$field['field']} : '';
                                                $fileData = $latestFiles[$fileKey] ?? null;
                                                $fileUrl = $fileData['url'] ?? null;
                                                $imagePath = $fileData['imageurlpath'] ?? null;
                                                $fileName = $fileUrl ? $field['file_label'] : 'No ' . $field['file_label'];
                                            @endphp

                                            <div class="row">
                                                <!-- Dropdown for Availability -->
                                                <div class="form-floating col-md-4 mb-3">
                                                    <select class="form-control doc-status" id="{{ $field['field'] }}_available" name="{{ $field['field1'] }}" onchange="toggleFields('{{ $field['field'] }}')" disabled>
                                                        <option value="No" {{ !$fieldValue ? 'selected' : '' }}>No</option>
                                                        <option value="Yes" {{ $fieldValue ? 'selected' : '' }}>Yes</option>
                                                    </select>
                                                    <label for="{{ $field['field'] }}_available">Have {{ $field['label'] }}?</label>
                                                </div>

                                                <!-- Input Field for Number -->
                                                <div class="form-floating col-md-4 mb-3 doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_input">
                                                    <input type="text" class="form-control" id="{{ $field['field'] }}" name="{{ $field['field'] }}" value="{{ $fieldValue }}" disabled>
                                                    <label for="{{ $field['field'] }}">{{ $field['label'] }}</label>
                                                </div>

                                                <!-- File Upload & Preview Section -->
                                                <div class="col-md-2 mb-3 text-center doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_file">
                                                    <label for="{{ $field['field'] }}_upload" class="form-label">
                                                        <h6 class="mt-2">{{ $fileName }}</h6>
                                                    </label>
                                                    <div class="file-preview" id="{{ $field['field'] }}_preview">
                                                        @if ($fileUrl)
                                                            <div onclick="getS3FileUrl('{{ $fileUrl }}')">
                                                                @if ($imagePath)
                                                                    <img src="{{ asset($imagePath) }}" class="img-fluid" alt="{{ $field['file_label'] }}" style="width: 50px; height: auto;">
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <input type="file" class="form-control d-none" id="{{ $field['field'] }}_upload" name="{{ $fileKey }}">
                                                </div>

                                                <!-- Edit, Update & Cancel Buttons -->
                                                <div class="col-md-2 mb-3 text-center">
                                                    <button type="button" class="btn btn-dark me-2" onclick="toggleEditMode('{{ $field['field'] }}')">Edit</button>
                                                    <button type="button" class="btn btn-success me-2 d-none update-btn" onclick="updateField('{{ $field['field'] }}')">Update</button>
                                                    <button type="button" class="btn btn-danger me-2  d-none cancel" onclick="cancelEdit('{{ $field['field'] }}')">Cancel</button>
                                                </div>
                                            </div>
                                        @endforeach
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

                
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.6/jquery.inputmask.min.js"></script>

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

 <script src="{{ asset('assets\js\view-entity.js') }}"></script>
