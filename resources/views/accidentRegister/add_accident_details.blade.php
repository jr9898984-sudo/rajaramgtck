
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
            <div class="card shadow-lg border-0 rounded-lg mt-5">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">
                                {{ isset($advance) ? 'Edit Accident Register ' : 'Add Accident Register '}}
                            </h4>
                        </div>

                    <div class="card-body b">
                        <div class="new-user-info">
                        <form id="leaveForm"  action="{{ isset($accident) ? route('accident-report.storeOrUpdate', $accident->accident_id) : route('accident-report.storeOrUpdate') }}" method="POST" novalidate>
                        @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                @if(isset($edit))
                                    <input type="hidden" name="accident_id" value="{{isset($accident) ? $accident->accident_id : '' }}">
                                @endif

                                <div class="row">
                               
                               
                                    <!-- Company Dropdown -->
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
                                            <option value="{{ old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($accident->branch_code) ? $accident->branch_code : '')) }}"
                                            {{ (old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($accident->branch_code) ? $accident->branch_code : '')) == (isset($accident->branch_code) ? $accident->branch_code : '')) ? 'selected' : '' }}>
                                            {{ isset($accident->branch_code) ? $accident->branch_code : 'Select Branch Code' }}
                                        </option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch_code" class="ps-4">Branch Code<span class="requiredClass">*</span></label>
                                        @error('branch_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> 
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($accident->employee_personal_idid) ? $accidentemployee_personal_idid : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($accident->employee_personal_id) ? $accident->employee_personal_id : '')) == (isset($accident->employee_personal_id) ? $accident->employee_personal_id : '')) ? 'selected' : '' }}>
                                            <label for="employee_id"></label>
                                            {{ isset($accident->employee_id) ? $accident->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                        <label for="employee_id" class="ps-4">Employee ID<span class="requiredClass">*</span></label>
                                    </div>


                                    <div class="form-floating col-md-4 mb-3">
                                            <input type="date" class="form-control" id="date_of_notice" name="date_of_notice" value="{{ old('date_of_notice', $accident->date_of_notice ?? '') }}">
                                            <label for="date_of_notice" class="ps-4">Date of Notice</label>
                                        </div>

                                        <!-- Time of Notice -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="time" class="form-control" id="time_of_notice" name="time_of_notice" value="{{ old('time_of_notice', $accident->time_of_notice ?? '') }}">
                                            <label for="time_of_notice" class="ps-4">Time of Notice</label>
                                        </div>

                                        <!-- Insurance No -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="insurance_no" name="insurance_no" placeholder="Insurance No" value="{{ old('insurance_no', $accident->insurance_no ?? '') }}">
                                            <label for="insurance_no" class="ps-4">Insurance No</label>
                                        </div>

                                        <!-- Cause of Injury -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="cause_of_injury" name="cause_of_injury" placeholder="Describe the cause of injury" value="{{ old('cause_of_injury', $accident->cause_of_injury ?? '') }}">
                                            <label for="cause_of_injury" class="ps-4">Cause of Injury</label>
                                        </div>

                                        <!-- Nature of Injury -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="nature_of_injury" name="nature_of_injury" placeholder="Describe the nature of injury" value="{{ old('nature_of_injury', $accident->nature_of_injury ?? '') }}">
                                            <label for="nature_of_injury" class="ps-4">Nature of Injury</label>
                                        </div>

                                        <!-- Date of Injury -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="date" class="form-control" id="date_of_injury" name="date_of_injury" value="{{ old('date_of_injury', $accident->date_of_injury ?? '') }}">
                                            <label for="date_of_injury" class="ps-4">Date of Injury</label>
                                        </div>

                                        <!-- Time of Injury -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="time" class="form-control" id="time_of_injury" name="time_of_injury" value="{{ old('time_of_injury', $accident->time_of_injury ?? '') }}">
                                            <label for="time_of_injury" class="ps-4">Time of Injury</label>
                                        </div>

                                        <!-- Place of Injury -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="place_of_injury" name="place_of_injury" placeholder="Place of Injury" value="{{ old('place_of_injury', $accident->place_of_injury ?? '') }}">
                                            <label for="place_of_injury" class="ps-4">Place of Injury</label>
                                        </div>

                                        <!-- Activity at Time of Accident -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="activity_at_time_of_accident" name="activity_at_time_of_accident" placeholder="Describe the activity at the time of accident" value="{{ old('activity_at_time_of_accident', $accident->activity_at_time_of_accident ?? '') }}">
                                            <label for="activity_at_time_of_accident" class="ps-4">Activity at Time of Accident</label>
                                        </div>

                                        <!-- Person Giving Notice -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="person_giving_notice" name="person_giving_notice" placeholder="Name, Occupation, Address" value="{{ old('person_giving_notice', $accident->person_giving_notice ?? '') }}">
                                            <label for="person_giving_notice" class="ps-4">Person Giving Notice (Name, Occupation, Address)</label>
                                        </div>


                                        <!-- Entry by -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="person_entry_in_accident_book" name="person_entry_in_accident_book" placeholder="Signature and Designation" value="{{ old('person_entry_in_accident_book', $accident->person_entry_in_accident_book ?? '') }}">
                                            <label for="person_entry_in_accident_book" class="ps-4">The Name and Designation of Person Who Entry to Accident Book</label>
                                        </div>

                                        <!-- Witness 1 -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="witness_one" name="witness_one" placeholder="Name, Address, Occupation" value="{{ old('witness_one', $accident->witness_one ?? '') }}">
                                            <label for="witness_one" class="ps-4">Witness 1 (Name, Address, Occupation)</label>
                                        </div>

                                        <!-- Witness 2 -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="witness_two" name="witness_two" placeholder="Name, Address, Occupation" value="{{ old('witness_two', $accident->witness_two ?? '') }}">
                                            <label for="witness_two" class="ps-4">Witness 2 (Name, Address, Occupation)</label>
                                        </div>

                                        <!-- Remarks -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control" id="remarks" name="remarks" placeholder="Additional remarks" value="{{ old('remarks', $accident->remarks ?? '') }}">
                                            <label for="remarks" class="ps-4">Remarks</label>
                                        </div>
                                   
                                    

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                
                                <div class="form-group col-md-12 text-center ">
                                        <button class="btn btn-primary bg-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                        <a href="{{ route('accident-report.index') }}"> <button type="button" class="btn btn-danger">Cancel</button></a>
                                    </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.requiredClass{
    color: red;
}
</style>

    <script src="{{ asset('assets/js/payroll.js') }}"></script>
    <script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
    <script src="{{ asset('assets/js/branch-code.js') }}"></script>

    <script>
// Pre-selected values
let selectedCompanyId = @json(old('company',isset($accident) ? $accident->company_id : '',));
let selectedEntityId = @json(old('entity', isset($accident) ? $accident->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($accident) ? $accident->branch_entity_id : ''));


</script>
   
    
    @include('company.select_company_details')




