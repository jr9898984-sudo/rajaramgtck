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

        <!-- Dynamic error container -->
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
                                    </div>
                                </div>
                            </div>

                            <button id="rowAdder" type="button" class="btn btn-dark mt-3">
                                <span class="bi bi-plus-square-dotted"></span> ADD
                            </button>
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