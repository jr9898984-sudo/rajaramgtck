@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">
        Features for Branch: <span class="text-primary">{{ $branch->branch_name }}</span>
    </h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">

        <!-- Left Column -->
        <div class="col-md-6">

            <!-- Registers -->
            <div class="card shadow-sm mb-3 p-3">
                <h5 class="card-title mb-3">Registers</h5>
                <div class="d-flex flex-wrap gap-2">
                    @forelse($registers as $register)
                        @if($register->view_file_name)
                            <a href="/{{ $register->view_file_name.'?branch_id='.$branch->branch_entity_id }}" 
                               target="_blank" class="btn btn-outline-primary btn-sm">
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

            <!-- Upload Reports -->
            <div class="card shadow-sm p-3">
                <h5 class="card-title mb-3">Upload Reports</h5>
                <div class="d-flex flex-column gap-3">

                    <!-- Attendance -->
                    <div class="border rounded p-3">
                        <label class="form-label mb-2">Attendance File Upload</label>
                        <div class="d-flex gap-2">
                            <input type="file" class="form-control form-control-sm">
                            <button class="btn btn-primary btn-sm">Upload</button>
                        </div>
                        <small class="text-muted">Last uploaded: {{ $lastAttendanceUpload ?? 'N/A' }}</small>
                    </div>

                    <!-- Leave Register -->
                    <div class="border rounded p-3">
                        <label class="form-label mb-2">Leave Register Upload</label>
                        <div class="d-flex gap-2">
                            <input type="file" class="form-control form-control-sm">
                            <button class="btn btn-primary btn-sm">Upload</button>
                        </div>
                        <small class="text-muted">Last uploaded: {{ $lastLeaveUpload ?? 'N/A' }}</small>
                    </div>

                    <!-- Compliance -->
                    <div class="border rounded p-3 mb-0">
                        <label class="form-label mb-2">Compliance Document</label>
                        <div class="d-flex gap-2">
                            <input type="file" class="form-control form-control-sm">
                            <button class="btn btn-primary btn-sm">Upload</button>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Right Column -->
        <div class="col-md-6">

            <!-- Top Filter Picker -->
            <div class="card shadow-sm mb-3 p-3">
                <h5 class="card-title mb-3">Select Period:</h5>
                <div class="d-flex gap-2">
                    <input type="text" id="topPeriodPicker" class="form-control form-control-sm" placeholder="Select period" readonly>
                    <button class="btn btn-primary btn-sm" id="topPeriodPickerBtn">Filter</button>
                </div>
            </div>

            <div class="card shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Forms</h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllBtn">Select All</button>
                        <button type="submit" class="btn btn-sm btn-primary" id="downloadSelectedBtn" form="allForms">Download Selected</button>
                    </div>
                </div>

                <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                    <form action="{{ route('forms.downloadSelected') }}" method="POST" id="allForms">
                        @csrf
                        @forelse($forms as $form)
                            <div class="form-check d-flex align-items-center gap-2 mb-2">
                                <input type="hidden" name="state_id[{{ $form->id }}]" value="{{ $form->state_id }}">
                                <input type="hidden" name="branch_entity_id[{{ $form->id }}]" value="{{ $branch->branch_entity_id }}">
                                <input type="hidden" name="selecteddate[{{ $form->id }}]" id="selecteddate{{ $form->id }}" value="{{ old('selecteddate.'.$form->id) ?? '' }}">
                                <input class="form-check-input" type="checkbox" name="forms[]" value="{{ $form->id }}" id="formCheck{{ $form->id }}" data-method="{{ $form->function_url_name }}">
                                <label class="form-check-label flex-grow-1" for="formCheck{{ $form->id }}">{{ $form->form_name }}</label>
                            </div>
                        @empty
                            <p class="text-muted">No forms found.</p>
                        @endforelse
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- Four Cards: Monthly, Quarterly, Half-Yearly, Yearly -->
    <div class="row g-3 mt-4">
        @foreach($formsByOccurrence as $occurrence => $formsGroup)
            <div class="col-12 col-md-6">
                <div class="card shadow-sm p-3 h-100 mb-3">
                    <h5 class="card-title mb-3 text-center">{{ strtoupper(str_replace('_', ' ', $occurrence)) }}</h5>

                    <!-- Period Picker -->
                    <div class="d-flex gap-2 mb-2">
                        <input type="text" class="form-control form-control-sm periodPicker" 
                               placeholder="Select {{ strtoupper(str_replace('_', ' ', $occurrence)) }}" readonly>
                        <button class="btn btn-primary btn-sm periodPickerBtn">Filter</button>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end mt-2 gap-2 mb-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary selectAllBtn">Select All</button>
                        <button type="button" class="btn btn-sm btn-primary downloadSelectedBtn">Download Selected</button>
                    </div>

                    <!-- Forms List -->
                    <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                        <form action="{{ route('forms.downloadSelected') }}" method="POST" class="formsForm">
                            @csrf
                            @forelse($formsGroup as $form)
                                <div class="form-check d-flex align-items-center gap-2 mb-1">
                                    <input type="hidden" name="titlename" value="{{ $occurrence }}">
                                    <input type="hidden" name="state_id[{{ $form->id }}]" value="{{ $form->state_id }}">
                                    <input type="hidden" name="branch_entity_id[{{ $form->id }}]" value="{{ $branch->branch_entity_id }}">
                                    <input type="hidden" name="selecteddate[{{ $form->id }}]" class="selecteddate" value="{{ old('selecteddate.'.$form->id) ?? '' }}">
                                    <input class="form-check-input" type="checkbox" name="forms[]" value="{{ $form->id }}" data-method="{{ $form->function_url_name }}">
                                    <label class="form-check-label flex-grow-1">{{ $form->form_name }}</label>
                                </div>
                            @empty
                                <p class="text-muted text-center">No {{ strtoupper(str_replace('_', ' ', $occurrence)) }} forms</p>
                            @endforelse
                        </form>
                    </div>

                </div>
            </div>
            @if($loop->iteration % 2 == 0)
                <div class="w-100"></div>
            @endif
        @endforeach
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    const occurrencePickers = {
        'daily': { type: 'date', format: "Y-m-d", altFormat: "d M Y" },
        'monthly': { type: 'month', format: "Y-m", altFormat: "F Y" },
        'quarterly': { type: 'month', format: "Y-m", altFormat: "F Y" },
        'half_yearly': { type: 'month', format: "Y-m", altFormat: "F Y" },
        'yearly': { type: 'year', format: "Y", altFormat: "Y" }
    };

    // Top Period Picker: Use Year picker only
    const topPeriodPicker = document.getElementById('topPeriodPicker');
    const topBtn = document.getElementById('topPeriodPickerBtn');
    if(topPeriodPicker && window.flatpickr){
        flatpickr(topPeriodPicker, {
            plugins: [new monthSelectPlugin({
                shorthand: true,
                dateFormat: "Y",
                altFormat: "Y"
            })],
            allowInput: false
        });
        if(topBtn){
            topBtn.addEventListener('click', () => topPeriodPicker._flatpickr.open());
        }
    }

    // All forms: select all / download
    const selectAllBtn = document.getElementById('selectAllBtn');
    selectAllBtn.addEventListener('click', () => {
        document.querySelectorAll('#allForms input[type="checkbox"]').forEach(cb => cb.checked = true);
    });
    const downloadBtn = document.getElementById('downloadSelectedBtn');
    downloadBtn.addEventListener('click', e => {
        e.preventDefault();
        const checked = document.querySelectorAll('#allForms input[type="checkbox"]:checked');
        if(checked.length === 0){ alert('Select at least one form'); return; }
        const form = document.getElementById('allForms');
        form.querySelectorAll('input[name="method[]"]').forEach(el => el.remove());
        checked.forEach(cb => {
            const hidden = document.createElement('input'); hidden.type='hidden'; hidden.name='method[]'; hidden.value=cb.dataset.method; form.appendChild(hidden);
        });
        const selectedValue = topPeriodPicker.value;
        document.querySelectorAll('input[id^="selecteddate"]').forEach(el => el.value = selectedValue);
        form.submit();
    });

    // Four Cards: Apply proper pickers
    document.querySelectorAll('.periodPicker').forEach(picker => {
        const occurrence = picker.closest('.card').querySelector('.card-title').innerText.trim().toLowerCase().replace(/ /g, '_');
        let config = {};
        if(occurrencePickers[occurrence]){
            if(occurrencePickers[occurrence].type === 'date'){
                config = {
                    dateFormat: occurrencePickers[occurrence].format,
                    altInput: true,
                    altFormat: occurrencePickers[occurrence].altFormat,
                    allowInput: false
                };
            } else if(occurrencePickers[occurrence].type === 'month'){
                config = {
                    plugins: [new monthSelectPlugin({
                        shorthand: true,
                        dateFormat: occurrencePickers[occurrence].format,
                        altFormat: occurrencePickers[occurrence].altFormat
                    })],
                    allowInput: false
                };
            } else if(occurrencePickers[occurrence].type === 'year'){
                config = {
                    plugins: [new monthSelectPlugin({
                        shorthand: true,
                        dateFormat: "Y",
                        altFormat: "Y"
                    })],
                    allowInput: false
                };
            }
        }
        if(window.flatpickr) flatpickr(picker, config);
    });

    document.querySelectorAll('.periodPickerBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const picker = btn.closest('.card').querySelector('.periodPicker');
            picker._flatpickr.open();
        });
    });

    // Select All / Download per card
    document.querySelectorAll('.selectAllBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.closest('.card').querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = true);
        });
    });

    document.querySelectorAll('.downloadSelectedBtn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            const form = btn.closest('.card').querySelector('.formsForm');
            const checked = form.querySelectorAll('input[type="checkbox"]:checked');
            if(checked.length === 0){ alert('Select at least one form'); return; }
            form.querySelectorAll('input[name="method[]"]').forEach(el => el.remove());
            checked.forEach(cb => {
                const hidden = document.createElement('input'); hidden.type='hidden'; hidden.name='method[]'; hidden.value=cb.dataset.method; form.appendChild(hidden);
            });
            const selectedValue = btn.closest('.card').querySelector('.periodPicker').value;
            form.querySelectorAll('.selecteddate').forEach(el => el.value = selectedValue);
            form.submit();
        });
    });

});
</script>
@endpush

@endsection
