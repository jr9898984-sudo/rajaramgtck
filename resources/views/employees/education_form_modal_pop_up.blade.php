<!-- Modal for adding/editing contact information -->
<div class="modal fade" id="editEducationModal" tabindex="-1" role="dialog" aria-labelledby="editEducationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- Added 'modal-lg' here -->
        <div class="modal-content">
            <div class="modal-header">

                <h5 class="modal-title" id="editEducationModalLabel">
                Add Education Information
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ isset($education_data['education_id']) ? route('storeEducationInfo', $education_data['education_id']) : route('storeEducationInfo') }}" method="post" id="EducationForm" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                    <input type="hidden" name="employee_personal_id" value="{{ $personal_data['emp_per_id'] ?? '' }}">

                    <div class="row">
                            <div class="form-floating col-md-6 mb-3">
                                <input type="text" class="form-control @error('degree_name') is-invalid @enderror" id="degree_name" name="degree_name" placeholder="Enter Degree" required value="{{ isset($education_data['degree_name']) ? $education_data['degree_name'] : '' }}">
                                <label for="degree_name" class="ps-4">Degree:<span class="requiredClass">*</span></label>
                                <div class="invalid-feedback">This field is required.</div>
                            </div>

                            <div class="form-floating col-md-6 mb-3">
                                <input type="text" class="form-control @error('college_name') is-invalid @enderror" id="college_name" name="college_name" placeholder="Enter College Name" value="{{ isset($education_data['college_name']) ? $education_data['college_name'] : '' }}">
                                <label for="college_name" class="ps-4">College:<span class="requiredClass">*</span></label>
                            </div>

                            <div class="form-floating col-md-6 mb-3">
                                <input type="text" class="form-control @error('branch_name') is-invalid @enderror" id="branch_name" name="branch_name" placeholder="Enter branch" required value="{{ isset($education_data['branch_name']) ? $education_data['branch_name'] : '' }}">
                                <label for="branch_name" class="ps-4">Branch:<span class="requiredClass">*</span></label>
                                <div class="invalid-feedback" class="ps-4">This field is required.</div>
                            </div>

                            <div class="form-floating col-md-6 mb-3">
                                <input type="date" class="form-control @error('degree_joining_date') is-invalid @enderror" id="degree_joining_date" name="degree_joining_date" placeholder="" required value="{{ isset($education_data['degree_joining_date']) ? $education_data['degree_joining_date'] : '' }}">
                                <label for="degree_joining_date" class="ps-4">Degree Joining date:<span class="requiredClass">*</span></label>
                                <div class="invalid-feedback" class="ps-4">This field is required.</div>
                            </div>

                            <div class="form-floating col-md-6 mb-3">
                                <select class="form-control @error('degree_status') is-invalid @enderror" id="degree_status" name="degree_status" required>
                                    <option value="">Select Status</option>
                                    <option value="completed" {{ old('degree_status', isset($education_data->first()->degree_ending_date) && $education_data->first()->degree_ending_date ? 'selected' : '') }}>Completed</option>
                                    <option value="pursuing" {{ old('degree_status', isset($education_data->first()->degree_ending_date) && $education_data->first()->degree_ending_date == null) ? 'selected' : '' }}>Pursuing</option>
                                </select>
                                <label  class="ps-4" for="degree_status">Degree Status:<span class="requiredClass">*</span></label>
                                <div class="invalid-feedback">This field is required.</div>
                            </div>

                            <div class="form-floating col-md-6 mb-3" id="degree_ending_date_field" style="{{ old('degree_status', (isset($education_data->first()->degree_ending_date) && $education_data->first()->degree_ending_date) ? 'completed' : '') == 'completed' ? '' : 'display:none;' }}">
                                <input type="date" class="form-control" id="degree_ending_date" name="degree_ending_date" value="">
                                <label for="degree_ending_date" class="ps-4">Degree Ending Date:</label>
                                <div class="invalid-feedback">Please provide a valid date.</div>
                            </div>

                            <div class="form-floating col-md-6 mb-3">
                                <input type="text" class="form-control @error('cgpa') is-invalid @enderror" id="cgpa" name="cgpa" placeholder="Enter CGPA" value="{{ isset($education_data['cgpa']) ? $education_data['cgpa'] : '' }}">
                                <label for="cgpa" class="ps-4">CGPA</label>
                            </div>
                            <div class="row">
                            <div class="form-floating col-md-6 mb-3">
                                <input type="file" class="form-control-file" id="education_file" name="education_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                <label for="education_file"></label>
                            </div>
                        </div>
                            <!-- <div class="row">
                                <div class="col-md-6 mb-3">
                                </div>
                            </div> -->

                            <div class="form-floating col-md-6 mb-3" >
                                <div class="card-body image-thumb">
                                    <div class="mb-4 text-center p-3 rounded iq-thumb">
                                        @if(isset($education_data['education_id']))
                                            <a href="{{ route('downloadEducationFile', ['education_id' => $education_data['education_id']]) }}" target="_blank">
                                            <img src="{{ $education_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Education Image" />
                                                <h5 class="mt-2">{{ 'education_' . $education_data['degree_name'] }}</h5>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>


                    <!-- Button Group for Contact Details -->
                    <div class="form-group text-center">
                            <button type="submit" class="btn btn-dark mt-2 mx-4" id="updateEducationtBtn">
                           Submit
                            </button>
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
    // Function to set education data
    function setEducationData(education = {}) {
        const educationForm = $('#EducationForm');
        const modalTitle = $('#editEducationModalLabel');
        const submitButton = $('#updateEducationtBtn');

        // Populate form fields or reset
        const fields = [
            'employee_personal_id',
            'degree_name',
            'college_name',
            'branch_name',
            'degree_joining_date',
            'degree_ending_date',
            'degree_status',
            'cgpa'
        ];
        fields.forEach(field => $(`#${field}`).val(education[field] || ''));

        // Set modal title and action URL
        if (Object.keys(education).length > 0) {
            educationForm.attr('action', `/store-education-info/${education.education_id}`);
            modalTitle.text('Edit Education Information');
            submitButton.text('Update');
            $('#education_id').val(education.education_id);
        } else {
            educationForm.attr('action', '/store-education-info');
            modalTitle.text('Add Education Information');
            submitButton.text('Submit');
            $('#education_id').val('');
        }

        toggleEducationFields();  // Call the function to toggle visibility based on selected degree status
    }

    // Function to toggle visibility based on selected Degree Status
    function toggleEducationFields() {
        const educationType = document.getElementById('degree_status');
        const educationField = document.getElementById('degree_ending_date_field');
        const endDateInput = educationField.querySelector('input');  // Get the input element for the degree ending date

        const selectedType = educationType.value;

        if (['completed'].includes(selectedType)) {
            educationField.style.display = 'block';
            endDateInput.setAttribute('required', 'required');
        } else {
            educationField.style.display = 'none';
            endDateInput.removeAttribute('required');
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Initial toggle on page load
        toggleEducationFields();

        // Event listener to toggle the visibility of the degree ending date field when Degree Status changes
        const educationType = document.getElementById('degree_status');
        educationType.addEventListener('change', toggleEducationFields);
    });

    function clearEducationForm() {
        // Clear input fields
        document.getElementById('degree_name').value = '';
        document.getElementById('college_name').value = '';
        document.getElementById('branch_name').value = '';
        document.getElementById('degree_joining_date').value = '';
        document.getElementById('degree_status').value = '';
        document.getElementById('degree_ending_date').value = '';
        document.getElementById('cgpa').value = '';
        document.getElementById('education_file').value = '';

        // Hide the Degree Ending Date field by default
        document.getElementById('degree_ending_date_field').style.display = 'none';

        // // Clear any previously uploaded education image preview
        // const educationImage = document.querySelector('.iq-thumb img');
        // if (educationImage) {
        //     educationImage.src = '../assets/images/layouts/page-7/default.png'; // Reset to the default placeholder image
        //     educationImage.alt = 'Default Education Image'; // Optional: Reset alt text
        // }

        // Optionally clear the text or caption below the image, if present
        const imageCaption = document.querySelector('.iq-thumb h5');
        if (imageCaption) {
            imageCaption.textContent = '';
        }

        // Reset the form action to the add (store) route
        document.getElementById('EducationForm').setAttribute('action', '{{ route("storeEducationInfo") }}');
    }

    function populateEducationForm(data) {
        document.getElementById('degree_name').value = data.degree_name || '';
        document.getElementById('college_name').value = data.college_name || '';
        document.getElementById('branch_name').value = data.branch_name || '';
        document.getElementById('degree_joining_date').value = data.degree_joining_date || '';
        document.getElementById('degree_status').value = data.degree_status || '';
        document.getElementById('degree_ending_date').value = data.degree_ending_date || '';
        document.getElementById('cgpa').value = data.cgpa || '';
        document.getElementById('education_file').value = ''; // Don't auto-fill file input for security reasons

        // Show or hide the Degree Ending Date field based on status
        if (data.degree_status === 'completed') {
            document.getElementById('degree_ending_date_field').style.display = 'block';
        } else {
            document.getElementById('degree_ending_date_field').style.display = 'none';
        }

        // Update the form action to update the record
        document.getElementById('EducationForm').setAttribute('action', `/store-education-info/${data.education_id}`);
    }
</script>
