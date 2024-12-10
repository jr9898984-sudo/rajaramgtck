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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Payroll" : "Add New Payroll" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="leaveForm"  action="{{ isset($payroll) ? route('payroll.storeOrUpdate', $payroll->payroll_id) : route('payroll.storeOrUpdate') }}" method="POST" novalidate>
                                @csrf
                                @if(isset($edit))
                                    <input type="hidden" name="payroll_id" value="{{isset($payroll) ? $payroll->payroll_id : '' }}">
                                @endif

                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="employee_id">Employee ID<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" value="{{ old('employee_id', $leavePolicy->allowed_days_per_year ?? '') }}" placeholder="Enter Employee ID" required>
                                        @error('employee_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="form-group col-md-4">
                                        <label for="payroll_month">Payroll month<span class="requiredClass">*</span>:</label>
                                        <input type="month" class="form-control @error('payroll_month') is-invalid @enderror" id="payroll_month" name="payroll_month" value="{{ old('payroll_month', $leavePolicy->allowed_days_per_year ?? '') }}" placeholder="Enter payroll month" required>
                                        @error('payroll_month')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                             
                                    <div class="form-group col-md-4">
                                        <label for="gross_salary">Gross Salary<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('gross_salary') is-invalid @enderror" id="gross_salary" name="gross_salary" value="{{ old('gross_salary', $leavePolicy->allowed_days_per_year ?? '') }}" placeholder="Enter Gross Salary" required>
                                        @error('gross_salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="deductions">Deductions:</label>
                                        <input type="text" class="form-control @error('deductions') is-invalid @enderror" id="deductions" name="deductions" value="{{ old('deductions', $leavePolicy->allowed_days_per_year ?? '') }}" placeholder="Enter Deductions" required>
                                        @error('deductions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="net_salary">Net Salary<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('net_salary') is-invalid @enderror" id="net_salary" name="net_salary" value="{{ old('net_salary', $leavePolicy->allowed_days_per_year ?? '') }}" placeholder="Enter Net Salary" required>
                                        @error('net_salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="pay_date">Pay Date<span class="requiredClass">*</span>:</label>
                                        <input type="date" class="form-control @error('pay_date') is-invalid @enderror" id="pay_date" name="pay_date" value="{{ old('pay_date', $leavePolicy->allowed_days_per_year ?? '') }}" placeholder="Enter Pay Date" required>
                                        @error('pay_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                <a href="{{ route('payroll.index') }}" class="btn btn-danger">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
