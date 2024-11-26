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

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="required" for="degree_name">Degree<span class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('degree_name') is-invalid @enderror" id="degree_name" name="degree_name" placeholder="Enter Degree"  required value="{{ isset($education_data['degree_name']) ? $education_data['degree_name'] : '' }}">
                            <div class="invalid-feedback">This field is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="college_name">College:</label>
                            <input type="text" class="form-control @error('college_name') is-invalid @enderror" id="college_name" name="college_name" placeholder="Enter College Name" value="{{ isset($education_data['college_name']) ? $education_data['college_name'] : '' }}">
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="branch_name">Branch<span class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('branch_name') is-invalid @enderror" id="branch_name" name="branch_name" placeholder="Enter branch" required value="{{ isset($education_data['branch_name']) ? $education_data['branch_name'] : '' }}">
                            <div class="invalid-feedback">This field is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="degree_joining_date">Degree Joining date<span class="requiredClass">*</span>:</label>
                            <input type="date" class="form-control @error('degree_joining_date') is-invalid @enderror" id="degree_joining_date" name="degree_joining_date" placeholder="" required value="{{ isset($education_data['degree_joining_date']) ? $education_data['degree_joining_date'] : '' }}">
                            <div class="invalid-feedback">This field is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="degree_status">Degree Status<span class="requiredClass">*</span>:</label>
                            <select class="form-control @error('degree_status') is-invalid @enderror" id="degree_status" name="degree_status" required>
                                <option value="">Select Status</option>
                                <option value="completed" {{ old('degree_status', isset($education_data ) && $education_data->degree_ending_date ? 'selected' : '') }}>Completed</option>
                                <option value="pursuing" {{ old('degree_status', isset($education_data) &&  $education_data->degree_ending_date == null) ? 'selected' : '' }}>Pursuing</option>
                            </select>
                            <div class="invalid-feedback">This field is required.</div>
                        </div>

                        <div class="form-group col-md-6" id="degree_ending_date_field" style="{{ old('degree_status', $education_data->degree_status ?? '') == 'completed' ? '' : 'display:none;' }}">
                            <label for="degree_ending_date">Degree Ending Date:</label>
                            <input type="date" class="form-control" id="degree_ending_date" name="degree_ending_date" value="{{ isset($education_data['degree_ending_date']) ? $education_data['degree_ending_date'] : '' }}">
                            <div class="invalid-feedback">Please provide a valid date.</div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="cgpa">CGPA:</label>
                            <input type="text" class="form-control @error('cgpa') is-invalid @enderror" id="cgpa" name="cgpa" placeholder="Enter CGPA" value="{{ isset($education_data['cgpa']) ? $education_data['cgpa'] : '' }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="education_file">Upload certificates (PDF/DOC/Images, Max: 2MB)</label>
                            <input type="file" class="form-control-file" id="education_file" name="education_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>
                        <div class="form-group col-md-6">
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
    const educationFields = [
        'employee_personal_id',
        'degree_name',
        'college_name',
        'branch_name',
        'degree_joining_date',
        'degree_ending_date',
        'degree_status',
        'cgpa',
    ];

    clearOrPopulateFields(educationFields, education);

    const modalTitle = $('#editEducationModalLabel');
    const submitButton = $('#updateEducationtBtn');
    const educationForm = $('#educationForm');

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

</script>