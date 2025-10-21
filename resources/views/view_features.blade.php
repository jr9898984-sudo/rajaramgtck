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

            <!-- Top Month Picker -->
            <div class="card shadow-sm mb-3 p-3">
                <h5 class="card-title mb-3">Select Month:</h5>
                <div class="d-flex gap-2">
                    <input type="text" id="topPeriodPicker" class="form-control form-control-sm" placeholder="Select Month" readonly>
                    <button class="btn btn-primary btn-sm" id="topPeriodPickerBtn">Filter</button>
                </div>
            </div>

            <!-- All Forms -->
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

    <!-- Period Cards -->
    <div class="row g-3 mt-4">
        @foreach($formsByOccurrence as $occurrence => $formsGroup)
            <div class="col-12 col-md-6">
                <div class="card shadow-sm p-3 h-100 mb-3">
                    <h5 class="card-title mb-3 text-center">{{ strtoupper(str_replace('_',' ', $occurrence)) }}</h5>

                    <div class="d-flex gap-2 mb-2 period-container" data-occurrence="{{ $occurrence }}">
                        @php
                            $years = range(date('Y'), 2000);
                            $currentMonth = date('n');
                            $currentYear = date('Y');
                        @endphp

                        @if($occurrence === 'yearly')
                            <select class="form-select form-select-sm periodPickerYearly">
                                <option value="">Select Year</option>
                                @foreach($years as $year)
                                    @php $disabled = ($year == $currentYear && $currentMonth < 12) ? 'disabled' : ''; @endphp
                                    <option value="{{ $year }}" {{ $disabled }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        @elseif($occurrence === 'quarterly' || $occurrence === 'half_yearly')
                            <select class="form-select form-select-sm periodYearSelect">
                                <option value="">Select Year</option>
                                @foreach($years as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                            <select class="form-select form-select-sm periodValueSelect" disabled>
                                <option value="">Select Period</option>
                            </select>
                        @else
                            <input type="text" class="form-control form-control-sm periodPicker" placeholder="Select Month" readonly>
                        @endif

                        <button class="btn btn-primary btn-sm periodPickerBtn">Filter</button>
                    </div>

                    <div class="d-flex justify-content-end mt-2 gap-2 mb-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary selectAllBtn">Select All</button>
                        <button type="button" class="btn btn-sm btn-primary downloadSelectedBtn">Download Selected</button>
                    </div>

                    <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                        <form action="{{ route('forms.downloadSelected') }}" method="POST" class="formsForm">
                            @csrf
                            @forelse($formsGroup as $form)
                                <div class="form-check d-flex align-items-center gap-2 mb-1">
                                    <input type="hidden" name="titlename" value="{{ $occurrence }}">
                                    <input type="hidden" name="state_id[{{ $form->id }}]" value="{{ $form->state_id }}">
                                    <input type="hidden" name="branch_entity_id[{{ $form->id }}]" value="{{ $branch->branch_entity_id }}">
                                    <input type="hidden" name="selecteddate[{{ $form->id }}]" class="selecteddate" value="">
                                    <input class="form-check-input" type="checkbox" name="forms[]" value="{{ $form->id }}" data-method="{{ $form->function_url_name }}">
                                    <label class="form-check-label flex-grow-1">{{ $form->form_name }}</label>
                                </div>
                            @empty
                                <p class="text-muted text-center">No {{ strtoupper(str_replace('_',' ',$occurrence)) }} forms</p>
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
    const today = new Date();
    const currentYear = today.getFullYear();
    const currentMonth = today.getMonth() + 1;
    let topPickerValue = '';

    // Top Month Picker
    if(window.flatpickr){
        flatpickr("#topPeriodPicker", {
            plugins: [new monthSelectPlugin({shorthand: true,dateFormat: "Y-m",altFormat: "F Y"})],
            allowInput: false,
            maxDate: new Date(currentYear, currentMonth-1),
            onChange: function(selectedDates, dateStr){ topPickerValue = dateStr; }
        });
    }

    document.getElementById('topPeriodPickerBtn').addEventListener('click', function(e){
        e.preventDefault();
        if(!topPickerValue){ alert('Select a month first'); return; }
        document.querySelectorAll('#allForms .selecteddate').forEach(el => el.value = topPickerValue);
    });

    document.getElementById('downloadSelectedBtn').addEventListener('click', function(e){
        e.preventDefault();
        const form = document.getElementById('allForms');
        const checked = form.querySelectorAll('input[type="checkbox"]:checked');
        if(checked.length===0){ alert('Select at least one form'); return; }

        checked.forEach(cb=>{
            const id = cb.id.replace('formCheck','');
            document.getElementById('selecteddate'+id).value = topPickerValue;

            const hiddenMethod = document.createElement('input');
            hiddenMethod.type = 'hidden';
            hiddenMethod.name = 'method[]';
            hiddenMethod.value = cb.dataset.method;
            form.appendChild(hiddenMethod);
        });

        form.submit();
    });

    // Monthly Pickers
    if(window.flatpickr){
        document.querySelectorAll('.periodPicker').forEach(picker=>{
            flatpickr(picker,{
                plugins:[new monthSelectPlugin({shorthand:true,dateFormat:"Y-m",altFormat:"F Y"})],
                allowInput:false,
                maxDate:new Date(currentYear,currentMonth-1),
                onChange:function(selectedDates, dateStr){
                    picker.dataset.selectedMonth = dateStr;
                    const card = picker.closest('.card');
                    if(card) card.querySelectorAll('.selecteddate').forEach(el=>el.value = dateStr);
                }
            });
        });
    }

    // Quarterly / Half-Yearly dependent dropdown
    document.querySelectorAll('.period-container').forEach(container=>{
        const occurrence = container.dataset.occurrence;
        if(occurrence==='quarterly'||occurrence==='half_yearly'){
            const yearSelect = container.querySelector('.periodYearSelect');
            const valueSelect = container.querySelector('.periodValueSelect');

            yearSelect.addEventListener('change', function(){
                const selectedYear = parseInt(this.value);
                valueSelect.innerHTML = '<option value="">Select Period</option>';
                valueSelect.disabled = !selectedYear;
                if(!selectedYear) return;

                if(occurrence==='quarterly'){
                    const quarters = [
                        {id:'Q1', name:'Q1 (Jan - Mar)', endMonth:3},
                        {id:'Q2', name:'Q2 (Apr - Jun)', endMonth:6},
                        {id:'Q3', name:'Q3 (Jul - Sep)', endMonth:9},
                        {id:'Q4', name:'Q4 (Oct - Dec)', endMonth:12},
                    ];
                    quarters.forEach(q=>{
                        let option = document.createElement('option');
                        option.value = `${selectedYear}-${q.id}`;
                        option.textContent = `${selectedYear} - ${q.name}`;
                        if(selectedYear==currentYear && currentMonth < q.endMonth) option.disabled=true;
                        valueSelect.appendChild(option);
                    });
                } else if(occurrence==='half_yearly'){
                    const halves = [
                        {id:'H1', name:'H1 (Jan - Jun)', endMonth:6},
                        {id:'H2', name:'H2 (Jul - Dec)', endMonth:12},
                    ];
                    halves.forEach(h=>{
                        let option = document.createElement('option');
                        option.value = `${selectedYear}-${h.id}`;
                        option.textContent = `${selectedYear} - ${h.name}`;
                        if(selectedYear==currentYear && currentMonth < h.endMonth) option.disabled=true;
                        valueSelect.appendChild(option);
                    });
                }
            });
        }
    });

    // Filter buttons in cards
    document.querySelectorAll('.periodPickerBtn').forEach(btn=>{
        btn.addEventListener('click', e=>{
            e.preventDefault();
            const card = btn.closest('.card');
            const occurrence = card.querySelector('.card-title').innerText.toLowerCase();
            let selectedValue = '';

            if(occurrence.includes('monthly')){
                const picker = card.querySelector('.periodPicker');
                selectedValue = picker.dataset.selectedMonth || '';
            } 
            else if(occurrence.includes('quarterly')){
                const val = card.querySelector('.periodValueSelect').value; 
                if(val){
                    const [year, q] = val.split('-');
                    const monthMap = {Q1:'03', Q2:'06', Q3:'09', Q4:'12'};
                    selectedValue = `${year}-${monthMap[q]}`;
                }
            }
            else if(occurrence.includes('half')){
                const val = card.querySelector('.periodValueSelect').value; 
                if(val){
                    const [year, h] = val.split('-');
                    const monthMap = {H1:'06', H2:'12'};
                    selectedValue = `${year}-${monthMap[h]}`;
                }
            }
            else if(occurrence.includes('yearly')){
                const year = card.querySelector('.periodPickerYearly').value;
                if(year) selectedValue = year;
            }

            if(!selectedValue){ alert('Select a period'); return; }

            card.querySelectorAll('.selecteddate').forEach(el=>el.value=selectedValue);
        });
    });

      // Select All buttons in cards
    document.querySelectorAll('.selectAllBtn').forEach(btn=>{
        btn.addEventListener('click', ()=>{
            btn.closest('.card').querySelectorAll('input[type="checkbox"]').forEach(cb=>cb.checked=true);
        });
    });

    // Download Selected buttons in cards
    document.querySelectorAll('.downloadSelectedBtn').forEach(btn=>{
        btn.addEventListener('click', e=>{
            e.preventDefault();
            const card = btn.closest('.card');
            const form = card.querySelector('.formsForm');
            const checked = form.querySelectorAll('input[type="checkbox"]:checked');
            if(checked.length===0){ alert('Select at least one form'); return; }

            // Determine selectedValue automatically based on occurrence
            let selectedValue = '';
            const occurrence = card.querySelector('.card-title').innerText.toLowerCase();

            if(occurrence.includes('monthly')){
                const picker = card.querySelector('.periodPicker');
                selectedValue = picker.dataset.selectedMonth || '';
            } 
            else if(occurrence.includes('quarterly')){
                const val = card.querySelector('.periodValueSelect').value; 
                if(val){
                    const [year, q] = val.split('-');
                    const monthMap = {Q1:'03', Q2:'06', Q3:'09', Q4:'12'};
                    selectedValue = `${year}-${monthMap[q]}`;
                }
            }
            else if(occurrence.includes('half')){
                const val = card.querySelector('.periodValueSelect').value; 
                if(val){
                    const [year, h] = val.split('-');
                    const monthMap = {H1:'06', H2:'12'};
                    selectedValue = `${year}-${monthMap[h]}`;
                }
            }
            else if(occurrence.includes('yearly')){
                const year = card.querySelector('.periodPickerYearly').value;
                if(year) selectedValue = year;
            }

            if(!selectedValue){ alert('Select a period first'); return; }

            // Set hidden selecteddate inputs
            form.querySelectorAll('.selecteddate').forEach(el=>el.value=selectedValue);

            // Append method[] hidden inputs
            checked.forEach(cb=>{
                const hidden=document.createElement('input');
                hidden.type='hidden'; hidden.name='method[]'; hidden.value=cb.dataset.method;
                form.appendChild(hidden);
            });

            // Submit form
            form.submit();
        });
    });

});
// Top "Select All" button for main All Forms list
document.getElementById('selectAllBtn').addEventListener('click', function(){
    document.querySelectorAll('#allForms input[type="checkbox"]').forEach(cb=>cb.checked = true);
});

</script>
@endpush

@endsection
