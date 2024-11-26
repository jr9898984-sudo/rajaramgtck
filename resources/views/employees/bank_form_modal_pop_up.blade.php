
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
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="bank_name">Bank Name<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Enter Bank Name" value="{{ isset($payment_data['bank_name']) ? $payment_data['bank_name'] : '' }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="account_holder_name">A/C Holder Name<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control" id="account_holder_name" name="account_holder_name" placeholder="Enter Account Holder Name" value="{{ isset($payment_data['account_holder_name']) ? $payment_data['account_holder_name'] : '' }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="bank_account_number">Bank A/C Number<span class="requiredClass">*</span></label>
                            <input type="tel" class="form-control" id="bank_account_number" name="bank_account_number" placeholder="Enter Account Number" maxlength="18" minlength="9"  value="{{ isset($payment_data['bank_account_number']) ? $payment_data['bank_account_number'] : '' }}" required>
                            <div class="invalid-feedback">Please provide 9 to 18 digits Account Number.</div>
                            <div id="accountError" class="text-dark" style="display: none;">Invalid Account number format. Account Number should be min 9 to max 18 digits.</div>
                        </div>


                        <div class="form-group col-md-6">
                            <label for="ifsc_code_input">IFSC Code<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control" id="ifsc_code_input" name="ifsc_code"
                                placeholder="Enter IFSC Code" maxlength="11"
                                value="{{ isset($payment_data['ifsc_code']) ? $payment_data['ifsc_code'] : '' }}" pattern="[A-Z]{4}0[0-9]{6}"
                                required>
                            <div class="invalid-feedback">Invalid PAN format. correct format: ABCD01234567</div>
                            <div id="ifscError" class="text-dark" style="display: none;">Invalid PAN format. correct format: ABCD01234567</div>
                            <div id="IFSCError" class="text-dark" style="display: none;">
                                Invalid IFSC. Format: 4 letters, '0', 6 digits.
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="bank_file">Upload Bank Document (PDF/DOC/Images, Max: 2MB)<span style="color: red;">*</span></label>
                            <input type="file" class="form-control-file" id="bank_file" name="bank_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"  >
                        </div>

                        @if(isset($payment_data['bank_id']))
                        <div class="form-group col-md-6" style="height: 200px;bottom: 20px;">


                            <div class="card-body image-thumb">
                                <label class="mb-4 text-center" for="ifsc_code" style="margin-left: 60px;">Bank Document Uploaded  <i class="las la-check  text-success" style="font-size: 50px;"></i></label>

                                <div class="mb-4 text-center p-3 rounded iq-thumb">
                                    <a href="{{ route('downloadBankFile', ['bank_account_number' => $payment_data['bank_account_number']]) }}" target = "_blank">

                                    <img src="{{ $bank_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Bank Image" />

                                        <h6>
                                            {{ 'bank_' . ($payment_data['bank_account_number'] ?? 'N/A') }}
                                        </h6>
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


<script>
    
$(document).ready(function() {
    $('#paymentForm').on('submit', function(e) {
        e.preventDefault(); // Prevent the default form submission first to handle validation

        var bankFile = $('#bank_file')[0].files.length;
        var bankNumber = $('#bank_account_number'); // Bank number input field
        var originalBankNumber = $('#bank_account_number').data('original'); // Original bank number from data attribute
        var isEditMode = $('#paymentForm').data('edit-mode'); // Edit mode check from a data attribute

        // Check if in edit mode and bank number has changed
        if (isEditMode && bankNumber.val() !== originalBankNumber && bankFile === 0) {
            alert('Please upload a bank document because the bank number was changed.');
            return; // Prevent form submission
        }

        // Check if not in edit mode and no bank file is uploaded
        if (!isEditMode && bankFile === 0) {
            alert('Please upload a bank document before submitting the form.');
            return; // Prevent form submission
        }

        // Now, handle dynamic validation for bank account number
        var accountNumberField = $('#bank_account_number');
        var accountNumberError = $('#bank_account_number_error');
        var accountNumberRegex = /^\d{10,16}$/; // Regex for valid account number (10-16 digits)

        // Run the validation function
        validateInput(accountNumberField, accountNumberError, accountNumberRegex);

        // If input is valid, proceed with the form submission
        if (accountNumberError.is(':hidden')) {
            this.submit(); // Submit the form if everything is valid
        }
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
        var accountNumberRegex = /^\d{10,16}$/;
        validateInput(accountNumberField, accountNumberError, accountNumberRegex);
    });
});

</script>