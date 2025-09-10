<div class="content-page">
  <div class="container-fluid">
    <h3 class="mt-4">Branch Monthly Attendance</h3>
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <form method="GET" action="{{ route('branch-month-attendance.index') }}" class="row g-3 align-items-end mb-3" id="attendanceFilterForm">
      <input type="hidden" name="branch_id" value="{{ $branchId }}">
      <input type="hidden" name="month" id="monthField" value="{{ (int) $month }}">
      <input type="hidden" name="year" id="yearField" value="{{ (int) $year }}">
      <div class="col-md-3">
        <label class="form-label">Select Month / Year</label>
        <div class="input-group">
          <input type="text" id="monthPicker" class="form-control" placeholder="Select month" readonly>
          <button class="btn btn-outline-secondary" type="button" id="monthPickerBtn" tabindex="-1" aria-label="Open month picker">
            <i class="fa fa-calendar"></i>
          </button>
        </div>
        <small class="text-muted">Pick target month; click Filter.</small>
      </div>
      <div class="col-md-2">
        <label class="form-label d-block">&nbsp;</label>
        <button class="btn btn-primary">Filter</button>
      </div>
    </form>
  {{-- Flatpickr (core + monthSelect plugin) loaded globally --}}
  @push('scripts')
  <script>
    (function initMonthPicker(){
      function start(){
        const monthField = document.getElementById('monthField');
        const yearField = document.getElementById('yearField');
        const pickerEl = document.getElementById('monthPicker');
        const triggerBtn = document.getElementById('monthPickerBtn');
        if(!pickerEl) return;
        const initialYear = parseInt(yearField.value,10);
        const initialMonth = parseInt(monthField.value,10); // 1-12
        const initialDateStr = initialYear + '-' + ('0'+initialMonth).slice(-2) + '-01';
        if(window.flatpickr && window.monthSelectPlugin){
          // Boundaries: allow ANY past month up to (and including) previous month; disable current & future
          const now = new Date();
          const prevMonthFirst = new Date(now.getFullYear(), now.getMonth()-1, 1);
          const prevMonthLast = new Date(now.getFullYear(), now.getMonth(), 0); // last day of previous month
          const requested = new Date(initialYear, initialMonth-1, 1);
          let defaultDate = requested <= prevMonthLast ? requested : prevMonthFirst;
          if(requested > prevMonthLast) defaultDate = prevMonthFirst; // clamp if user tampered
          window._branchMonthPickerInstance = flatpickr(pickerEl, {
            plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: 'Y-m', altFormat: 'F Y' })],
            allowInput: false,
            defaultDate: defaultDate,
            maxDate: prevMonthLast, // only block current/future
            clickOpens: true,
            onOpen: function(){ pickerEl.blur(); },
            onChange: function(selectedDates, dateStr){
              if(dateStr){
                const parts = dateStr.split('-');
                if(parts.length === 2){
                  yearField.value = parts[0];
                  monthField.value = parseInt(parts[1],10);
                }
              }
            }
          });
          // Sync hidden fields to chosen (clamped) default date
          yearField.value = defaultDate.getFullYear();
          monthField.value = defaultDate.getMonth()+1; // 1-12
          if(triggerBtn){
            triggerBtn.addEventListener('click', function(){
              if(window._branchMonthPickerInstance){ window._branchMonthPickerInstance.open(); }
            });
          }
        } else {
          // Retry shortly if flatpickr not yet loaded
          if(!window._monthPickerRetry){ window._monthPickerRetry = 0; }
          if(window._monthPickerRetry < 10){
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
            const mMax = ('0'+(prevMonthLast.getMonth()+1)).slice(-2);
            // Keep requested hidden fields if they are <= prev month else clamp
            let req = new Date(initialYear, initialMonth-1, 1);
            if(req > prevMonthLast) req = prevMonthLast;
            const ySel = req.getFullYear();
            const mSel = ('0'+(req.getMonth()+1)).slice(-2);
            pickerEl.value = ySel + '-' + mSel;
            pickerEl.setAttribute('max', yMax + '-' + mMax);
            yearField.value = ySel;
            monthField.value = parseInt(mSel,10);
            pickerEl.addEventListener('change', function(){
              const parts = this.value.split('-');
              if(parts.length===2){ yearField.value = parts[0]; monthField.value = parseInt(parts[1],10); }
            });
            if(triggerBtn){
              triggerBtn.addEventListener('click', function(){ pickerEl.showPicker ? pickerEl.showPicker() : pickerEl.focus(); });
            }
          }
        }
      }
      if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
    })();
  </script>
  @endpush

    @if($employees->isEmpty())
      <div class="alert alert-info">No employees found for this branch.</div>
    @else
      <div class="card mb-3">
        <div class="card-header">Summary - {{ $formattedMonth }}</div>
        <div class="card-body p-2">
          <div class="row text-center">
            <div class="col-md-3 col-6 mb-2">
              <div class="fw-bold small text-muted">Branch</div>
              <div>{{ $employees->first()->branch_name ?? '—' }}</div>
            </div>
            <div class="col-md-3 col-6 mb-2">
              <div class="fw-bold small text-muted">Headcount (active)</div>
              <div>{{ $headcount }}</div>
            </div>
            <div class="col-md-3 col-6 mb-2">
              <div class="fw-bold small text-muted">Total Payable Days</div>
              <div>{{ $totalPayableDays }} <span class="text-muted small">@if($totalPayableDays==0) (fallback to {{ $daysInMonth }}) @endif</span></div>
            </div>
            <div class="col-md-3 col-6 mb-2">
              <div class="fw-bold small text-muted">Days In Month</div>
              <div>{{ $daysInMonth }}</div>
            </div>
          </div>
        </div>
      </div>



      <div class="card">
        <div class="card-header">Day-wise Attendance (Statuses)</div>
        <div class="card-body table-responsive" style="max-width:100%; overflow:auto;">
          <table class="table table-bordered table-sm" style="font-size:12px;">
            <thead>
              <tr>
                <th>#</th>
                <th>Emp ID</th>
                <th>Name</th>
                @foreach($days as $d)
                  <th>{{ \Carbon\Carbon::parse($d)->format('d') }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody>
                @php $i=1; @endphp
              @foreach($employees as $emp)
                <tr>
                  <td>{{ $i++ }}</td>
                  <td>{{ $emp->employee_company_id }}</td>
                  <td>{{ $emp->employee_name }}</td>
                  @foreach($days as $d)
                    @php $st = $attMap[$emp->employee_id][$d] ?? ''; @endphp
                    <td class="text-center" title="{{ $st }}">{{ $st }}</td>
                  @endforeach
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endif
  </div>
</div>
