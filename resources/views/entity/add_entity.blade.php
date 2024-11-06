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
                            <h4 class="card-title">{{ isset($edit) ? 'Edit Entity' : 'Add Entity' }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{ '/company-entity' }}" method="post">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="entity_id" value="{{ isset($companyData) ? $companyData->company_entity_id : 0 }}" >
                                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">

                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="company_id">Company List:</label>
                                        <select class="form-control  @error('company_id') is-invalid @enderror"
                                            name="company_id" id="company_id"
                                            value="{{ isset($companyData) ? $companyData->company_id : old('company_id') }}">
                                            <option value="">Select company</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->company_id }}"
                                                    {{ isset($companyData) && $companyData->company_id == $company->company_id ? 'selected' : old('company_id') }}>
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('company_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_name">Entity Name:</label>
                                        <input type="text"
                                            class="form-control @error('entity_name') is-invalid @enderror"
                                            id="entity_name" name="entity_name" placeholder="Entity Name"
                                            value="{{ isset($companyData) ? $companyData->entity_name : old('entity_name') }}">
                                            @error('entity_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Director Name -->
                                    <div class="form-group col-md-4">
                                        <label for="director_name">Director Name:</label>
                                        <input type="text"
                                            class="form-control  @error('director_name') is-invalid @enderror"
                                            id="director_name" name="director_name" placeholder="Director Name"
                                            value="{{ isset($companyData) ? $companyData->director_name : old('director_name') }}">
                                            @error('director_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                     <div class="form-group col-md-4">
                                        <label class="required" for="entity_type_id">Entity Type:</label>
                                        <select class="form-control @error('entity_type_id') is-invalid @enderror"
                                            id="entity_type_id" name="entity_type_id" >
                                            <option value="">Select entity type</option>
                                            @foreach ($companies_types as $companyType)
                                            <option value="{{ $companyType->company_type_id }}"
                                                {{ (isset($companyData) && old('entity_type_id', $companyData->entity_type_id) == $companyType->company_type_id ? 'selected' : '') }}>
                                                {{ $companyType->company_type_name }}
                                            </option>

                                            @endforeach
                                        </select>
                                        @error('entity_type_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>




                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_state_id"> State:</label>
                                        <select class="form-control @error('entity_state_id') is-invalid @enderror"
                                            id="entity_state_id" name="entity_state_id">
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state_id }}"
                                                    {{(isset($companyData) && $companyData->entity_state_id == $state->state_id) || old('entity_state_id') == $state->state_id ? 'selected' : '' }}>
                                                    {{ $state->state_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('entity_state_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- <div class="form-group col-md-4">
                                        <label class="required" for="entity_city_id"> City:</label>
                                        <select class="form-control @error('entity_city_id') is-invalid @enderror"
                                            id="entity_city_id" name="entity_city_id">
                                            <option value="">Select City</option>
                                            @if (isset($cities))
                                                @foreach ($cities as $city)
                                                    <option value="{{ $city->city_id }}"
                                                        {{ old('entity_city_id') == $city->city_id ? 'selected' : '' }}>
                                                        {{ $city->city_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div> -->


                          <div class="form-group col-md-4">
                            <label class="required" for="entity_city_id">City:</label>
                            <select class="form-control @error('entity_city_id') is-invalid @enderror" id="entity_city_id" name="entity_city_id" >
                                <option value="">Select City</option>
                                @if(isset($cities))
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->city_id }}"
                                            {{ (old('entity_city_id') ?? $companyData->entity_city_id) == $city->city_id ? 'selected' : '' }}>
                                            {{ $city->city_name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('entity_city_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                        </div>









                                    <!-- Number of States -->


                                    <!-- Number of Branch Offices -->


                                    <!-- GST Number -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="gst_number">GST Number:</label>
                                        <input type="text"
                                            class="form-control  @error('gst_number') is-invalid @enderror"
                                            id="gst_number" name="gst_number" placeholder="GST Number"
                                            value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number') }}">
                                        <div id="gstError" class="text-dark" style="display: none;">Invalid GST Number
                                            format. The correct format is: 22AAAAA0000A1Z1</div>
                                            @error('gst_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- PF Code Number -->
                                    <div class="form-group col-md-4">
                                        <label for="pf_code_number">PF Code Number:</label>
                                        <input type="text"
                                            class="form-control  @error('pf_code_number') is-invalid @enderror"
                                            id="pf_code_number" name="pf_code_number" placeholder="PF Code Number"
                                            value="{{ isset($companyData) ? $companyData->pf_code_number : old('pf_code_number') }}">
                                        <div id="pfCodeError" class="text-dark" style="display: none;">Invalid PF Code
                                            format. corrrect format: AAABC1234567X1 </div>
                                            @error('pf_code_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- PAN -->
                                    <div class="form-group col-md-4">
                                        <label for="pan">PAN:</label>
                                        <input maxlength="10" pattern="[a-zA-Z]{5}[0-9]{4}[a-zA-Z]{1}"
                                            title="Please enter valid PAN number. E.g. AAAAA9999A" type="text"
                                            class="form-control  @error('pan') is-invalid @enderror" id="pan"
                                            name="pan" placeholder="PAN"
                                            value="{{ isset($companyData) ? $companyData->pan : old('pan') }}">
                                        <div id="panError" class="text-dark" style="display: none;"> PAN format.
                                            correct format: ABCDE1234F</div>
                                            @error('pan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- LIN -->
                                    <div class="form-group col-md-4">
                                        <label for="lin_number">LIN #:</label>
                                        <input type="text"
                                            class="form-control  @error('lin_number') is-invalid @enderror"
                                            id="lin_number" name="lin_number" placeholder="LIN"
                                            value="{{ isset($companyData) ? $companyData->lin_number : old('lin_number') }}">
                                        <div id="linError" class="text-dark" style="display: none;">Invalid LIN
                                            format. correct format: L1234567</div>
                                            @error('lin_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                    </div>

                                    <!-- TAN -->
                                    <div class="form-group col-md-4">
                                        <label for="tan">TAN:</label>
                                        <input type="text"
                                            class="form-control  @error('tan') is-invalid @enderror" id="tan"
                                            name="tan" placeholder="TAN"
                                            value="{{ isset($companyData) ? $companyData->tan : old('tan') }}">
                                        <div id="tanError" class="text-dark" style="display: none;">Invalid TAN
                                            format. correct format: ABCD12345E</div>
                                            @error('tan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                    </div>

                                    <!-- COI Date -->
                                    <div class="form-group col-md-4">
                                        <label for="incorporation_date">Incorporation Date:</label>
                                        <input type="date"
                                            class="form-control  @error('incorporation_date') is-invalid @enderror"
                                            id="incorporation_date" name="incorporation_date"
                                            value="{{ isset($companyData) ? $companyData->incorporation_date : old('incorporation_date') }}">
                                            @error('incorporation_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Commencement Date -->
                                    <div class="form-group col-md-4">
                                        <label for="commencement_date">Commencement Date:</label>
                                        <input type="date"
                                            class="form-control  @error('commencement_date') is-invalid @enderror"
                                            id="commencement_date" name="commencement_date"
                                            value="{{ isset($companyData) ? $companyData->commencement_date : old('commencement_date') }}">
                                            @error('commencement_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Agreement Effective Date -->
                                    <!-- <div class="form-group col-md-4">
                                        <label for="agreement_date">Agreement Effective Date:</label>
                                        <input type="date"
                                            class="form-control  @error('agreement_date') is-invalid @enderror"
                                            id="agreement_date" name="agreement_date"
                                            value="{{ isset($companyData) ? $companyData->entity_name : old('agreement_date') }}">
                                    </div> -->

                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_reg_office_address">Entity Registered Address:</label>
                                        <textarea class="form-control @error('entity_reg_office_address') is-invalid @enderror"
                                            id="entity_reg_office_address" name="entity_reg_office_address"
                                            placeholder="Entity Registered Office Address"
                                            rows="2">{{ isset($companyData) ? $companyData->entity_reg_office_address : old('entity_reg_office_address') }}</textarea>
                                            @error('entity_reg_office_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>











                                    <!-- Director Name -->

                                </div>

                                <!-- Submit Button -->
                                <button class="btn btn-primary bg-secondary" type="submit">Submit</button>
                                <button type="button" onclick="window.history.back();" class="btn btn-danger">Cancel</button>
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
