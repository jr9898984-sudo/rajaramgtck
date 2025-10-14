@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">
        Features for Branch: <span class="text-primary">{{ $branch->branch_name }}</span>
    </h3>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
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

            <!-- Month/Year Filter -->
            <div class="card shadow-sm mb-3 p-3">
                <h5 class="card-title mb-3">Select Month / Year:</h5>
                <div class="d-flex gap-2">
                    <input type="text" id="monthPicker" class="form-control form-control-sm" placeholder="Select month" readonly>
                    <button class="btn btn-primary btn-sm" id="monthPickerBtn">Filter</button>
                </div>
            </div>

            <!-- Forms -->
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
                                <!-- Hidden fields per form -->
                                <input type="hidden" name="state_id[{{ $form->id }}]" value="{{ $form->state_id }}">
                                <input type="hidden" name="branch_entity_id[{{ $form->id }}]" value="{{ $branch->branch_entity_id }}">
                                <input type="hidden" name="selecteddate[{{ $form->id }}]" id="selecteddate{{ $form->id }}" value="{{ old('selecteddate.'.$form->id) ?? '' }}">

                                <!-- Checkbox -->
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
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // Month Picker
    const monthPicker = document.getElementById('monthPicker');
    const monthBtn = document.getElementById('monthPickerBtn');
    if (monthPicker && window.flatpickr) {
        flatpickr(monthPicker, {
            plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m", altFormat: "F Y" })],
            allowInput: false,
        });
        if (monthBtn) monthBtn.addEventListener('click', () => monthPicker._flatpickr.open());
    }

    // Select All button
    const selectAllBtn = document.getElementById('selectAllBtn');
    selectAllBtn.addEventListener('click', function() {
        document.querySelectorAll('#allForms input[type="checkbox"]').forEach(cb => cb.checked = true);
    });

    // Download Selected button: submit only selected methods
    const downloadBtn = document.getElementById('downloadSelectedBtn');
    const form = document.getElementById('allForms');

    downloadBtn.addEventListener('click', function(e) {
        e.preventDefault();

        const checked = document.querySelectorAll('#allForms input[type="checkbox"]:checked');
        if(checked.length === 0){
            alert('Please select at least one form.');
            return;
        }

        // Remove previous hidden method inputs
        form.querySelectorAll('input[name="method[]"]').forEach(el => el.remove());

        // Add hidden inputs for selected methods
        checked.forEach(cb => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'method[]';
            hidden.value = cb.dataset.method;
            form.appendChild(hidden);
        });

        form.submit();
    });

    // Sync selected month to all hidden fields
    const updateSelectedDates = () => {
        const value = monthPicker.value;
        document.querySelectorAll('input[id^="selecteddate"]').forEach(el => el.value = value);
    }

    // Initial update
    updateSelectedDates();

    // Update on change
    monthPicker.addEventListener('change', updateSelectedDates);

});
</script>
@endpush

@endsection
