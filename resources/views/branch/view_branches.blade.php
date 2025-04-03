<div class="wrapper">
<div class="overlay" id="overlay">
        <div class="iframe-container">
            <button class="close-btn" onclick="closeIframe()">✖ Close</button>
            <iframe id="iframe" src=""></iframe>
        </div>
    </div>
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
                                View Branch
                            </h4>
                        </div>

                    <div class="card-body ">
                        <div class="new-user-info">
                            <form action="{{ '/company-entity' }}" method="post" enctype="multipart/form-data">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <meta name="csrf-token" content="{{ csrf_token() }}">

                                <div class="row">
                                    <!-- Company List -->
                                    
                        

                            <div class="row">
                                                
                                <!-- Company List -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control" id="company_id"
                                        value="{{ isset($branchData) ? $branchData->company_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="company_id">Company List:</label>

                                </div>

                                <!-- Entity Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="entity_name" value="{{ isset($branchData) ? $branchData->entity_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="entity_name">Entity Name:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="location_code" value="{{ isset($branchData) ? $branchData->location_code : 'N/A' }}"
                                        readonly>
                                        <label for="location_code" class="ps-4">Location Code:</label>

                                </div>

                                <!-- Director Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_name" value="{{ isset($branchData) ? $branchData->branch_name : 'N/A' }}"
                                        readonly>
                                        <label for="branch_name" class="ps-4">Branch Name:</label>

                                </div>
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_prefix" value="{{ isset($branchData) ? $branchData->branch_prefix : 'N/A' }}"
                                        readonly>
                                        <label for="branch_prefix" class="ps-4">Branch Short Name:</label>

                                </div>
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_manager" value="{{ isset($branchData) ? $branchData->branch_manager : 'N/A' }}"
                                        readonly>
                                        <label for="branch_manager" class="ps-4">Name of Branch Manager :</label>

                                </div>
                        
                            
                            

                                <!-- State -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_state_id" value="{{ isset($branchData) ? $branchData->state_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_state_id"> Branch State:</label>

                                </div>

                                <!-- City -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_city_id" value="{{ isset($branchData) ? $branchData->city_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_city_id"> Branch City:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_address" value="{{ isset($branchData) ? $branchData->branch_address : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_address"> Branch Address:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_category_id" value="{{ isset($branchData) ? $branchData->service_type_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_category_id"> Branch Category:</label>

                                </div>



                                <!-- Commencement Date -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="date"
                                        class="form-control"
                                        id="commencement_date" value="{{ isset($branchData) ? $branchData->commencement_date : 'N/A' }}"
                                        readonly>
                                        <label for="commencement_date" class="ps-4">Commencement Date:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="emp_name" value="{{ isset($branchData) ? $branchData->emp_name : 'N/A' }}"
                                        readonly>
                                        <label for="emp_name" class="ps-4">Name of the Employer:</label>

                                </div>

                                
                                                

                                <!-- Mobile Number (mobile_number) -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="mobile_number" value="{{ isset($branchData) ? $branchData->mobile_number : 'N/A' }}"
                                        readonly>
                                        <label for="mobile_number" class="ps-4">Mobile Number:</label>

                                </div>

                                <!-- Employee Email (emp_mail) -->
                                <div class="form-floating col-md-4 mb-3">
                                <input type="email" class="form-control" id="	Emp_mail"  value="{{ $branchData->	Emp_mail ?? 'N/A' }}" readonly>
                                <label for="Emp_mail" class="ps-4">Employer Email:</label>
                
                            </div>

                                @php
                                    $specialFields = [
                                        "lwf_document" => ['label' => 'LWF Number','field' => 'lwf_number','field1' => 'lwf_registered','file_label' => 'LWF FILE'],
                                        "pt_document" => ['label' => 'PT Number','field' => 'pt_number','field1' => 'pt_registered','file_label' => 'PT FILE'],
                                        "se_document" => ['label' => 'S&E Number','field' => 'reg_no','field1' => 'se_registered','file_label' => 'S&E FILE','date_field' => 'registration_date','date_label' => 'Registration Date']
                                    ];
                                @endphp

                                @foreach ($specialFields as $fileKey => $field)
                                    @php
                                        $fieldValue = isset($branchData) && !empty($branchData->{$field['field']}) ? $branchData->{$field['field']} : '';
                                        $fileData = $latestFiles[$fileKey] ?? null;
                                        $fileUrl = $fileData['url'] ?? null;
                                        $imagePath = $fileData['imageurlpath'] ?? null;
                                        $fileName = $fileUrl ? $field['file_label'] : 'No ' . $field['file_label'];
                                        $dateValue = isset($field['date_field']) && isset($branchData) && !empty($branchData->{$field['date_field']}) ? $branchData->{$field['date_field']} : '';
                                    @endphp

                                    <div class="row align-items-center mb-3">
                                        <!-- Yes/No Dropdown -->
                                        <div class="form-floating col-md-3">
                                            <select class="form-control doc-status" id="{{ $field['field'] }}_available" name="{{ $field['field1'] }}" onchange="toggleFields('{{ $field['field'] }}')" disabled>
                                                <option value="No" {{ !$fieldValue ? 'selected' : '' }}>No</option>
                                                <option value="Yes" {{ $fieldValue ? 'selected' : '' }}>Yes</option>
                                            </select>
                                            <label for="{{ $field['field'] }}_available" class="ps-4">Have {{ $field['label'] }}?</label>
                                        </div>

                                        <!-- Input Field for Number -->
                                        <div class="form-floating col-md-3 doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_input">
                                            <input type="text" class="form-control" id="{{ $field['field'] }}" name="{{ $field['field'] }}" value="{{ $fieldValue }}" disabled>
                                            <label for="{{ $field['field'] }}"  class="ps-4">{{ $field['label'] }}</label>
                                        </div>

                                        <!-- Input Field for Registration Date (only for S&E Number) -->
                                        @if (isset($field['date_field']))
                                        <!-- Registration Date Field -->
                                        <div class="form-floating col-md-3 doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_date_input">
                                            <input type="date" class="form-control" id="{{ $field['field'] }}_date" name="{{ $field['date_field'] }}" value="{{ $dateValue }}" disabled>
                                            <label for="{{ $field['field'] }}_date" class="ps-4">{{ $field['date_label'] }}</label>
                                        </div>

                                        @endif

                                        <!-- File Upload -->
                                        <div class="col-md-2 text-center doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_file">
                                            <label for="{{ $field['field'] }}_upload" class="form-label"><h6 class="mt-2">{{ $fileName }}</h6></label>
                                            <div class="file-preview" id="{{ $field['field'] }}_preview">
                                            @if ($fileUrl)
                                                <div onclick="getS3FileUrl('{{ $fileUrl }}')">
                                                    @if ($imagePath)
                                                        <img src="{{ $imagePath }}" class="img-fluid" alt="{{ $field['file_label'] }}" style="width: 50px; height: auto;">
                                                    @endif
                                                </div>
                                            @endif

                                            </div>
                                            <input type="file" class="form-control d-none" id="{{ $field['field'] }}_upload" name="{{ $fileKey }}">
                                        </div>

                                        <div class="col-md-1 text-center">
                                            <!-- Edit Button -->
                                            <button type="button" class="btn btn-dark edit-btn" 
                                                onclick="toggleEditMode('{{ $field['field'] }}')">
                                                Edit
                                            </button>

                                            <!-- Update & Cancel Buttons (Initially Hidden) -->
                                            <div class="d-flex gap-2 action-buttons d-none">
                                                <button type="button" class="btn btn-success update-btn"
                                                    onclick="updateField('{{ $field['field'] }}', '{{ $fileKey }}', '{{ $branchData->branch_entity_id ?? 0 }}',  '{{ $branchData->company_id ?? 0 }}',  '{{ $branchData->company_entity_id ?? 0 }}')">
                                                    Update
                                                </button>    
                                                    <button type="button" class="btn btn-danger cancel-btn" 
                                                        onclick="cancelEdit('{{ $field['field'] }}')">
                                                        Cancel
                                                    </button>
                                                </div>
                                            </div>



                                    </div>
                                @endforeach


                            </div>       

                    </div>
                </div>
                <div class="form-group text-center">
                <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/branch') }}'">Back</button>
             </div>
                              

          </form>
        </div>
     </div>
    </div>
   </div>
  </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
   function openSecureFile(filePath) {
    fetch(`/api/get-private-file-url?filePath=${encodeURIComponent(filePath)}`)
        .then(response => response.json())
        .then(data => {
            if (data.url) {
                window.open(data.url, '_blank');  // ✅ Opens in new tab
            } else {
                alert('Failed to open file.');
            }
        })
        .catch(error => console.error('Fetch error:', error));
}
// Function to enable editing
function toggleEditMode(field) {
    const inputField = document.getElementById(field);
    const selectElement = document.getElementById(`${field}_available`);
    const fileUpload = document.getElementById(`${field}_upload`);
    const previewDiv = document.getElementById(`${field}_preview`);
    const dateField = document.getElementById(`${field}_date`);
    const parentDiv = inputField.closest('.row');
    const editButton = parentDiv.querySelector('.edit-btn');
    const updateButton = parentDiv.querySelector('.update-btn');
    const cancelButton = parentDiv.querySelector('.cancel-btn');

    // Enable editing
    inputField.disabled = false;
    selectElement.disabled = false;
    if (dateField) {
        dateField.disabled = false;
    }
    fileUpload.classList.remove('d-none');
    previewDiv.classList.add('d-none');

    // Toggle buttons
    editButton.classList.add('d-none');
    updateButton.classList.remove('d-none');
    cancelButton.classList.remove('d-none');

    // Ensure toggleFields runs after enabling edit mode
    toggleFields(field);
}
function toggleFields(field) {
    const selectElement = document.getElementById(`${field}_available`);
    const inputField = document.getElementById(field);
    const inputWrapper = document.getElementById(`${field}_input`);
    const dateFieldWrapper = document.getElementById(`${field}_date_input`);
    const fileUpload = document.getElementById(`${field}_file`);

    if (selectElement.value === "No") {
        inputField.value = ""; // Clear the input field (sets it to null when submitted)
        inputWrapper.classList.add("d-none");
        if (dateFieldWrapper) {
            dateFieldWrapper.classList.add("d-none");
        }
        fileUpload.classList.add("d-none");
    } else {
        inputWrapper.classList.remove("d-none");
        if (dateFieldWrapper) {
            dateFieldWrapper.classList.remove("d-none");
        }
        fileUpload.classList.remove("d-none");
    }
}

function toggleEditMode(field) {
    const parentDiv = document.getElementById(field).closest('.row');
    const editButton = parentDiv.querySelector('.edit-btn');
    const actionButtons = parentDiv.querySelector('.action-buttons');

    // Hide Edit, Show Update & Cancel
    if (editButton) editButton.classList.add('d-none');
    if (actionButtons) actionButtons.classList.remove('d-none');

    // Enable Fields for Editing
    const inputField = document.getElementById(field);
    const selectElement = document.getElementById(`${field}_available`);
    const fileUpload = document.getElementById(`${field}_upload`);
    const previewDiv = document.getElementById(`${field}_preview`);
    const dateField = document.getElementById(`${field}_date`);

    inputField.disabled = false;
    selectElement.disabled = false;
    if (dateField) dateField.disabled = false;
    fileUpload.classList.remove('d-none');
    previewDiv.classList.add('d-none');
    
    // Ensure fields update correctly
    toggleFields(field);
}

function cancelEdit(field) {
    const parentDiv = document.getElementById(field).closest('.row');
    const editButton = parentDiv.querySelector('.edit-btn');
    const actionButtons = parentDiv.querySelector('.action-buttons');

    // Show Edit, Hide Update & Cancel
    if (editButton) editButton.classList.remove('d-none');
    if (actionButtons) actionButtons.classList.add('d-none');

    // Disable Fields
    const inputField = document.getElementById(field);
    const selectElement = document.getElementById(`${field}_available`);
    const fileUpload = document.getElementById(`${field}_upload`);
    const previewDiv = document.getElementById(`${field}_preview`);
    const dateField = document.getElementById(`${field}_date`);

    inputField.disabled = true;
    selectElement.disabled = true;
    if (dateField) dateField.disabled = true;
    fileUpload.classList.add('d-none');
    previewDiv.classList.remove('d-none');
}

function updateField(field, fileKey, branchId,companyId, companyEntityId) {
    const inputField = document.getElementById(field);
    const selectElement = document.getElementById(`${field}_available`);
    const fileUpload = document.getElementById(`${field}_upload`);
    const dateField = document.getElementById(`${field}_date`); // ✅ Get the date field
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let formData = new FormData();
    formData.append('branch_entity_id', branchId);
    formData.append('company_id', companyId);  // ✅ Add company_id
    formData.append('company_entity_id', companyEntityId);  // ✅ Add company_entity_id
    formData.append(field, inputField.value);
    formData.append(`${field}_registered`, selectElement.value);

    if (dateField) { // ✅ Only append if the field exists
        formData.append('registration_date', dateField.value);
    }

    if (fileUpload.files.length > 0) {
        formData.append(fileKey, fileUpload.files[0]);
    }

    fetch('/branch/update-files', {
    method: 'POST',
    body: formData,
    headers: {
        'X-CSRF-TOKEN': csrfToken, 
        'Accept': 'application/json'
    }
})
.then(response => response.json().catch(() => response.text())) // Handle non-JSON responses
.then(data => {

    if (data.success) {
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: 'Updated Successfully!',
    }).then(() => location.reload());
} else {
    Swal.fire({
        icon: 'error',
        title: 'Update Failed',
        text: data.error || 'Unknown error',
    });
}

})
.catch(error => {
    console.error('Fetch Error:', error);
    alert('Error updating: ' + error.message);
});

}


</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.doc-status').forEach(select => {
            toggleFields(select.id.replace('_available', ''));
        });
    });
</script>
