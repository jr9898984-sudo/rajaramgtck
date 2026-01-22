@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">
        Features for Branch:
        <span class="text-primary">{{ $branch->branch_name }}</span>
    </h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- ================= REGISTERS + UPLOAD REPORTS ================= -->
    <div class="row g-4 mb-4">

        <!-- Registers -->
        <div class="col-md-6">
            <div class="card shadow-sm p-3 h-100">
                <h5 class="card-title mb-3">Registers</h5>
                <div class="d-flex flex-wrap gap-2">
                    @forelse($registers as $register)
                        @if($register->view_file_name)
                            <a href="/{{ $register->view_file_name }}?branch_id={{ $branch->branch_entity_id }}"
                               target="_blank"
                               class="btn btn-outline-primary btn-sm">
                                {{ $register->register_name }}
                            </a>
                        @else
                            <button class="btn btn-outline-secondary btn-sm" disabled>
                                {{ $register->register_name }} (No file)
                            </button>
                        @endif
                    @empty
                        <p class="text-muted mb-0">No registers found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Upload Reports -->
        <div class="col-md-6">
            <div class="card shadow-sm p-3 h-100">
                <h5 class="card-title mb-3">Upload Reports</h5>

                <div class="border rounded p-3 mb-2">
                    <label class="form-label">Attendance File Upload</label>
                    <input type="file" class="form-control form-control-sm mb-1">
                </div>

                <div class="border rounded p-3 mb-2">
                    <label class="form-label">Leave Register Upload</label>
                    <input type="file" class="form-control form-control-sm mb-1">
                </div>

                <div class="border rounded p-3">
                    <label class="form-label">Compliance Document</label>
                    <input type="file" class="form-control form-control-sm">
                </div>
            </div>
        </div>

    </div>

    <!-- ================= FILTER ================= -->
    <div class="card shadow-sm mb-4 p-3">
        <h5 class="card-title mb-3">Filter Forms</h5>

        <div class="row g-2">

            <div class="col-md-4">
                <label class="form-label">Occurrence</label>
                <select class="form-select form-select-sm" id="occurrenceType">
                    <option value="">Select</option>
                    <option value="monthly">Monthly</option>
                    <option value="quarterly">Quarterly</option>
                    <option value="half_yearly">Half Yearly</option>
                    <option value="yearly">Yearly</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Year</label>
                <select class="form-select form-select-sm" id="yearSelect" disabled>
                    <option value="">Select Year</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Period</label>
                <select class="form-select form-select-sm" id="periodSelect" disabled>
                    <option value="">Select Period</option>
                </select>
            </div>

        </div>
    </div>

    <!-- ================= FORMS ================= -->
    <div class="card shadow-sm p-3">
        <form action="{{ route('forms.downloadSelected') }}" method="POST" id="allForms">
            @csrf

            <div class="d-flex justify-content-between mb-3">
                <h5 class="mb-0">Forms</h5>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllBtn" disabled>
                        Select All
                    </button>
                    <button type="submit" class="btn btn-sm btn-primary" id="downloadBtn" disabled>
                        Download Selected
                    </button>
                </div>
            </div>

            <div style="max-height:300px; overflow-y:auto">
                @foreach($forms as $form)
                    <div class="form-check mb-2" data-occurrence="{{ $form->occurrence }}">
                        <input type="hidden" name="state_id[{{ $form->id }}]" value="{{ $form->state_id }}">
                        <input type="hidden" name="branch_entity_id[{{ $form->id }}]" value="{{ $branch->branch_entity_id }}">
                        
                        <!-- Separate hidden inputs for year and period -->
                        <input type="hidden" name="selected_year[{{ $form->id }}]" class="selected_year">
                        <input type="hidden" name="selected_period[{{ $form->id }}]" class="selected_period">

                        <input type="checkbox"
                               class="form-check-input"
                               name="forms[]"
                               value="{{ $form->id }}"
                               disabled>
                        <label for="form_{{ $form->id }}"
                        class="form-check-label fw-bold text-dark"
                        style="cursor:pointer;">
                        {!! $form->form_name  !!}
                    </label>
                    </div>
                @endforeach
            </div>
        </form>
    </div>

</div>
@endsection
@push('scripts')


<script>
document.addEventListener('DOMContentLoaded', function () {

    const occurrence   = document.getElementById('occurrenceType');
    const yearSelect   = document.getElementById('yearSelect');
    const periodSelect = document.getElementById('periodSelect');
    const selectAllBtn = document.getElementById('selectAllBtn');
    const downloadBtn  = document.getElementById('downloadBtn');
    const allForms     = document.getElementById('allForms');

    const today        = new Date();
    const currentYear  = today.getFullYear();
    const currentMonth = today.getMonth() + 1;

    const formRows   = document.querySelectorAll('.form-check');
    const checkboxes = document.querySelectorAll('.form-check-input');

    const quarterMap = { Q1:'03', Q2:'06', Q3:'09', Q4:'12' };
    const halfMap    = { H1:'06', H2:'12' };

    /* ===== RESET FORMS ===== */
    function resetForms() {
        checkboxes.forEach(cb => {
            cb.checked = false;
            cb.disabled = true;
        });
        selectAllBtn.disabled = true;
        downloadBtn.disabled = true;
    }

    /* ===== ENABLE VISIBLE FORMS ===== */
    function enableVisibleForms() {
        checkboxes.forEach(cb => {
            if (cb.closest('.form-check').style.display !== 'none') {
                cb.disabled = false;
            }
        });
        selectAllBtn.disabled = false;
    }

    /* ===== TOGGLE DOWNLOAD BUTTON ===== */
    function toggleDownload() {
        downloadBtn.disabled = ![...checkboxes].some(cb => cb.checked);
    }

    checkboxes.forEach(cb =>
        cb.addEventListener('change', toggleDownload)
    );

    /* ================= OCCURRENCE CHANGE ================= */
    occurrence.addEventListener('change', () => {

        yearSelect.innerHTML   = '<option value="">Select Year</option>';
        periodSelect.innerHTML = '<option value="">Select Period</option>';
        yearSelect.disabled = true;
        periodSelect.disabled = true;

        resetForms();

        if (!occurrence.value) return;

        /* ===== YEAR DROPDOWN ===== */
        const startYear = 2000;
        const endYear   = (occurrence.value === 'yearly') ? currentYear-1 : currentYear;

        for (let y = endYear; y >= startYear; y--) {
            yearSelect.add(new Option(y, y));
        }
        yearSelect.disabled = false;

        /* ===== SHOW/HIDE FORMS ===== */
        formRows.forEach(div => {
            div.style.display =
                div.dataset.occurrence === occurrence.value ? 'block' : 'none';
        });
    });

    /* ================= YEAR CHANGE ================= */
    yearSelect.addEventListener('change', () => {

        periodSelect.innerHTML = '<option value="">Select Period</option>';
        periodSelect.disabled = true;
        resetForms();

        if (!yearSelect.value) return;

        const year = parseInt(yearSelect.value);
        const type = occurrence.value;

        /* ===== MONTHLY ===== */
        if (type === 'monthly') {
            periodSelect.disabled = false;
            let maxMonth = (year < currentYear) ? 12 : currentMonth - 1;
            for (let m = 1; m <= maxMonth; m++) {
                periodSelect.add(
                    new Option(
                        new Date(0, m-1).toLocaleString('en', { month: 'short' }),
                        String(m).padStart(2,'0')
                    )
                );
            }
        }

        /* ===== QUARTERLY ===== */
        else if (type === 'quarterly') {
            periodSelect.disabled = false;
            let completedQ = (year < currentYear) ? 4 : Math.floor((currentMonth-1)/3);
            for (let q = 1; q <= completedQ; q++) {
                periodSelect.add(new Option(`Q${q}`, `Q${q}`));
            }
        }

        /* ===== HALF YEARLY ===== */
        else if (type === 'half_yearly') {
            periodSelect.disabled = false;
            if (year < currentYear) {
                periodSelect.add(new Option('H1','H1'));
                periodSelect.add(new Option('H2','H2'));
            } else if (currentMonth > 6) {
                periodSelect.add(new Option('H1','H1'));
            }
        }

        /* ===== YEARLY ===== */
        else if (type === 'yearly') {
            enableVisibleForms();
        }
    });

    /* ================= PERIOD CHANGE ================= */
    periodSelect.addEventListener('change', () => {
        if (periodSelect.value) {
            enableVisibleForms();
        }
    });

    /* ================= SELECT ALL BUTTON ================= */
    selectAllBtn.addEventListener('click', () => {
        checkboxes.forEach(cb => {
            if (!cb.disabled && cb.closest('.form-check').style.display !== 'none') {
                cb.checked = true;
            }
        });
        toggleDownload();
    });

    /* ================= FORM SUBMIT ================= */
    allForms.addEventListener('submit', function(e) {
        if (![...checkboxes].some(cb => cb.checked)) {
            e.preventDefault();
            alert('Please select at least one form');
            return;
        }

        document.querySelectorAll('.form-check').forEach(row => {
            const checkbox = row.querySelector('.form-check-input');
            if (checkbox && checkbox.checked) {
                const yearInput   = row.querySelector('.selected_year');
                const periodInput = row.querySelector('.selected_period');

                if (yearInput) yearInput.value = yearSelect.value || '';
                if (periodInput) {
                    let val = periodSelect.value || '';

                    // Convert Q/H to month number if mapped
                    if (quarterMap[val]) val = quarterMap[val];
                    else if (halfMap[val]) val = halfMap[val];

                    periodInput.value = val;
                }
            }
        });
    });

});
</script>


@endpush
