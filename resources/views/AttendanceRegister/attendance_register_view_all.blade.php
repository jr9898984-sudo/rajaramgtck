    <div class="content-page">
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Attendance Register</h1>
            <ol class="mb-4" style="padding-left: 0;">
                Dashboard / Attendance Register Details
            </ol>

            @if ($errors->any())
                <div class="alert alert-danger shadow-lg">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card shadow-lg">
                        <div class="card-header d-flex justify-content-between align-items-center shadow-sm p-3">
                            <div class="header-title">
                                <h2 class="font-weight-bold mb-0">Employee Attendance Register Details</h2>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="new-user-info">

                                <!-- Employee Info Section -->
                                <section>
                                    <table class="table table-bordered shadow-sm">
                                        <tbody>
                                            <tr>
                                                <td>Branch Name: <br><strong>{{ $attendanceDetails->branch_name }}</strong></td>
                                                <td>Employee Id: <br><strong>{{ $attendanceDetails->employee_id }}</strong></td>
                                                <td>Employee Name: <br><strong>{{ $attendanceDetails->full_name }}</strong></td>
                                                <td>Designation Name: <br><strong>{{ $attendanceDetails->designation_name }}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </section>

                                <!-- Employee Non-Date Fields -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-bordered shadow-sm">
                                            <tbody>
                                                <tr>
                                                @foreach($nonDateColumns as $key => $value)
                                                        <td>
                                                            {{ collect(preg_split('/_+/', $key))
                                                                ->map(fn($word) => ucfirst($word))
                                                                ->implode(' ') }}: <br> 
                                                            <strong>
                                                                {!! (function($v) {
                                                                    return is_string($v) && preg_match('/^\[.*\]$/', $v) 
                                                                        ? implode(', ', json_decode($v, true)) 
                                                                        : (is_iterable($v) 
                                                                            ? implode(', ', collect($v)->map(fn($item) => is_array($item) || is_object($item) ? json_encode($item) : $item)->toArray()) 
                                                                            : e($v));
                                                                })($value) !!}
                                                            </strong>
                                                        </td>
                                                    @endforeach

                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                              <!-- Attendance Records -->
                                    <div class="border border-3 border-dark p-3 mb-4 shadow-lg">
                                        @foreach(array_chunk($dateColumns, 8, true) as $chunk)
                                            <div class="row">
                                                @foreach($chunk as $key => $value)
                                                    <div class="col-md-3 mb-4">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered shadow-sm text-center">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="text-center">
                                                                            @php
                                                                                $formattedKey = strtotime($key) 
                                                                                    ? \Carbon\Carbon::parse($key)->format('d M Y') 
                                                                                    : Str::of($key)->replace('_', ' ')->title() . ':';

                                                                                $class = collect([
                                                                                    'P' => 'text-success font-weight-bold fs-2',
                                                                                    'A' => 'text-danger font-weight-bold fs-2',
                                                                                    'H' => 'text-primary font-weight-bold fs-2'
                                                                                ])->first(fn($c, $k) => str_contains($value, $k), 'text-dark font-weight-bold fs-3');
                                                                            @endphp
                                                                            
                                                                            <span class="{{ $class }}">
                                                                                {{ $formattedKey }}<br>
                                                                                <h3><span class="{{ $class }}">{{ $value }}</span></h3>
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                    <!-- Back Button -->
                                    <div class="form-group text-center">
                                        <button type="button" class="btn btn-danger mt-2 mx-4 shadow-sm" onclick="window.location='{{ url('/attendance') }}'">Back</button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
