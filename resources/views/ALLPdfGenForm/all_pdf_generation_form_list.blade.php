<div class="wrapper">

    <div class="content-page">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">All PDF Generaion List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        
                                        
                                            <div class="table-responsive" id="other-table">
                                                <table id="user-list-table"
                                                    class="table table-striped table-bordered mt-4" role="grid">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <th scope="col">Form Name</th>
                                                            <th scope="col">Periodic Cycle</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 1; ?>
                                                        @foreach($attendanceRegExists as $attendance)
                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>Form 'T' Attendance Register</td>
                                                            <td>{{ \Carbon\Carbon::parse($attendance->monthly_start_date)->format('d M, Y') }} TO {{ \Carbon\Carbon::parse($attendance->monthly_end_date)->format('d M, Y') }}
                                                            </td>
                                                            <td>
                                                            <a class="btn btn-primary btn-sm" href="{{ url('pdf-generate/attendance/' . $attendance->branch_entity_id . '/' . $attendance->monthly_start_date . ' to ' . $attendance->monthly_end_date) }}">
                                                            Download
                                                                </a>
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                    @foreach($payRegExists as $pay)
                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>Form 'T' Pay Register</td>
                                                            <td>{{ \Carbon\Carbon::parse($pay->monthly_start_date)->format('d M, Y') }} TO {{ \Carbon\Carbon::parse($pay->monthly_end_date)->format('d M, Y') }}
                                                            </td>
                                                            <td>
                                                            <a class="btn btn-primary btn-sm" href="{{ url('pdf-generate/pay/' . $pay->branch_entity_id . '/' . $pay->monthly_start_date . ' to ' . $pay->monthly_end_date) }}">
                                                            Download
                                                                </a>
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                  
                                                    @foreach($leaveRegister as $leave)
                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>Form 'F' Leave Register </td>
                                                            <td>
                                                            </td>
                                                            <td>
                                                            <a class="btn btn-primary btn-sm" href="{{ url('leave-register-generate/leaveFormF/' . $leave->branch_entity_id) }}">
                                                            Download
                                                                </a>
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                    @foreach($childLabour as $child)
                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>Child Labour Register Form</td>
                                                            <td>
                                                            </td>
                                                            <td>
                                                            <a class="btn btn-primary btn-sm" href="{{ url('child-labour-form-generate/childLabour/' . $child->branch_entity_id) }}">
                                                            Download
                                                                </a>
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                    @foreach($maternityFormData as $maternary)
                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>Maternity Benefit Form</td>
                                                            <td>
                                                            </td>
                                                            <td>
                                                            <a class="btn btn-primary btn-sm" href="{{ url('maternity-form-generate/maternity/' . $maternary->branch_entity_id) }}">
                                                            Download
                                                                </a>
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                    @foreach($supensionData as $suspension)
                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>Suspension Register Form</td>
                                                            <td>{{ \Carbon\Carbon::parse($suspension->date_of_suspension)->format('d M, Y') }}
                                                            </td>
                                                            <td>
                                                            <a class="btn btn-primary btn-sm" href="{{ url('suspension-form-generate/suspensionForm/' . ($suspension->branch_entity_id ? $suspension->branch_entity_id : '') . '/' . $suspension->month) }}">
                                                            Download
                                                                </a>
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                    @foreach($advanceAmountData as $advanceAmount)
                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>Advance Register Form</td>
                                                            <td>{{ \Carbon\Carbon::parse($advanceAmount->month)->format('M, Y') }}
                                                            </td>
                                                            <td>
                                                            <a class="btn btn-primary btn-sm" href="{{ url('advance-amount-form-generate/advanceAmountForm/' . ($advanceAmount->branch_entity_id ) . '/' . $advanceAmount->month) }}">
                                                            Download
                                                                </a>
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                       
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>