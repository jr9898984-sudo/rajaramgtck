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
                            <form id="companyEntityForm" action="{{ '/company-entity' }}" method="post" enctype="multipart/form-data">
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

                                            </div>

                                            @php
                                                $incorpField = [
                                                    'label' => 'Incorporation Number',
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
                                                    <!-- File Label (Hidden in Edit Mode) -->
                                                    <div id="incorp_file_label">
                                                        <label class="form-label">
                                                            <h6 class="mt-2">{{ $fileName }}</h6>
                                                        </label>
                                                    </div>

                                                    <!-- File Upload Input (Hidden Initially) -->
                                                    <input type="file" class="form-control d-none" id="incorp_file_upload" name="incorp_file">

                                                    <!-- File Preview -->
                                                    <div class="file-preview" id="incorp_file_preview">
                                                        @if ($fileUrl)
                                                            <a href="{{ $fileUrl }}" target="_blank">
                                                                @if ($imagePath)
                                                                    <img src="{{ asset($imagePath) }}" class="img-fluid" alt="{{ $incorpField['file_label'] }}" style="width: 50px; height: auto;">
                                                                @endif
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- Edit & Cancel Buttons -->
                                                <div class="col-md-2 mb-3 text-center">
                                                    <button type="button" class="btn btn-dark" id="incorp_edit_btn" onclick="toggleIncorEditMode()">Edit</button>
                                                    <button type="button" class="btn btn-danger d-none" id="incorp_cancel_btn" onclick="cancelIncorEdit()">Cancel</button>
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
                                                <div class="form-floating col-md-4 mb-3">
                                                    <select class="form-control doc-status" id="{{ $field['field'] }}_available" name="{{ $field['field1'] }}" onchange="toggleFields('{{ $field['field'] }}')" disabled>
                                                        <option value="No" {{ !$fieldValue ? 'selected' : '' }}>No</option>
                                                        <option value="Yes" {{ $fieldValue ? 'selected' : '' }}>Yes</option>
                                                    </select>
                                                    <label for="{{ $field['field'] }}_available">Have {{ $field['label'] }}?</label>
                                                </div>

                                                <div class="form-floating col-md-4 mb-3 doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_input">
                                                    <input type="text" class="form-control" id="{{ $field['field'] }}" name="{{ $field['field'] }}" value="{{ $fieldValue }}" disabled>
                                                    <label for="{{ $field['field'] }}">{{ $field['label'] }}</label>
                                                </div>

                                                <div class="col-md-2 mb-3 text-center doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_file">
                                                    <label for="{{ $field['field'] }}_upload" class="form-label">
                                                        <h6 class="mt-2">{{ $fileName }}</h6>
                                                    </label>
                                                    <div class="file-preview" id="{{ $field['field'] }}_preview">
                                                        @if ($fileUrl)
                                                            <a href="{{ $fileUrl }}" target="_blank">
                                                                @if ($imagePath)
                                                                    <img src="{{ asset($imagePath) }}" class="img-fluid" alt="{{ $field['file_label'] }}" style="width: 50px; height: auto;">
                                                                @endif
                                                            </a>
                                                        @endif
                                                    </div>
                                                    <input type="file" class="form-control d-none" id="{{ $field['field'] }}_upload" name="{{ $fileKey }}">
                                                </div>

                                                <div class="col-md-2 mb-3 text-center">
                                                    <button type="button" class="btn btn-dark me-2" onclick="toggleEditMode('{{ $field['field'] }}')">Edit</button>
                                                    <button type="button" class="btn btn-danger mt-2 mx-4 d-none cancel" onclick="cancelEdit('{{ $field['field'] }}')">Cancel</button>
                                                </div>
                                            </div>
                                        @endforeach


                                            <br>

                                                <!-- Submit Button -->
                                                <div class="form-group text-center">
                                                <button type="submit" class="btn btn-primary mt-2 mx-4">Update</button>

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

<script>
    // Function to toggle visibility of fields based on dropdown selection
    function toggleFields(field) {
        let selectElement = document.getElementById(field + '_available');
        let inputField = document.getElementById(field + '_input');
        let fileField = document.getElementById(field + '_file');
        let editButton = document.querySelector(`#${field} ~ .col-md-2 button.btn-dark`);
        let cancelButton = document.querySelector(`#${field} ~ .cancel`);

        // Check if "No" is selected
        if (selectElement.value === 'No') {
            // Hide input field and file preview when "No" is selected
            inputField.classList.add('d-none');
            fileField.classList.add('d-none');
        } else {
            // Show input field and file preview when "Yes" is selected
            inputField.classList.remove('d-none');
            fileField.classList.remove('d-none');
        }

        // Enable "Edit" button even when "No" is selected
        editButton.classList.remove('d-none');
        cancelButton.classList.add('d-none');  // Hide Cancel button initially
    }

    // Function to toggle Edit mode (Enabling fields)
    function toggleEditMode(field) {
        let inputField = document.getElementById(field);
        let selectElement = document.getElementById(field + '_available');
        let previewDiv = document.getElementById(field + '_preview');
        let fileUpload = document.getElementById(field + '_upload');
        let parentDiv = inputField.closest('.row'); // Get the parent row
        let editButton = parentDiv.querySelector('.btn-dark');
        let cancelButton = parentDiv.querySelector('.cancel');

        // When Edit button is clicked, enable input fields, dropdowns, and file input
        if (inputField.disabled) {
            inputField.disabled = false; // Enable the input field
            selectElement.disabled = false; // Enable dropdown (Yes/No)
            inputField.focus(); // Focus on the input field for editing
            previewDiv.classList.add('d-none'); // Hide image preview
            fileUpload.classList.remove('d-none'); // Show file input
            editButton.classList.add('d-none'); // Hide Edit button
            cancelButton.classList.remove('d-none'); // Show Cancel button
        }
    }

    // Function to cancel editing and revert changes (Disabling fields)
    function cancelEdit(field) {
        let inputField = document.getElementById(field);
        let selectElement = document.getElementById(field + '_available');
        let previewDiv = document.getElementById(field + '_preview');
        let fileUpload = document.getElementById(field + '_upload');
        let parentDiv = inputField.closest('.row'); // Get the parent row
        let editButton = parentDiv.querySelector('.btn-dark');
        let cancelButton = parentDiv.querySelector('.cancel');

        // Revert to initial state: disable input fields and dropdowns, hide file upload, and show preview
        inputField.disabled = true; // Disable the input field
        selectElement.disabled = true; // Disable dropdown (Yes/No)
        previewDiv.classList.remove('d-none'); // Show image preview again
        fileUpload.classList.add('d-none'); // Hide file input
        cancelButton.classList.add('d-none'); // Hide Cancel button
        editButton.classList.remove('d-none'); // Show Edit button
    }
</script>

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


<script>
function toggleIncorEditMode() {
    document.getElementById("incorporation_date").removeAttribute("disabled");

    // Show file upload input and hide file preview & label
    document.getElementById("incorp_file_upload").classList.remove("d-none");
    document.getElementById("incorp_file_preview").classList.add("d-none");
    document.getElementById("incorp_file_label").classList.add("d-none");

    // Show cancel button, hide edit button
    document.getElementById("incorp_cancel_btn").classList.remove("d-none");
    document.getElementById("incorp_edit_btn").classList.add("d-none");
}

function cancelIncorEdit() {
    document.getElementById("incorporation_date").setAttribute("disabled", true);

    // Hide file upload input and show file preview & label
    document.getElementById("incorp_file_upload").classList.add("d-none");
    document.getElementById("incorp_file_preview").classList.remove("d-none");
    document.getElementById("incorp_file_label").classList.remove("d-none");

    // Hide cancel button, show edit button
    document.getElementById("incorp_cancel_btn").classList.add("d-none");
    document.getElementById("incorp_edit_btn").classList.remove("d-none");
}
</script>