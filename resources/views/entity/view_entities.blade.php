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

                                                    @if(isset($edit) && isset($companyData) && $companyData->gst_number)
                                                    </div >
                                                        <div class="row">
                                                        @endif

                                            </div>
                                            @php
                                                $entityFields = [
                                                    'incorp_file' => ['label' => 'Incorporation Number', 'field' => 'incorporation_date', 'file_label' => 'Incorporation FILE', 'is_date' => true],
                                                    'pan_file' => ['label' => 'PAN Number', 'field' => 'pan', 'field1' => 'pan_registered', 'file_label' => 'PAN FILE'],
                                                    'gst_document' => ['label' => 'GST Number', 'field' => 'gst_number', 'field1' => 'gst_registered', 'file_label' => 'GST FILE'],
                                                    'pf_file' => ['label' => 'PF Number', 'field' => 'pf_code_number', 'field1' => 'pf_registered', 'file_label' => 'PF FILE'],
                                                    'esic_document' => ['label' => 'ESIC Number', 'field' => 'esic_number', 'field1' => 'esic_registered', 'file_label' => 'ESIC FILE']
                                                ];
                                            @endphp

                                            @foreach ($entityFields as $fileKey => $field)
                                                @php
                                                    $fieldValue = isset($companyData) && !empty($companyData->{$field['field']}) ? $companyData->{$field['field']} : '';
                                                    if (!empty($field['is_date']) && $fieldValue) {
                                                        $fieldValue = \Carbon\Carbon::parse($fieldValue)->format('Y-m-d');
                                                    }

                                                    $fileData = $latestFiles[$fileKey] ?? null;
                                                    $fileUrl = $fileData['url'] ?? null;
                                                    $imagePath = $fileData['imageurlpath'] ?? null;
                                                    $fileName = $fileUrl ? $field['file_label'] : 'No ' . $field['file_label'];
                                                    $selectedYes = $fieldValue ? 'selected' : '';
                                                    $selectedNo = !$fieldValue ? 'selected' : '';
                                                @endphp

                                                <div class="row">
                                                    @if ($fileKey !== 'incorp_file')
                                                        <!-- Yes/No Dropdown for all fields except 'Incorporation' -->
                                                        <div class="form-floating col-md-4 mb-3">
                                                            <select class="form-control doc-status" id="{{ $field['field'] }}_available" name="{{ $field['field1'] }}" onchange="toggleFields('{{ $field['field'] }}')" disabled>
                                                                <option value="No" {{ !$fieldValue ? 'selected' : '' }}>No</option>
                                                                <option value="Yes" {{ $fieldValue ? 'selected' : '' }}>Yes</option>
                                                            </select>
                                                            <label for="{{ $field['field'] }}_available">Have {{ $field['label'] }}?</label>
                                                        </div>
                                                    @endif

                                                    <!-- Input Field for the Entity Field -->
                                                    @if ($fileKey !== 'incorp_file')
                                                        <div class="form-floating col-md-4 mb-3 doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_input">
                                                            <input type="{{ !empty($field['is_date']) ? 'date' : 'text' }}" class="form-control" id="{{ $field['field'] }}" name="{{ $field['field'] }}" value="{{ $fieldValue }}" disabled>
                                                            <label for="{{ $field['field'] }}">{{ $field['label'] }}</label>
                                                        </div>
                                                    @endif

                                                    <!-- Incorporation: Direct Input Field (No Yes/No Dropdown) -->
                                                    @if ($fileKey === 'incorp_file')
                                                        <div class="form-floating col-md-4 mb-3">
                                                            <input type="text" class="form-control" id="{{ $field['field'] }}" name="{{ $field['field'] }}" value="{{ $fieldValue }}" disabled>
                                                            <label for="{{ $field['field'] }}">{{ $field['label'] }}</label>
                                                        </div>
                                                    @endif

                                                    <!-- File Preview OR Upload Field in Edit Mode -->
                                                    <div class="col-md-2 mb-3 text-center doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_file">
                                                        <label for="{{ $field['field'] }}_upload" class="form-label"><h6 class="mt-2">{{ $fileName }}</h6></label>
                                                        <div class="file-preview" id="{{ $field['field'] }}_preview">
                                                            @if ($fileUrl)
                                                                <a href="{{ $fileUrl }}" target="_blank">
                                                                    @if ($imagePath)
                                                                        <img src="{{ asset($imagePath) }}" class="img-fluid" alt="{{ $field['file_label'] }}" style="width: 50px; height: auto;">
                                                                    @endif
                                                                </a>
                                                            @endif
                                                        </div>
                                                        <input type="file" class="form-control d-none"  id="{{ $field['field'] }}_upload" name="{{ $fileKey }}">
                                                    </div>

                                                    <!-- Edit and Cancel Buttons -->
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

