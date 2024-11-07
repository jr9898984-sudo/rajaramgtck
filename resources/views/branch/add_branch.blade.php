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
                                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">

                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                            <label for="company_id">Group of Companies:</label>
                            <select class="form-control @error('company_id') is-invalid @enderror" id="company_id" name="company_id" required>
                                <option value="">Select Group of Companies</option>
                                @foreach ($companies as $company)
                                    <option value="{{ old('company_id', $company->company_id) }}" {{ (isset($branchData) && $branchData->company_id == $company->company_id) ? 'selected' : '' }}>
                                        {{ $company->company_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Entity Name -->
                        <div class="form-group col-md-4">
                            <label for="company_entity_id">Entity Name:</label>
                            <select class="form-control @error('company_entity_id') is-invalid @enderror" id="company_entity_id" name="company_entity_id" data-pre-selected="{{ $branchData->company_entity_id ?? '' }}" required>
                                <option value="">Select entity</option>
                                @if(isset($entities))
                                    @foreach($entities as $entity)
                                        <option value="{{ old('company_entity_id', $entity->company_entity_id) }}" {{ (isset($branchData) && $branchData->company_entity_id == $entity->company_entity_id) ? 'selected' : '' }}>
                                            {{ $entity->entity_name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('company_entity_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="form-group col-md-4">
                                        <label class="" for="location_code">Location Code:</label>
                                        <input type="text"
                                            class="form-control @error('location_code') is-invalid @enderror"
                                            id="location_code" name="location_code"
                                            value="{{ isset($branchData) ? $branchData->location_code : old('location_code')}}"
                                            placeholder="Location Code">
                                            @error('location_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    

                                   
                                    

                                    <!-- Branch Name -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_name">Branch Name:</label>
                                        <input type="text"
                                            class="form-control @error('branch_name') is-invalid @enderror"
                                            id="branch_name" name="branch_name" placeholder="Branch Name"
                                            value="{{ isset($branchData) ? $branchData->branch_name : old('branch_name')}}">
                                            @error('branch_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Branch Code -->
                                    <!-- <div class="form-group col-md-4">
                                        <label class="" for="branch_code">Branch Code:</label>
                                        <input type="text"
                                            class="form-control @error('branch_code') is-invalid @enderror"
                                            id="branch_code" name="branch_code" placeholder="Branch Code"
                                            value="{{ isset($branchData) ? $branchData->branch_code : old('branch_code')}}">
                                            @error('branch_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> -->

                                    <!-- Branch State -->
                                     <!-- <div class="form-group col-md-4">
                                     <label class="required" for="branch_state_id">Branch State:</label>
                                     <select class="form-control @error('branch_state_id') is-invalid @enderror" id="branch_state_id" name="branch_state_id">
                                      <option value="">Select State</option>
                                           @foreach ($states as $state)
                                             <option value="{{ $state->state_id }}" {{ old('branch_state_id') == $state->state_id ? 'selected' : '' }}>
                                                          {{ $state->state_name }}
                                              </option>
                                          @endforeach
                                     </select>
                                  </div> -->
                                  <div class="form-group col-md-4">
                                        <label class="required" for="branch_state_id"> State:</label>
                                        <select class="form-control @error('branch_state_id') is-invalid @enderror"
                                            id="branch_state_id" name="branch_state_id">
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state_id }}"
                                                    {{(isset($branchData) && $branchData->branch_state_id == $state->state_id) || old('branch_state_id') == $state->state_id ? 'selected' : '' }}>
                                                    {{ $state->state_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('branch_state_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                        <div class="form-group col-md-4">
                                        <label class="required" for="branch_city_id">Branch City:</label>
                                <select class="form-control @error('branch_city_id') is-invalid @enderror" id="branch_city_id" name="branch_city_id">
                                    <option value="">Select City</option>
                                    @if(isset($cities))
                                @foreach ($cities as $city)
                                    <!-- <option value="{{ $city->city_id }}" {{ old('branch_city_id') == $city->city_id ? 'selected' : '' }}>
                                    {{ $city->city_name }}
                                </option> -->
                                                        <option value="{{ $city->id }}" 
                                    {{ $city->id == $branchData->branch_city_id ? 'selected' : '' }}>
                                    {{ $city->city_name }}
                                </option>
                                @endforeach
                                @endif
                            </select>
                            @error('branch_city_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Branch Address -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_address">Branch Address:</label>
                                        <input type="text"
                                            class="form-control @error('branch_address') is-invalid @enderror"
                                            id="branch_address" name="branch_address" placeholder="Branch Address"
                                            value="{{ isset($branchData) ? $branchData->branch_address : old('branch_address')}}">
                                            @error('branch_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <!-- <div class="form-group col-md-4">
                                      <label class="required" for="branch_category_id">Branch Category:</label>
                                     <select class="form-control @error('branch_category_id') is-invalid @enderror" id="branch_category_id" name="branch_category_id">
                                      <option value="">Select branch category</option>
                                       @foreach ($servicetype as $service_type)
                                    <option value="{{ $service_type->service_type_id  }}" {{ old('branch_category_id') == $service_type->service_type_id ? 'selected' : '' }} >
                                     {{ $service_type->service_type_name }}
                                       </option>
                                @endforeach
                                </select>
                                </div> -->
                                <div class="form-group col-md-4">
                                        <label class="required" for="branch_category_id">Branch Category:</label>
                                        <select class="form-control @error('branch_category_id') is-invalid @enderror"
                                            id="branch_category_id" name="branch_category_id" >
                                            <option value="">Select branch category</option>
                                            @foreach ($servicetype as $service_type)
                                            <option value="{{ $service_type->service_type_id }}"
                                                {{ (isset($branchData) && old('branch_category_id', $branchData->branch_category_id) == $service_type->service_type_id ? 'selected' : '') }}>
                                                {{ $service_type->service_type_name }}
                                            </option>

                                            @endforeach
                                        </select>
                                        @error('branch_category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <!-- Commencement Date -->
                                    <div class="form-group col-md-4">
                                        <label for="commencement_date">Commencement Date:</label>
                                        <input type="date"
                                            class="form-control @error('commencement_date') is-invalid @enderror"
                                            id="commencement_date" name="commencement_date" placeholder="Branch Address"
                                            value="{{ isset($branchData) ? $branchData->commencement_date : old('commencement_date')}}">
                                            @error('commencement_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <!-- <div class="form-group col-md-4">
                                        <label for="no_of_on_roll_employees">Number of On-roll emplpyees:</label>
                                        <input type="number"
                                            class="form-control @error('no_of_on_roll_employees') is-invalid @enderror"
                                            id="no_of_on_roll_employees" name="no_of_on_roll_employees" placeholder="Number of On-roll emplpyees"
                                            value="{{ isset($branchData) ? $branchData->no_of_on_roll_employees : old('no_of_on_roll_employees')}}">
                                            @error('no_of_on_roll_employees')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="form-group col-md-4">
                                        <label for="no_of_off_roll_employees">Number of Off-roll emplpyees:</label>
                                        <input type="number"
                                            class="form-control @error('no_of_off_roll_employees') is-invalid @enderror"
                                            id="no_of_off_roll_employees" name="no_of_off_roll_employees" placeholder="Number of Off-roll emplpyees"
                                            value="{{ isset($branchData) ? $branchData->no_of_off_roll_employees : old('no_of_off_roll_employees')}}">
                                            @error('no_of_off_roll_employees')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> -->
                                    


                                </div>

                                <!-- Submit Button -->
                                <button class="btn btn-secondary"
                                    type="submit">{{isset($edit) ? "Update" : "Save"}}</button>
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
    $(document).ready(function () {

        @if (!isset($edit))
            $('#company_id').change();
            $('#branch_state').change();
        @endif





    });
</script>
