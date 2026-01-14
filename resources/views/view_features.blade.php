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

        <!-- Registers Card -->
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

        <!-- Upload Reports Card -->
        <div class="col-md-6">
            <div class="card shadow-sm p-3 h-100">
                <h5 class="card-title mb-3">Upload Reports</h5>

                <div class="d-flex flex-column gap-3">

                    <!-- Attendance -->
                    <div class="border rounded p-3">
                        <label class="form-label">Attendance File Upload</label>
                        <div class="d-flex gap-2">
                            <input type="file" class="form-control form-control-sm">
                            <button class="btn btn-primary btn-sm">Upload</button>
                        </div>
                        <small class="text-muted">
                            Last uploaded: {{ $lastAttendanceUpload ?? 'N/A' }}
                        </small>
                    </div>

                    <!-- Leave Register -->
                    <div class="border rounded p-3">
                        <label class="form-label">Leave Register Upload</label>
                        <div class="d-flex gap-2">
                            <input type="file" class="form-control form-control-sm">
                            <button class="btn btn-primary btn-sm">Upload</button>
                        </div>
                        <small class="text-muted">
                            Last uploaded: {{ $lastLeaveUpload ?? 'N/A' }}
                        </small>
                    </div>

                    <!-- Compliance -->
                    <div class="border rounded p-3">
                        <label class="form-label">Compliance Document</label>
                        <div class="d-flex gap-2">
                            <input type="file" class="form-control form-control-sm">
                            <button class="btn btn-primary btn-sm">Upload</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- ================= FILTER ================= -->
    <div class="card shadow-sm mb-4 p-3">
        <h5 class="card-title mb-3">Filter Forms</h5>

        <div class="row g-2 align-items-end">

            <div class="col-md-4">
                <label class="form-label">Occurrence</label>
                <select class="form-select form-select-sm" id="occurrenceType">
                    <option value="">Select</option>
                    <option value="all">ALL</option>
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
                    @for($y = date('Y'); $y >= 2000; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Period</label>
                <select class="form-select form-select-sm" id="periodSelect" disabled>
                    <option value="">Select Period</option>
                </select>
            </div>

        </div>

        <div class="mt-3 text-end">
            <button class="btn btn-primary btn-sm" id="applyFilterBtn">
                Apply Filter
            </button>
        </div>
    </div>

    <!-- ================= FORMS ================= -->
    <div class="card shadow-sm p-3">
        <form action="{{ route('forms.downloadSelected') }}" method="POST" id="allForms">
            @csrf

            <div class="d-flex justify-content-between mb-3">
                <h5 class="mb-0">Forms</h5>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllBtn">
                        Select All
                    </button>
                    <button type="submit" class="btn btn-sm btn-primary">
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

                        <input class="form-check-input"
                               type="checkbox"
                               name="forms[]"
                               value="{{ $form->id }}"
                               data-method="{{ $form->function_url_name }}">

                        <label class="form-check-label">
                            {{ $form->form_name }}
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
    const applyBtn     = document.getElementById('applyFilterBtn');
    const allForms     = document.getElementById('allForms');

    const today        = new Date();
    const currentYear  = today.getFullYear();
    const currentMonth = today.getMonth() + 1;

    const checkboxes = document.querySelectorAll('.form-check input[type=checkbox]');

    /* ================= OCCURRENCE CHANGE ================= */
    occurrence.addEventListener('change', () => {

        let maxYear = currentYear;
        if (occurrence.value === 'yearly') maxYear = currentYear - 1;

        // Year
        yearSelect.innerHTML = '<option value="">Select Year</option>';
        for (let y = maxYear; y >= 2000; y--) {
            yearSelect.add(new Option(y, y));
        }
        yearSelect.disabled = !occurrence.value;

        // Period ENABLED for ALL also
        periodSelect.innerHTML = '<option value="">Select Period</option>';
        periodSelect.disabled = (occurrence.value === 'yearly');

        // Show / Hide forms
        document.querySelectorAll('.form-check').forEach(div => {
            const occ = div.dataset.occurrence;
            div.style.display =
                (occurrence.value === 'all' || occ === occurrence.value)
                ? 'block'
                : 'none';
        });
    });

    /* ================= YEAR CHANGE ================= */
    yearSelect.addEventListener('change', () => {

        const type = occurrence.value;
        const year = parseInt(yearSelect.value);

        periodSelect.innerHTML = '<option value="">Select Period</option>';
        periodSelect.disabled = true;

        if (!year || type === 'yearly') return;

        periodSelect.disabled = false;

        // MONTHS
        const maxMonth = (year === currentYear) ? currentMonth : 12;
        for (let m = 1; m <= maxMonth; m++) {
            periodSelect.add(
                new Option(
                    new Date(0, m - 1).toLocaleString('en', { month: 'short' }),
                    String(m).padStart(2, '0')
                )
            );
        }

        // QUARTERS
        ['Q1','Q2','Q3','Q4'].forEach(q =>
            periodSelect.add(new Option(q, q))
        );

        // HALF YEAR
        ['H1','H2'].forEach(h =>
            periodSelect.add(new Option(h, h))
        );
    });

    /* ================= FILL HIDDEN INPUTS ================= */
    function fillHiddenInputs() {

        const year   = yearSelect.value;
        const period = periodSelect.value;

        if (!year) return false;

        const quarterMap = { Q1:'03', Q2:'06', Q3:'09', Q4:'12' };
        const halfMap    = { H1:'06', H2:'12' };

        checkboxes.forEach(cb => {

            const div  = cb.closest('.form-check');
            const occ  = div.dataset.occurrence;
            const yInp = div.querySelector('.selected_year');
            const pInp = div.querySelector('.selected_period');

            if (!cb.checked) {
                yInp.value = '';
                pInp.value = '';
                return;
            }

            yInp.value = year;

            if (occ === 'monthly') {
                pInp.value = period.match(/^\d{2}$/) ? period : '';
            }
            else if (occ === 'quarterly') {
                pInp.value = quarterMap[period] || '';
            }
            else if (occ === 'half_yearly') {
                pInp.value = halfMap[period] || '';
            }
            else if (occ === 'yearly') {
                pInp.value = '';
            }
        });

        return true;
    }

    /* ================= APPLY ================= */
    applyBtn.addEventListener('click', () => {
        if (!fillHiddenInputs()) {
            alert('Select year and period');
            return;
        }
        alert('Filter applied!');
    });

    /* ================= SUBMIT ================= */
    allForms.addEventListener('submit', function(e) {
        if (!fillHiddenInputs()) {
            e.preventDefault();
            alert('Select year and period');
        }
    });

    /* ================= SELECT ALL ================= */
    document.getElementById('selectAllBtn').addEventListener('click', () => {
        checkboxes.forEach(cb => {
            const div = cb.closest('.form-check');
            if (div.style.display !== 'none') cb.checked = true;
        });
        fillHiddenInputs();
    });

});
</script>
@endpush
