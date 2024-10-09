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
                <!-- Identity Information Card -->
                <div class="card bg-secondary mt-4" id="identityInformationCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Identity Information</h4>
                    </div>
                    <div class="card-body bg-primary" id="identityInformationForm">
                        <div class="identity-info">
                        <form action="{{ url('/store-identity-info') }}" method="post" id="detailsForm" novalidate>
                        @csrf
                                <div class="row">

                                    <div class="form-group col-md-12">
                                        <h5 class="text-white">Identity Details</h5>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="aadhaar_card_number">Aadhaar Card Number:</label>
<<<<<<<<< Temporary merge branch 1
                                        <input type="text" class="form-control   @error('aadhaar_card_number') is-invalid @enderror" id="aadhaar_card_number" name="aadhaar_card_number" placeholder="Enter Aadhaar Card Number"
                                        value="{{ isset($companyData) ? $companyData->aadhaar_card_number : old('aadhaar_card_number')}}" maxlength="12">
                                        <div id="aadharError" class="text-dark" style="display: none;">Invalid Aadhar number. It must be exactly 12 digits and numeric.</div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="pan_card_number">PAN Card Number:</label>
                                        <input type="text" class="form-control  @error('pan_card_number') is-invalid @enderror" id="pan_card_number" name="pan_card_number" placeholder="Enter PAN Card Number"
                                        value="{{ isset($companyData) ? $companyData->pan_card_number : old('pan_card_number')}}" >
                                        <div id="panError" class="text-dark" style="display: none;">Invalid PAN format. correct format: ABCDE1234F</div>
                                    </div>
                                </div>

                                <!-- Button Group for Identity Information -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitIdentityBtn">Submit</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4" id="identityBackBtn">Back</button>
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
document.getElementById('pan_card_number').addEventListener('input', function() {
        var panInput = this.value;
        var panError = document.getElementById('panError');

        // Regular expression for valid PAN format
        var panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;

        // Validate PAN as the user types
        if (panRegex.test(panInput)) {
            panError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            panError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });
    document.getElementById('aadhaar_card_number').addEventListener('input', function() {
        var aadharInput = this.value;
        var aadharError = document.getElementById('aadharError');

        // Regular expression for valid Aadhar number format (12 digits)
        var aadharRegex = /^[0-9]{12}$/;

        // Validate Aadhar number as the user types
        if (aadharRegex.test(aadharInput)) {
            aadharError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            aadharError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });
    </script>
