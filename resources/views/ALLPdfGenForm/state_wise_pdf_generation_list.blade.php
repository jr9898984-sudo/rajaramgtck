<div class="wrapper">
   
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4"> PDF Generation  </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ PDF Generation  </li>
            </ol>

            <div class="content-page">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                
            @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                          
                            <h4 class="card-title">
                            @if(!empty($state))
                            @foreach($state as $state_value)
                            <td>{{ $state_value->state_name }}</td> PDF Generation List
                            @endforeach
                            @endif
                           </h4> 

                         
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        
                                        
                                            <div class="table-responsive" id="other-table">
                                            <table id="Att_PAYTable" class="table table-striped table-bordered mt-4">
                                                    <thead>
                                                                    <th scope="col">S.No</th>
                                                            <th scope="col">Branch Name</th>
                                                            <th scope="col">Form Name</th>
                                                            <th scope="col">Periodic Cycle</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                                <?php $i = 1; ?>
                                                                @if(!empty($attendanceRegister))
                                                                    @foreach($attendanceRegister as $attendance)
                                                                        <tr>
                                                                            <td>{{ $i++ }}</td>
                                                                            <td>{{ $attendance->branch_name }}</td>
                                                                            <td>Form 'T' Attendance Register</td>
                                                                            <td>{{ \Carbon\Carbon::parse($attendance->monthly_start_date)->format('d M, Y') }} TO {{ \Carbon\Carbon::parse($attendance->monthly_end_date)->format('d M, Y') }}</td>
                                                                            <td>
                                                                                <a class="btn btn-primary btn-sm" href="{{ url('pdf-generate/attendance/' . $attendance->branch_entity_id . '/' . $attendance->monthly_start_date . ' to ' . $attendance->monthly_end_date) }}">
                                                                                    Download
                                                                                </a>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endif

                                                                @if(!empty($payRegister))
                                                                    @foreach($payRegister as $pay)
                                                                        <tr>
                                                                            <td>{{ $i++ }}</td>
                                                                            <td>{{ $pay->branch_name }}</td>
                                                                            <td>{{ $attendance->branch_code }}</td>

                                                                            <td>Form 'T' Pay Register</td>
                                                                            <td>{{ \Carbon\Carbon::parse($pay->monthly_start_date)->format('d M, Y') }} TO {{ \Carbon\Carbon::parse($pay->monthly_end_date)->format('d M, Y') }}</td>
                                                                            <td>
                                                                                <a class="btn btn-primary btn-sm" href="{{ url('pdf-generate/pay/' . $pay->branch_entity_id . '/' . $pay->monthly_start_date . ' to ' . $pay->monthly_end_date) }}">
                                                                                    Download
                                                                                </a>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endif  

                                                                @if(!empty($suspensionRegister))
                                                                @foreach($suspensionRegister as $suspension)
                                                                        <tr>
                                                                            <td>{{ $i++ }}</td>
                                                                            <td>@if(isset($attendance->branch_name))
                                                                                    {{ $attendance->branch_name }}

                                                                                @endif
                                                                                </td>
                                                                            <td>Form 1 Suspension Register </td>
                                                                            <td>{{ \Carbon\Carbon::parse($suspension->date_of_suspension)->format('M, Y') }}</td>

                                                                               @php $date = \Carbon\Carbon::parse($suspension->date_of_suspension);
                                                                                $month = $date->month; @endphp

                                                                            <td>
                                                                            <a class="btn btn-primary btn-sm" href="{{ url('suspension-form-generate/suspensionForm/' . ($suspension->branch_entity_id ? $suspension->branch_entity_id : '') . '/' . $month)  }}">
                                                                            Download
                                                                                </a>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endif

                                                                @if(!empty($childLabourRegister))
                                                                    @foreach($childLabourRegister as $ChildLabourdetails)
                                                                        <tr>
                                                                            <td>{{ $i++ }}</td>
                                                                            <td>{{ $ChildLabourdetails->branch_name }}</td>
                                                                            <td>Form 'A' Child Labour Register</td>
                                                                            <td>{{ \Carbon\Carbon::parse($ChildLabourdetails->month_year)->format(' M, Y') ?? 'N/A' }}</td>
                                                                            <td>
                                                                            <a class="btn btn-primary btn-sm" href="{{ url('child-labour/childLabour/' . $ChildLabourdetails->branch_entity_id . '/' . $ChildLabourdetails->month_year) }}">
                                                                            Download
                                                                                </a>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endif
                                                                @if(!empty($advanceAmountRegister))
                                                                @foreach($advanceAmountRegister as $advar)
                                                                 <tr>
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>{{ $advar->branch_name }}</td>
                                                                    <td>Form III Advance Register </td>
                                                                    <td>{{ \Carbon\Carbon::parse($advar->month)->format('M, Y') }}</td>
                                                                        <td>
                                                                        <a class="btn btn-primary btn-sm" href="{{ url('advance-amount-form-generate/advanceAmountForm/' . ($advar->branch_entity_id ) . '/' . $advar->month) }}">
                                                                            Download
                                                                        </a>
                                                                    </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endif

                                                                    @if(!empty($maternityRegister))
                                                                        @foreach($maternityRegister as $maternary)
                                                                            <tr>
                                                                                <td>{{ $i++ }}</td>
                                                                                <td>{{ $maternary->branch_name }}</td>
                                                                                <td>Form 'A' Maternity Benefit Register</td>
                                                                                <td> {{ $maternary->maternity_start_date ? \Carbon\Carbon::parse($maternary->maternity_start_date)->format('M Y') : 'N/A' }}    </td>
                                                                                <td>
                                                                                <a class="btn btn-primary btn-sm" href="{{ url('maternity-form-generate/maternity/' . $maternary->branch_entity_id . '/' . $maternary->employee_id . '/' . \Carbon\Carbon::parse($maternary->maternity_start_date)->year . '/' . \Carbon\Carbon::parse($maternary->maternity_start_date)->month) }}">
                                                                                Download
                                                                                    </a>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @endif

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



<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>



<!-- Bootstrap JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>
        window.addEventListener('DOMContentLoaded', event => {
    const datatablesSimple = document.getElementById('Att_PAYTable'); // Correct ID
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});

</script>