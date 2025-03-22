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
                             Edit Attendance Register
                            </h4>
                        </div>

                    <div class="card-body b">
                        <div class="new-user-info">
                        <form action="{{ route('atten-reg-update', $attendance->attendance_reg_id) }}" method="POST" onsubmit="return validateHDAndPayableDays()">
                                @csrf
                                @method('PUT')

                                
                                <div class="row">
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control" id="employee_id" value="{{ $employee->employee_id ?? 'N/A' }}" readonly>
                                        <label for="employee_id" class="ps-4">Employee ID</label>
                                    </div>

                                    @foreach($empDetails as $key => $value)
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control emp-detail-input"
                                                id="{{ $key }}" name="emp_details[{{ $key }}]" 
                                                value="{{ old("emp_details.$key", $value) }}" 
                                                placeholder="{{ ucfirst(str_replace('_', ' ', $key)) }}"
                                                {{ $key === 'BRANCH_CODE' ? 'readonly' : '' }} required>

                                            <label for="{{ $key }}" class="ps-4">{{ ucfirst(str_replace('_', ' ', $key)) }} <span class="requiredClass">*</span></label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="text-center mt-3">
                                    <button type="submit" class="btn btn-success">Update</button>
                                    <a href="{{ url('/attendance-month') }}" class="btn btn-secondary">Cancel</a>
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
let selectedCompanyId = @json(old('company',isset($advance) ? $advance->company_id : '',));
let selectedEntityId = @json(old('entity', isset($advance) ? $advance->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($advance) ? $advance->branch_entity_id : ''));


</script>
   
    
    @include('company.select_company_details')
