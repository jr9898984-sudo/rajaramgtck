<div class="content-page">
  <div class="container-fluid">
    <h3 class="mt-3">Payroll - By Employee</h3>
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @php $hasEmployee = isset($employee) && $employee; @endphp
    <form method="GET" action="{{ route('payroll-by-employee.index') }}" class="row g-3 align-items-end mb-3">
      <input type="hidden" name="branch_id" value="{{ $branchId }}" />
      <input type="hidden" name="employee_id" id="employeeIdHidden" value="{{ $hasEmployee ? $employee->employee_id : '' }}" />
      <div class="col-md-6">
        <label class="form-label">Select Employee</label>
        <select id="employeeSelect" class="form-select">
          <option value="">-- Choose Employee --</option>
          @foreach($employeesList as $e)
            <option value="{{ $e->employee_id }}" @if($hasEmployee && $e->employee_id==$employee->employee_id) selected @endif>{{ $e->employee_company_id }} - {{ $e->employee_name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label d-block">&nbsp;</label>
        <button class="btn btn-primary w-100">Show Payroll</button>
      </div>
      <div class="col-md-4">
        <label class="form-label d-block">&nbsp;</label>
       
      </div>
      
    </form>
    <script>document.getElementById('employeeSelect')?.addEventListener('change',e=>{document.getElementById('employeeIdHidden').value=e.target.value;});</script>

    @if(!$hasEmployee)
      <div class="alert alert-info">Select an employee to view payroll.</div>
    @endif

    @if($hasEmployee)
      <div class="card mb-3">
        <div class="card-header">Payroll Details</div>
        <div class="card-body table-responsive">
          <table class="table table-striped table-bordered table-sm" data-datatable id="employeePayrollTable" style="font-size:12px; min-width:1000px;">
            <thead class="table-light">
              <tr>
                <th class="text-center">Sno</th>
                <th class="text-center">Pay Reg ID</th>
                <th class="text-center">Sub ID</th>
                <th class="text-center">Gross Salary</th>
                <th class="text-center">Deduction</th>
                <th class="text-center">Net Salary</th>
                <th class="text-center">Start Date</th>
                <th class="text-center">End Date</th>
              </tr>
            </thead>
            <tbody>
              @forelse($records as $i => $r)
                @php $gross = $r->EARNED_WAGES_TOTAL ?? 0; $deduction = $r->DEDUCTIONS_TOTAL ?? 0; $net = $r->NET_PAYABLE ?? 0; @endphp
                <tr>
                  <td class="text-center">{{ $i+1 }}</td>
                  <td class="text-center">{{ $r->pay_reg_id }}</td>
                  <td class="text-center">{{ $r->id ?? '' }}</td>
                  <td class="text-center">₹{{ number_format($gross) }}</td>
                  <td class="text-center">₹{{ number_format($deduction) }}</td>
                  <td class="text-center">₹{{ number_format($net) }}</td>
                  <td class="text-center">{{ $r->monthly_start_date }}</td>
                  <td class="text-center">{{ $r->monthly_end_date }}</td>
                </tr>
              @empty
                <tr><td colspan="8" class="text-center">No payroll records found for this employee.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @endif
  </div>
</div>
