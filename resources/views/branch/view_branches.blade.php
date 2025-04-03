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
                                View Branch
                            </h4>
                        </div>

                    <div class="card-body ">
                        <div class="new-user-info">
                            <form action="{{ '/company-entity' }}" method="post" enctype="multipart/form-data">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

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
        "lwf_document" => [
            'label' => 'LWF Number',
            'field' => 'lwf_number',
            'field1' => 'lwf_registered',
            'file_label' => 'LWF FILE'
        ],
        "pt_document" => [
            'label' => 'PT Number',
            'field' => 'pt_number',
            'field1' => 'pt_registered',
            'file_label' => 'PT FILE'
        ],
        "se_document" => [
            'label' => 'S&E Number',
            'field' => 'reg_no',
            'field1' => 'se_registered',
            'file_label' => 'S&E FILE',
            'date_field' => 'registration_date',
            'date_label' => 'Registration Date'
        ]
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
            <label for="{{ $field['field'] }}_available">Have {{ $field['label'] }}?</label>
        </div>

        <!-- Input Field for Number -->
        <div class="form-floating col-md-3 doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_input">
            <input type="text" class="form-control" id="{{ $field['field'] }}" name="{{ $field['field'] }}" value="{{ $fieldValue }}" disabled>
            <label for="{{ $field['field'] }}">{{ $field['label'] }}</label>
        </div>

        <!-- Input Field for Registration Date (only for S&E Number) -->
        @if (isset($field['date_field']))
           <!-- Registration Date Field -->
<div class="form-floating col-md-3 doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_date_input">
    <input type="date" class="form-control" id="{{ $field['field'] }}_date" name="{{ $field['date_field'] }}" value="{{ $dateValue }}" disabled>
    <label for="{{ $field['field'] }}_date">{{ $field['date_label'] }}</label>
</div>

        @endif

        <!-- File Upload -->
        <div class="col-md-2 text-center doc-field {{ $fieldValue ? '' : 'd-none' }}" id="{{ $field['field'] }}_file">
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
            <input type="file" class="form-control d-none" id="{{ $field['field'] }}_upload" name="{{ $fileKey }}">
        </div>

        <!-- Edit and Cancel Buttons -->
        <div class="col-md-1 text-center">
            <button type="button" class="btn btn-dark edit-btn" onclick="toggleEditMode('{{ $field['field'] }}')">Edit</button>
            <button type="button" class="btn btn-danger cancel-btn d-none" onclick="cancelEdit('{{ $field['field'] }}')">Cancel</button>
        </div>

    </div>
@endforeach


                            </div>       

                    </div>
                </div>
                <div class="form-group text-center">
                <button type="submit" class="btn btn-primary mt-2 mx-4">Update</button>                                     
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

// Function to toggle fields based on Yes/No selection
function toggleFields(field) {
    const selectElement = document.getElementById(`${field}_available`);
    const inputField = document.getElementById(`${field}_input`);
    const fileField = document.getElementById(`${field}_file`);
    const dateFieldContainer = document.getElementById(`${field}_date_input`); // Container for the date field

    if (selectElement.value === 'No') {
        inputField.classList.add('d-none');
        fileField.classList.add('d-none');
        if (dateFieldContainer) {
            dateFieldContainer.classList.add('d-none');
        }
    } else {
        inputField.classList.remove('d-none');
        fileField.classList.remove('d-none');
        if (dateFieldContainer) {
            dateFieldContainer.classList.remove('d-none');
        }
    }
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
    const cancelButton = parentDiv.querySelector('.cancel-btn');

    inputField.disabled = false;
    selectElement.disabled = false;
    if (dateField) {
        dateField.disabled = false;
    }
    fileUpload.classList.remove('d-none');
    previewDiv.classList.add('d-none');
    editButton.classList.add('d-none');
    cancelButton.classList.remove('d-none');
}

// Function to cancel editing
function cancelEdit(field) {
    const inputField = document.getElementById(field);
    const selectElement = document.getElementById(`${field}_available`);
    const fileUpload = document.getElementById(`${field}_upload`);
    const previewDiv = document.getElementById(`${field}_preview`);
    const dateField = document.getElementById(`${field}_date`);
    const parentDiv = inputField.closest('.row');
    const editButton = parentDiv.querySelector('.edit-btn');
    const cancelButton = parentDiv.querySelector('.cancel-btn');

    inputField.disabled = true;
    selectElement.disabled = true;
    if (dateField) {
        dateField.disabled = true;
    }
    fileUpload.classList.add('d-none');
    previewDiv.classList.remove('d-none');
    editButton.classList.remove('d-none');
    cancelButton.classList.add('d-none');
}

</script>