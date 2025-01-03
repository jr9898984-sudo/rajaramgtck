<!-- Modal for adding/editing contact information -->
<div class="modal fade" id="editexperienceModal" tabindex="-1" role="dialog"
    aria-labelledby="editexperienceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- Added 'modal-lg' here -->
        <div class="modal-content">
            <div class="modal-header">
            <h4 class="modal-title" id="editexperienceModalLabel">{{ isset($edit) ? "Edit previous Experience" : "Add previous Experience" }}</h4>
            <!-- <h5 class="modal-title" id="editEducationModalLabel">
                Add Education Information
                </h5> -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form
                    action="{{ isset($exp_data['exp_id']) ? route('storeExperienceInfo', $exp_data['exp_id']) : route('storeExperienceInfo') }}"
                    
                    method="post" id="ExperienceForm" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">
                    <input type="hidden" name="emp_per_id" value="{{ $personal_data['emp_per_id'] ?? '' }}">
                    <input type="hidden" name="exp_id" value="{{ $exp_data['exp_id'] ?? '' }}">

                    <div class="row">

                        <div class="form-group col-md-6">
                            <label for="company_name">Company Name<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control" id="company_name" name="company_name"
                                placeholder="Enter Company Name"
                                value="{{ isset($exp_data['company_name']) ? $exp_data['company_name'] : '' }}"
                                required>
                            <div class="invalid-feedback">Company Name is required.</div>
                        </div>


                        <div class="form-group col-md-6">
                            <label for="job_title">Job title<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control" id="job_title" name="job_title"
                                placeholder="Enter Job title"
                                value="{{ isset($exp_data['job_title']) ? $exp_data['job_title'] : '' }}" required>
                            <div class="invalid-feedback">Job title is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="date_of_joining">Date of Joining<span
                                    class="requiredClass">*</span>:</label>
                            <input type="date"
                                class="form-control @error('date_of_joining') is-invalid @enderror"
                                id="date_of_joining" name="date_of_joining" placeholder="Enter Date of Joining"
                                value="" required>
                            <div class="invalid-feedback">Date of Joining is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="date_of_relieving">Date of Relieving<span
                                    class="requiredClass">*</span>:</label>
                            <input type="date"
                                class="form-control @error('date_of_relieving') is-invalid @enderror"
                                id="date_of_relieving" name="date_of_relieving"
                                placeholder="Enter Date of Relieving"
                                value="" required>
                            <div class="invalid-feedback">Date of Relieving is required.</div>
                        </div>

                        <!-- <div class="form-group col-md-6">
                            <label class="required" for="entity_pincode">Pin Code<span
                                    class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('pincode') is-invalid @enderror"
                                id="entity_pincode" name="pincode"
                                 value="{{ old('pincode', $experience->pincode ?? '') }}"  maxlength="6"
                                placeholder="Enter 6-digit Pincode" required>
                            <div class="invalid-feedback">Pincode is required and must be a 6-digit number.</div>
                        </div> 

                         <div class="form-group col-md-6">
                            <label class="required" for="entity_state_id">State<span class="requiredClass">*</span>:</label>
                            <select class="form-control @error('state_id') is-invalid @enderror" id="entity_state_id"
                                name="state_id" required>
                                <option value="">Select State</option>
                            
                            </select>
                            <div class="invalid-feedback">State is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="entity_city_id">City<span class="requiredClass">*</span>:</label>
                            <select class="form-control @error('city_id') is-invalid @enderror" id="entity_city_id"
                                name="city_id" required>
                                <option value="">Select City</option>
                              
                            </select>
                            <div class="invalid-feedback">City is required.</div>
                        </div> -->
                        @include('pincode.pincode')

                        <div class="form-group col-md-12">
                            <label for="exp_doc_path">Upload Experience Document (PDF/DOC/Images, Max: 2MB)</label>
                            <input type="file" class="form-control-file" id="exp_doc_path" name="exp_doc_path" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>

                        <div class="form-group col-md-6">
                            <div class="card-body image-thumb">
                                <div class="mb-4 text-center p-3 rounded iq-thumb">
                                    @if(isset($exp_data['company_name']))
                                    <a href="{{ route('downloadExpFile', ['companyName' => $exp_data['company_name']]) }}"
                                        target="_blank">
                                        <img src="{{ $exp_img_path ?? '../assets/images/layouts/page-7/default.png' }}"
                                            class="img-fluid" alt="Experience Document" />
                                        <h5 class="mt-2">{{ 'exp_' . $exp_data['company_name'] }}</h5>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Button Group for Contact Details -->
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="updateExperienceBtn">
                        {{ isset($exp_data['exp_id']) ? 'Update' : 'Submit' }}
                    </button>
                    <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="../assets/js/pincode-apicall.js"></script>
<script>
   function setExperienceData(exp = {}) {
    const experienceForm = $('#ExperienceForm');
    const modalTitle = $('#editexperienceModalLabel');
    const submitButton = $('#updateExperienceBtn');

    // Populate form fields or reset
    const fields = [
        'employee_personal_id',
        'company_name',
        'job_title',
        'date_of_joining',
        'date_of_relieving',
        'pincode',
        'state_id',
        'city_id'
    ];
    fields.forEach(field => $(`#${field}`).val(exp[field] || ''));

    // Handle the document field
    if (exp.exp_doc_path) {
        $('#exp_doc_path').html(`<a href="${exp.exp_doc_path}" target="_blank">View Document</a>`);
    } else {
        $('#exp_doc_path').html('No document uploaded');
    }

    // Set modal title and action URL
    if (Object.keys(exp).length > 0) {
        experienceForm.attr('action', `/store-exp-info/${exp.exp_id}`);
        modalTitle.text('Edit Experience Information');
        submitButton.text('Update');
        $('#exp_id').val(exp.exp_id);
    } else {
        experienceForm.attr('action', '/store-exp-info');
        modalTitle.text('Add Experience Information');
        submitButton.text('Submit');
        $('#exp_id').val('');
    }

    // Optional: Add additional logic if necessary, e.g., toggling visibility based on fields
}

    // Client-side form validation for Experience
   // Client-side form validation for Experience
$('#ExperienceForm').on('submit', function(event) {
    event.preventDefault(); // Prevent form submission

    let isValid = true;
    $(this).find('[required]').each(function() {
        const field = $(this);
        const label = field.prev('label').text().replace('*', '').trim(); // Get label text, remove asterisk and trim

        if (!field.val().trim() && field.attr('id') !== 'exp_doc_path') { // Allow 'exp_doc_path' to be empty
            field.addClass('is-invalid').next('.invalid-feedback').text(`${label} is required`.trim()); // Trim error message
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
function clearExperienceForm() {
    // Clear all input fields
    document.getElementById('company_name').value = '';
    document.getElementById('job_title').value = '';
    document.getElementById('date_of_joining').value = '';
    document.getElementById('date_of_relieving').value = '';
    document.getElementById('pincode').value = '';
    document.getElementById('entity_state_id').value = '';
    document.getElementById('entity_city_id').value = '';
    document.getElementById('exp_doc_path').value = ''; // Clear file input

    // Reset validation styles
    document.querySelectorAll('#ExperienceForm .is-invalid').forEach((element) => {
        element.classList.remove('is-invalid');
    });

    // Reset the document preview
    // const experienceImage = document.querySelector('.iq-thumb img');
    // if (experienceImage) {
    //     experienceImage.src = '../assets/images/layouts/page-7/default.png'; // Default image path
    // }

    // Reset the form action to the default (for adding a new record)
    document.getElementById('ExperienceForm').setAttribute('action', '{{ route("storeExperienceInfo") }}');

    // Clear any dynamically added error messages
    document.querySelectorAll('#ExperienceForm .invalid-feedback').forEach((element) => {
        element.textContent = '';
    });
}

function populateExperienceForm(data) {
    // Populate input fields with data
    document.getElementById('company_name').value = data.company_name || '';
    document.getElementById('job_title').value = data.job_title || '';
    document.getElementById('date_of_joining').value = data.date_of_joining || '';
    document.getElementById('date_of_relieving').value = data.date_of_relieving || '';
    document.getElementById('pincode').value = data.pincode || '';
    document.getElementById('state_id').value = data.state_id || '';
    document.getElementById('city_id').value = data.city_id || '';
    document.getElementById('exp_doc_path').value = ''; // Don't auto-fill file input for security reasons

    // Update the document preview if available
    // const experienceImage = document.querySelector('.iq-thumb img');
    // if (data.exp_doc_image_path) {
    //     experienceImage.src = data.exp_doc_image_path;
    // } else {
    //     experienceImage.src = '../assets/images/layouts/page-7/default.png';
    // }

    // Update the form action to update the record
    document.getElementById('ExperienceForm').setAttribute('action', `/store-exp-info/${data.exp_id}`);


}


</script>
