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
                            <h4 class="card-title text-white">{{isset($edit) ? "Edit Branch" : "Add New Branch"}}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{'/branch'}}" method="post">
                                <!-- CSRF Token -->
                                @csrf

                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="company_id">Company List:</label>
                                        <select class="form-control @error('company_id') is-invalid @enderror"
                                            id="company_id" name="company_id">
                                            <option value="">Select company</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->company_id }}" {{ isset($branchData) && $branchData->company_id == $company->company_id ? 'selected' : old('company_entity_id') }}>
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="company_entity_id">Entity Name:</label>
                                        <select class="form-control @error('company_entity_id') is-invalid @enderror"
                                            id="company_entity_id" name="company_entity_id">
                                            <option value="">Select Entity</option>
                                            @if(isset($entities))
                                                @foreach($entities as $entity)
                                                    <option value="{{$entity->company_entity_id}}" {{ $entity->company_entity_id == $branchData->company_entity_id ? 'Selected' : ''}}>
                                                        {{$entity->entity_name}}</option>
                                                @endforeach
                                            @endif
                                            <!-- AJAX populated options will appear here -->

                                        </select>
                                    </div>

                                    <!-- Registered Office Address -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="registered_office_address">Registered Office
                                            Address:</label>
                                        <input type="text"
                                            class="form-control @error('registered_office_address') is-invalid @enderror"
                                            id="registered_office_address" name="registered_office_address"
                                            placeholder="Registered Office Address"
                                            value="{{ isset($branchData) ? $branchData->registered_office_address : old('registered_office_address')}}">
                                    </div>

                                    <!-- Branch Name -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_name">Branch Name:</label>
                                        <input type="text"
                                            class="form-control @error('branch_name') is-invalid @enderror"
                                            id="branch_name" name="branch_name" placeholder="Branch Name"
                                            value="{{ isset($branchData) ? $branchData->branch_name : old('branch_name')}}">
                                    </div>

                                    <!-- Branch Code -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_code">Branch Code:</label>
                                        <input type="text"
                                            class="form-control @error('branch_code') is-invalid @enderror"
                                            id="branch_code" name="branch_code" placeholder="Branch Code"
                                            value="{{ isset($branchData) ? $branchData->branch_code : old('branch_code')}}">
                                    </div>




                                    <!-- Branch State -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_state">Branch State:</label>
                                        <select class="form-control @error('branch_state') is-invalid @enderror"
                                            id="branch_state" name="branch_state">
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state_id }}" {{ old('branch_state') == $state->state_id || (isset($branchData) && $branchData->branch_state == $state->state_id) ? 'selected' : '' }}>
                                                    {{ $state->state_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_city">Branch City:</label>
                                        <select class="form-control @error('branch_city') is-invalid @enderror"
                                            id="branch_city" name="branch_city">
                                            <option value="">Select City</option>
                                            @if (isset($cities))
                                            @foreach ($cities as $city )
                                            <option value="{{ $city->id }}" {{  (isset($branchData) && $branchData->branch_city == $city->id) ? 'selected' : '' }}>
                                                    {{ $city->city_name }}
                                                </option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>

                                    <!-- Branch Address -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_address">Branch Address:</label>
                                        <input type="text"
                                            class="form-control @error('branch_address') is-invalid @enderror"
                                            id="branch_address" name="branch_address" placeholder="Branch Address"
                                            value="{{ isset($branchData) ? $branchData->branch_address : old('branch_address')}}">
                                    </div>

                                    <!-- Number of States -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="number_of_states">Number of States:</label>
                                        <input type="number"
                                            class="form-control @error('number_of_states') is-invalid @enderror"
                                            id="number_of_states" name="number_of_states" placeholder="Number of States"
                                            value="{{ isset($branchData) ? $branchData->number_of_states : old('number_of_states')}}">
                                    </div>

                                    <!-- Number of Branch Offices -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="number_of_branch_offices">Number of Branch
                                            Offices:</label>
                                        <input type="number"
                                            class="form-control @error('number_of_branch_offices') is-invalid @enderror"
                                            id="number_of_branch_offices" name="number_of_branch_offices"
                                            value="{{ isset($branchData) ? $branchData->number_of_branch_offices : old('number_of_branch_offices')}}"
                                            placeholder="Number of Branch Offices">
                                    </div>

                                    <!-- GST Number -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="gst_number">GST Number:</label>
                                        <input type="text"
                                            class="form-control @error('gst_number') is-invalid @enderror"
                                            id="gst_number" name="gst_number" placeholder="GST Number"
                                            value="{{isset($branchData) ? $branchData->gst_number : old('gst_number')}}">
                                        <div id="gstError" class="text-dark" style="display: none;">Invalid GST Number
                                            format. The correct format is: 22AAAAA0000A1Z1</div>
                                    </div>

                                    <!-- PF Code Number -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="pf_code_number">PF Code Number:</label>
                                        <input type="text"
                                            class="form-control @error('pf_code_number') is-invalid @enderror"
                                            id="pf_code_number" name="pf_code_number" placeholder="PF Code Number"
                                            value="{{isset($branchData) ? $branchData->pf_code_number : old('pf_code_number')}}">
                                        <div id="pfCodeError" class="text-dark" style="display: none;">Invalid PF Code
                                            format. It should be in the format: AAABC1234567X1 or similar</div>
                                    </div>

                                    <!-- PAN -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="pan">PAN:</label>
                                        <input type="text" class="form-control @error('pan') is-invalid @enderror"
                                            id="pan" name="pan" placeholder="PAN" maxlength="10"
                                            value="{{ isset($branchData) ? $branchData->pan : old('pan')}}">
                                        <div id="panError" class="text-dark" style="display: none;">Invalid PAN format.
                                            It should be in the format: ABCDE1234F</div>
                                    </div>

                                    <!-- LIN -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="lin_number">LIN #:</label>
                                        <input type="text"
                                            class="form-control @error('lin_number') is-invalid @enderror"
                                            id="lin_number" name="lin_number" placeholder="LIN"
                                            value="{{ isset($branchData) ? $branchData->lin_number : old('lin_number')}}">
                                        <div id="linError" class="text-dark" style="display: none;">Invalid LIN format.
                                            It should be in the format: L1234567</div>
                                    </div>

                                    <!-- TAN -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="tan">TAN:</label>
                                        <input type="text" class="form-control @error('tan') is-invalid @enderror"
                                            id="tan" name="tan" placeholder="TAN"
                                            value="{{ isset($branchData) ? $branchData->tan : old('tan')}}">
                                        <div id="tanError" class="text-dark" style="display: none;">Invalid TAN format.
                                            It should be in the format: ABCD12345E</div>
                                    </div>

                                    <!-- Incorporation Date -->
                                    <div class="form-group col-md-4">
                                        <label for="incorporation_date">Incorporation Date:</label>
                                        <input type="date"
                                            class="form-control @error('incorporation_date') is-invalid @enderror"
                                            id="incorporation_date" name="incorporation_date"
                                            value="{{ isset($branchData) ? $branchData->incorporation_date : old('incorporation_date')}}">
                                    </div>

                                    <!-- Commencement Date -->
                                    <div class="form-group col-md-4">
                                        <label for="commencement_date">Commencement Date:</label>
                                        <input type="date"
                                            class="form-control @error('commencement_date') is-invalid @enderror"
                                            id="commencement_date" name="commencement_date"
                                            value="{{ isset($branchData) ? $branchData->commencement_date : old('commencement_date')}}">
                                    </div>

                                    <!-- No. of Employees -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_employees">No. of Employees:</label>
                                        <input type="number"
                                            class="form-control @error('number_of_employees') is-invalid @enderror"
                                            id="number_of_employees" name="number_of_employees"
                                            value="{{ isset($branchData) ? $branchData->number_of_employees : old('number_of_employees')}}"
                                            placeholder="No. of Employees">
                                    </div>

                                    <!-- Number of Contractors -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_contractors">Number of Contractors:</label>
                                        <input type="number"
                                            class="form-control @error('number_of_contractors') is-invalid @enderror"
                                            id="number_of_contractors" name="number_of_contractors"
                                            value="{{ isset($branchData) ? $branchData->number_of_contractors : old('number_of_contractors')}}"
                                            placeholder="Number of Contractors">
                                    </div>

                                    <!-- Number of Contract Employees -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_contract_employees">Number of Contract Employees:</label>
                                        <input type="number"
                                            class="form-control @error('number_of_contract_employees') is-invalid @enderror"
                                            id="number_of_contract_employees" name="number_of_contract_employees"
                                            value="{{ isset($branchData) ? $branchData->number_of_contract_employees : old('number_of_contract_employees')}}"
                                            placeholder="Number of Contract Employees">
                                    </div>

                                    <!-- Location Code -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="location_code">Location Code:</label>
                                        <input type="text"
                                            class="form-control @error('location_code') is-invalid @enderror"
                                            id="location_code" name="location_code"
                                            value="{{ isset($branchData) ? $branchData->location_code : old('location_code')}}"
                                            placeholder="Location Code">
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button class="btn btn-secondary"
                                    type="submit">{{isset($edit) ? "Update" : "Save"}}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {

        @if (!isset($edit))
            $('#company_id').change();
            $('#branch_state').change();
        @endif





    });
</script>
