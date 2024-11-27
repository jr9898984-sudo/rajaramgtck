<!-- Modal for adding/editing contact information -->
<div class="modal fade" id="editEducationModal" tabindex="-1" role="dialog" aria-labelledby="editEducationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- Added 'modal-lg' here -->
        <div class="modal-content">
            <div class="modal-header">

                <h5 class="modal-title" id="editEducationModalLabel">
                {{ isset($education_data['education_id']) ? 'Edit Education Information' : 'Add Education Information' }}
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

                    <!-- Dynamic Education Section -->
                    <div id="education-container">
                        <div class="education-item">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="required" for="educations[0][degree_name]">Degree<span class="requiredClass">*</span>:</label>
                                <input type="text" class="form-control @error('degree_name') is-invalid @enderror" id="educations[0][degree_name]" name="educations[0][degree_name]" placeholder="Enter Degree"  required value="{{ isset($education_data['degree_name']) ? $education_data['degree_name'] : '' }}">
                                <div class="invalid-feedback">This field is required.</div>
                            </div>

                        <div class="form-group col-md-6">
                            <label for="educations[0][college_name]">College:</label>
                            <input type="text" class="form-control @error('college_name') is-invalid @enderror" id="educations[0][college_name]" name="educations[0][college_name]" placeholder="Enter College Name" value="{{ isset($education_data['college_name']) ? $education_data['college_name'] : '' }}">
                        </div>
                        </div>

                        <div class="row">                                            
                        <div class="form-group col-md-6">
                            <label class="required" for="educations[0][branch_name]">Branch<span class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('branch_name') is-invalid @enderror" id="educations[0][branch_name]" name="educations[0][branch_name]" placeholder="Enter branch" required value="{{ isset($education_data['branch_name']) ? $education_data['branch_name'] : '' }}">
                            <div class="invalid-feedback">This field is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="educations[0][degree_joining_date]">Degree Joining date<span class="requiredClass">*</span>:</label>
                            <input type="date" class="form-control @error('degree_joining_date') is-invalid @enderror" id="educations[0][degree_joining_date]" name="educations[0][degree_joining_date]" placeholder="" required value="{{ isset($education_data['degree_joining_date']) ? $education_data['degree_joining_date'] : '' }}">
                            <div class="invalid-feedback">This field is required.</div>
                        </div>
                        </div>

                        <div class="row">
                         <div class="form-group col-md-6">
                            <label for="educations[0][degree_status]">Degree Status<span class="requiredClass">*</span>:</label>
                            <select class="form-control @error('degree_status') is-invalid @enderror" id="degree_status" name="educations[0][degree_status]" onchange="toggleDegreeEndingDate(this)" required>
                                <option value="">Select Status</option>
                                <option value="completed" {{ old('degree_status', isset($education_data ) && $education_data->degree_ending_date ? 'selected' : '') }}>Completed</option>
                                <option value="pursuing" {{ old('degree_status', isset($education_data) &&  $education_data->degree_ending_date == null) ? 'selected' : '' }}>Pursuing</option>
                            </select>
                            <div class="invalid-feedback">This field is required.</div>
                        </div>
                        <div class="form-group col-md-6" id="degree_ending_date_field" style="display:none;">
                            <label for="educations[0][degree_ending_date]">Degree Ending Date:</label>
                            <input type="date" class="form-control" id="degree_ending_date" name="educations[0][degree_ending_date]" value="{{ isset($education_data['degree_ending_date']) ? $education_data['degree_ending_date'] : '' }}">
                            <div class="invalid-feedback">Please provide a valid date.</div>
                        </div>
                        
                     <div class="form-group col-md-6">
                            <label for="educations[0][cgpa]">CGPA:</label>
                            <input type="text" class="form-control @error('cgpa') is-invalid @enderror" id="educations[0][cgpa]" name="educations[0][cgpa]" placeholder="Enter CGPA" value="{{ isset($education_data['cgpa']) ? $education_data['cgpa'] : '' }}">
                        </div>

    
                    <div class="form-group col-md-6">
                            <label for="educations[0][education_file]">Upload certificates (PDF/DOC/Images, Max: 2MB)</label>
                            <input type="file" class="form-control-file" id="educations[0][education_file]" name="educations[0][education_file]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>
                    </div>
                    </div>

        </div>
    </div>
    <div class="mt-3">
    <button type="button" class="btn btn-primary" id="add-degree">Add More Degree</button>
</div>

                    <!-- Button Group for Contact Details -->
                    <div class="form-group text-center">
                            <button type="submit" class="btn btn-dark mt-2 mx-4" id="updateEducationtBtn">
                            {{ isset($education_data['education_id']) ? 'Update' : 'Submit' }}
                            </button>
                        <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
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
        fields.forEach(field => $(#${field}).val(education[field] || ''));

        // Set modal title and action URL
        if (Object.keys(education).length > 0) {
            educationForm.attr('action', /store-education-info/${education.education_id});
            modalTitle.text('Edit Education Information');
            submitButton.text('Update');
            $('#education_id').val(education.education_id);
        } else {
            educationForm.attr('action', '/store-education-info');
            modalTitle.text('Add Education Information');
            submitButton.text('Submit');
            $('#education_id').val('');
        }
    }

    // Show/hide degree ending date based on status
    $('#degree_status').change(function() {
        if ($(this).val() === 'completed') {
            $('#degree_ending_date_field').show();
            $('#degree_ending_date').attr('required', 'required');
        } else {
            $('#degree_ending_date_field').hide();
            $('#degree_ending_date').removeAttr('required');
        }
    });

    // Client-side form validation
    $('#EducationForm').on('submit', function(event) {
        event.preventDefault(); // Prevent form submission

        let isValid = true;
        $(this).find('[required]').each(function() {
            const field = $(this);
            const label = field.prev('label').text().replace('*', '').trim(); // Get label text, remove asterisk and trim

            if (!field.val().trim()) {
                field.addClass('is-invalid').next('.invalid-feedback').text(${label} is required.trim()); // Trim error message
                isValid = false;
            } else {
                field.removeClass('is-invalid').next('.invalid-feedback').text('');
            }
        });

        // Only submit if form is valid
        if (isValid) {
            this.submit(); // Submit form if valid
        }

        $(this).addClass('was-validated'); // Apply validation styles
    });
</script>
<script>
   document.getElementById('add-degree').addEventListener('click', function () {
    const container = document.getElementById('education-container');
    const items = container.getElementsByClassName('education-item');
    const newIndex = items.length; // Determine the next index

    const template = `
        <div class="education-item">
            <div class="row">
                <div class="form-group col-md-6">
                    <label class="required" for="educations[${newIndex}][degree_name]">Degree<span class="requiredClass">*</span>:</label>
                    <input type="text" class="form-control" id="educations[${newIndex}][degree_name]" name="educations[${newIndex}][degree_name]" placeholder="Enter Degree" required>
                    <div class="invalid-feedback">This field is required.</div>
                </div>

                <div class="form-group col-md-6">
                    <label for="educations[${newIndex}][college_name]">College:</label>
                    <input type="text" class="form-control" id="educations[${newIndex}][college_name]" name="educations[${newIndex}][college_name]" placeholder="Enter College Name">
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-6">
                    <label class="required" for="educations[${newIndex}][branch_name]">Branch<span class="requiredClass">*</span>:</label>
                    <input type="text" class="form-control" id="educations[${newIndex}][branch_name]" name="educations[${newIndex}][branch_name]" placeholder="Enter Branch" required>
                    <div class="invalid-feedback">This field is required.</div>
                </div>

                <div class="form-group col-md-6">
                    <label class="required" for="educations[${newIndex}][degree_joining_date]">Degree Joining Date<span class="requiredClass">*</span>:</label>
                    <input type="date" class="form-control" id="educations[${newIndex}][degree_joining_date]" name="educations[${newIndex}][degree_joining_date]" required>
                    <div class="invalid-feedback">This field is required.</div>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-6">
                    <label for="educations[${newIndex}][degree_status]">Degree Status<span class="requiredClass">*</span>:</label>
                    <select class="form-control" id="educations[${newIndex}][degree_status]" name="educations[${newIndex}][degree_status]" required>
                        <option value="">Select Status</option>
                        <option value="completed">Completed</option>
                        <option value="pursuing">Pursuing</option>
                    </select>
                    <div class="invalid-feedback">This field is required.</div>
                </div>
                <div class="form-group col-md-6" id="degree_ending_date_field_${newIndex}" style="display: none;">
                    <label for="educations[${newIndex}][degree_ending_date]">Degree Ending Date:</label>
                    <input type="date" class="form-control" id="educations[${newIndex}][degree_ending_date]" name="educations[${newIndex}][degree_ending_date]">
                    <div class="invalid-feedback">Please provide a valid date.</div>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-6">
                    <label for="educations[${newIndex}][cgpa]">CGPA:</label>
                    <input type="text" class="form-control" id="educations[${newIndex}][cgpa]" name="educations[${newIndex}][cgpa]" placeholder="Enter CGPA">
                </div>

                <div class="form-group col-md-6">
                    <label for="educations[${newIndex}][education_file]">Upload Certificates (PDF/DOC/Images, Max: 2MB)</label>
                    <input type="file" class="form-control-file" id="educations[${newIndex}][education_file]" name="educations[${newIndex}][education_file]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                </div>
            </div>
        </div>
    `;

    const div = document.createElement('div');
    div.innerHTML = template;
    container.appendChild(div);

    // Add logic to toggle the visibility of the "Degree Ending Date" field based on the Degree Status
    const degreeStatus = div.querySelector(`#educations\\[${newIndex}\\]\\[degree_status\\]`);
    const endingDateField = div.querySelector(`#degree_ending_date_field_${newIndex}`);

    degreeStatus.addEventListener('change', function () {
        if (this.value === 'completed') {
            endingDateField.style.display = '';
        } else {
            endingDateField.style.display = 'none';
        }
    });
});
$(document).ready(function() {
    // Trigger the function when the Degree Status changes
    $('#educations\\[0\\]\\.degree_status').change(function() {
        // Get the selected value of degree status
        var degreeStatus = $(this).val();

        // Check if the selected value is 'completed'
        if (degreeStatus == 'completed') {
            // Show the Degree Ending Date field
            $('#degree_ending_date_field').show();
        } else {
            // Hide the Degree Ending Date field
            $('#degree_ending_date_field').hide();
        }
    });

    // Trigger the change event on page load to set the initial state
    $('#educations\\[0\\]\\.degree_status').trigger('change');
});





</script>
<script>
function toggleDegreeEndingDate(selectElement) {
    // Get the selected value of the Degree Status dropdown
    var degreeStatus = selectElement.value;

    // Get the Degree Ending Date field container
    var degreeEndingDateField = document.getElementById('degree_ending_date_field');

    // If the selected degree status is 'completed', show the degree ending date field
    if (degreeStatus === 'completed') {
        degreeEndingDateField.style.display = 'block';
    } else {
        // Otherwise, hide the degree ending date field
        degreeEndingDateField.style.display = 'none';
    }
}

// Trigger the function on page load to check if it should be shown or hidden
window.onload = function() {
    // Trigger the function for the existing selection
    var degreeStatus = document.getElementById('degree_status');
    toggleDegreeEndingDate(degreeStatus);
};
</script>

