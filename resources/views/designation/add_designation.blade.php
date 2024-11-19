<div class="wrapper">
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
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">{{ isset($edit) ? "Edit designation" : "Add New designation" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                      
                            <div class="new-user-info">
                                <form action=" {{ route('designations.store')  }}" method="post">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}"> 
                                    <input type="hidden" name="designation_id" value="{{ isset($designations) ? $designations->designation_id : '0' }}">
                            <div class="row">
                                        
                            <div class="form-group col-md-4">
                                        <label for="company_id">Group Name <span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('company_id') is-invalid @enderror" id="company_id" name="company_id" required>
                                            <option value="">Select Group Name</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ old('company_id', $company->company_id) }}" {{ (isset($designations) && $designations->company_id == $company->company_id) ? 'selected' : '' }}>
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
                                        <label for="company_entity_id">Entity Name<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('company_entity_id') is-invalid @enderror" id="company_entity_id" name="company_entity_id" data-pre-selected="{{ $designations->company_entity_id ?? '' }}" required disabled>
                                            <option value="">Select entity</option>
                                            @if(isset($entities))
                                                @foreach($entities as $entity)
                                                    <option value="{{ old('company_entity_id', $entity->company_entity_id) }}" {{ (isset($designations) && $designations->company_entity_id == $entity->company_entity_id) ? 'selected' : '' }}>
                                                        {{ $entity->entity_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('company_entity_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Branch Name -->
                                    <div class="form-group col-md-4">
                                        <label for="company_branch_id">Branch Name<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('company_branch_id') is-invalid @enderror" id="company_branch_id" name="company_branch_id" data-pre-selected="{{ $designations->company_branch_id ?? '' }}" required disabled>
                                            <option value="">Select branch</option>
                                            @if(isset($branches))
                                                @foreach($branches as $branch)
                                                    <option value="{{ old('company_branch_id', $branch->company_branch_id) }}" {{ (isset($designations) && $designations->company_branch_id == $branch->company_branch_id) ? 'selected' : '' }}>
                                                        {{ $branch->branch_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('company_branch_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="" for="designation_name">Designation Name<span class="requiredClass">*</span>:</label>
                                        <input type="text"
                                            class="form-control @error('designation_name') is-invalid @enderror"
                                            id="designation_name" name="designation_name" placeholder="Designation  Name"
                                            value="{{ isset($designations) ? $designations->designation_name : old('designation_name') }}"  >
                                           
                                    </div>

                                            
                                            <div class="col-md-12 ">
                                                <button type="submit" class="btn btn-primary">{{ isset($edit) ? "Update" : "Save" }}</button>
                                                <button type="button" onclick="window.history.go(-1); return false;" class="btn btn-secondary">Cancel</button>
                                            </div>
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
