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
                                <h4 class="card-title">Attendance & Payroll PDF Generaion List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                <form action="{{ url('All-pdf-generation-forms-list') }}" method="GET">
                                    @include('states.state_wise_format')
                                    </form>
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        
                                        
                                            <div class="table-responsive" id="other-table">
                                            <table id="Att_PAYTable" class="table table-striped table-bordered mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <th scope="col">State Name</th>
                                                            <th scope="col">Branch Code</th>
                                                            <th scope="col">Branch Name</th>
                                                            <th scope="col">Form Name</th>
                                                            <th scope="col">Periodic Cycle</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 1; ?>
                                                        @php
                                                            use Carbon\Carbon;
                                                        @endphp
                                                        @foreach($attendanceRegExists as $attendance)
                                                            @foreach($attendance['branches'] as $branch)
                                                                {{-- Attendance Registers --}}
                                                                @foreach($branch['attendance_registers'] as $register)
                                                                    <tr>
                                                                        <td>{{ $i++ }}</td>
                                                                        <td>{{ $attendance['state_name'] }}</td>
                                                                        <td>{{ $branch['branch_prefix'] }}</td>
                                                                        <td>{{ $branch['branch_name'] }}</td>
                                                                        <td>{{ optional($register['forms'])->form_name ?? 'N/A' }}</td>
                                                                   

                                                                        <td>{{ Carbon::parse($register['start_date'])->format('d M Y') }} to {{ Carbon::parse($register['end_date'])->format('d M Y') }}</td>
                                                                        <td>
                                                                            <a class="btn btn-primary btn-sm" 
                                                                            href="{{ url('pdf-generate/attendance/' . $branch['branch_entity_id'] . '/' . $register['start_date'] . ' to ' . $register['end_date'] . '/' . $branch['branch_prefix'] . '/' . optional($register['forms'])->form_prefix ) }}">
                                                                                View PDF
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                                {{-- Pay Registers --}}
                                                                @foreach($branch['pay_registers'] as $pay)
                                                                    <tr>
                                                                        <td>{{ $i++ }}</td>
                                                                        <td>{{ $attendance['state_name'] }}</td>
                                                                        <td>{{ $branch['branch_prefix'] }}</td>
                                                                        <td>{{ $branch['branch_name'] }}</td>
                                                                        <td>{{ optional($pay['forms'])->form_name ?? 'N/A' }}</td>
                                                                        <td>{{ \Carbon\Carbon::parse($pay['start_date'])->format('d M Y') }} to {{ \Carbon\Carbon::parse($pay['end_date'])->format('d M Y') }}</td>
                                                                        <td>
                                                                            <a class="btn btn-primary btn-sm" 
                                                                            href="{{ url('pdf-generate/pay/' . $branch['branch_entity_id'] . '/' . $pay['start_date'] . ' to ' . $pay['end_date'] . '/' . $branch['branch_prefix'] . '/' . optional($pay['forms'])->form_prefix ) }}">
                                                                                View PDF
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                            @endforeach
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