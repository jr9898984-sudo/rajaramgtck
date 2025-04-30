
<div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Personal Details </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Personal </li>
            </ol>
                @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
            @endif
        <div class="d-flex justify-content-end">
            <button class="btn bg-primary text-white mb-2 me-2" id="uploadFileButton" data-bs-toggle="modal" data-bs-target="#uploadModal">
                Employees Details Upload File
            </button>
            <button class="btn bg-warning text-white mb-2 me-2" id="uploadEducationFileButton" data-bs-toggle="modal" data-bs-target="#uploadEducationModal">
                Employees Education Details Upload File
            </button>
            <button class="btn bg-secondary text-white mb-2 me-2" id="uploadExperienceFileButton" data-bs-toggle="modal" data-bs-target="#uploadExperienceModal">
                Employees Experience Details Upload File
            </button>
        </div>


        <div class="row">
            <div class="col-sm-12">
                <!-- Primary Details Card -->
                <div class="card " id="primaryDetailsCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Personal Details</h4>
                    </div>

                    <div class="card-body ">
                        <div class="new-user-info">
                            <form action="{{ url('/store-personal-info') }}" method="post" id="detailsForm" enctype="multipart/form-data" novalidate>
                                @csrf
                                <input type="hidden" name="emp_per_id" value="{{ isset($personal_data) ? $personal_data->emp_per_id : '0'}}">
                                <div class="row">
                                    <!-- Title -->
                                    <div class="form-floating col-md-4 mb-md-3">
                            @php
                                $titles = ['Mr.', 'Ms.', 'Mrs.', 'Dr.', 'Prof.']; // Hardcoded array of titles
                            @endphp
                            <select class="form-select @error('title') is-invalid @enderror" 
                                    id="title" 
                                    name="title" 
                                    aria-label="Title">
                                <option value="" selected disabled>Select Title</option>
                                @foreach($titles as $title_data)
                                    <option value="{{ $title_data }}" {{ old('title', $employeeData->title ?? '') == $title_data ? 'selected' : '' }}>
                                        {{ $title_data }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="title" class="ps-4">Title<span class="requiredClass">*</span>:</label>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating col-md-4 mb-md-3">
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                id="first_name" name="first_name" placeholder="Enter First Name" 
                                value="{{ old('first_name', $employeeData->first_name ?? '') }}">
                            <label for="first_name" class="ps-4">First Name<span class="requiredClass">*</span>:</label>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating col-md-4 mb-md-3">
                            <input type="text" class="form-control @error('middle_name') is-invalid @enderror" 
                                id="middle_name" name="middle_name" placeholder="Enter Middle Name" 
                                value="{{ old('middle_name', $employeeData->middle_name ?? '') }}">
                            <label for="middle_name" class="ps-4">Middle Name:</label>
                            @error('middle_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating col-md-4 mb-md-3">
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                id="last_name" name="last_name" placeholder="Enter Last Name" 
                                value="{{ old('last_name', $employeeData->last_name ?? '') }}">
                            <label for="last_name" class="ps-4">Last Name<span class="requiredClass">*</span>:</label>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating col-md-4 mb-md-3">
                            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                id="date_of_birth" name="date_of_birth" 
                                value="{{ old('date_of_birth', $employeeData->date_of_birth ?? '') }}">
                            <label for="date_of_birth" class="ps-4">Date of Birth<span class="requiredClass">*</span>:</label>
                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating col-md-4 mb-md-3">
                            <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror" 
                                id="place_of_birth" name="place_of_birth" placeholder="Enter Place of Birth" 
                                value="{{ old('place_of_birth', $employeeData->place_of_birth ?? '') }}">
                            <label for="place_of_birth" class="ps-4">Place of Birth:</label>
                            @error('place_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating col-md-4 mb-md-3">
                            @php
                                $genders = ['male', 'female', 'other'];
                            @endphp
                            <select class="form-select @error('gender') is-invalid @enderror" 
                                    id="gender" name="gender" aria-label="Gender">
                                <option value="" selected disabled>Select Gender</option>
                                @foreach($genders as $gender)
                                    <option value="{{ $gender }}" {{ old('gender', $employeeData->gender ?? '') == $gender ? 'selected' : '' }}>
                                        {{ ucfirst($gender) }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="gender" class="ps-4">Gender<span class="requiredClass">*</span>:</label>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating col-md-4 mb-md-3">
                            <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                id="father_name" name="father_name" placeholder="Enter Father's Name" 
                                value="{{ old('father_name', $employeeData->father_name ?? '') }}">
                            <label for="father_name" class="ps-4">Father Name<span class="requiredClass">*</span>:</label>
                            @error('father_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating col-md-4 mb-md-3">
                            <input type="text" class="form-control @error('mother_name') is-invalid @enderror" 
                                id="mother_name" name="mother_name" placeholder="Enter Mother's Name" 
                                value="{{ old('mother_name', $employeeData->mother_name ?? '') }}">
                            <label for="mother_name" class="ps-4">Mother Name<span class="requiredClass">*</span>:</label>
                            @error('mother_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                          <div class="form-floating col-md-4 mb-md-3">
                            @php
                             $marital_statuses = ['single', 'married', 'divorced', 'widowed'];
                           @endphp
                           <select class="form-select @error('marital_status') is-invalid @enderror" 
                            id="marital_status" name="marital_status" aria-label="Marital Status">
                              <option value="" selected disabled>Select Marital Status</option>
                              @foreach($marital_statuses as $status)
                               <option value="{{ $status }}" {{ old('marital_status', $employeeData->marital_status ?? '') == $status ? 'selected' : '' }}>
                             {{ ucfirst($status) }}
                                 </option>
                            @endforeach
                           </select>
                           <label for="marital_status" class="ps-4">Marital Status:</label>
                            @error('marital_status')
                           <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                              </div>

                          <!-- Spouse Name Field (Initially Hidden) -->
                           <div class="form-floating col-md-4 mb-md-3" id="spouse_name_field" style="display: none;">
                             <input type="text" class="form-control @error('spouse_name') is-invalid @enderror" 
                             id="spouse_name" name="spouse_name" value="{{ old('spouse_name', $employeeData->spouse_name ?? '') }}"
                              placeholder="Enter Spouse Name">
                           <label for="spouse_name" class="ps-4">Spouse Name:</label>
                           @error('spouse_name')
                           <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                            </div>


                                 <div class="form-floating col-md-4 mb-3">
                                        <select class="form-control @error('religion') is-invalid @enderror" id="religion" name="religion">
                                            <option value="">Select Religion</option>
                                            @foreach ($religions as $religion)
                                                <option value="{{ $religion->name }}" 
                                                    {{ old('religion', $personal_data->religion ?? '') == $religion->name ? 'selected' : '' }}>
                                                    {{ $religion->name }}
                                                </option>
                                            @endforeach
                                        </select>                                  
                                          <label for="religion" class="ps-4">Religion<span class="requiredClass"></span></label>
                                        @error('religion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

<!-- Repeat the same for all other fields following the same structure -->


                                    <!-- Nationality -->
                                                                <!-- Nationality -->
                                <div class="form-floating col-md-4 mb-md-3">
                                    <select class="form-select @error('nationality') is-invalid @enderror" id="nationality" name="nationality">
                                        <option value="">Select Nationality</option>
                                        @foreach ($nationalities as $nationality)
                                            <option value="{{ $nationality->nationality_name }}" 
                                                {{ old('nationality', $employeeData->nationality ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                                {{ $nationality->nationality_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="nationality" class="ps-4">Nationality<span class="requiredClass">*</span>:</label>
                                    @error('nationality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Blood Group -->
                                <div class="form-floating col-md-4 mb-md-3">
                                    <select class="form-select @error('blood_group') is-invalid @enderror" id="blood_group" name="blood_group">
                                        <option value="">Select Blood Group</option>
                                        @foreach($bloodgroup as $group)
                                            <option value="{{ $group->blood_group_name }}" 
                                                {{ old('blood_group', $employeeData->blood_group ?? '') == $group->blood_group_name ? 'selected' : '' }}>
                                                {{ $group->blood_group_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="blood_group" class="ps-4">Blood Group:</label>
                                    @error('blood_group')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Physical Handicapped -->
                                <div class="form-floating col-md-4 mb-md-3">
                                    @php
                                        $handicapped_options = ['yes', 'no']; // Hardcoded array for physical handicapped
                                    @endphp
                                    <select class="form-select @error('physical_handicapped') is-invalid @enderror" 
                                            id="physical_handicapped" name="physical_handicapped" 
                                            onchange="toggleHandicappedFileGroup()">
                                        <option value="">Select Option</option>
                                        @foreach($handicapped_options as $option)
                                            <option value="{{ $option }}" 
                                                {{ old('physical_handicapped', $employeeData->physical_handicapped ?? '') == $option ? 'selected' : '' }}>
                                                {{ ucfirst($option) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="physical_handicapped" class="ps-4">Physical Handicapped<span class="requiredClass">*</span>:</label>
                                    @error('physical_handicapped')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Handicapped Document Upload -->
                                <div class="form-form col-md-4 mb-md-1" id="handicapped_document" style="display: none;">
                                    <label for="handicapped_file">Upload Document (PDF/DOC/Images, Max: 2MB):</label>
                                    <input type="file" class="form-control-file @error('handicapped_file') is-invalid @enderror" 
                                        id="handicapped_file" name="handicapped_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    @error('handicapped_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                </div>

                                <!-- Button Group for Primary Details -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="saveNextBtn">Submit</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/view-employee') }}'">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.requiredClass {
    color: red;
    font-weight: bold;
}
</style>

<script>
function toggleHandicappedFileGroup() {
        var handicappedSelect = $('#physical_handicapped');
        var fileGroup = $('#handicapped_document');
        
        // Show the file upload group if 'yes' is selected
        if (handicappedSelect.val() === 'yes') {
            fileGroup.show();
        } else {
            fileGroup.hide();
        }
    }

    // Call the function on page load to set the initial state
    toggleHandicappedFileGroup();

    // Handle the form submission
    $('form').on('submit', function(event) {
        var handicappedSelect = $('#physical_handicapped');
        var handicappedFile = $('#handicapped_file');

        // If "yes" is selected and no file is uploaded, prevent submission and show alert
        if (handicappedSelect.val() === 'yes' && handicappedFile.val() === '') {
            event.preventDefault(); // Prevent form submission
            alert("You must upload a document if 'Yes' is selected for Physical Handicapped.");
        }
    });

    // Listen for changes on the 'physical_handicapped' dropdown to toggle file group visibility
    $('#physical_handicapped').on('change', function() {
        toggleHandicappedFileGroup();
    });
</script>

<!-- JavaScript to Show/Hide Spouse Name Field -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const maritalStatus = document.getElementById("marital_status");
        const spouseNameField = document.getElementById("spouse_name_field");

        function toggleSpouseField() {
            if (maritalStatus.value === "married") {
                spouseNameField.style.display = "block";
            } else {
                spouseNameField.style.display = "none";
                document.getElementById("spouse_name").value = ""; // Clear field if hidden
            }
        }

        // Run on page load (in case of form repopulation)
        toggleSpouseField();

        // Listen for changes
        maritalStatus.addEventListener("change", toggleSpouseField);
    });
</script>
@foreach($modelPopFiles as $file)
    @include($file)
@endforeach



