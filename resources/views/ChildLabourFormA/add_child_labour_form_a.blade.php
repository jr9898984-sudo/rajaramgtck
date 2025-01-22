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
        <div class="row justify-conten                           <div class="col-sm-12">
                    <div class="card shadow-lg border-0 rounded-lg mt-5">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">
                                {{ isset($childLabour) ? 'Edit ChildLabour ' : 'Add ChildLabour '}}
                            </h4>
                        </div>

                    <div class="card-body ">
                        <div class="new-user-info">
                            <form id="childLabourForm"  action="{{ isset($childLabour) ? route('child_labour.storeOrUpdate', $childLabour->id) : route('child_labour.storeOrUpdate') }}" method="POST" novalidate>
                                @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                
                                @if(isset($childLabour))
                                    <input type="hidden" name="id" value="{{ $childLabour->id }}">
                                @endif

                                <div class="row">
                                    <!-- Group Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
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
                                    </div>



                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            id="entitySelect"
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
                                    </div>

                                    <!-- Branch Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                        id="branchSelect"
   
                                        label="Branch Names"
                                            name="branchSelect"
                                            :options="[]"  
                                            valueKey="company_branch_id"
                                            displayKey="branch_name"
                                            defaultOption="Select Branch Name"
                                            :disabled="true"
                                            :oldName="old('company_branch_id', $childLabour->company_branch_id ?? '')" 
                                            :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $childLabour->company_branch_id ?? '')"
                                        />
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Month Year -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="month" class="form-control @error('month_year') is-invalid @enderror" 
                                            id="month_year" 
                                            name="month_year" 
                                            value="{{ old('month_year', $childLabour->month_year ?? '') }}" 
                                            required>
                                            <label for="month_year" class="ps-4">Select Month </label>

                                        @error('month_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Name of the Child -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('child_name') is-invalid @enderror" id="child_name" name="child_name" value="{{ old('child_name', $childLabour->child_name ?? '') }}" placeholder="Name of the Child" required>
                                        <label for="child_name" class="ps-4">Name of the Child </label>

                                        @error('child_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Father's Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('father_name') is-invalid @enderror" id="father_name" name="father_name" value="{{ old('father_name', $childLabour->father_name ?? '') }}" placeholder="Father’s Name" required>
                                        <label for="father_name" class="ps-4">Father’s Name </label>

                                        @error('father_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Date of Birth -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input 
                                            type="date" 
                                            class="form-control @error('date_of_birth') is-invalid @enderror" 
                                            id="date_of_birth" 
                                            name="date_of_birth" 
                                            value="{{ old('date_of_birth', \Carbon\Carbon::parse($childLabour->date_of_birth ?? '')->format('Y-m-d')) }}" 
                                            max="{{ date('Y-m-d') }}" 
                                            required
                                        >
                                        <label for="date_of_birth" class="ps-4">Date of Birth </label>

                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Date of Joining -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input 
                                            type="date" 
                                            class="form-control @error('date_of_joining') is-invalid @enderror" 
                                            id="date_of_joining" 
                                            name="date_of_joining" 
                                            value="{{ old('date_of_joining', \Carbon\Carbon::parse($childLabour->date_of_joining ?? '')->format('Y-m-d')) }}"
                                        >
                                        <label for="date_of_joining" class="ps-4">Date of Joining in the Establishment:</label>

                                        @error('date_of_joining')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Daily Hours of Work -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('daily_hours_of_work') is-invalid @enderror" id="daily_hours_of_work" name="daily_hours_of_work" value="{{ old('daily_hours_of_work', $childLabour->daily_hours_of_work ?? '') }}" placeholder="Daily Work Hours">
                                      
                                        <label for="daily_hours_of_work" class="ps-4">Daily Hours of Work:</label>

                                        @error('daily_hours_of_work')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Nature of Work -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('nature_of_work') is-invalid @enderror" id="nature_of_work" name="nature_of_work" value="{{ old('nature_of_work', $childLabour->nature_of_work ?? '') }}" placeholder="Nature of Work">
                                        <label for="nature_of_work" class="ps-4">Nature of Work Employed:</label>

                                        @error('nature_of_work')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Intervals of Rest -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('intervals_of_rest') is-invalid @enderror" id="intervals_of_rest" name="intervals_of_rest" value="{{ old('intervals_of_rest', $childLabour->intervals_of_rest ?? '') }}" placeholder="Intervals of Rest">
                                        <label for="intervals_of_rest" class="ps-4">Intervals of Rest:</label>

                                        @error('intervals_of_rest')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Wages Paid -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('wages_paid') is-invalid @enderror" id="wages_paid" name="wages_paid" value="{{ old('wages_paid', $childLabour->wages_paid ?? '') }}" placeholder="Wages Paid">
                                       
                                        <label for="wages_paid" class="ps-4">Wages Paid:</label>

                                        @error('wages_paid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Remarks -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" value="{{ old('remarks', $childLabour->remarks ?? '') }}" placeholder="Remarks">
                                      
                                        <label for="remarks" class="ps-4">Remarks:</label>

                                        @error('remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                 
                                        <div class="form-group col-md-12 text-center">
                                        <button class="btn btn-primary bg-dark" type="submit">
                                            {{ isset($edit) ? 'Update' : 'Save' }}
                                        </button>
                                        <a href="/child-labour" class="btn btn-danger">Cancel</a>
                                    </div>
                              </button>
                             </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@if(isset($companies) && !empty($companies))
        <script>
            const companyData = @json($companies);
        </script>
    @endif
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
