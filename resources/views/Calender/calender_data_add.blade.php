<div class="content-page">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="row justify-content-center">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">
                            {{ isset($childLabour) ? 'Edit Calendar ' : 'Add Calendar ' }}
                        </h4>
                    </div>

                    <div class="card-body">
                        <div class="new-user-info">
                        <form id="childLabourForm" action="{{ isset($childLabour) ? route('calender.storeOrUpdate', $childLabour->id) : route('calender.storeOrUpdate') }}" method="POST" novalidate>
                                @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">

                                @if(isset($childLabour))
                                    <input type="hidden" name="id" value="{{ $childLabour->id }}">
                                @endif

                                <div class="row">
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('name_of_act') is-invalid @enderror" id="name_of_act" name="name_of_act" value="{{ old('name_of_act', $childLabour->name_of_act ?? '') }}" placeholder="Name of the Act" required>
                                        <label for="name_of_act" class="ps-4">Name of Act <span class="requiredClass">*</span></label>
                                        @error('name_of_act')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('type_of_act') is-invalid @enderror" id="type_of_act" name="type_of_act" value="{{ old('type_of_act', $childLabour->type_of_act ?? '') }}" placeholder="Type of Act" required>
                                        <label for="type_of_act" class="ps-4">Type of Act <span class="requiredClass">*</span></label>
                                        @error('type_of_act')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" placeholder="Description" required>{{ old('description', $childLabour->description ?? '') }}</textarea>
                                        <label for="description" class="ps-4">Description <span class="requiredClass">*</span></label>
                                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <!-- New field for form_name_number -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('form_name_number') is-invalid @enderror" id="form_name_number" name="form_name_number" value="{{ old('form_name_number', $childLabour->form_name_number ?? '') }}" placeholder="Form Name Number" required>
                                        <label for="form_name_number" class="ps-4">Form Name Number <span class="requiredClass">*</span></label>
                                        @error('form_name_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <!-- State ID -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="stateId" name="stateId" class="form-control @error('stateId') is-invalid @enderror">
                                            <option value="">Select State</option>
                                            @foreach($states as $st)
                                                <option value="{{ $st->id }}" {{ old('stateId', $childLabour->stateId ?? '') == $st->id ? 'selected' : '' }}>
                                                    {{ $st->state_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="stateId" class="ps-4">State</label>
                                        @error('stateId')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    @php
                                            $fields = [
                                                'activity_type' => 'Activity Type',
                                                'frequency' => 'Frequency',
                                                'start_period' => 'Start Period',
                                                'end_period' => 'End Period',
                                                'due_date' => 'Due Date',
                                                'applicability' => 'Applicability',
                                                'payment_mode' => 'Payment Mode',
                                                'type' => 'Type',
                                                'remarks' => 'Remarks'
                                            ];
                                            $frequencyOptions = ['Monthly', 'Quarterly', 'Half Yearly', 'Annually'];
                                        @endphp

                                        @foreach ($fields as $key => $label)
                                            <div class="form-floating col-md-4 mb-3">
                                                @if($key == 'end_period' || $key == 'start_period' || $key == 'due_date')
                                                    <input type="date" class="form-control @error($key) is-invalid @enderror" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $childLabour->$key ?? '') }}" required>
                                                
                                                @elseif($key == 'frequency') 
                                                    <select class="form-select @error($key) is-invalid @enderror" id="{{ $key }}" name="{{ $key }}" required>
                                                        <option value="">Select Frequency</option>
                                                        @foreach($frequencyOptions as $option)
                                                            <option value="{{ $option }}" {{ old($key, $childLabour->$key ?? '') == $option ? 'selected' : '' }}>
                                                                {{ $option }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                
                                                @elseif($key == 'remarks')
                                                    <textarea class="form-control @error($key) is-invalid @enderror" id="{{ $key }}" name="{{ $key }}" placeholder="{{ $label }}">{{ old($key, $childLabour->$key ?? '') }}</textarea>
                                                
                                                @else
                                                    <input type="text" class="form-control @error($key) is-invalid @enderror" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $childLabour->$key ?? '') }}" placeholder="{{ $label }}" required>
                                                @endif

                                                <label for="{{ $key }}" class="ps-4">{{ $label }} <span class="requiredClass">*</span></label>
                                                @error($key)
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        @endforeach


                                    <!-- Submit & Cancel -->
                                    <div class="form-group col-md-12 text-center">
                                        <button class="btn btn-primary bg-dark" type="submit">
                                            {{ isset($childLabour) ? 'Update' : 'Submit' }}
                                        </button>
                                        <a href="/calendar-list" class="btn btn-danger">Cancel</a>
                                    </div>
                                </div> <!-- End Row -->
                            </form>
                        </div> <!-- End New User Info -->
                    </div>
                </div> <!-- End Card -->
            </div>
        </div>
    </div>
</div>

<style>
    .requiredClass {
        color: red;
    }
</style>


