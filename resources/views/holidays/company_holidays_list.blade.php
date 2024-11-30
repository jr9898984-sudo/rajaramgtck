<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Company Holidays list</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                    <form action="{{ '/company-holidays' }}" method="get" class="mr-3 position-relative">

                                <div class="form-row">

                                <div class="form-group col-md-4">
                                            <label for="company_id">Select Group :</label>
                                            <select id="company_id" name="company_id" class="form-control">
                                                <option value="">Select Group name</option>
                                                @foreach ($companies as $company)
                                                    <option value="{{ $company->company_id }}" 
                                                            @if(request()->get('company_id') == $company->company_id) selected @endif>
                                                        {{ $company->company_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                    <!-- Entity Name -->
                                    <div class="form-group col-md-4">
                                        <label for="company_entity_id">Entity Name:</label>
                                        <select class="form-control @error('company_entity_id') is-invalid @enderror" id="company_entity_id" name="company_entity_id" data-pre-selected="{{ $existingHolidayIds->company_entity_id ?? '' }}" required disabled>
                                            <option value="">Select entity</option>
                                            @if(isset($entities))
                                                @foreach($entities as $entity)
                                                    <option value="{{ old('company_entity_id', $entity->company_entity_id) }}" {{ (isset($existingHolidayIds) && $existingHolidayIds->company_entity_id == $entity->company_entity_id) ? 'selected' : '' }}>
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
                                        <select class="form-control @error('company_branch_id') is-invalid @enderror" id="company_branch_id" name="company_branch_id" data-pre-selected="{{ $existingHolidayIds->company_branch_id ?? '' }}" required disabled>
                                            <option value="">Select branch</option>
                                            @if(isset($branches))
                                                @foreach($branches as $branch)
                                                    <option value="{{ old('company_branch_id', $branch->company_branch_id) }}" {{ (isset($existingHolidayIds) && $existingHolidayIds->company_branch_id == $branch->company_branch_id) ? 'selected' : '' }}>
                                                        {{ $branch->branch_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('company_branch_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    </div>

                                    <div class="form-group mb-0">
                                        <button class="btn btn-primary" type="submit">Search</button>
                                    </div>
                                </form>

                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ route('company-holidays.create') }}">
                                            Add Holidays
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Branch Name</th>
                                            <th scope="col">Holiday</th>
                                            <th scope="col" class="text-center" >Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($holiday as $holidays)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $holidays->branch_name }}</td>
                                                <td>{{ $holidays->holiday_name }}</td>
                                                <td></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
