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
                            <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit ChildLabour" : "Add ChildLabour" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="childLabourForm"  action="{{ isset($childLabour) ? route('child_labour.storeOrUpdate', $childLabour->id) : route('child_labour.storeOrUpdate') }}" method="POST" novalidate>
                                @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                
                                @if(isset($childLabour))
                                    <input type="hidden" name="id" value="{{ $childLabour->id }}">
                                @endif

                                <div class="row">
                                    <x-company_hierarchy_dropdown
                                        label="Group Names"
                                        name="companySelect"
                                        :options="$companies"
                                        valueKey="company_id"
                                        displayKey="company_name"
                                        defaultOption="Select Group Name"
                                        colSize="4"
                                        :oldName="old('company_id', $childLabour->company_id ?? '')" 
                                        :preselect="old('company_id', $_GET['companySelect'] ?? $childLabour->company_id ?? '')"   
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Entity Names"
                                        name="entitySelect"
                                        :options="[]" 
                                        valueKey="company_entity_id"
                                        displayKey="entity_name"
                                        defaultOption="Select Entity Name"
                                        :disabled="true"
                                        :oldName="old('company_entity_id', $childLabour->company_entity_id ?? '')" 
                                        :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $childLabour->company_entity_id ?? '')"  
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Branch Names"
                                        name="branchSelect"
                                        :options="[]"  
                                        valueKey="company_branch_id"
                                        displayKey="branch_name"
                                        defaultOption="Select Branch Name"
                                        :disabled="true"
                                        :oldName="old('branch_entity_id', $childLabour->branch_entity_id ?? '')" 
                                        :preselect="old('branch_entity_id', $_GET['branchSelect'] ?? $childLabour->branch_entity_id ?? '')" 
                                    />

                                    <div class="form-group col-md-4">
                                        <label for="month_year">Select Month <span class="requiredClass">*</span>:</label>
                                        <input type="month" class="form-control @error('month_year') is-invalid @enderror" 
                                            id="month_year" 
                                            name="month_year" 
                                            value="{{ old('month_year', $childLabour->month_year ?? '') }}" 
                                            required>
                                        @error('month_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <!-- New Form Fields -->
                                    <div class="form-group col-md-4">
                                        <label for="child_name">Name of the Child <span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('child_name') is-invalid @enderror" id="child_name" name="child_name" value="{{ old('child_name', $childLabour->child_name ?? '') }}" placeholder="Name of the Child" required>
                                        @error('child_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="father_name">Father’s Name <span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('father_name') is-invalid @enderror" id="father_name" name="father_name" value="{{ old('father_name', $childLabour->father_name ?? '') }}" placeholder="Father’s Name" required>
                                        @error('father_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="date_of_birth">Date of Birth <span class="requiredClass">*</span>:</label>
                                        <input 
                                            type="date" 
                                            class="form-control @error('date_of_birth') is-invalid @enderror" 
                                            id="date_of_birth" 
                                            name="date_of_birth" 
                                            value="{{ old('date_of_birth', \Carbon\Carbon::parse($childLabour->date_of_birth ?? '')->format('Y-m-d')) }}" 
                                            max="{{ date('Y-m-d') }}" 
                                            required
                                        >
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>




                                    <div class="form-group col-md-4">
                                        <label for="date_of_joining">Date of Joining in the Establishment:</label>
                                        <input 
                                            type="date" 
                                            class="form-control @error('date_of_joining') is-invalid @enderror" 
                                            id="date_of_joining" 
                                            name="date_of_joining" 
                                            value="{{ old('date_of_joining', \Carbon\Carbon::parse($childLabour->date_of_joining ?? '')->format('Y-m-d')) }}"
                                        >
                                        @error('date_of_joining')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="form-group col-md-4">
                                        <label for="daily_hours_of_work">Daily Hours of Work:</label>
                                        <input type="text" class="form-control @error('daily_hours_of_work') is-invalid @enderror" id="daily_hours_of_work" name="daily_hours_of_work" value="{{ old('daily_hours_of_work', $childLabour->daily_hours_of_work ?? '') }}" placeholder="Daily Work Hours">
                                        @error('daily_hours_of_work')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="nature_of_work">Nature of Work Employed:</label>
                                        <input type="text" class="form-control @error('nature_of_work') is-invalid @enderror" id="nature_of_work" name="nature_of_work" value="{{ old('nature_of_work', $childLabour->nature_of_work ?? '') }}" placeholder="Nature of Work">
                                        @error('nature_of_work')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="intervals_of_rest">Intervals of Rest:</label>
                                        <input type="text" class="form-control @error('intervals_of_rest') is-invalid @enderror" id="intervals_of_rest" name="intervals_of_rest" value="{{ old('intervals_of_rest', $childLabour->intervals_of_rest ?? '') }}" placeholder="Intervals of Rest">
                                        @error('intervals_of_rest')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="wages_paid">Wages Paid:</label>
                                        <input type="text" class="form-control @error('wages_paid') is-invalid @enderror" id="wages_paid" name="wages_paid" value="{{ old('wages_paid', $childLabour->wages_paid ?? '') }}" placeholder="Wages Paid">
                                        @error('wages_paid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="remarks">Remarks:</label>
                                        <input type="text" class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" value="{{ old('remarks', $childLabour->remarks ?? '') }}" placeholder="Remarks" required>
                                        @error('remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="permanent_address">Permanent Address:</label>
                                        <textarea class="form-control @error('permanent_address') is-invalid @enderror" id="permanent_address" name="permanent_address" placeholder="Permanent Address">{{ old('permanent_address', $childLabour->permanent_address ?? '') }}</textarea>
                                        @error('permanent_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="form-group col-md-12 text-center ">
                                    <button class="btn btn-primary bg-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                    <a href="{{ route('child_labour.index') }}"> <button type="button" class="btn btn-danger">Cancel</button></a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
