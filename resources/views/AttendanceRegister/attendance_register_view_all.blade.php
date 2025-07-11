
<div class="content-page">
    <div class="container-fluid px-4">
        <h1 class="mt-4">Attendance Register</h1>
        <ol class="mb-4">Dashboard / Attendance Register Details</ol>

        <div class="card shadow-lg">
            <div class="card-header">
                <h2 class="font-weight-bold mb-0">Employee Attendance Register Details</h2>
            </div>

            <div class="card-body">
                <!-- Employee Info Table -->
                <section>
                    <table class="table table-bordered shadow-sm">
                        <tbody>
                            <tr>
                                <td>Branch Name:<br><strong>{{ $attendanceDetails['monthly_attendance']->branch_name }}</strong></td>
                                <td>Employee ID:<br><strong>{{ $attendanceDetails['monthly_attendance']->system_employee_id }}</strong></td>
                                <td>Employee Name:<br><strong>{{ $attendanceDetails['monthly_attendance']->full_name }}</strong></td>
                                <td>Designation:<br><strong>{{ $attendanceDetails['monthly_attendance']->designation_name }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <!-- Daily Attendance Table -->
                <div class="table-responsive mt-4">
                    <table class="table table-bordered text-center shadow-sm">
                        <tbody>
                            @foreach ($attendanceDetails['daily_attendance']->chunk(4) as $row)
                                <tr>
                                    @foreach ($row as $record)
                                        <td>
                                            <strong>{{ \Carbon\Carbon::parse($record->attendance_date)->format('d F-Y') }}</strong><br>
                                            @php
                                                $class = match($record->attendance_status) {
                                                    'P' => 'text-success fw-bold',
                                                    'A' => 'text-danger fw-bold',
                                                    'W/O' => 'text-warning fw-bold',
                                                    default => 'text-secondary fw-bold'
                                                };
                                            @endphp
                                            <span class="{{ $class }}">{{ $record->attendance_status }}</span>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Back Button -->
                <div class="form-group text-center">
                    <button type="button" class="btn btn-danger mt-4" onclick="history.back()">Back</button>
                </div>
            </div>
        </div>
    </div>
</div>

