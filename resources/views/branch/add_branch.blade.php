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
                                @if(isset($edit))
                                    <input type="hidden" name="branch_entity_id" value="{{ isset($branchData) ? $branchData->branch_entity_id : '' }}">
                                @endif


                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                                    <label class="required" for="company_id">Group Name<span class="requiredClass">*</span>:</label>
                                    <select class="form-control @error('company_id') is-invalid @enderror" name="company_id" id="company_id">
                                        <option value="">Select Group Name</option>
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->company_id }}"
                                                @if(isset($edit))
                                                    {{-- If we're editing, check if the branchData exists and matches or if the old value matches --}}
                                                    {{ $branchData->company_id == $company->company_id || old('company_id') == $company->company_id ? 'selected' : '' }}
                                                @else
                                                    {{-- If we're not editing, check if the company_id is in the request or if the old value matches --}}
                                                    {{ request('company_id') == $company->company_id || old('company_id') == $company->company_id ? 'selected' : '' }}
                                                @endif
                                            >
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
                                    <label for="company_entity_id">Entity Name<span class="requiredClass">*</span>:</label>
                                    <select class="form-control @error('company_entity_id') is-invalid @enderror" id="company_entity_id" name="company_entity_id" data-pre-selected="{{ $branchData->company_entity_id ?? '' }}" required>
                                      
                                    </select>
                                    @error('company_entity_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-4">
                                    <label class="" for="location_code">Location Code<span class="requiredClass">*</span>:</label>
                                    <input type="text"
                                        class="form-control @error('location_code') is-invalid @enderror"
                                        id="location_code" name="location_code"
                                        value="{{ isset($branchData) ? $branchData->location_code : old('location_code')}}"
                                        placeholder="Location Code" maxlength="6" minlength="6" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        @error('location_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                    
                                    <!-- Branch Name -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_name">Branch Name<span class="requiredClass">*</span>:</label>
                                        <input type="text"
                                            class="form-control @error('branch_name') is-invalid @enderror"
                                            id="branch_name" name="branch_name" placeholder="Branch Name"
                                            value="{{ isset($branchData) ? $branchData->branch_name : old('branch_name')}}">
                                            @error('branch_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                  <div class="form-group col-md-4">
                                        <label class="required" for="branch_state_id">Branch State<span class="requiredClass">*</span>:</label>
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
                                        <label class="required" for="branch_city_id">Branch City<span class="requiredClass">*</span>:</label>
                                                <select class="form-control @error('branch_city_id') is-invalid @enderror" id="branch_city_id" name="branch_city_id">
                                                    <option value="">Select City</option>
                                                    @if(isset($cities))
                                                @foreach ($cities as $city)
                                                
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
                                        <label class="" for="branch_address">Branch Address<span class="requiredClass">*</span>:</label>
                                        <input type="text"
                                            class="form-control @error('branch_address') is-invalid @enderror"
                                            id="branch_address" name="branch_address" placeholder="Branch Address"
                                            value="{{ isset($branchData) ? $branchData->branch_address : old('branch_address')}}">
                                            @error('branch_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_category_id">Branch Category<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('branch_category_id') is-invalid @enderror" id="branch_category_id" name="branch_category_id">
                                            <option value="">Select branch category</option>
                                            @foreach ($servicetype as $service_type)
                                                <option value="{{ $service_type->service_type_id }}"
                                                    {{ (old('branch_category_id', $branchData->branch_category_id ?? '') == $service_type->service_type_id ? 'selected' : '') }}>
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
                                        <label for="commencement_date">Commencement Date<span class="requiredClass">*</span>:</label>
                                        <input type="date"
                                            class="form-control @error('commencement_date') is-invalid @enderror"
                                            id="commencement_date" name="commencement_date" placeholder="Branch Address"
                                            value="{{ isset($branchData) ? $branchData->commencement_date : old('commencement_date')}}">
                                            @error('commencement_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                </div>

                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-dark" type="submit">{{ isset($edit) ? "Update" : "Save" }}</button>
                                    <a href="/branch"> <button type="button" class="btn btn-danger">Cancel</button></a>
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
    $(document).ready(function () {

        @if (!isset($edit))
            $('#company_id').change();
            $('#branch_state').change();
        @endif





    });
</script>
