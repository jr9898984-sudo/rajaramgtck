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

                                    <div class="form-group col-md-4">
                                        <label class="" for="location_code">Location Code:</label>
                                        <input type="text"
                                            class="form-control @error('location_code') is-invalid @enderror"
                                            id="location_code" name="location_code"
                                            value="{{ isset($branchData) ? $branchData->location_code : old('location_code')}}"
                                            placeholder="Location Code">
                                    </div>


                                    <!-- Branch State -->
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

                                   <div class="form-group col-md-4">
                                <label class="required" for="branch_city">Branch City:</label>
                        <select class="form-control @error('branch_city') is-invalid @enderror" id="branch_city" name="branch_city" required>
                            <option value="">Select City</option>
                            @if(isset($cities))
                           @foreach ($cities as $city)
                              <option value="{{ $city->city_id }}" {{ old('branch_city') == $city->city_id ? 'selected' : '' }}>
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

                                   
                                    <div class="form-group col-md-4">
                                      <label class="required" for="entity_category">Entity Category:</label>
                                     <select class="form-control @error('entity_category') is-invalid @enderror" id="entity_category" name="entity_category">
                                      <option value="">Select entity category</option>
                                       @foreach ($business_category as $category_name)
                                    <option >
                                     {{ $category_name->category_name }}
                                       </option>
                                @endforeach
                                </select>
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
