<div class="modal fade" id="editContactModal" tabindex="-1" role="dialog" aria-labelledby="editContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editContactModalLabel">Add Contact Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/store-contact-info" method="post" id="contactForm" novalidate>
                    @csrf
                    <input type="hidden" name="con_id" id="con_id" value="">
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">
                    <input type="hidden" name="emp_personal_details_id" value="{{ $personal_data['emp_per_id'] ?? '' }}">

                    <div class="row">
                        <div class="form-floating col-md-6 mb-3">
                            <input type="text" class="form-control" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" required minlength="10" maxlength="10" pattern="[0-9]{10}">
                            <label  class="ps-4"class="required" >Mobile Number<span class="requiredClass">*</span>:</label>
                            <div class="invalid-feedback">Please provide a valid 10-digit mobile number.</div>
                        </div>
                        <!-- Additional Fields... -->
                        <div class="form-floating col-md-6 mb-3">
                            <input type="text" class="form-control @error('alternate_mobile_number') is-invalid @enderror" id="alternate_mobile_number" name="alternate_mobile_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Alternate Mobile Number" value="{{ old('alternate_mobile_number', $contact_info->alternate_mobile_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <label for="alternate_mobile_number" class="ps-4">Alternate Mobile Number:</label>
                            <div class="invalid-feedback">Please provide a valid 10-digit alternate mobile number.</div>
                        </div>

                        <div class="form-floating col-md-6 mb-3">
                            <input type="email" class="form-control @error('official_email') is-invalid @enderror" id="official_email" name="official_email" placeholder="Enter Official Email ID" required value="{{ old('official_email', $contact_info->official_email ?? '') }}">
                            <label  class="ps-4" class="required"  for="official_email" >Official Email ID<span class="requiredClass">*</span>:</label>
                            <div class="invalid-feedback">Please provide a valid official email address.</div>
                        </div>

                        <div class="form-floating col-md-6 mb-3">
                            <input type="email" class="form-control @error('personal_email') is-invalid @enderror" id="personal_email" name="personal_email" placeholder="Enter Personal Email ID" required value="{{ old('personal_email', $contact_info->personal_email ?? '') }}">
                            <label  class="ps-4" class="required"  for="personal_email" >Personal Email ID<span class="requiredClass">*</span>:</label>
                            <div class="invalid-feedback">Please provide a valid personal email address.</div>
                        </div>

                        <div class="form-floating col-md-6 mb-3">
                            <input type="tel" class="form-control @error('work_phone_number') is-invalid @enderror" id="work_phone_number" name="work_phone_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Work Phone Number" required value="{{ old('work_phone_number', $contact_info->work_phone_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">          
                            <div class="invalid-feedback">Please provide a valid 10-digit work phone number.</div>
                            <label for="work_phone_number" class="ps-4">Work Phone Number:</label>

                        </div>
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-dark mt-2 mx-4" id="updateContactBtn">Submit</button>
                        <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function clearOrPopulateFields(fields, data = {}) {
    fields.forEach(field => {
        $('#' + field).val(data[field] || '');
    });
}

function setContactData(contact = {}) {
    const contactFields = ['mobile_number', 'alternate_mobile_number', 'official_email', 'personal_email', 'work_phone_number'];
    clearOrPopulateFields(contactFields, contact);

    $('#editContactModalLabel').text(Object.keys(contact).length > 0 ? 'Edit Contact Information' : 'Add Contact Information');
    $('#updateContactBtn').text(Object.keys(contact).length > 0 ? 'Update' : 'Submit');
    $('#contactForm').attr('action', Object.keys(contact).length > 0 ? `/store-contact-info/${contact.con_id}` : '/store-contact-info');
    $('#con_id').val(contact.con_id || '');
}

$('#contactForm').on('submit', function(e) {
    const form = this;
    if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    form.classList.add('was-validated');
});
</script>