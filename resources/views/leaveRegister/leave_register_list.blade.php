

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
            <!-- Search Form -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Leave Register</h4>
                            </div>
                        </div>
                        <div class="card-body">

                        
                        <form action="{{ url('/leave-register-list') }}" method="GET">
                                <div class="row">
                                    @include('PayRegister.common_ceb_files')
                                </div>
                                <div class="form-group mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    @if (request()->has('branchSelect'))
                                        <a href="{{ url('form-b-lwf-list') }}" class="btn btn-dark ms-2">List All</a>
                                    @endif
                                </div>
                            </form>

                
                  
                            <div class="table-responsive">
                            <table id="leaveReg" class="table table-striped table-bordered mt-4">                                <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>Branch Name</th>
                                        <th>Employee Name</th>
                                        <th>Employee ID</th>
                                        <th>Year</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; ?>
                                    @foreach($detailsData as $detail)
                                        <tr>
                                            <td>{{$i++}}</td>
                                            <td>{{ $detail->branch_name }}</td>
                                            <td>{{ $detail->fullname }}</td>
                                            <td>{{ $detail->employee_id }}</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->monthly_start_date)->format('Y') }}</td>
                                            <td>
                                            <a class="btn btn-primary btn-sm" href="{{ url('leave-register-formf-generate/leaveFormF/' . $detail->branch_entity_id . '/' . $detail->employee_id . '/' . \Carbon\Carbon::parse($detail->monthly_start_date)->format('Y')) }}">
                                                Download Form F
                                            </a>

                                            <a class="btn btn-secondary btn-sm" href="{{ url('leave-register-formh-generate/leaveFormH/' . ($detail->branch_entity_id ) . '/' . $detail->employee_id . '/' . \Carbon\Carbon::parse($detail->monthly_start_date)->format('Y')) }}">
                                                Download Form H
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

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->


<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('leaveReg');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

