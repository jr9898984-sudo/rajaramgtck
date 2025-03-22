<div class="container-fluid vh-100 p-4">
    <div class="card shadow-lg border-0 rounded-lg">
        <div class="card-header">
            <h4 class="card-title">Edit Salary Details</h4>
        </div>

        <div class="card-body">
                @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

            <form action="{{ route('salary.update', ['pay_reg_id' => $payRegister->pay_reg_id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <!-- Employee ID (Read-Only) -->
                    <div class="form-floating col-md-4 mb-3">
                        <input type="text" 
                            id="employee_id" 
                            class="form-control" 
                            name="employee_id" 
                            value="{{ $payRegister->employee_id }}" 
                            readonly>
                        <label for="employee_id" class="ps-4">Employee ID <span class="requiredClass">*</span></label>
                    </div>

                    <!-- Month (Read-Only) -->
                    <div class="form-floating col-md-4 mb-3">
                        <input type="month" 
                            class="form-control @error('monthly_start_date') is-invalid @enderror"
                            id="monthly_start_date"
                            name="monthly_start_date"
                            value="{{ old('monthly_start_date', $payRegister->monthly_start_date ?? '') }}" 
                            placeholder="Month"
                            readonly>
                        <label for="monthly_start_date" class="ps-4">Month <span class="requiredClass">*</span></label>

                        @error('monthly_start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Salary Details -->
                    @foreach($salaryDetails as $key => $value)
                        <div class="form-floating col-md-4 mb-3">
                            <input type="text"
                                class="form-control @error('emp_details.'.$key) is-invalid @enderror" 
                                name="emp_details[{{ $key }}]"
                                value="{{ old('emp_details.'.$key, $value) }}" 
                                placeholder="{{ ucwords(str_replace('_', ' ', $key)) }}"
                                {{ $key === 'BRANCH_CODE' ? 'readonly' : '' }}>
                            <label for="emp_details[{{ $key }}]" class="ps-4">{{ ucwords(str_replace('_', ' ', $key)) }}</label>

                            @error('emp_details.'.$key)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                </div>

                <div class="form-group text-center mt-4">
                    <button class="btn btn-primary" type="submit">Update</button>
                    <a href="{{ route('salary.showPayRegForm') }}" class="btn btn-danger">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/payroll.js') }}"></script>
<script src="{{ asset('assets/js/branch-code.js') }}"></script>

@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif
