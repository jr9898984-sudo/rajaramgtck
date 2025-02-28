
<!-- Modal for Editing Bank Information -->
<div class="modal fade" id="editPaymentModal" tabindex="-1" role="dialog" aria-labelledby="editPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPaymentModalLabel">
                    {{ isset($payment_data['bank_id']) ? 'Edit Bank Information' : 'Add Bank Information' }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="paymentForm" method="POST" action="{{ isset($payment_data['bank_id']) ? route('storeBankInfo', $payment_data['bank_id']) : route('storeBankInfo') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">

                <div class="modal-body">
                <div class="row">
                    <div class="form-floating col-md-6 mb-3">
                        <input type="text" class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" placeholder="Enter Bank Name" value="{{ isset($payment_data['bank_name']) ? $payment_data['bank_name'] : '' }}" required>
                        <label for="bank_name" class="ps-4">Bank Name<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Please provide Bank Name.</div>
                    </div>
                    
                    <div class="form-floating col-md-6 mb-3">
                        <input type="text" class="form-control @error('account_holder_name') is-invalid @enderror" id="account_holder_name" name="account_holder_name" placeholder="Enter Account Holder Name" value="{{ isset($payment_data['account_holder_name']) ? $payment_data['account_holder_name'] : '' }}" required>
                        <label for="account_holder_name" class="ps-4">A/C Holder Name<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Please provide Account Holder Name.</div>
                    </div>
                    
                    <div class="form-floating col-md-6 mb-3">
                        <input type="tel" class="form-control @error('bank_account_number') is-invalid @enderror" id="bank_account_number" name="bank_account_number" placeholder="Enter Account Number" maxlength="18" minlength="10" value="{{ isset($payment_data['bank_account_number']) ? $payment_data['bank_account_number'] : '' }}" required>
                        <label for="bank_account_number" class="ps-4">Bank A/C Number<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Please provide a 10 to 18 digits Account Number.</div>
                        <div id="accountError" class="text-dark" style="display: none;">Invalid Account number format. Account Number should be min 9 to max 18 digits.</div>
                    </div>

                    <div class="form-floating col-md-6 mb-3">
                        <input type="text" class="form-control @error('ifsc_code_input') is-invalid @enderror" id="ifsc_code_input" name="ifsc_code" placeholder="Enter IFSC Code" maxlength="11" value="{{ isset($payment_data['ifsc_code']) ? $payment_data['ifsc_code'] : '' }}" pattern="[A-Z]{4}0[0-9]{6}" required>
                        <label for="ifsc_code_input" class="ps-4">IFSC Code<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Please provide a valid IFSC Code.</div>
                    </div>

                    <div class="form-floating col-md-6 mb-3">
                        <input type="file" class="form-control-file @error('bank_file') is-invalid @enderror" id="bank_file" name="bank_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <label for="bank_file" class="ps-4">Upload Bank Document (PDF/DOC/Images, Max: 2MB)<span style="color: red;">*</span></label>
                        <div class="invalid-feedback">Please upload a valid document.</div>
                    </div>

                    @if(isset($payment_data['bank_id']) && isset($payment_data['bank_account_number']))
                    <div class="form-group col-md-6" style="height: 200px; bottom: 20px;">
                        <div class="card-body image-thumb">
                            <label class="mb-4 text-center" style="margin-left: 60px;">
                                Bank Document Uploaded <i class="las la-check text-success" style="font-size: 50px;"></i>
                            </label>

                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                <a href="{{ route('downloadBankFile', ['bank_account_number' => $payment_data['bank_account_number']]) }}" target="_blank">
                                    <img src="{{ $bank_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Bank Image" style="width: 100px; height: 100px;"/>
                                    <h6>{{ 'bank_' . $payment_data['bank_account_number'] }}</h6>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                </div>

                </div>

                <div class="form-group text-center">
                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitPaymentBtn">
                        {{ isset($payment_data['bank_id']) ? 'Update' : 'Submit' }}
                    </button>
                    <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#paymentForm').on('submit', function (e) {
        var bankFile = $('#bank_file')[0].files.length; // Uploaded file count
        var bankNumber = $('#bank_account_number'); // Bank number input field
        var originalBankNumber = bankNumber.data('original'); // Original bank number from data attribute
        var isEditMode = $('input[name="is_edit_mode"]').val() === '1'; // Edit mode check from hidden input

        // Check if in edit mode and bank number has changed
        if (isEditMode && bankNumber.val() !== originalBankNumber && bankFile === 0) {
            alert('Please upload a bank document because the bank number was changed.');
            e.preventDefault(); // Prevent form submission
            return;
        }

        // Check if not in edit mode and no bank file is uploaded
        if (!isEditMode && bankFile === 0) {
            alert('Please upload a bank document before submitting the form.');
            e.preventDefault(); // Prevent form submission
            return;
        }

        // Account number validation
        var accountNumberRegex = /^\d{10,18}$/; // Regex for valid account number (10-16 digits)
        if (!accountNumberRegex.test(bankNumber.val())) {
            alert('Please provide a valid account number (10-18 digits).');
            e.preventDefault(); // Prevent form submission
            return;
        }

        // If all checks pass, allow form submission
        // Remove `e.preventDefault()` here to proceed
    });

    // Reusable input validation function
    function validateInput(inputElement, errorElement, regex) {
        var inputValue = inputElement.val();

        // Validate the input based on the regex pattern
        if (regex.test(inputValue)) {
            errorElement.hide(); // Hide error message
            inputElement.removeClass('is-invalid').addClass('is-valid'); // Update classes
        } else {
            errorElement.show(); // Show error message
            inputElement.removeClass('is-valid').addClass('is-invalid'); // Update classes
        }
    }

    // Optional: Show validation status immediately on input (e.g., for bank account number)
    $('#bank_account_number').on('input', function() {
        var accountNumberField = $(this);
        var accountNumberError = $('#bank_account_number_error');
        var accountNumberRegex = /^\d{10,18}$/;
        validateInput(accountNumberField, accountNumberError, accountNumberRegex);
    });

    // Apply mask to the bank account number field
    $('#bank_account_number').mask('000000000000000000', { placeholder: "" });

    // Mask for IFSC code
    $('#ifsc_code_input').mask('AAAA0999999', {
        translation: {
            'A': { pattern: /[A-Za-z]/ },    // Allows only uppercase letters
            '0': { pattern: /0/, fallback: '0' },  // Fixed character '0'
            '9': { pattern: /[0-9]/ }
        },
        placeholder: "XXXX0XXXXXX"  // Placeholder to guide user input
    });

    // Make IFSC code uppercase
    $('#ifsc_code_input').on('input', function() {
        this.value = this.value.toUpperCase();
    });
});
document.getElementById('identityForm').addEventListener('submit', function(event) {
    if (!this.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
    }
    this.classList.add('was-validated');
});


    $(document).ready(function() {
        $('#phone').mask('(000) 000-0000'); // Apply phone number mask
    });
</script>
