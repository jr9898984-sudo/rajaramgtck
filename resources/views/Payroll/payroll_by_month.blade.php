<div class="content-page">
    <div class="container-fluid">
        <h3 class="mt-3">Payroll - By Month</h3>
        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>@endif
        <form method="GET" action="{{ route('payroll-by-month.index') }}" class="row g-3 align-items-end mb-3"
            id="attendanceFilterForm">
            <input type="hidden" name="branch_id" value="{{ $branchId }}">
            <input type="hidden" name="month" id="monthField" value="{{ (int) $month }}">
            <input type="hidden" name="year" id="yearField" value="{{ (int) $year }}">
            <div class="col-md-3">
                <label class="form-label">Select Month / Year</label>
                <div class="input-group">
                    <input type="text" id="monthPicker" class="form-control" placeholder="Select month" readonly>
                    <button class="btn btn-outline-secondary" type="button" id="monthPickerBtn" tabindex="-1"
                        aria-label="Open month picker">
                        <i class="fa fa-calendar"></i>
                    </button>
                </div>

            </div>
            <div class="col-md-2">
                <label class="form-label d-block">&nbsp;</label>
                <button class="btn btn-primary">Filter</button>
            </div>
        </form>
        @include('PayRegister.pay_register_View_All_pop_up')
        @if ($rows->isEmpty())
            <div class="alert alert-info">No payroll records for this month.</div>

        @else
                    <div class="card mb-3">
                        <div class="card-header">Summary - {{ $formattedMonth }}</div>
                        <div class="card-body p-2">
                            <div class="row text-center">
                                <div class="col-md-4 col-6 mb-2">
                                    <div class="fw-bold small text-muted">Branch</div>
                                    <div>{{ $rows->first()->branch_name ?? '—' }}</div>
                                </div>
                                <div class="col-md-4 col-6 mb-2">
                                    <div class="fw-bold small text-muted">Headcount (active)</div>
                                    <div>{{ $headcount }}</div>
                                </div>

                                <div class="col-md-4 col-6 mb-2">
                                    <div class="fw-bold small text-muted">Days In Month</div>
                                    <div>{{ $daysInMonth }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">Payroll Records - {{ $formattedMonth }}</div>
                        <div class="card-body table-responsive">
                            <table class="table table-striped table-bordered table-sm" data-datatable id="branchPayrollMonthTable"
                                style="font-size:12px;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">Sno</th>
                                        <th class="text-center">Employee Id</th>
                                        <th>Employee Name</th>
                                        <th class="text-center">Gross Salary</th>
                                        <th class="text-center">Deduction</th>
                                        <th class="text-center">Net Salary</th>
                                        <th class="text-center">Date of Payment</th>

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
                                            <td class="text-center">{{ $idx + 1 }}</td>
                                            <td class="text-center">{{ $r->employee_company_id }}</td>
                                            <td>{{ $r->employee_name }}</td>
                                            <td class="text-center">₹{{ number_format($gross) }}</td>
                                            <td class="text-center">₹{{ number_format($deduction) }}</td>
                                            <td class="text-center">₹{{ number_format($net) }}</td>
                                            <td class="text-center">
                                                {{ $r->DATE_OF_PAYMENT ? \Carbon\Carbon::parse($r->DATE_OF_PAYMENT)->format('d M, Y') : '-' }}
                                            </td>

                                            <td class="text-center">
                                                <button type="button" class="btn btn-info btn-sm view-payroll-btn"
                                                    data-emp_name="{{ $r->employee_name}}"
                                                    data-pay_reg_id="{{ $r->pay_reg_id }}">View</button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">No payroll records for this month.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        @endif

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.body.addEventListener('click', function (e) {
                const btn = e.target.closest('.view-payroll-btn');
                if (!btn) return;
                const id = btn.getAttribute('data-pay_reg_id');
                const emp_name = btn.getAttribute('data-emp_name');
                if (!id) return;
                fetch(`/getEmployeeDetails/${id}`)
                    .then(r => r.ok ? r.json() : Promise.reject())
                    .then(data => {

                        const payDate = data.DATE_OF_PAYMENT ? new Date(data.DATE_OF_PAYMENT) : null;
                        const monthYear = payDate ? payDate.toLocaleDateString(undefined, { month: 'long', year: 'numeric' }) : '';
                        
                        const head = document.getElementById('viewAllModalLabel');
                        if (head) head.innerHTML = `PayRoll Data - <strong>${emp_name}(${data.employee_id ?? ''})(${monthYear?? ''})</strong>`;

                        // Period & company
                        
                        // Lists
                        const earningsList = document.getElementById('earningsList');
                        const deductionsList = document.getElementById('deductionsList');
                        const otherInfoGrid = document.getElementById('otherInfoGrid');
                        const netPayValue = document.getElementById('netPayValue');
                        if (netPayValue) netPayValue.textContent = '₹' + Number(data.NET_PAYABLE || 0).toLocaleString(undefined, { minimumFractionDigits: 2 });

                        const earningsMap = {
                            BASIC: 'Basic', DA_VDA: 'DA VDA', H_R_A: 'HRA', CONV: 'Conv', ATTENDANCE_BONUS: 'Attendance Bonus', N_F_H: 'NFH', SUBSISTENCE_ALLOWANCE: 'Subsistence Allowance', SPECIAL_ALLOWANCE: 'Spl All', O_T_AMOUNT: 'OT', MATERNITY_BENEFIT: 'Maternity Benefit', MEDICAL_ALLOW: 'Medical Allow', OTHERS: 'Others', HRA_ARREARS: 'HRA Arrears', EARNED_WAGES_TOTAL: 'Earned Wages Total'
                        };
                        const deductionMap = {
                            P_F: 'PF', P_T: 'PT', SOCIETY: 'Society', INSURANCE: 'Insurance', E_S_I: 'ESI', T_D_S: 'TDS', SAL_ADV: 'Sal Adv', DAMAGES_LOSS: 'Damages Loss', OTHER_DEDUCTION: 'Other Deduction', FINES: 'Fines', DEDUCTIONS_TOTAL: 'Deductions Total', UNPAID_L_W_F: 'Unpaid LWF'
                        };
                        const otherInfoMap = {
                            WAGE_DUE: 'Wage Due', WAGES_ARREARS: 'Wages Arrears', O_T_ARREARS: 'OT Arrears', SAL_ADV_DATE: 'Sal Adv Date', EARNED_CASHLESS_FORWARD: 'Earned Cashless Forward', MODE_OF_PAYMENT: 'Mode of Payment', DATE_OF_PAYMENT: 'Date of Payment', UNPAID_ACCUMULATIONS: 'Unpaid Accumulations', GRATUITY_NOMINEE_NAME: 'Gratuity Nominee Name', GRATUITY_AMOUNT: 'Gratuity Amount', REMARKS: 'Remarks', COMP_OFF_REMUNERATION: 'Comp Off Remuneration', TOTAL_DUE: 'Total Due'
                        };

                        const formatVal = v => {
                            if (v === null || v === undefined || v === '') return '—';
                            if (!isNaN(Number(v))) return Number(v).toLocaleString(undefined, { minimumFractionDigits: (String(v).includes('.') ? 2 : 2) });
                            return v;
                        };

                        if (earningsList) {
                            earningsList.innerHTML = Object.entries(earningsMap).map(([k, label]) => `<li class="flex justify-between"><span>${label}:</span><span>${formatVal(data[k])}</span></li>`).join('');
                        }
                        if (deductionsList) {
                            deductionsList.innerHTML = Object.entries(deductionMap).map(([k, label]) => `<li class="flex justify-between"><span>${label}:</span><span>${formatVal(data[k])}</span></li>`).join('');
                        }
                        if (otherInfoGrid) {
                            otherInfoGrid.innerHTML = Object.entries(otherInfoMap).map(([k, label]) => `<p><strong>${label}:</strong> ${formatVal(data[k])}</p>`).join('');
                        }

                        if (window.showBsModal) { window.showBsModal('#viewAllModal'); }
                        else { const m = document.getElementById('viewAllModal'); if (m) { new bootstrap.Modal(m).show(); } }
                    })
                    .catch(() => alert('Failed to load payroll details'));
            });
        });
    </script>
@endpush

@push('scripts')
    <script>
        (function initMonthPicker() {
            function start() {
                const monthField = document.getElementById('monthField');
                const yearField = document.getElementById('yearField');
                const pickerEl = document.getElementById('monthPicker');
                const triggerBtn = document.getElementById('monthPickerBtn');
                if (!pickerEl) return;
                const initialYear = parseInt(yearField.value, 10);
                const initialMonth = parseInt(monthField.value, 10); // 1-12
                const initialDateStr = initialYear + '-' + ('0' + initialMonth).slice(-2) + '-01';
                if (window.flatpickr && window.monthSelectPlugin) {
                    // Boundaries: allow ANY past month up to (and including) previous month; disable current & future
                    const now = new Date();
                    const prevMonthFirst = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                    const prevMonthLast = new Date(now.getFullYear(), now.getMonth(), 0); // last day of previous month
                    const requested = new Date(initialYear, initialMonth - 1, 1);
                    let defaultDate = requested <= prevMonthLast ? requested : prevMonthFirst;
                    if (requested > prevMonthLast) defaultDate = prevMonthFirst; // clamp if user tampered
                    window._branchMonthPickerInstance = flatpickr(pickerEl, {
                        plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: 'Y-m', altFormat: 'F Y' })],
                        allowInput: false,
                        defaultDate: defaultDate,
                        maxDate: prevMonthLast, // only block current/future
                        clickOpens: true,
                        onOpen: function () { pickerEl.blur(); },
                        onChange: function (selectedDates, dateStr) {
                            if (dateStr) {
                                const parts = dateStr.split('-');
                                if (parts.length === 2) {
                                    yearField.value = parts[0];
                                    monthField.value = parseInt(parts[1], 10);
                                }
                            }
                        }
                    });
                    // Sync hidden fields to chosen (clamped) default date
                    yearField.value = defaultDate.getFullYear();
                    monthField.value = defaultDate.getMonth() + 1; // 1-12
                    if (triggerBtn) {
                        triggerBtn.addEventListener('click', function () {
                            if (window._branchMonthPickerInstance) { window._branchMonthPickerInstance.open(); }
                        });
                    }
                } else {
                    // Retry shortly if flatpickr not yet loaded
                    if (!window._monthPickerRetry) { window._monthPickerRetry = 0; }
                    if (window._monthPickerRetry < 10) {
                        window._monthPickerRetry++;
                        setTimeout(start, 150);
                    } else {
                        // Final fallback to native month input
                        pickerEl.type = 'month';
                        pickerEl.removeAttribute('readonly');
                        // Fallback: allow all past months up to previous month
                        const now = new Date();
                        const prevMonthLast = new Date(now.getFullYear(), now.getMonth(), 0);
                        const yMax = prevMonthLast.getFullYear();
                        const mMax = ('0' + (prevMonthLast.getMonth() + 1)).slice(-2);
                        // Keep requested hidden fields if they are <= prev month else clamp
                        let req = new Date(initialYear, initialMonth - 1, 1);
                        if (req > prevMonthLast) req = prevMonthLast;
                        const ySel = req.getFullYear();
                        const mSel = ('0' + (req.getMonth() + 1)).slice(-2);
                        pickerEl.value = ySel + '-' + mSel;
                        pickerEl.setAttribute('max', yMax + '-' + mMax);
                        yearField.value = ySel;
                        monthField.value = parseInt(mSel, 10);
                        pickerEl.addEventListener('change', function () {
                            const parts = this.value.split('-');
                            if (parts.length === 2) { yearField.value = parts[0]; monthField.value = parseInt(parts[1], 10); }
                        });
                        if (triggerBtn) {
                            triggerBtn.addEventListener('click', function () { pickerEl.showPicker ? pickerEl.showPicker() : pickerEl.focus(); });
                        }
                    }
                }
            }
            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
        })();
    </script>
@endpush