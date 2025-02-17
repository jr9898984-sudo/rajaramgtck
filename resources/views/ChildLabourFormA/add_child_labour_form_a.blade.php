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
        <div class="row justify-content-center">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">
                            {{ isset($childLabour) ? 'Edit Child Labour' : 'Add Child Labour' }}
                        </h4>
                    </div>

                    <div class="card-body">
                        <div class="new-user-info">
                            <form id="childLabourForm" action="{{ isset($childLabour) ? route('child_labour.storeOrUpdate', $childLabour->id) : route('child_labour.storeOrUpdate') }}" method="POST" novalidate>
                                @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                
                                @if(isset($childLabour))
                                    <input type="hidden" name="id" value="{{ $childLabour->id }}">
                                @endif

                                <div class="row">
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="" >Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company" class="ps-4">Group Name<span class="requiredClass">*</span></label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="" class="ps-4">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity" class="ps-4">Entity Name<span class="requiredClass">*</span></label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch" class="ps-4">Branch Name<span class="requiredClass">*</span></label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch_code" name="branch_code" class="form-control @error('branch_code') is-invalid @enderror">
                                            <option value="">Select Branch Code</option>
                                            <option value="{{ old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($childLabour->branch_code) ? $childLabour->branch_code : '')) }}"
                                            {{ (old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($childLabour->branch_code) ? $childLabour->branch_code : '')) == (isset($childLabour->branch_code) ? $childLabour->branch_code : '')) ? 'selected' : '' }}>
                                            {{ isset($childLabour->branch_code) ? $childLabour->branch_code : 'Select Branch Code' }}
                                        </option>

                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch_code" class="ps-4">Branch Code<span class="requiredClass">*</span></label>
                                        @error('branch_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                
                               
                                    <!-- Month Year -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="month" class="form-control @error('month_year') is-invalid @enderror" 
                                            id="month_year" 
                                            name="month_year" 
                                            value="{{ old('month_year', $childLabour->month_year ?? '') }}" 
                                            required>
                                            <label for="month_year" class="ps-4">Select Month <span class="requiredClass">*</span></label>

                                        @error('month_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Name of the Child -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('child_name') is-invalid @enderror" id="child_name" name="child_name" value="{{ old('child_name', $childLabour->child_name ?? '') }}" placeholder="Name of the Child"  required>
                                        <label for="child_name" class="ps-4">Name of the Child<span class="requiredClass">*</span> </label>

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
                                        <label for="date_of_birth" class="ps-4">Date of Birth<span class="requiredClass">*</span> </label>

                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <textarea class="form-control @error('permanent_address') is-invalid @enderror" 
                                                id="permanent_address" name="permanent_address" 
                                                placeholder="Permanent Address" style="height: 50px;">{{ old('permanent_address', $childLabour->permanent_address ?? '') }}</textarea>
                                        
                                        <label for="permanent_address" class="ps-4">Permanent Address</label>

                                        @error('permanent_address')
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
                                            value="{{ old('date_of_joining', \Carbon\Carbon::parse($childLabour->date_of_joining ?? '')->format('Y-m-d')) }}">
                                        <label for="date_of_joining" class="ps-4">Date of Joining in the Establishment<span class="requiredClass">*</span></label>

                                        @error('date_of_joining')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Daily Hours of Work -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('daily_hours_of_work') is-invalid @enderror" id="daily_hours_of_work" name="daily_hours_of_work" value="{{ old('daily_hours_of_work', $childLabour->daily_hours_of_work ?? '') }}" placeholder="Daily Work Hours">
                                      
                                        <label for="daily_hours_of_work" class="ps-4">Daily Hours of Work</label>

                                        @error('daily_hours_of_work')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                               
                                    <!-- Nature of Work -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('nature_of_work') is-invalid @enderror" id="nature_of_work" name="nature_of_work" value="{{ old('nature_of_work', $childLabour->nature_of_work ?? '') }}" placeholder="Nature of Work">
                                        <label for="nature_of_work" class="ps-4">Nature of Work Employed</label>

                                        @error('nature_of_work')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Intervals of Rest -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('intervals_of_rest') is-invalid @enderror" id="intervals_of_rest" name="intervals_of_rest" value="{{ old('intervals_of_rest', $childLabour->intervals_of_rest ?? '') }}" placeholder="Intervals of Rest">
                                        <label for="intervals_of_rest" class="ps-4">Intervals of Rest</label>

                                        @error('intervals_of_rest')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Wages Paid -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('wages_paid') is-invalid @enderror" id="wages_paid" name="wages_paid" value="{{ old('wages_paid', $childLabour->wages_paid ?? '') }}" placeholder="Wages Paid">
                                       
                                        <label for="wages_paid" class="ps-4">Wages Paid</label>

                                        @error('wages_paid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                         

                                    <!-- Remarks -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" value="{{ old('remarks', $childLabour->remarks ?? '') }}" placeholder="Remarks">
                                      
                                        <label for="remarks" class="ps-4">Remarks</label>

                                        @error('remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group col-md-12 text-center">
                                    <button class="btn btn-primary bg-dark" type="submit">
                                        {{ isset($edit) ? 'Update' : 'Submit' }}
                                    </button>
                                    <a href="/child-labour" class="btn btn-danger">Cancel</a>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('company.select_company_details')
<style>
.requiredClass{
    color: red;
}
</style>

<script src="{{ asset('assets/js/branch-code.js') }}"></script>
