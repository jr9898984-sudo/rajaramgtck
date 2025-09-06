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
        <input type="text" id="monthPicker" class="form-control" placeholder="Select month" readonly>
        <small class="text-muted">Pick target month; click Filter.</small>
      </div>
      <div class="col-md-2">
        <label class="form-label d-block">&nbsp;</label>
        <button class="btn btn-primary">Filter</button>
      </div>
    </form>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
    <script>
      (function(){
        const monthField = document.getElementById('monthField');
        const yearField = document.getElementById('yearField');
        const pickerEl = document.getElementById('monthPicker');
        const initialYear = parseInt(yearField.value,10);
        const initialMonth = parseInt(monthField.value,10); // 1-12
        const initialDateStr = initialYear + '-' + ('0'+initialMonth).slice(-2) + '-01';
        if(window.flatpickr){
          flatpickr(pickerEl, {
            plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: 'Y-m', altFormat: 'F Y' })],
            defaultDate: initialDateStr,
            maxDate: new Date(),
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
        } else {
          // Fallback: simple prompt if flatpickr not loaded
          pickerEl.type = 'month';
          pickerEl.value = initialYear + '-' + ('0'+initialMonth).slice(-2);
          pickerEl.addEventListener('change', function(){
            const parts = this.value.split('-');
            if(parts.length===2){
              yearField.value = parts[0];
              monthField.value = parseInt(parts[1],10);
            }
          });
        }
      })();
    </script>

    @if($employees->isEmpty())
      <div class="alert alert-info">No employees found for this branch.</div>
    @else
      <div class="card mb-4">
        <div class="card-header">Summary (Payable Days)</div>
        <div class="card-body table-responsive">
          <table class="table table-sm table-bordered">
            <thead>
              <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Payable Days</th>
              </tr>
            </thead>
            <tbody>
              @foreach($employees as $emp)
                <tr>
                  <td>{{ $emp->employee_id }}</td>
                  <td>{{ $emp->employee_name }}</td>
                  <td>{{ $summary[$emp->employee_id]['payable_days'] ?? 0 }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header">Day-wise Attendance (Statuses)</div>
        <div class="card-body table-responsive" style="max-width:100%; overflow:auto;">
          <table class="table table-bordered table-sm" style="font-size:12px;">
            <thead>
              <tr>
                <th>Emp ID</th>
                <th>Name</th>
                @foreach($days as $d)
                  <th>{{ \Carbon\Carbon::parse($d)->format('d') }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody>
              @foreach($employees as $emp)
                <tr>
                  <td>{{ $emp->employee_id }}</td>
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
