<div class="content-page">
@if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
   

    <div class="container-fluid">
   @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
   
        <div class="row">
            <div class="col-sm-12">
                <!-- Bank Information Card -->
                <div class="card bg-secondary mt-4" id="bankInformationCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Bank Information</h4>
                    </div>
                    <div class="card-body bg-primary" id="bankInformationForm">
                        <div class="bank-info">
                        <form action="{{ url('/store-bank-info') }}" method="post" id="detailsForm" novalidate>
                        @csrf
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <h5 class="text-white">Bank Details</h5>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="bank_name">Bank Name:</label>
                                        <input type="text" class="form-control  @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" placeholder="Enter Bank Name" 
                                        value="{{ isset($companyData) ? $companyData->bank_name : old('bank_name')}}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="account_holder_name">Account Holder Name:</label>
                                        <input type="text" class="form-control @error('account_holder_name') is-invalid @enderror" id="account_holder_name" name="account_holder_name" placeholder="Enter Account Holder Name" 
                                        value="{{ isset($companyData) ? $companyData->account_holder_name : old('account_holder_name')}}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="bank_account_number">Bank Account Number:</label>
                                        <input type="text" class="form-control @error('bank_account_number') is-invalid @enderror"    maxlength="18" minlength="9" name="bank_account_number" placeholder="Enter Bank Account Number" 
                                        value="{{ isset($companyData) ? $companyData->bank_account_number : old('bank_account_number')}}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="ifsc_code">IFSC Code:</label>
                                        <input type="text" class="form-control @error('ifsc_code') is-invalid @enderror"   id="ifsc_code" name="ifsc_code" placeholder="Enter IFSC Code"
                                        value="{{ isset($companyData) ? $companyData->ifsc_code : old('ifsc_code')}}" >
                                        <div id="ifscError" class="text-dark" style="display: none;">Invalid IFSC format. Correct format: 4 letters, 0, and 6 alphanumeric characters (e.g., SBIN0001234).</div>
                                        
                                    </div>
                                </div>

                                <!-- Button Group for Bank Information -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitBankInfoBtn">Save & Next</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4" id="bankBackBtn">Back</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('ifsc_code').addEventListener('input', function() {
        var ifscInput = this.value;
        var ifscError = document.getElementById('ifscError');
        
        // Regular expression for valid IFSC format
        var ifscRegex = /^[A-Z]{4}0[A-Z0-9]{6}$/;

        // Validate IFSC as the user types
        if (ifscRegex.test(ifscInput)) {
            ifscError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            ifscError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });
    </script>
