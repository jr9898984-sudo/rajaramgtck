<div class="content-page">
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
                <div class="card bg-secondary">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{isset($edit) ? "Edit Entity" : "Add Entity"}}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{'/company-entity'}}" method="post">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="company_id">Company List:</label>
                                        <select class="form-control  @error('company_id') is-invalid @enderror" name="company_id"
                                            value="{{ isset($companyData) ? $companyData->company_id : '0'}}">
                                            <option value="">Select company</option>
                                            @foreach ($companies as $company)
                                          <option value="{{ $company->company_id }}"
                                          {{ isset($companyData) && $companyData->company_id == $company->company_id ? 'selected' :old('company_id') }}>
                                          {{ $company->company_name }}
                                          </option>
                                          @endforeach
                                            <!-- @foreach ($companies as $company)
                                                <option value="{{ $company->company_id}}">{{$company->company_name}}
                                                </option>
                                            @endforeach -->
                                        </select>
                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_name">Entity Name:</label>
                                        <input type="text" class="form-control @error('entity_name') is-invalid @enderror" id="entity_name" name="entity_name"
                                            placeholder="Entity Name"
                                            value="{{ isset($companyData) ? $companyData->entity_name : old('entity_name')}}">
                                    </div>

                                    <!-- Registered Office Address -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="registered_office_address">Registered Office Address:</label>
                                        <input type="text" class="form-control  @error('registered_office_address') is-invalid @enderror" id="registered_office_address"
                                            name="registered_office_address" placeholder="registered Office Address"

                                            value="{{ isset($companyData) ? $companyData->registered_office_address :old('registered_office_address')}}">
                                    </div>

                                    <!-- Branch Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_name">Branch Name:</label>
                                        <input type="text" class="form-control  @error('branch_name') is-invalid @enderror" id="branch_name" name="branch_name"
                                            placeholder="branch Name"
                                            value="{{ isset($companyData) ? $companyData->branch_name : old('branch_name')}}">
                                    </div>

                                    <!-- Branch Code -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_code">Branch Code:</label>
                                        <input type="text" class="form-control  @error('branch_code') is-invalid @enderror" id="branch_code" name="branch_code"
                                            placeholder="branch Code"
                                            value="{{ isset($companyData) ? $companyData->branch_code : old('branch_code')}}">
                                    </div>

                                 
                                      
                                    <div class="form-group col-md-4">
                                     <label class="required" for="branch_state">Branch State:</label>
                                     <select class="form-control @error('branch_state') is-invalid @enderror" id="branch_state" name="branch_state">
                                      <option value="">Select State</option>
                                           @foreach ($states as $state)
                                             <option value="{{ $state->state_id }}" {{ old('branch_state') == $state->state_id ? 'selected' : '' }}>
                                                          {{ $state->state_name }}
                                              </option>
                                          @endforeach
                                     </select>
                                  </div>

                                    <!-- Branch Address -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_address">Branch Address:</label>
                                        <input type="text" class="form-control  @error('branch_address') is-invalid @enderror" id="branch_address"
                                            name="branch_address" placeholder="branch Address"
                                            value="{{ isset($companyData) ? $companyData->branch_address : old('branch_address')}}">
                                    </div>



                                    <!-- Number of States -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="number_of_states">Number of States:</label>
                                        <input type="number" class="form-control @error('number_of_states') is-invalid @enderror" id="number_of_states"
                                            name="number_of_states" placeholder="Number of States"
                                            value="{{ isset($companyData) ? $companyData->number_of_states : old('number_of_states')}}">
                                    </div>

                                    <!-- Number of Branch Offices -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="number_of_branch_offices">Number of Branch
                                            Offices:</label>
                                        <input type="number" class="form-control  @error('number_of_branch_offices') is-invalid @enderror" id="number_of_branch_offices"
                                            name="number_of_branch_offices" placeholder="Number of Branch Offices"

                                            value="{{ isset($companyData) ? $companyData->number_of_branch_offices : old('number_of_branch_offices')}}">
                                    </div>

                                    <!-- GST Number -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="gst_number">GST Number:</label>
                                        <input type="text" class="form-control  @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number"
                                            placeholder="GST Number"
                                            value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number')}}">
                                            <div id="gstError" class="text-dark" style="display: none;">Invalid GST Number format. The correct format is: 22AAAAA0000A1Z1</div>
                                    </div>

                                    <!-- PF Code Number -->
                                    <div class="form-group col-md-4">
                                        <label for="pf_code_number">PF Code Number:</label>
                                        <input type="text" class="form-control  @error('pf_code_number') is-invalid @enderror" id="pf_code_number"
                                            name="pf_code_number" placeholder="PF Code Number"
                                            value="{{ isset($companyData) ? $companyData->pf_code_number : old('pf_code_number')}}">
                                            <div id="pfCodeError" class="text-dark" style="display: none;">Invalid PF Code format. corrrect format: AAABC1234567X1 </div>
                                    </div>

                                    <!-- PAN -->
                                    <div class="form-group col-md-4">
                                        <label for="pan">PAN:</label>
                                        <input maxlength="10" pattern="[a-zA-Z]{5}[0-9]{4}[a-zA-Z]{1}" title="Please enter valid PAN number. E.g. AAAAA9999A" type="text" class="form-control  @error('pan') is-invalid @enderror" id="pan" name="pan" placeholder="PAN"
                                            value="{{ isset($companyData) ? $companyData->pan : old('pan')}}">
                                            <div id="panError" class="text-dark" style="display: none;"> PAN format. correct format: ABCDE1234F</div>
                                    </div>

                                    <!-- LIN -->
                                    <div class="form-group col-md-4">
                                        <label for="lin_number">LIN #:</label>
                                        <input type="text" class="form-control  @error('lin_number') is-invalid @enderror" id="lin_number" name="lin_number"
                                            placeholder="LIN"
                                            value="{{ isset($companyData) ? $companyData->lin_number : old('lin_number')}}">
                                            <div id="linError" class="text-dark" style="display: none;">Invalid LIN format. correct format: L1234567</div>

                                    </div>

                                    <!-- TAN -->
                                    <div class="form-group col-md-4">
                                        <label for="tan">TAN:</label>
                                        <input type="text" class="form-control  @error('tan') is-invalid @enderror" id="tan" name="tan" placeholder="TAN"
                                            value="{{ isset($companyData) ? $companyData->tan : old('tan')}}">
                                            <div id="tanError" class="text-dark" style="display: none;">Invalid TAN format. correct format: ABCD12345E</div>

                                    </div>

                                    <!-- COI Date -->
                                    <div class="form-group col-md-4">
                                        <label for="incorporation_date">Incorporation Date:</label>
                                        <input type="date" class="form-control  @error('incorporation_date') is-invalid @enderror" id="incorporation_date"
                                            name="incorporation_date"
                                            value="{{ isset($companyData) ? $companyData->incorporation_date : old('incorporation_date')}}">
                                    </div>

                                    <!-- Commencement Date -->
                                    <div class="form-group col-md-4">
                                        <label for="commencement_date">Commencement Date:</label>
                                        <input type="date" class="form-control  @error('commencement_date') is-invalid @enderror" id="commencement_date"
                                            name="commencement_date"
                                            value="{{ isset($companyData) ? $companyData->commencement_date : old('commencement_date')}}">
                                    </div>

                                    <!-- Agreement Effective Date -->
                                    <div class="form-group col-md-4">
                                        <label for="agreement_date">Agreement Effective Date:</label>
                                        <input type="date" class="form-control  @error('agreement_date') is-invalid @enderror" id="agreement_date"
                                            name="agreement_date"
                                            value="{{ isset($companyData) ? $companyData->entity_name : old('agreement_date')}}">
                                    </div>

                                    <!-- Type -->
                                    <div class="form-group col-md-4">
                                        <label for="entity_type">Type:</label>
                                        <input type="text" class="form-control  @error('entity_type') is-invalid @enderror" id="entity_type" name="entity_type"
                                            placeholder="Entity Type"
                                            value="{{ isset($companyData) ? $companyData->entity_type : old('entity_type')}}">
                                    </div>

                                    <!-- Category -->
                                    <div class="form-group col-md-4">
                                        <label for="entity_category">Entity Category:</label>
                                        <input type="text" class="form-control  @error('entity_category') is-invalid @enderror" id="entity_category"
                                            name="entity_category" placeholder="Category"
                                            value="{{ isset($companyData) ? $companyData->	entity_category :old('entity_category')}}">
                                    </div>

                                    <!-- No. of Employees -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_employees">No. of Employees:</label>
                                        <input type="number" class="form-control  @error('number_of_employees') is-invalid @enderror" id="number_of_employees"
                                            name="number_of_employees" placeholder="No. of Employees"
                                            value="{{ isset($companyData) ? $companyData->number_of_employees : old('number_of_employees')}}">
                                    </div>

                                    <!-- Number of Contractors -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_contractors">Number of Contractors:</label>
                                        <input type="number" class="form-control  @error('number_of_contractors') is-invalid @enderror" id="number_of_contractors"
                                            name="number_of_contractors" placeholder="Number of Contractors"
                                            value="{{ isset($companyData) ? $companyData->number_of_contractors : old('number_of_contractors')}}">
                                    </div>

                                    <!-- Number of Contract Employees -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_contract_employees">Number of Contract Employees:</label>
                                        <input type="number" class="form-control  @error('number_of_contract_employees') is-invalid @enderror" id="number_of_contract_employees"
                                            name="number_of_contract_employees"
                                            placeholder="Number of Contract Employees"
                                            value="{{ isset($companyData) ? $companyData->number_of_contract_employees : old('number_of_contract_employees')}}">
                                    </div>

                                    <!-- Nature of Work -->
                                    <div class="form-group col-md-4">
                                        <label for="nature_of_work">Nature of Work:</label>
                                        <input type="text" class="form-control  @error('nature_of_work') is-invalid @enderror" id="nature_of_work"
                                            name="nature_of_work" placeholder="Nature of Work"
                                            value="{{ isset($companyData) ? $companyData->nature_of_work : old('nature_of_work')}}">
                                    </div>

                                    <!-- Director Name -->
                                    <div class="form-group col-md-4">
                                        <label for="director_name">Director Name:</label>
                                        <input type="text" class="form-control  @error('director_name') is-invalid @enderror" id="director_name" name="director_name"
                                            placeholder="Director Name"
                                            value="{{ isset($companyData) ? $companyData->director_name : old('director_name')}}">
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button class="btn btn-primary bg-secondary" type="submit">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('pan').addEventListener('input', function() {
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

    document.getElementById('tan').addEventListener('input', function() {
    var tanInput = this.value;
    var tanError = document.getElementById('tanError');

    // Regular expression for valid TAN format
    var tanRegex = /^[A-Z]{4}[0-9]{5}[A-Z]{1}$/;

    // Validate TAN as the user types
    if (tanRegex.test(tanInput)) {
        tanError.style.display = "none"; // Hide error message
        this.classList.remove('is-invalid'); // Remove invalid class
        this.classList.add('is-valid'); // Add valid class
    } else {
        tanError.style.display = "block"; // Show error message
        this.classList.remove('is-valid'); // Remove valid class
        this.classList.add('is-invalid'); // Add invalid class
    }
});
document.getElementById('lin_number').addEventListener('input', function() {
        var linInput = this.value;
        var linError = document.getElementById('linError');
        // Regular expression for valid LIN format (example: L1234567)
        var linRegex = /^[A-Z]{1}[0-9]{7}$/;

        // Validate LIN as the user types
        if (linRegex.test(linInput)) {
            linError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            linError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });
    document.getElementById('pf_code_number').addEventListener('input', function() {
        var pfCodeInput = this.value;
        var pfCodeError = document.getElementById('pfCodeError');

        // Regular expression for valid PF Code format
        var pfCodeRegex = /^[A-Z]{2}[A-Z]{3}[0-9]{7}[A-Z0-9]{0,3}$/;

        // Validate PF Code as the user types
        if (pfCodeRegex.test(pfCodeInput)) {
            pfCodeError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            pfCodeError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });
    document.getElementById('gst_number').addEventListener('input', function() {
        var gstInput = this.value;
        var gstError = document.getElementById('gstError');

        // Regular expression for valid GST Number format
        var gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;

        // Validate GST Number as the user types
        if (gstRegex.test(gstInput)) {
            gstError.style.display = "none"; // Hide error message
            this.classList.remove('is-invalid'); // Remove invalid class
            this.classList.add('is-valid'); // Add valid class
        } else {
            gstError.style.display = "block"; // Show error message
            this.classList.remove('is-valid'); // Remove valid class
            this.classList.add('is-invalid'); // Add invalid class
        }
    });

    </script>
