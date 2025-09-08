<div class="content-page">
  <div class="container-fluid">
    <h3 class="mt-3">Payroll - By Month</h3>
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <form method="GET" action="{{ route('payroll-by-month.index') }}" class="row g-3 align-items-end mb-3">
      <input type="hidden" name="branch_id" value="{{ $branchId }}" />
      <div class="col-md-2">
        <label class="form-label">Month</label>
        <input type="number" name="month" min="1" max="12" class="form-control" value="{{ $month }}" />
      </div>
      <div class="col-md-2">
        <label class="form-label">Year</label>
        <input type="number" name="year" min="2000" class="form-control" value="{{ $year }}" />
      </div>
      <div class="col-md-2">
        <label class="form-label d-block">&nbsp;</label>
        <button class="btn btn-primary w-100">Filter</button>
      </div>
    </form>
  @include('PayRegister.pay_register_View_All_pop_up')

  <div class="card">
      <div class="card-header">Payroll Records - {{ $formattedMonth }}</div>
      <div class="card-body table-responsive">
        <table class="table table-striped table-bordered table-sm" data-datatable id="branchPayrollMonthTable" style="font-size:12px; min-width:1200px;">
          <thead class="table-light">
            <tr>
              <th class="text-center">Sno</th>
              <th class="text-center">Employee Id</th>
              <th>Employee Name</th>
              <th class="text-center">Gross Salary</th>
              <th class="text-center">Deduction</th>
              <th class="text-center">Net Salary</th>
              <th class="text-center">Date of Payment</th>
              <th class="text-center">Pay Reg ID</th>
              <th class="text-center">View</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rows as $idx => $r)
              @php
                $gross = $r->EARNED_WAGES_TOTAL ?? 0;
                $deduction = $r->DEDUCTIONS_TOTAL ?? 0;
                $net = $r->NET_PAYABLE ?? 0;
              @endphp
              <tr>
                <td class="text-center">{{ $idx+1 }}</td>
                <td class="text-center">{{ $r->employee_company_id }}</td>
                <td>{{ $r->employee_name }}</td>
                <td class="text-center">₹{{ number_format($gross) }}</td>
                <td class="text-center">₹{{ number_format($deduction) }}</td>
                <td class="text-center">₹{{ number_format($net) }}</td>
                <td class="text-center">{{ $r->DATE_OF_PAYMENT ? \Carbon\Carbon::parse($r->DATE_OF_PAYMENT)->format('d M, Y') : '-' }}</td>
                <td class="text-center">{{ $r->pay_reg_id }}</td>
                <td class="text-center">
                  <button type="button" class="btn btn-info btn-sm view-payroll-btn" data-pay_reg_id="{{ $r->pay_reg_id }}">View</button>
                </td>
              </tr>
            @empty
              <tr><td colspan="9" class="text-center">No payroll records for this month.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  document.body.addEventListener('click', function(e){
    const btn = e.target.closest('.view-payroll-btn');
    if(!btn) return;
    const id = btn.getAttribute('data-pay_reg_id');
    if(!id) return;
    fetch(`/getEmployeeDetails/${id}`)
      .then(r=> r.ok ? r.json() : Promise.reject())
      .then(data => {
          const head = document.getElementById('viewAllModalLabel');
          if(head) head.innerHTML = `Salary Slip - <strong>${data.employee_id ?? ''}</strong>`;

          // Period & company
          const periodEl = document.getElementById('salarySlipPeriod');
          const companyEl = document.getElementById('salarySlipCompany');
          if(periodEl){
            const payDate = data.DATE_OF_PAYMENT ? new Date(data.DATE_OF_PAYMENT) : null;
            const monthYear = payDate ? payDate.toLocaleDateString(undefined,{month:'long', year:'numeric'}) : '';
            periodEl.textContent = monthYear ? `(${monthYear})` : '';
          }
          if(companyEl){ companyEl.textContent = data.branch_name || 'GreenTick HR'; }

          // Lists
          const earningsList = document.getElementById('earningsList');
          const deductionsList = document.getElementById('deductionsList');
          const otherInfoGrid = document.getElementById('otherInfoGrid');
          const netPayValue = document.getElementById('netPayValue');
          if(netPayValue) netPayValue.textContent = '₹'+Number(data.NET_PAYABLE||0).toLocaleString(undefined,{minimumFractionDigits:2});

          const earningsMap = {
            BASIC: 'Basic', DA_VDA:'DA VDA', H_R_A:'HRA', CONV:'Conv', ATTENDANCE_BONUS:'Attendance Bonus', N_F_H:'NFH', SUBSISTENCE_ALLOWANCE:'Subsistence Allowance', SPECIAL_ALLOWANCE:'Spl All', O_T_AMOUNT:'OT', MATERNITY_BENEFIT:'Maternity Benefit', MEDICAL_ALLOW:'Medical Allow', OTHERS:'Others', HRA_ARREARS:'HRA Arrears', EARNED_WAGES_TOTAL:'Earned Wages Total'
          };
          const deductionMap = {
            P_F:'PF', P_T:'PT', SOCIETY:'Society', INSURANCE:'Insurance', E_S_I:'ESI', T_D_S:'TDS', SAL_ADV:'Sal Adv', DAMAGES_LOSS:'Damages Loss', OTHER_DEDUCTION:'Other Deduction', FINES:'Fines', DEDUCTIONS_TOTAL:'Deductions Total', UNPAID_L_W_F:'Unpaid LWF'
          };
          const otherInfoMap = {
            WAGE_DUE:'Wage Due', WAGES_ARREARS:'Wages Arrears', O_T_ARREARS:'OT Arrears', SAL_ADV_DATE:'Sal Adv Date', EARNED_CASHLESS_FORWARD:'Earned Cashless Forward', MODE_OF_PAYMENT:'Mode of Payment', DATE_OF_PAYMENT:'Date of Payment', UNPAID_ACCUMULATIONS:'Unpaid Accumulations', GRATUITY_NOMINEE_NAME:'Gratuity Nominee Name', GRATUITY_AMOUNT:'Gratuity Amount', REMARKS:'Remarks', COMP_OFF_REMUNERATION:'Comp Off Remuneration', TOTAL_DUE:'Total Due'
          };

          const formatVal = v => {
            if(v === null || v === undefined || v === '') return '—';
            if(!isNaN(Number(v))) return Number(v).toLocaleString(undefined,{minimumFractionDigits: (String(v).includes('.')?2:2)});
            return v;
          };

          if(earningsList){
            earningsList.innerHTML = Object.entries(earningsMap).map(([k,label]) => `<li class="flex justify-between"><span>${label}:</span><span>${formatVal(data[k])}</span></li>`).join('');
          }
          if(deductionsList){
            deductionsList.innerHTML = Object.entries(deductionMap).map(([k,label]) => `<li class="flex justify-between"><span>${label}:</span><span>${formatVal(data[k])}</span></li>`).join('');
          }
          if(otherInfoGrid){
            otherInfoGrid.innerHTML = Object.entries(otherInfoMap).map(([k,label]) => `<p><strong>${label}:</strong> ${formatVal(data[k])}</p>`).join('');
          }

          if(window.showBsModal) { window.showBsModal('#viewAllModal'); }
          else { const m = document.getElementById('viewAllModal'); if(m){ new bootstrap.Modal(m).show(); } }
      })
      .catch(()=> alert('Failed to load payroll details'));
  });
});
</script>
@endpush
