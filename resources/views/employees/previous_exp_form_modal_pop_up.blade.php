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
                
            <form action="{{ isset($exp_data['exp_id']) ? route('storeExperienceInfo', $exp_data['exp_id']) : route('storeExperienceInfo') }}" method="post" id="ExperienceForm" enctype="multipart/form-data" novalidate>

                    @csrf
                    @method('POST') 
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">
                    <input type="hidden" name="employee_personal_id" value="{{ $personal_data['emp_per_id'] ?? '' }}">
                    <input type="hidden" name="exp_id" id="exp_id" value="{{ isset($exp_data['exp_id']) ? $exp_data['exp_id'] : '' }}">



                    <div class="row">

                    <div class="form-floating col-md-6 mb-3">
                        <input type="text" class="form-control" id="company_name" name="company_name"
                            placeholder="Enter Company Name"
                            value="{{ isset($exp_data['company_name']) ? $exp_data['company_name'] : '' }}" required>
                        <label for="company_name" class="ps-4">Company Name:<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Company Name is required.</div>
                    </div>

                    <div class="form-floating col-md-6 mb-3">
                        <input type="text" class="form-control" id="job_title" name="job_title"
                            placeholder="Enter Job title"
                            value="{{ isset($exp_data['job_title']) ? $exp_data['job_title'] : '' }}" required>
                        <label for="job_title" class="ps-4">Job title:<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Job title is required.</div>
                    </div>

                    <div class="form-floating col-md-6 mb-3">
                        <input type="month" class="form-control @error('date_of_joining') is-invalid @enderror"
                            id="date_of_joining" name="date_of_joining" placeholder="Enter Date of Joining"
                            value="" required>
                        <label for="date_of_joining" class="ps-4">Date of Joining:<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Date of Joining is required.</div>
                    </div>

                    <div class="form-floating col-md-6 mb-3">
                        <input type="month" class="form-control @error('date_of_relieving') is-invalid @enderror"
                            id="date_of_relieving" name="date_of_relieving"
                            placeholder="Enter Date of Relieving"
                            value="" required>
                        <label for="date_of_relieving" class="ps-4">Date of Relieving:<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Date of Relieving is required.</div>
                    </div>
                    @include('pincode.exp_pincode')
                    <div class="form-floating col-md-6 mb-3">
                        <input type="file" class="form-control-file" id="exp_doc_path" name="exp_doc_path"
                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <label for="exp_doc_path" class="ps-4"></label>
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
                    <div class="form-group text-center">
                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="updateExperienceBtn">
                        {{ isset($exp_data['exp_id']) ? 'Update' : 'Submit' }}
                    </button>

                    <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                </div>
                </div>

                <!-- Button Group for Contact Details -->
                
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('assets/js/pincode-apicall.js') }}"></script>
<script>
//    function setExperienceData(exp = {}) {
//     const experienceForm = $('#ExperienceForms');
//     const modalTitle = $('#editexperienceModalLabel');
//     const submitButton = $('#updateExperienceBtn');

//     // Populate form fields or reset
//     const fields = [
//         'employee_personal_id',
//         'company_name',
//         'job_title',
//         'date_of_joining',
//         'date_of_relieving',
//         'pincode',
//         'state_id',
//         'city_id'
//     ];
//     fields.forEach(field => $(`#${field}`).val(exp[field] || ''));

//     // Handle the document field
//     if (exp.exp_doc_path) {
//         $('#exp_doc_path').html(`<a href="${exp.exp_doc_path}" target="_blank">View Document</a>`);
//     } else {
//         $('#exp_doc_path').html('No document uploaded');
//     }

//     // Set modal title and action URL
//     // if (Object.keys(exp).length > 0) {
//     //     experienceForm.attr('action', `/store-exp-info/${exp.exp_id}`);
//     //     modalTitle.text('Edit Experience Information');
//     //     submitButton.text('Update');
//     //     $('#exp_id').val(exp.exp_id);
//     // } else {
//     //     experienceForm.attr('action', '/store-exp-info');
//     //     modalTitle.text('Add Experience Information');
//     //     submitButton.text('Submit');
//     //     $('#exp_id').val('');
//     // }

//     // // Optional: Add additional logic if necessary, e.g., toggling visibility based on fields
// }

//     // Client-side form validation for Experience
//    // Client-side form validation for Experience
// $('#ExperienceForm').on('submit', function(event) {
//     event.preventDefault(); // Prevent form submission

//     let isValid = true;
//     $(this).find('[required]').each(function() {
//         const field = $(this);
//         const label = field.prev('label').text().replace('*', '').trim(); // Get label text, remove asterisk and trim

//         if (!field.val().trim() && field.attr('id') !== 'exp_doc_path') { // Allow 'exp_doc_path' to be empty
//             field.addClass('is-invalid').next('.invalid-feedback').text(`${label} is required`.trim()); // Trim error message
//             isValid = false;
//         } else {
//             field.removeClass('is-invalid').next('.invalid-feedback').text('');
//         }
//     });

//     // Only submit if form is valid
//     if (isValid) {
//         this.submit(); // Submit form if valid
//     }

//     $(this).addClass('was-validated'); // Apply validation styles
// });

function clearExperienceForm() {
    // Clear all input fields
    document.getElementById('company_name').value = '';
    document.getElementById('job_title').value = '';
    document.getElementById('date_of_joining').value = '';
    document.getElementById('date_of_relieving').value = '';
    document.getElementById('exppincode').value = '';
    document.getElementById('ExpStateSelect').value = '';
    document.getElementById('ExpCitySelect').value = '';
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
// Populate form fields
// Populate form fields
document.getElementById('company_name').value = data.company_name || '';
document.getElementById('job_title').value = data.job_title || '';
document.getElementById('date_of_joining').value = data.date_of_joining || '';
document.getElementById('date_of_relieving').value = data.date_of_relieving || '';
document.getElementById('exppincode').value = data.pincode || '';

// Handle select fields (State and City)
let expStateSelect = document.getElementById('ExpStateSelect');
let expCitySelect = document.getElementById('ExpCitySelect');

// Ensure that select elements are not disabled when setting the values
expStateSelect.disabled = false;
expCitySelect.disabled = false;

// Set the selected value for State
if (data.state_name) {
    // Ensure the options are populated before setting the selected option
    for (let option of expStateSelect.options) {
        // Compare value or text of the options with the data
        if (option.text === data.state_name || option.value === data.state_name) {
            option.selected = true;
            break;
        }
    }
}

// Set the selected value for City
if (data.city_name) {
    // Ensure the options are populated before setting the selected option
    for (let option of expCitySelect.options) {
        // Compare value or text of the options with the data
        if (option.text === data.city_name || option.value === data.city_name) {
            option.selected = true;
            break;
        }
    }
}
// Log the options to see if they are populated correctly
console.log('State options:', expStateSelect.options);
console.log('City options:', expCitySelect.options);

// Log the values to ensure the data is correct
console.log('State from data:', data.state_name);
console.log('City from data:', data.city_name);

// Set the hidden exp_id field value
document.getElementById('exp_id').value = data.exp_id || '';

// Update the form action
let formAction = data.exp_id ? `/store-exp-info/${data.exp_id}` : `/store-exp-info`;
document.getElementById('ExperienceForm').setAttribute('action', formAction);

}

</script>
