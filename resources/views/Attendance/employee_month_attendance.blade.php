<div class="content-page">
    <div class="container-fluid">
        <h3 class="mt-4">Employee Monthly Attendance</h3>
        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>@endif
        @php $hasEmployee = isset($employee) && $employee; @endphp
        <form method="GET" action="{{ route('employee-month-attendance.index') }}" class="row g-3 align-items-end mb-3"
            id="empAttendanceFilterForm">
            <input type="hidden" name="branch_id" value="{{ $branchId }}">
            <input type="hidden" name="employee_id" id="employeeIdHidden"
                value="{{ $hasEmployee ? $employee->employee_id : '' }}">
            <div class="col-md-4">
                <label class="form-label">Select Employee</label>
                <select class="form-select" id="employeeSelect">
                    <option value="">-- Choose Employee --</option>
                    @if(isset($employeesList))
                        @foreach($employeesList as $e)
                            <option value="{{ $e->employee_id }}" @if($hasEmployee && $e->employee_id == $employee->employee_id)
                            selected @endif>{{ $e->employee_company_id }} - {{ $e->employee_name }}</option>
                        @endforeach
                    @elseif($hasEmployee)
                        <option value="{{ $employee->employee_id }}" selected>{{ $employee->employee_company_id }} -
                            {{ $employee->employee_name }}</option>
                    @endif
                </select>

            </div>
            <div class="col-md-3" style="display: none;">
                <label class="form-label">Month / Year</label>
                <div class="input-group">
                    <input type="text" id="empMonthPicker" class="form-control" placeholder="Select month" readonly>
                    <button class="btn btn-outline-secondary" type="button" id="empMonthPickerBtn" tabindex="-1"
                        aria-label="Open month picker"><i class="fa fa-calendar"></i></button>
                </div>
            </div>
            <input type="hidden" name="month" id="monthFieldEmp" value="{{ (int) $month }}">
            <input type="hidden" name="year" id="yearFieldEmp" value="{{ (int) $year }}">
            <div class="col-md-2">
                <label class="form-label d-block">&nbsp;</label>
                <button class="btn btn-primary">Filter</button>
            </div>
        </form>
        <script>
            document.getElementById('employeeSelect')?.addEventListener('change', function () {
                document.getElementById('employeeIdHidden').value = this.value;
            });
        </script>
        @push('scripts')
            <script>
                (function initEmpMonthPicker() {
                    function start() {
                        const yearField = document.getElementById('yearFieldEmp');
                        const monthField = document.getElementById('monthFieldEmp');
                        const pickerEl = document.getElementById('empMonthPicker');
                        const triggerBtn = document.getElementById('empMonthPickerBtn');
                        if (!pickerEl) return;
                        const initialYear = parseInt(yearField.value, 10);
                        const initialMonth = parseInt(monthField.value, 10); // 1-12
                        const now = new Date();
                        const prevMonthFirst = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                        const prevMonthLast = new Date(now.getFullYear(), now.getMonth(), 0);
                        let requested = new Date(initialYear, initialMonth - 1, 1);
                        if (isNaN(requested.getTime())) requested = prevMonthFirst;
                        if (requested > prevMonthLast) requested = prevMonthFirst; // clamp

                        if (window.flatpickr && window.monthSelectPlugin) {
                            window._empMonthPickerInstance = flatpickr(pickerEl, {
                                plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: 'Y-m', altFormat: 'F Y' })],
                                allowInput: false,
                                defaultDate: requested,
                                maxDate: prevMonthLast,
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
                            yearField.value = requested.getFullYear();
                            monthField.value = requested.getMonth() + 1;
                            if (triggerBtn) { triggerBtn.addEventListener('click', () => window._empMonthPickerInstance.open()); }
                        } else {
                            // Retry until loaded then fallback
                            if (!window._empMonthPickerRetry) { window._empMonthPickerRetry = 0; }
                            if (window._empMonthPickerRetry < 10) {
                                window._empMonthPickerRetry++; setTimeout(start, 150); return;
                            }
                            // Fallback: native month input
                            pickerEl.type = 'month';
                            pickerEl.removeAttribute('readonly');
                            const yMax = prevMonthLast.getFullYear();
                            const mMax = ('0' + (prevMonthLast.getMonth() + 1)).slice(-2);
                            const ySel = requested.getFullYear();
                            const mSel = ('0' + (requested.getMonth() + 1)).slice(-2);
                            pickerEl.value = ySel + '-' + mSel;
                            pickerEl.setAttribute('max', yMax + '-' + mMax);
                            pickerEl.addEventListener('change', function () {
                                const parts = this.value.split('-');
                                if (parts.length === 2) { yearField.value = parts[0]; monthField.value = parseInt(parts[1], 10); }
                            });
                            if (triggerBtn) { triggerBtn.addEventListener('click', () => pickerEl.showPicker ? pickerEl.showPicker() : pickerEl.focus()); }
                        }
                    }
                    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
                })();
            </script>
        @endpush

        @if(!$hasEmployee)
            <div class="alert alert-info">Please select an employee to view attendance.</div>
        @endif

        @if($hasEmployee)
            <div class="card mb-3">
                <div class="card-body p-2">
                    <div class="row text-center">
                        <div class="col-md-4 col-6 mb-2">
                            <div class="fw-bold small text-muted">Employee Id</div>
                            <div>{{ $employee->employee_company_id }}</div>
                        </div>
                        <div class="col-md-4 col-6 mb-2">
                            <div class="fw-bold small text-muted">Employee</div>
                            <div>{{ $employee->employee_name }}</div>
                        </div>
                        <div class="col-md-4 col-6 mb-2">
                            <div class="fw-bold small text-muted">Branch</div>
                            <div>{{ $employee->branch_name }}</div>
                        </div>


                    </div>
                </div>
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>All Past Months Attendance (till last month)</span>
                    <small class="text-muted">Showing {{ count($monthsData) }} month(s)</small>
                </div>
                <div class="card-body table-responsive" style="overflow-x:auto;">
                    <table class="table table-bordered table-sm align-middle" id="allMonthsAttendanceTable" data-datatable
                        style="font-size:11px; min-width:1400px;">
                        <thead class="table-light">
                            <tr>
                                <th data-sortable="false">Month</th>

                                @for($d = 1; $d <= 31; $d++)
                                    <th class="text-center" data-sortable="false">{{ $d }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthsData as $mRow)
                                <tr>
                                    <td><strong>{{ $mRow['label'] }}</strong></td>

                                    @for($d = 1; $d <= 31; $d++)
                                        @php $st = $mRow['statuses'][$d] ?? '';
                                        $isNA = ($st === 'N/A'); @endphp
                                        <td class="text-center {{ $isNA ? 'na-cell' : '' }}"
                                            title="{{ $isNA ? 'Not Applicable (month has only ' . $mRow['daysInMonth'] . ' days)' : $st }}">
                                            {{ $isNA ? '—' : $st }}</td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-2 small">
                        <strong>Legend:</strong>
                        <span class="badge bg-success">P</span> Present
                        <span class="badge bg-primary">PL</span> Paid Leave
                        <span class="badge bg-warning text-dark">WO</span> Weekly Off
                        <span class="badge bg-info text-dark">H</span> Holiday
                        <span class="badge bg-secondary">—</span> N/A (day does not exist in that month)
                    </div>
                </div>
            </div>
            @push('styles')
                <style>
                    #allMonthsAttendanceTable th,
                    #allMonthsAttendanceTable td {
                        white-space: nowrap;
                    }

                    /* Remove sort visuals */
                    #allMonthsAttendanceTable thead th .datatable-sorter { display:none !important; }

                    #allMonthsAttendanceTable .na-cell {
                        background: #f5f5f5;
                        color: #999;
                    }

                    #allMonthsAttendanceTable tbody tr:hover {
                        background: #fafafa;
                    }
                </style>
            @endpush
            @push('scripts')
                <script>
                    // Optional: tweak options after global auto init
                    document.addEventListener('DOMContentLoaded', function(){
                        const t = document.getElementById('allMonthsAttendanceTable');
                        if(!t) return;
                        // Mark headers non-sortable BEFORE global auto-init runs
                        t.querySelectorAll('thead th').forEach(th=> th.setAttribute('data-sortable','false'));
                        function applyOpts(){
                            if(t._dt){
                                try {
                                    t._dt.options.perPage = 12;
                                    // Remove any sortable classes & listeners applied
                                    if(t._dt.headings){
                                        t._dt.headings.forEach(h=>{
                                            h.classList.remove('datatable-sortable');
                                            h.removeAttribute('data-sortable');
                                            // Clone node to strip event listeners (simple approach)
                                            const clone = h.cloneNode(true);
                                            h.parentNode.replaceChild(clone, h);
                                        });
                                    }
                                } catch(e){}
                                return;
                            }
                            setTimeout(applyOpts,150);
                        }
                        applyOpts();
                        // If library loads later (global event), re-apply
                        document.addEventListener('simple-datatables-ready', applyOpts, { once:true });
                    });
                </script>
            @endpush
        @endif

    </div>
</div>
