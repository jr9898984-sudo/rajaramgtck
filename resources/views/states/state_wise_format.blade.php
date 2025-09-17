    <div class="row">
        <!-- State Dropdown -->
        <div class="form-floating col-md-3 mb-3">
            <select class="form-control @error('state') is-invalid @enderror" id="state" name="state" onchange="populateCompanyDropdown()">
                <option value="">Select State</option>
                <!-- State options populated by JavaScript -->
            </select>
            <label for="state" class="ps-4">Select State<span class="requiredClass">*</span></label>
            @error('state')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Company Dropdown -->
        <div class="form-floating col-md-3 mb-3">
            <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                <option value="">Select Group</option>
                <!-- Company options populated by JavaScript -->
            </select>
            <label for="company" class="ps-4">Group Name</label>
            @error('company')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Entity Dropdown -->
        <div class="form-floating col-md-3 mb-3">
            <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                <option value="">Select Entity</option>
                <!-- Entity options populated by JavaScript -->
            </select>
            <label for="entity" class="ps-4">Entity Name</label>
            @error('entity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Branch Dropdown -->
        <div class="form-floating col-md-3 mb-3">
            <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                <option value="">Select Branch</option>
                <!-- Branch options populated by JavaScript -->
            </select>
            <label for="branch" class="ps-4">Branch Name</label>
            @error('branch')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button & List All -->
         @if(!isset($showSearch) || $showSearch)
        <div class="form-floating col-md-12 mb-3 d-flex align-items-center">
            <button type="submit" class="btn btn-primary me-2 mt-2">Search</button>

            @if(request()->has('entity'))
            <a href="javascript:history.back()" class="btn btn-dark mt-2">Back</a>
            @endif
        </div>
        @endif
    </div>
    @include('states.select_state_wise_company_details')

