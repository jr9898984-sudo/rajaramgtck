

        <!-- Edit Modal -->
        <div class="modal fade" id="editPersonalDetailsModal" tabindex="-1" aria-labelledby="editPersonalDetailsLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPersonalDetailsModalLabel">Edit Personal Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="height: 550px; overflow-y: auto;">
                    <form id="personalForm" method="POST" action="{{ isset($personal_data['emp_per_id']) ? route('storePersonalInfo', $personal_data['emp_per_id']) : route('storePersonalInfo') }}"  enctype="multipart/form-data" >
                        @csrf
                        <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                        <input type="hidden" name="emp_per_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">
                        <div class="row">
                                    <!-- Title -->
                                    <div class="form-floating col-md-3 mb-3">
                                        @php
                                            $titles = ['Mr.', 'Ms.', 'Mrs.', 'Dr.', 'Prof.']; // Hardcoded array of titles
                                        @endphp
                                        <select class="form-control @error('title') is-invalid @enderror" id="title" name="title">
                                            <option value="">Select Title</option>
                                            @foreach($titles as $title_data)
                                                <option value="{{ $title_data }}" {{ old('title', $personal_data->title ?? '') == $title_data ? 'selected' : '' }}>

                                                    {{ $title_data }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="title" class="ps-4">Title<span class="requiredClass">*</span></label>

                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <!-- First Name -->
                                    <div class="form-floating col-md-3 mb-3">
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" placeholder="Enter First Name"
                                               value="{{ old('first_name', $personal_data->first_name ?? '') }}">                                     
                                               <label for="first_name" class="ps-4">First Name<span class="requiredClass">*</span></label>

                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
 
                                    <!-- Middle Name -->
                                    <div class="form-floating col-md-3 mb-3">
                                        <input type="text" class="form-control @error('middle_name') is-invalid @enderror" id="middle_name" name="middle_name" placeholder="Enter Middle Name"
                                              >                               
                                        <label for="middle_name" class="ps-4">Middle Name </label>
                                        @error('middle_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-floating col-md-3 mb-3">
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" placeholder="Enter Last Name"
                                               value="{{ old('last_name', $personal_data->last_name ?? '') }}">                                       
                                               <label for="last_name" class="ps-4">Last Name<span class="requiredClass">*</span></label>
                                                @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-floating col-md-3 mb-3">
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth"
                                               value="{{ old('date_of_birth', $personal_data->date_of_birth ?? '') }}">                                       
                                               <label for="date_of_birth" class="ps-4" >Date of Birth<span class="requiredClass"></span></label>
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Place of Birth -->
                                    <div class="form-floating col-md-3 mb-3">
                                        <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror" id="place_of_birth" name="place_of_birth" placeholder="Enter Place of Birth"
                                               value="{{ old('place_of_birth', $personal_data->place_of_birth ?? '') }}">                                      
                                                 <label for="place_of_birth" class="ps-4">Place of Birth:</label>
                                        @error('place_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-floating col-md-3 mb-3">
                                        @php
                                            $genders = ['male', 'female', 'other']; // Hardcoded array for gender
                                        @endphp
                                        <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender">
                                            <option value="">Select Gender</option>                                     
                                            @foreach($genders as $gender)
                                                <option value="{{ $gender }}" {{ old('gender', $personal_data->gender ?? '') == $gender ? 'selected' : '' }}>
                                                    {{ ucfirst($gender) }}
                                                </option>
                                            @endforeach
                                        </select>                                 
                                           <label for="gender" class="ps-4">Gender<span class="requiredClass"></span></label>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Father Name -->
                                    <div class="form-floating col-md-3 mb-3">
                                        <input type="text" class="form-control @error('father_name') is-invalid @enderror" id="father_name" name="father_name" placeholder="Enter Father's Name"
                                               value="{{ old('father_name', $personal_data->father_name ?? '') }}">
                                               <label for="father_name" class="ps-4">Father Name<span class="requiredClass"></span></label>                                
                                                      @error('father_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Mother Name -->
                                    <div class="form-floating col-md-3 mb-3">
                                        <input type="text" class="form-control @error('mother_name') is-invalid @enderror" id="mother_name" name="mother_name" placeholder="Enter Mother's Name"
                                               value="{{ old('mother_name', $personal_data->mother_name ?? '') }}">                                     
                                               <label for="mother_name" class="ps-4">Mother Name<span class="requiredClass"></span></label>
                                        @error('mother_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-floating col-md-3 mb-3">
    @php
        $marital_statuses = ['single', 'married', 'divorced', 'widowed'];
        $selectedMaritalStatus = old('marital_status', $personal_data->marital_status ?? '');
    @endphp
    <select class="form-control @error('marital_status') is-invalid @enderror" 
            id="marital_status" name="marital_status">
        <option value="">Select Status</option>
        @foreach($marital_statuses as $status)
            <option value="{{ $status }}" {{ $selectedMaritalStatus == $status ? 'selected' : '' }}>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>                                   
    <label for="marital_status" class="ps-4">Marital Status</label>
    @error('marital_status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Spouse Name Field (Initially Hidden Unless Married is Selected) -->
<div class="form-floating col-md-3 mb-3" id="spouse_name_field" style="display: none;">
    <input type="text" class="form-control @error('spouse_name') is-invalid @enderror" 
           id="spouse_name" name="spouse_name" 
           value="{{ old('spouse_name', $personal_data->spouse_name ?? '') }}" 
           placeholder="Enter Spouse Name">
    <label for="spouse_name" class="ps-4">Spouse Name</label>
    @error('spouse_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>



                                   
                                    <div class="form-floating col-md-3 mb-3">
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

                                    <!-- Nationality -->
                                    <div class="form-floating col-md-3 mb-3">
                                    <select class="form-control @error('nationality') is-invalid @enderror" id="nationality" name="nationality">
                                        <option value="">Select Nationality</option>
                                        @foreach ($nationalities as $nationality)
                                            <option value="{{ $nationality->nationality_name }}"
                                                {{ old('nationality', $personal_data->nationality ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                                {{ $nationality->nationality_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="nationality" class="ps-4">Nationality<span class="requiredClass"></span></label>
                                    @error('nationality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                    <!-- Blood Group -->
                                    <div class="form-floating col-md-3 mb-3">
                                        <select class="form-control @error('blood_group') is-invalid @enderror" id="blood_group" name="blood_group">
                                            <option value="">Select Blood Group</option>
                                            @foreach($bloodgroup as $group)
                                                <option value="{{ $group->blood_group_name }}" {{ old('blood_group', $personal_data->blood_group ?? '') == $group->blood_group_name ? 'selected' : '' }}>
                                                    {{ $group->blood_group_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="blood_group" class="ps-4">Blood Group</label>
                                        @error('blood_group')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <div class="form-floating col-md-3 mb-3">
                                        @php
                                            $handicapped_options = ['yes', 'no']; // Hardcoded array for physical handicapped
                                        @endphp
                                        <select class="form-control @error('physical_handicapped') is-invalid @enderror" id="physical_handicapped" name="physical_handicapped">
                                            <option value="">Select Option</option>
                                            @foreach($handicapped_options as $option)
                                                <option value="{{ $option }}" {{ old('physical_handicapped', $personal_data->physical_handicapped ?? '') == $option ? 'selected' : '' }}>
                                                    {{ ucfirst($option) }}
                                                </option>
                                            @endforeach
                                        </select>                           
                                    <label for="physical_handicapped" class="ps-4">Physical Handicapped <span class="requiredClass"></span></label>
                                        @error('physical_handicapped')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
 
                                    <div class="form-floating col-md-3 mb-3" id="handicapped_file_group">
                                            <!-- <label for="handicapped_file">Upload Document (PDF/DOC/Images, Max: 2MB)</label> -->
                                            <input type="file" class="form-control" id="handicapped_file" name="handicapped_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"  >
                                    </div>
                                        @if(isset($personal_data['emp_per_id']) && (isset($handicapped_img_path) && !empty($handicapped_img_path)) || (old('handicapped_img_path') && !empty(old('handicapped_img_path'))))
                                                    <div class="form-group col-md-6"  id="handicapped_file_group" style="height: 200px; bottom: 20px; padding-left: 6px; right: 70px;">
                                                        <div class="card-body image-thumb">
                                                            <label class="mb-4 text-center" for="ifsc_code" style="margin-left: 60px;">
                                                                Physical Handicapped Document Uploaded
                                                                <i class="las la-check text-success" style="font-size: 50px;"></i>
                                                            </label>
                                                            <div class="mb-4 text-center p-3 rounded iq-thumb" style="padding-left: 6px; right: 70px; margin-bottom: 4px; bottom: 30px;">
                                                                <a href="{{ $handicapped_img_path ? route('downloadHandicappedFile', ['emp_per_id' => $personal_data['emp_per_id']]) : '#' }}" target="_blank">
                                                                    <img src="{{ $handicapped_img_path ?? '../assets/images/layouts/page-7/default.png' }}" 
                                                                        class="img-fluid" 
                                                                        alt="Handicapped Image" 
                                                                        style="width: 100px; height: 100px;" /> <!-- Adjust size here -->
                                                                    <h6>{{ 'handicapped_' . ($personal_data['first_name'] ?? 'N/A') }}</h6>
                                                                </a>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endif
                                    </div>

                                </div>


                                <div class="form-group text-center modal-footer d-flex justify-content-center align-items-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="updatepersonalBtn">Update</button>
                                    <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                                </div>

                    </form>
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

    
$(document).ready(function() {
    // Function to toggle visibility of the file group based on the select value
    function toggleHandicappedFileGroup() {
        var handicappedSelect = $('#physical_handicapped');
        var fileGroup = $('#handicapped_file_group');
        
        // Show the file upload group if 'yes' is selected
        if (handicappedSelect.val() === 'yes') {
            fileGroup.show();
        } else {
            fileGroup.hide();
        }
    }

    // Trigger the function when the select value changes
    $('#physical_handicapped').change(function() {
        toggleHandicappedFileGroup();
    });

    // Initialize the state based on the selected value on page load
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

        // Run on page load (in case of edit mode with preselected value)
        toggleSpouseField();

        // Listen for changes
        maritalStatus.addEventListener("change", toggleSpouseField);
    });
</script>