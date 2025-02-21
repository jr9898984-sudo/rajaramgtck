
   <!-- Modal for Editing Identity Information -->
   <div class="modal fade" id="editIdentityModal" tabindex="-1" role="dialog" aria-labelledby="editIdentityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editIdentityModalLabel">
                        {{ isset($identity_data['idef_id']) ? 'Edit Identity Information' : 'Add Identity Information' }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="identityForm" method="POST" action="{{ isset($identity_data['idef_id']) ? route('storeIdentityInfo', $identity_data['idef_id']) : route('storeIdentityInfo') }}" enctype="multipart/form-data" novalidate>
                        @csrf
                        <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">
                        <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">

                        <div class="modal-body">
                            <div class="row">
                              

                                    
                                                                
                                <!-- Aadhaar Number -->
                                <div class="form-floating col-md-6 mb-3">
                                    <input type="text" class="form-control @error('aadhaar_card_number') is-invalid @enderror" id="aadhaar_card_number" name="aadhaar_card_number" placeholder="Enter Aadhaar Card Number"
                                        value="{{ isset($identity_data) ? $identity_data->aadhaar_card_number : old('aadhaar_card_number') }}" minlength="14" maxlength="14" required>
                                    <label for="aadhaar_card_number" class="ps-4">Aadhaar Number<span class="requiredClass">*</span></label>
                                    <div class="invalid-feedback">Please provide a 12 digits Aadhaar Number.</div>
                                </div>

                                <!-- Aadhaar Document Upload -->
                                <div class="form-floating col-md-6 mb-3">
                                    <input type="text" class="form-control @error('pan_card_number') is-invalid @enderror" id="pan_card_number" name="pan_card_number" placeholder="Enter PAN Card Number"
                                        minlength="10" maxlength="10" value="{{ isset($identity_data) ? $identity_data->pan_card_number : old('pan_card_number') }}" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" required>
                                    <label for="pan_card_number" class="ps-4">PAN Number<span class="requiredClass">*</span></label>
                                    <div class="invalid-feedback">Please provide PAN number in this format: ABCDE1234F.</div>
                                </div>
                                
                                <div class="form-floating col-md-6 mb-3">
                                    <input type="file" class="form-control @error('aadhaar_edit_file') is-invalid @enderror" id="aadhaar_edit_file" name="aadhaar_edit_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <br><label for="aadhaar_edit_file" class="ps-4">Upload Aadhaar Document (PDF/DOC/Images, Max: 2MB)<span class="requiredClass">*</span></label>
                                    <div class="invalid-feedback">Please upload a valid Aadhar document.</div>
                                </div> 
                                


                                <!-- PAN Number -->
                                <div class="form-floating col-md-6 mb-3">
                                    <input type="file" class="form-control @error('pan_edit_file') is-invalid @enderror" id="pan_edit_file" name="pan_edit_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <label for="pan_edit_file" class="ps-4">Upload PAN Document (PDF/DOC/Images, Max: 2MB)<span class="requiredClass">*</span></label>
                                    <div class="invalid-feedback">Please upload a valid PAN document.</div>
                                </div> 


                                                        



                              <!-- Display Aadhaar Document Icon if it exists -->
                                <div class="form-group col-md-6">
                                    <div class="card-body image-thumb">
                                        <label class="text-center" class="ps-4" style="margin-left: 60px;">
                                            Aadhaar Document Uploaded 
                                            @if(!empty($aadhaar_image_path))
                                                <i class="las la-check text-success" style="font-size: 40px;"></i>
                                            @else
                                                <i class="las la-times text-danger" style="font-size: 40px;"></i>
                                            @endif
                                        </label>
                                        <div class="mb-4 text-center p-3 rounded iq-thumb">
                                            @php
                                                $defaultImage = asset('assets/images/layouts/page-7/nofiles.png');
                                                $imagePath = !empty($aadhaar_image_path) ? asset($aadhaar_image_path) : $defaultImage;
                                            @endphp

                                            @if(isset($identity_data['aadhaar_card_number']) && !empty($identity_data['aadhaar_card_number']))
                                                @if(!empty($aadhaar_image_path))
                                                    <a href="{{ route('downloadAadhaarFile', ['aadhaar_card_number' => $identity_data['aadhaar_card_number']]) }}" target="_blank">
                                                        <img src="{{ $imagePath }}" style="width: 100px; height: 100px;" alt="Aadhaar Image" />
                                                        <h5 class="mt-2">{{ 'aadhaar_' . $identity_data['aadhaar_card_number'] }}</h5>
                                                    </a>
                                                @else
                                                    <img src="{{ $defaultImage }}" style="width: 100px; height: 100px;" alt="No Aadhaar Image" />
                                                    <h5 class="mt-2">No Document</h5>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>



                                <!-- Display PAN Document Icon if it exists -->
                                <div class="form-group col-md-6">
                                    <div class="card-body image-thumb">
                                        <label class="text-center" class="ps-4" style="margin-left: 60px;">
                                            PAN Document Uploaded 
                                            @if(!empty($pan_image_path))
                                                <i class="las la-check text-success" style="font-size: 40px;"></i>
                                            @else
                                                <i class="las la-times text-danger" style="font-size: 40px;"></i>
                                            @endif
                                        </label>
                                        <div class="mb-4 text-center p-3 rounded iq-thumb">
                                            @php
                                                $defaultImage = asset('assets/images/layouts/page-7/nofiles.png');
                                                $imagePath = !empty($pan_image_path) ? asset($pan_image_path) : $defaultImage;
                                            @endphp

                                            @if(isset($identity_data['pan_card_number']) && !empty($identity_data['pan_card_number']))
                                                @if(!empty($pan_image_path))
                                                    <a href="{{ route('downloadPanCardFile', ['pan_card_number' => $identity_data['pan_card_number']]) }}" target="_blank">
                                                        <img src="{{ $imagePath }}" class="img-fluid" style="width: 100px; height: 100px;" alt="PAN Image" />
                                                        <h5 class="mt-2">{{ 'pan_' . $identity_data['pan_card_number'] }}</h5>
                                                    </a>
                                                @else
                                                    <img src="{{ $defaultImage }}" class="img-fluid" style="width: 100px; height: 100px;" alt="No PAN Image" />
                                                    <h5 class="mt-2">No Document</h5>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>


                           
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitPaymentBtn">
                                    {{ isset($identity_data['idef_id']) ? 'Update' : 'Submit' }}
                                </button>
                            <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>

            </div>
        </div>
    </div>


<!-- Modal -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    
$(document).ready(function () {
    const $identityForm = $('#identityForm');
    const $aadhaarFile = $('#aadhaar_edit_file');
    const $aadhaarNumberInput = $('#aadhaar_card_number');
    const $panFile = $('#pan_edit_file');
    const $panNumberInput = $('#pan_card_number');

    // Original Aadhaar and PAN numbers for comparison
    const originalAadhaarNumber = $aadhaarNumberInput.val();
    const originalPanNumber = $panNumberInput.val();

    // Initial required settings
    $aadhaarFile.prop('required', false);
    $aadhaarNumberInput.prop('required', false);
    $panFile.prop('required', false);
    $panNumberInput.prop('required', false);

    $identityForm.submit(function (e) {
        let valid = true;

        // Check if Aadhaar number has changed and no Aadhaar document is uploaded
        if ($aadhaarNumberInput.val() !== originalAadhaarNumber && $aadhaarFile[0].files.length === 0) {
            e.preventDefault();
            $aadhaarFile.prop('required', true);
            $aadhaarNumberInput.prop('required', true);
            valid = false;
            showAlert('Please upload the Aadhaar document.');
        } else {
            // Reset required fields if the document is uploaded or number is valid
            $aadhaarFile.prop('required', false);
            $aadhaarNumberInput.prop('required', false);
        }

        // Check if PAN number has changed and no PAN document is uploaded
        if ($panNumberInput.val() !== originalPanNumber && $panFile[0].files.length === 0) {
            e.preventDefault();
            $panNumberInput.prop('required', true);
            $panFile.prop('required', true);
            valid = false;
            showAlert('Please upload the PAN document.');
        } else {
            // Reset required fields if the document is uploaded or number is valid
            $panFile.prop('required', false);
            $panNumberInput.prop('required', false);
        }

        // Additional visual feedback for required fields (if desired)
        if (!valid) {
            if ($aadhaarFile.prop('required')) {
                $aadhaarFile.addClass('is-invalid'); // Bootstrap class example for styling
            }
            if ($panFile.prop('required')) {
                $panFile.addClass('is-invalid'); // Bootstrap class example for styling
            }
        }
    });
});

// Function to show custom alert modals instead of standard alert
function showAlert(message) {
    alert(message); // Replace this with your custom modal logic if desired
}
document.getElementById('identityForm').addEventListener('submit', function(event) {
    if (!this.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
    }
    this.classList.add('was-validated');
});

  // Mask for Aadhaar number (12 digits)
  $('#aadhaar_card_number').mask('9999 9999 9999', {
        placeholder: "XXXX XXXX XXXX"
    });
    $('#aadhaar_edit_number_input').mask('9999 9999 9999', {
        placeholder: "XXXX XXXX XXXX"
    });

    // Mask for PAN card number
    $('#pan_card_number').mask('AAAAA9999A', {
        translation: {
            'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
            '9': { pattern: /[0-9]/ }  // Only digits
        },
        placeholder: "AAAAA9999A"
    });
    $('#pan_card_number').on('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Mask for ESIC number
    $('#esic_number').mask('AA999999999999999', {
        translation: {
            'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
            '9': { pattern: /[0-9]/ }  // Only digits
        },
        placeholder: "AA999999999999999"
    });
    $('#esic_number').on('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Mask for PAN card (Edit)
    $('#pan_edit_card_number_input').mask('AAAAA9999A', {
        translation: {
            'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
            '9': { pattern: /[0-9]/ }  // Only digits
        },
        placeholder: "AAAAA9999A"
    });
    $('#pan_edit_card_number_input').on('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Mask for Bank Account Number (assuming 10-18 digits)
    $('#bank_account_number').mask('000000000000000000', {
        placeholder: "________________"
    });

    // Mask for IFSC code
    $('#ifsc_code_input').mask('AAAA0999999', {
        translation: {
            'A': { pattern: /[A-Za-z]/ },    // Allows only uppercase letters
            '0': { pattern: /0/, fallback: '0' },  // Fixed character '0'
            '9': { pattern: /[0-9]/ }
        },
        placeholder: "XXXX0XXXXXX"  // Placeholder to guide user input
    });
    $('#ifsc_code_input').on('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Mask for email (official and personal)
    $('#official_email').mask("A", {
        translation: {
            "A": { pattern: /[\w@\-.+]/, recursive: true }
        },
        placeholder: "example@domain.com"
    });
    $('#personal_email').mask("A", {
        translation: {
            "A": { pattern: /[\w@\-.+]/, recursive: true }
        },
        placeholder: "example@domain.com"
    });
</script>