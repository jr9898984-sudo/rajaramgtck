<!-- Modal -->
<div class="modal fade" id="CalenderviewModal" tabindex="-1" aria-labelledby="CalenderviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl w-100" style="max-width: 1300px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="CalenderviewModalLabel">Edit Calendar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Edit Calendar</h4>
                    </div>
                    <div class="card-body">
                    <form id="calnderForm" action="{{ route('calender.storeOrUpdate') }}" method="POST">
                            @csrf
                            <meta name="csrf-token" content="{{ csrf_token() }}">
                            <input type="hidden" name="calender_id" id="calendar_id" required>

                            <div class="row">
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control" id="name_of_act" name="name_of_act" placeholder="Name of the Act" required>
                                    <label for="name_of_act" class="ps-4">Name of Act <span class="requiredClass">*</span></label>
                                </div>

                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control" id="type_of_act" name="type_of_act" placeholder="Type of Act" required>
                                    <label for="type_of_act" class="ps-4">Type of Act <span class="requiredClass">*</span></label>
                                </div>

                                <div class="form-floating col-md-4 mb-3">
                                    <textarea class="form-control" id="description" name="description" placeholder="Description" required></textarea>
                                    <label for="description" class="ps-4">Description <span class="requiredClass">*</span></label>
                                </div>

                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control" id="form_name_number" name="form_name_number" placeholder="Form Name Number" required>
                                    <label for="form_name_number" class="ps-4">Form Name Number <span class="requiredClass">*</span></label>
                                </div>

                                <div class="form-floating col-md-4 mb-3">
                                <select id="stateId" name="stateId" class="form-control">
                                    <option value="0" {{ isset($cal) && ($cal->stateId == 0 || empty($cal->stateId)) ? 'selected' : '' }}>All</option>
                                    <option value="">Select State</option>
                                    @foreach($states as $st)
                                        <option value="{{ $st->id }}" {{ isset($cal) && $cal->stateId == $st->id ? 'selected' : '' }}>
                                            {{ $st->state_name }}
                                        </option>
                                    @endforeach
                                </select>

                                    <label for="stateId" class="ps-4">State</label>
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
                                <!-- Submit & Cancel Buttons -->
                                <div class="form-group col-md-12 text-center">
                                    <button class="btn btn-primary bg-dark" type="submit">Update</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </div> <!-- End Row -->
                        </form>
                    </div> <!-- End Card Body -->
                </div> <!-- End Card -->
            </div> <!-- End Modal Body -->
        </div> <!-- End Modal Content -->
    </div>
</div>

