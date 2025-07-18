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

        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Edit Attendance Register</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('atten-reg-update', $attendance->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Monthly Attendance Fields --}}
                            <div class="row mb-4">
                                <h5 class="mb-3">Monthly Attendance Details</h5>

                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control"
                                        name="employee_id"
                                        value="{{ $attendance->system_employee_id }}" readonly>
                                    <label class="ps-4">System Employee ID</label>
                                </div>

                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control"
                                        name="monthly_start_date"
                                        value="{{ $attendance->monthly_start_date }}" readonly>
                                    <label class="ps-4">Start Date</label>
                                </div>

                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control"
                                        name="monthly_end_date"
                                        value="{{ $attendance->monthly_end_date }}" readonly>
                                    <label class="ps-4">End Date</label>
                                </div>
                            </div>

                            {{-- Daily Attendance Inputs: 4 per Row --}}
                            <div class="row">
                                <h5 class="mb-3">Daily Attendance (Edit)</h5>
                                @foreach($dailyAttendance->chunk(4) as $chunk)
                                    <div class="row mb-2">
                                        @foreach($chunk as $entry)
                                            <div class="col-md-3">
                                                <div class="card p-2 shadow-sm">
                                                    <label class="form-label fw-bold">
                                                        {{ \Carbon\Carbon::parse($entry->attendance_date)->format('d-m-Y') }}
                                                    </label>
                                                    <input type="text"
                                                        name="daily[{{ $entry->attendance_date }}]"
                                                        value="{{ $entry->attendance_status }}"
                                                        class="form-control"
                                                        maxlength="5"
                                                        required>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-success">Update</button>
                                <a href="{{ url('/attendance-month') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
