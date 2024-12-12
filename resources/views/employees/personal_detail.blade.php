<div class="content-page">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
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
                <!-- Primary Details Card -->
                <div class="card bg-secondary" id="primaryDetailsCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Personal Details</h4>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{ url('/store-personal-info') }}" method="post" id="detailsForm" enctype="multipart/form-data" novalidate>
                                @csrf
                                <input type="hidden" name="emp_per_id" value="{{ isset($personal_data) ? $personal_data->emp_per_id : '0'}}">
                                <div class="row">
                                    <!-- Title -->
                                    <div class="form-group col-md-4">
                                        <label for="title">Title<span class="requiredClass">*</span>:</label>
                                        @php
                                            $titles = ['Mr.', 'Ms.', 'Mrs.', 'Dr.', 'Prof.']; // Hardcoded array of titles
                                        @endphp
                                        <select class="form-control @error('title') is-invalid @enderror" id="title" name="title">
                                            <option value="">Select Title</option>
                                            @foreach($titles as $title_data)
                                                <option value="{{ $title_data }}" {{ old('title', $employeeData->title ?? '') == $title_data ? 'selected' : '' }}>
                                                    {{ $title_data }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <!-- First Name -->
                                    <div class="form-group col-md-4">
                                        <label for="first_name">First Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" placeholder="Enter First Name"
                                               value="{{ old('first_name', $employeeData->first_name ?? '') }}">
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Middle Name -->
                                    <div class="form-group col-md-4">
                                        <label for="middle_name">Middle Name:</label>
                                        <input type="text" class="form-control @error('middle_name') is-invalid @enderror" id="middle_name" name="middle_name" placeholder="Enter Middle Name"
                                               value="{{ old('middle_name', $employeeData->middle_name ?? '') }}">
                                        @error('middle_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-4">
                                        <label for="last_name">Last Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" placeholder="Enter Last Name"
                                               value="{{ old('last_name', $employeeData->last_name ?? '') }}">
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="date_of_birth">Date of Birth<span class="requiredClass">*</span>:</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth"
                                               value="{{ old('date_of_birth', $employeeData->date_of_birth ?? '') }}">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Place of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="place_of_birth">Place of Birth:</label>
                                        <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror" id="place_of_birth" name="place_of_birth" placeholder="Enter Place of Birth"
                                               value="{{ old('place_of_birth', $employeeData->place_of_birth ?? '') }}">
                                        @error('place_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-group col-md-4">
                                        <label for="gender">Gender<span class="requiredClass">*</span>:</label>
                                        @php
                                            $genders = ['male', 'female', 'other']; // Hardcoded array for gender
                                        @endphp
                                        <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender">
                                            <option value="">Select Gender</option>
                                            @foreach($genders as $gender)
                                                <option value="{{ $gender }}" {{ old('gender', $employeeData->gender ?? '') == $gender ? 'selected' : '' }}>
                                                    {{ ucfirst($gender) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Father Name -->
                                    <div class="form-group col-md-4">
                                        <label for="father_name">Father Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('father_name') is-invalid @enderror" id="father_name" name="father_name" placeholder="Enter Father's Name"
                                               value="{{ old('father_name', $employeeData->father_name ?? '') }}">
                                        @error('father_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Mother Name -->
                                    <div class="form-group col-md-4">
                                        <label for="mother_name">Mother Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('mother_name') is-invalid @enderror" id="mother_name" name="mother_name" placeholder="Enter Mother's Name"
                                               value="{{ old('mother_name', $employeeData->mother_name ?? '') }}">
                                        @error('mother_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-group col-md-4">
                                        <label for="marital_status">Marital Status:</label>
                                        @php
                                            $marital_statuses = ['single', 'married', 'divorced', 'widowed']; // Hardcoded array for marital status
                                        @endphp
                                        <select class="form-control @error('marital_status') is-invalid @enderror" id="marital_status" name="marital_status">
                                            <option value="">Select Status</option>
                                            @foreach($marital_statuses as $status)
                                                <option value="{{ $status }}" {{ old('marital_status', $employeeData->marital_status ?? '') == $status ? 'selected' : '' }}>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('marital_status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                
                                    <div class="form-group col-md-4">
                                        <label for="religion">Religion<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('religion') is-invalid @enderror" id="religion" name="religion">
                                            <option value="">Select Religion</option>
                                            @foreach ($religions as $religion)
                                                <option value="{{ $religion->name }}" 
                                                    {{ old('religion', $employeeData->religion ?? '') == $religion->name ? 'selected' : '' }}>
                                                    {{ $religion->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('religion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Nationality -->
                                    <div class="form-group col-md-4">
                                    <label for="nationality">Nationality<span class="requiredClass">*</span>:</label>
                                    <select class="form-control @error('nationality') is-invalid @enderror" id="nationality" name="nationality">
                                        <option value="">Select Nationality</option>
                                        @foreach ($nationalities as $nationality)
                                            <option value="{{ $nationality->nationality_name }}" 
                                                {{ old('nationality', $employeeData->nationality ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                                {{ $nationality->nationality_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('nationality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                    <!-- Blood Group -->
                                    <div class="form-group col-md-4">
                                        <label for="blood_group">Blood Group:</label>
                                        <select class="form-control @error('blood_group') is-invalid @enderror" id="blood_group" name="blood_group">
                                            <option value="">Select Blood Group</option>
                                            @foreach($bloodgroup as $group)
                                                <option value="{{ $group->blood_group_name }}" {{ old('blood_group', $employeeData->blood_group ?? '') == $group->blood_group_name ? 'selected' : '' }}>
                                                    {{ $group->blood_group_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('blood_group')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Physical Handicapped -->
                                    <div class="form-group col-md-4">
                                        <label for="physical_handicapped">Physical Handicapped<span class="requiredClass">*</span>:</label>
                                        @php
                                            $handicapped_options = ['yes', 'no']; // Hardcoded array for physical handicapped
                                        @endphp
                                        <select class="form-control @error('physical_handicapped') is-invalid @enderror" id="physical_handicapped" name="physical_handicapped" onchange="toggleHandicappedFileGroup()">
                                            <option value="">Select Option</option>
                                            @foreach($handicapped_options as $option)
                                                <option value="{{ $option }}" {{ old('physical_handicapped', $employeeData->physical_handicapped ?? '') == $option ? 'selected' : '' }}>
                                                    {{ ucfirst($option) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('physical_handicapped')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4" id="handicapped_document" style="display: none;">
                                        <label for="handicapped_file">Upload Document (PDF/DOC/Images, Max: 2MB):</label>
                                        <input type="file" class="form-control-file @error('handicapped_file') is-invalid @enderror" id="handicapped_file" name="handicapped_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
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
