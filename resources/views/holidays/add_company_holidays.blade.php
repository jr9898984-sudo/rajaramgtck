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
                                <h4 class="card-title">{{ isset($edit) ? "Edit Company holidays" : "Add Company holidays" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ route('company-holidays.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}"> 
                                    <div class="row">
                                        
                                        <div class="form-group col-md-4">
                                        <label for="company_id">Group Name:</label>
                                        <select class="form-control @error('company_id') is-invalid @enderror" id="company_id" name="company_id" required>
                                            <option value="">Select Group Name</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ old('company_id', $company->company_id) }}" {{ (isset($allHolidayIds) && $allHolidayIds->company_id == $company->company_id) ? 'selected' : '' }}>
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
                                        <select class="form-control @error('company_entity_id') is-invalid @enderror" id="company_entity_id" name="company_entity_id" data-pre-selected="{{ $allHolidayIds->company_entity_id ?? '' }}" required disabled>
                                            <option value="">Select entity</option>
                                            @if(isset($entities))
                                                @foreach($entities as $entity)
                                                    <option value="{{ old('company_entity_id', $entity->company_entity_id) }}" {{ (isset($allHolidayIds) && $allHolidayIds->company_entity_id == $allHolidayIds->company_entity_id) ? 'selected' : '' }}>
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
                                        <label for="company_branch_id">Branch Name:</label>
                                        <select class="form-control @error('company_branch_id') is-invalid @enderror" id="company_branch_id" name="company_branch_id" data-pre-selected="{{ $allHolidayIds->company_branch_id ?? '' }}" required disabled>
                                            <option value="">Select branch</option>
                                            @if(isset($branches))
                                                @foreach($branches as $branch)
                                                    <option value="{{ old('company_branch_id', $branch->company_branch_id) }}" {{ (isset($allHolidayIds) && $allHolidayIds->company_branch_id == $branch->company_branch_id) ? 'selected' : '' }}>
                                                        {{ $branch->branch_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('company_branch_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col" class="text-center">Holiday</th>
                                            <th scope="col" class="text-center" >Holiday Date</th>
                                            <th scope="col" class="text-center" >CheckBox</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($holiday as $holidays)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $holidays->holiday_name }}</td>
                                                <td>{{ \Carbon\Carbon::parse($holidays->date)->format('d M, Y') }}</td>
                                                <td><input type="checkbox" name="select_row[]" value="{{ $holidays->holiday_id }}" checked></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                                    
                                            <div class="col-md-12 ">
                                                <button type="submit" class="btn btn-primary">{{ isset($edit) ? "Update" : "Save" }}</button>
                                                <button type="button" onclick="window.history.go(-1); return false;" class="btn btn-secondary">Cancel</button>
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
