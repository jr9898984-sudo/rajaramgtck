

<!-- Modal for adding/editing contact information -->
<div class="modal fade" id="editContactModal" tabindex="-1" role="dialog" aria-labelledby="editContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- Added 'modal-lg' here -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editContactModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="contactForm" novalidate>
                    @csrf
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                    <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="required" for="mobile_number">Mobile Number<span class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" minlength="10" maxlength="10" pattern="[0-9]{10}" required value="{{ old('mobile_number', $contact_info->mobile_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="invalid-feedback">Please provide a valid 10-digit mobile number.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                            <input type="text" class="form-control @error('alternate_mobile_number') is-invalid @enderror" id="alternate_mobile_number" name="alternate_mobile_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Alternate Mobile Number" value="{{ old('alternate_mobile_number', $contact_info->alternate_mobile_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="invalid-feedback">Please provide a valid 10-digit alternate mobile number.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="official_email">Official Email ID<span class="requiredClass">*</span>:</label>
                            <input type="email" class="form-control @error('official_email') is-invalid @enderror" id="official_email" name="official_email" placeholder="Enter Official Email ID" required value="{{ old('official_email', $contact_info->official_email ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid official email address.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="personal_email">Personal Email ID<span class="requiredClass">*</span>:</label>
                            <input type="email" class="form-control @error('personal_email') is-invalid @enderror" id="personal_email" name="personal_email" placeholder="Enter Personal Email ID" required value="{{ old('personal_email', $contact_info->personal_email ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid personal email address.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="work_phone_number">Work Phone Number:</label>
                            <input type="tel" class="form-control @error('work_phone_number') is-invalid @enderror" id="work_phone_number" name="work_phone_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Work Phone Number" required value="{{ old('work_phone_number', $contact_info->work_phone_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">

                            <div class="invalid-feedback">Please provide a valid 10-digit work phone number.</div>
                        </div>

                    </div>

                    <!-- Button Group for Contact Details -->
                    <div class="form-group text-center">
                            <button type="submit" class="btn btn-dark mt-2 mx-4" id="updateContactBtn"></button>
                        <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>