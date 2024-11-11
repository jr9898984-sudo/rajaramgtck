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
                        <div class="card-body bg-primary">
    <div class="new-user-info">
        <form action="{{ '/company-entity' }}" method="post" enctype="multipart/form-data">
            <!-- CSRF Token -->
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="entity_id" value="{{ isset($companyData) ? $companyData->company_entity_id : 0 }}">
            <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">

            <div class="row">
                <!-- Group Name -->
                <div class="form-group col-md-4">
                    <label class="required" for="company_id">Group Name:</label>
                    <select class="form-control  @error('company_id') is-invalid @enderror" name="company_id" id="company_id">
                        <option value="">Select company</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->company_id }}" 
                                {{ isset($companyData) && $companyData->company_id == $company->company_id ? 'selected' : (old('company_id') == $company->company_id ? 'selected' : '') }}>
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
                    <input type="text" class="form-control @error('entity_name') is-invalid @enderror" id="entity_name" name="entity_name" placeholder="Entity Name"
                        value="{{ isset($companyData) ? $companyData->entity_name : old('entity_name') }}">
                    @error('entity_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Entity Type -->
                <div class="form-group col-md-4">
                    <label class="required" for="entity_type_id">Entity Type:</label>
                    <select class="form-control @error('entity_type_id') is-invalid @enderror" id="entity_type_id" name="entity_type_id">
                        <option value="">Select entity type</option>
                        @foreach ($companies_types as $companyType)
                            <option value="{{ $companyType->company_type_id }}" 
                                {{ (isset($companyData) && old('entity_type_id', $companyData->entity_type_id) == $companyType->company_type_id) ? 'selected' : '' }}>
                                {{ $companyType->company_type_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('entity_type_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Registered Address -->
                <div class="form-group col-md-4">
                    <label class="required" for="entity_reg_office_address">Entity Registered Address:</label>
                    <textarea class="form-control @error('entity_reg_office_address') is-invalid @enderror" id="entity_reg_office_address" name="entity_reg_office_address"
                        placeholder="Entity Registered Office Address" rows="1">{{ isset($companyData) ? $companyData->entity_reg_office_address : old('entity_reg_office_address') }}</textarea>
                    @error('entity_reg_office_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- State Selection -->
                <div class="form-group col-md-4">
                    <label class="required" for="entity_state_id">State:</label>
                    <select class="form-control @error('entity_state_id') is-invalid @enderror" id="entity_state_id" name="entity_state_id">
                        <option value="">Select State</option>
                        @foreach ($states as $state)
                            <option value="{{ $state->state_id }}" 
                                {{ (isset($companyData) && $companyData->entity_state_id == $state->state_id) || old('entity_state_id') == $state->state_id ? 'selected' : '' }}>
                                {{ $state->state_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('entity_state_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- City Selection -->
                <div class="form-group col-md-4">
                    <label class="required" for="entity_city_id">City:</label>
                    <select class="form-control @error('entity_city_id') is-invalid @enderror" id="entity_city_id" name="entity_city_id">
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

                <!-- Director Name -->
                <div class="form-group col-md-4">
                    <label for="director_name">Director Name:</label>
                    <input type="text" class="form-control @error('director_name') is-invalid @enderror" id="director_name" name="director_name" placeholder="Director Name"
                        value="{{ isset($companyData) ? $companyData->director_name : old('director_name') }}">
                    @error('director_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- TAN Registration -->
                <div class="form-group col-md-4">
                    <label for="tan_registered">TAN Registered:</label>
                    <select class="form-control" id="tan_registered" name="tan_registered" onchange="toggleTanFields()">
                        <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                        <option value="Yes" {{ isset($companyData) && $companyData->tan_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                        <option value="No" {{ isset($companyData) && $companyData->tan_registered == 'No' ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <!-- TAN Field -->
                <div class="form-group col-md-4" id="tan_field" style="display: {{ isset($companyData) && $companyData->tan_registered == 'Yes' ? 'block' : 'none' }}">
                    <label for="tan">TAN:</label>
                    <input type="text" class="form-control @error('tan') is-invalid @enderror" id="tan" name="tan" placeholder="TAN"
                        value="{{ isset($companyData) ? $companyData->tan : old('tan') }}">
                    <div id="tanError" class="text-dark" style="display: none;">
                        Invalid TAN format. Correct format: ABCD12345E
                    </div>
                    @error('tan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>



                <div class="form-group col-md-4">
                        <label for="lin_registered">LIN Registered:</label>
                        <select class="form-control" id="lin_registered" name="lin_registered" onchange="toggleLinFields()">
                            <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                            <option value="Yes" {{ (isset($companyData) && $companyData->lin_registered == 'Yes') || old('lin_registered') == 'Yes' ? 'selected' : '' }}>Yes</option>
                            <option value="No" {{ (isset($companyData) && $companyData->lin_registered == 'No') || old('lin_registered') == 'No' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <div class="form-group col-md-4" id="lin_number_field" style="display: {{ (isset($companyData) && $companyData->lin_registered == 'Yes') || old('lin_registered') == 'Yes' ? 'block' : 'none' }};">
                        <label for="lin_number">LIN #:</label>
                        <input type="text" class="form-control @error('lin_number') is-invalid @enderror" id="lin_number" name="lin_number" placeholder="LIN" 
                            value="{{ isset($companyData) ? $companyData->lin_number : old('lin_number') }}">
                        <div id="linError" class="text-dark" style="display: none;">
                            Invalid LIN format. Correct format: L1234567
                        </div>
                        @error('lin_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>



                    <!-- GST Registration -->
                    <div class="form-group col-md-4">
                    <label for="gst_registered">GST Registered:</label>
                    <select class="form-control" id="gst_registered" name="gst_registered" onchange="toggleGstFields()">
                        <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                        <option value="Yes" {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                        <option value="No" {{ isset($companyData) && $companyData->gst_registered == 'No' ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <!-- GST Number Field -->
                <div class="form-group col-md-4" id="gst_number_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : 'none' }}">
                    <label for="gst_number">GST Number:</label>
                    <input type="text"  class="form-control @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number" placeholder="GST Number"
                        value="{{ isset($companyData) ? $companyData->gst_number : old('gst_number') }}">
                    @error('gst_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- GST Document Upload -->
                <div class="form-group col-md-4" id="gst_document_field" style="display: {{ isset($companyData) && $companyData->gst_registered == 'Yes' ? 'block' : 'none' }}">
                    <label for="gst_document">Upload GST Document:</label>
                    <input type="file"  class="form-control-file" class="form-control @error('gst_document') is-invalid @enderror" id="gst_document" name="gst_document">
                    @error('gst_document')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- ESIC Registration -->
                <div class="form-group col-md-4">
                    <label for="esic_registered">ESIC Registered:</label>
                    <select class="form-control" id="esic_registered" name="esic_registered" onchange="toggleEsicFields()">
                        <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                        <option value="Yes" {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                        <option value="No" {{ isset($companyData) && $companyData->esic_registered == 'No' ? 'selected' : '' }}>No</option>
                    </select>
                </div>
 
                <!-- ESIC Number Field -->
                <div class="form-group col-md-4" id="esic_number_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : 'none' }}">
                    <label for="esic_number">ESIC Number:</label>
                    <input type="text" class="form-control @error('esic_number') is-invalid @enderror" id="esic_number" name="esic_number" placeholder="ESIC Number"
                        value="{{ isset($companyData) ? $companyData->esic_number : old('esic_number') }}">
                    @error('esic_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- ESIC Document Upload -->
                <div class="form-group col-md-4" id="esic_document_field" style="display: {{ isset($companyData) && $companyData->esic_registered == 'Yes' ? 'block' : 'none' }}">
                    <label for="esic_document">Upload ESIC Document:</label>
                    <input type="file" class="form-control-file"  class="form-control @error('esic_document') is-invalid @enderror" id="esic_document" name="esic_document">
                    @error('esic_document')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>



               <!-- PF Section -->
                        <div class="form-group col-md-4">
                            <label for="pf_registered">PF Code Registered:</label>
                            <select class="form-control" id="pf_registered" name="pf_registered" onchange="togglePfFields()">
                                <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                <option value="Yes" {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ isset($companyData) && $companyData->pf_registered == 'No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-4" id="pf_code_number_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                            <label for="pf_code_number">PF Code Number:</label>
                            <input type="text" class="form-control @error('pf_code_number') is-invalid @enderror" id="pf_code_number" name="pf_code_number" placeholder="PF Code Number"
                                value="{{ isset($companyData) ? $companyData->pf_code_number : old('pf_code_number') }}">
                            <div id="pfCodeError" class="text-dark" style="display: none;">Invalid PF Code format. Correct format: AAABC1234567X1</div>
                            @error('pf_code_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-4" id="pf_file_field" style="display: {{ isset($companyData) && $companyData->pf_registered == 'Yes' ? 'block' : (old('pf_registered') == 'Yes' ? 'block' : 'none') }};">
                            <label for="pf_file">Upload PF Document (PDF/DOC/Images, Max: 2MB)</label>
                            <input type="file" class="form-control-file" id="pf_file" name="pf_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">

                            @if(isset($companyData) && $companyData->pf_file)
                                <div class="mt-2">
                                    <strong>Current PF Document:</strong>
                                    <a href="{{ asset('storage/' . $companyData->pf_file) }}" target="_blank">{{ basename($companyData->pf_file) }}</a>
                                </div>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="pan_registered">PAN Registered:</label>
                            <select class="form-control" id="pan_registered" name="pan_registered">
                                <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                <option value="Yes" {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ isset($companyData) && $companyData->pan_registered == 'No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-4" id="pan_code_number_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                            <label for="pan_code_number">PAN Code Number:</label>
                            <input type="text" class="form-control @error('pan_code_number') is-invalid @enderror" id="pan_code_number" name="pan_code_number" placeholder="PAN Code Number"
                                value="{{ isset($companyData) ? $companyData->pan_code_number : old('pan_code_number') }}">
                            <div id="panCodeError" class="text-dark" style="display: none;">Invalid PAN Code format. Correct format: AAAAA1234A</div>
                            @error('pan_code_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-4" id="pan_file_field" style="display: {{ isset($companyData) && $companyData->pan_registered == 'Yes' ? 'block' : (old('pan_registered') == 'Yes' ? 'block' : 'none') }};">
                            <label for="pan_file">Upload PAN Document (PDF/DOC/Images, Max: 2MB)</label>
                            <input type="file"  class="form-control-file" class="form-control-file" id="pan_file" name="pan_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">

                            @if(isset($companyData) && $companyData->pan_file)
                                <div class="mt-2">
                                    <strong>Current PAN Document:</strong>
                                    <a href="{{ asset('storage/' . $companyData->pan_file) }}" target="_blank">{{ basename($companyData->pan_file) }}</a>
                                </div>
                            @endif
                        </div>

                        <div class="card-body image-thumb" style="display: none;">
                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                @if(isset($companyData['pan_code_number']) && !empty($companyData['pan_code_number']))
                                    <a href="{{ route('downloadEntityPan', ['pan_code_number' => $companyData['pan_code_number']]) }}" target="_blank">
                                        <img src="{{ $pan_doc_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="PAN Image" />
                                        <h5 class="mt-2">
                                            {{ 'pan_' . $companyData['pan_code_number'] }}
                                        </h5>
                                    </a>
                                @endif
                            </div>
                        </div>


                        <!-- Incorporation Registered Dropdown -->
                        <div class="form-group col-md-4">
                            <label for="incorp_registered">Incorporation Registered:</label>
                            <select class="form-control" id="incorp_registered" name="incorp_registered" onchange="toggleIncorpFields()">
                                <option value="" disabled {{ !isset($companyData) ? 'selected' : '' }}>Select an option</option>
                                <option value="Yes" {{ isset($companyData) && $companyData->incorp_registered == 'Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ isset($companyData) && $companyData->incorp_registered == 'No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>

                        <!-- Incorporation Date Field -->
                        <div class="form-group col-md-4" id="incorp_date_field" style="display: {{ isset($companyData) && $companyData->incorp_registered == 'Yes' ? 'block' : (old('incorp_registered') == 'Yes' ? 'block' : 'none') }}">
                            <label for="incorp_date">Incorporation Date:</label>
                            <input type="date" class="form-control @error('incorp_date') is-invalid @enderror" id="incorp_date" name="incorp_date"
                                value="{{ isset($companyData) ? $companyData->incorp_date : old('incorp_date') }}">
                            @error('incorp_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Incorporation Document Upload -->
                        <div class="form-group col-md-4" id="incorp_file_field" style="display: {{ isset($companyData) && $companyData->incorp_registered == 'Yes' ? 'block' : (old('incorp_registered') == 'Yes' ? 'block' : 'none') }}">
                            <label for="incorp_file">Upload Incorporation Document (PDF/DOC/Images, Max: 2MB)</label>
                            <input type="file" class="form-control-file" id="incorp_file" name="incorp_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            
                            @if(isset($companyData) && $companyData->incorp_file)
                                <div class="mt-2">
                                    <strong>Current Incorporation Document:</strong>
                                    <a href="{{ asset('storage/' . $companyData->incorp_file) }}" target="_blank">{{ basename($companyData->incorp_file) }}</a>
                                </div>
                            @endif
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

                    <!-- Number of Directors -->
                    <div class="form-group col-md-4">
                        <label for="no_of_directors">Number of Directors:</label>
                        <input type="number"
                            class="form-control @error('no_of_directors') is-invalid @enderror"
                            id="no_of_directors" name="no_of_directors" placeholder="Number of Directors"
                            value="{{ old('no_of_directors', $companyData->no_of_directors ?? '') }}">
                        @error('no_of_directors')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nature of Work -->
                    <div class="form-group col-md-4">
                        <label for="nature_of_work">Nature of Work:</label>
                        <input type="text"
                            class="form-control @error('nature_of_work') is-invalid @enderror"
                            id="nature_of_work"
                            name="nature_of_work"
                            placeholder="Nature of Work"
                            value="{{ isset($companyData) ? $companyData->nature_of_work : old('nature_of_work') }}">
                        @error('nature_of_work')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                <!-- Submit Button -->
                <div class="form-group col-md-12 text-center">
                        <button class="btn btn-primary bg-secondary" type="submit">Submit</button>
                        <button type="button" onclick="window.history.back();" class="btn btn-danger">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>



                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div><script>
$(document).ready(function() {
    // Apply input masks and convert input to uppercase
    $('#pan_code_number').mask('AAAAA9999A', {
        translation: {
            'A': { pattern: /[A-Za-z]/ },  // Only uppercase letters
            '9': { pattern: /[0-9]/ }      // Only digits
        },
        placeholder: "AAAAA9999A"
    }).on('input', function() {
        this.value = this.value.toUpperCase();  // Convert input to uppercase
    });

    $('#esic_number').mask('99999999999999999', {
        translation: { '9': { pattern: /[0-9]/ } },  // Only digits
        placeholder: "Enter 17-digit ESI number"
    }).on('input', function() {
        this.value = this.value.toUpperCase();  // Optional for numeric fields
    });

    $('#gst_number').mask('99AAAA9999A1Z9', {
        translation: {
            'A': { pattern: /[A-Za-z]/ },  // Letters (both uppercase)
            '9': { pattern: /[0-9]/ }      // Digits (0-9)
        },
        placeholder: "XXAAAA9999A1Z9"
    }).on('input', function() {
        this.value = this.value.toUpperCase();  // Convert input to uppercase
    });

    // Function to toggle the "required" attribute based on selection
    function toggleRequiredField(selectId, fieldId) {
        var selectedValue = $(selectId).val();
        if (selectedValue === 'Yes') {
            $(fieldId).prop('required', true);  // Make the field required
        } else {
            $(fieldId).prop('required', false); // Remove the required attribute
        }
    }

    // Function to toggle visibility of fields based on selection
    function toggleFields(selectId, toggleElementIds) {
        var isRegistered = $(selectId).val() == 'Yes';
        toggleElementIds.forEach(function(id) {
            $(id).toggle(isRegistered);  // Toggle visibility
        });
    }

    // Initialize visibility and required field status based on selected values
    function initializeFieldVisibility() {
        // Toggle visibility of fields based on the registered status
        toggleFields('#tan_registered', ['#tan_field']);
        toggleFields('#gst_registered', ['#gst_number_field', '#gst_document_field']);
        toggleFields('#lin_registered', ['#lin_number_field']);
        toggleFields('#esic_registered', ['#esic_number_field', '#esic_document_field']);
        toggleFields('#pf_registered', ['#pf_code_number_field', '#pf_file_field']);
        toggleFields('#pan_registered', ['#pan_code_number_field', '#pan_file_field']);
        toggleFields('#incorp_registered', ['#incorp_date_field', '#incorp_file_field']);

        // Initialize required fields based on selection
        toggleRequiredField('#gst_registered', '#gst_number');
        toggleRequiredField('#esic_registered', '#esic_number');
        toggleRequiredField('#pf_registered', '#pf_code_number');
        toggleRequiredField('#pan_registered', '#pan_code_number');
    }

    // Trigger the visibility and required field status when the selection changes
    $('#tan_registered, #gst_registered, #lin_registered, #esic_registered, #pf_registered, #pan_registered, #incorp_registered').change(function() {
        initializeFieldVisibility();
    });

    // Initialize visibility and required field status on page load
    initializeFieldVisibility();
});
</script>
