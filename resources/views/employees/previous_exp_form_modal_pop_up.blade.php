<!-- Modal for adding/editing contact information -->
<div class="modal fade" id="editexperienceModal" tabindex="-1" role="dialog"
    aria-labelledby="editContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- Added 'modal-lg' here -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editexpModalLabel">
                    {{ isset($exp_data['exp_id']) ? 'Edit Previous Experience Information' : 'Add Previous Experience Information' }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form
                    action="{{ isset($exp_data['exp_id']) ? route('storeexperienceInfo', $exp_data['exp_id']) : route('storeexperienceInfo') }}"
                    method="post" id="EForm" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">
                    <input type="hidden" name="employee_personal_id" value="{{ $personal_data['emp_per_id'] ?? '' }}">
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
                                value="{{ old('date_of_joining', $exp_data->date_of_joining ?? '') }}" required>
                            <div class="invalid-feedback">Date of Joining is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="date_of_relieving">Date of Relieving<span
                                    class="requiredClass">*</span>:</label>
                            <input type="date"
                                class="form-control @error('date_of_relieving') is-invalid @enderror"
                                id="date_of_relieving" name="date_of_relieving"
                                placeholder="Enter Date of Relieving"
                                value="{{ old('date_of_relieving', $exp_data->date_of_relieving ?? '') }}" required>
                            <div class="invalid-feedback">Date of Relieving is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="entity_pincode">Pin Code<span
                                    class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('pincode') is-invalid @enderror"
                                id="entity_pincode" name="pincode"
                                value="{{ old('pincode', $exp_data->pincode ?? '') }}" maxlength="6"
                                placeholder="Enter 6-digit Pincode" required>
                            <div class="invalid-feedback">Pincode is required and must be a 6-digit number.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="entity_state_id">State<span class="requiredClass">*</span>:</label>
                            <select class="form-control @error('state_id') is-invalid @enderror" id="entity_state_id"
                                name="state_id" required>
                                <option value="">Select State</option>
                                <!-- Add state options dynamically -->
                            </select>
                            <div class="invalid-feedback">State is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="entity_city_id">City<span class="requiredClass">*</span>:</label>
                            <select class="form-control @error('city_id') is-invalid @enderror" id="entity_city_id"
                                name="city_id" required>
                                <option value="">Select City</option>
                                <!-- Add city options dynamically -->
                            </select>
                            <div class="invalid-feedback">City is required.</div>
                        </div>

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
                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="updateContactBtn">
                        {{ isset($exp_data['exp_id']) ? 'Update' : 'Submit' }}
                    </button>
                    <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Client-side form validation for Experience
   // Client-side form validation for Experience
$('#EForm').on('submit', function(event) {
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

</script>
