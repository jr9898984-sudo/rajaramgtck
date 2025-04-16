
<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
    <!-- Welcome Section -->  
    <h1 class="mt-4">Company Wise Bulk List</h1>
    <ol class=" mb-4" style="padding-left: 0;">
        <li class="breadcrumb-item active">Dashboard/Company Wise Bulk List</li>
    </ol>
    @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }} 
                </div>
            @endif
            <!-- Success and Error Messages -->
            @if (session('success')) <div class="alert alert-success">{{ session('success') }} @if(session('danger')) <b class="alert alert-danger">{{ session('danger') }}</b> @endif @if(session()->has('exportData')) <a href="{{ route('download.mismatchedEmployees') }}" class="btn btn-success">Download Excel</a> @endif </div> @endif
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
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Company Wise Bulk List</h4>
                            </div>
                        </div>

                        
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <!-- Action Buttons -->
                                <div class="col-sm-12">
                                <div class="mt-4 mb-2 text-end">
                                    <!-- Button to Trigger Upload File Modal with spacing on the right -->
                                    <!-- <button class="btn bg-primary me-2" id="uploadFileButton" data-toggle="modal" data-target="#uploadModal">
                                        Upload File
                                    </button> -->

                                </div>

                                <form action="{{ url('attendance-month') }}" method="GET">
                                @include('states.state_wise_format')

                                </form>


                                </div>
                            </div><br>
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Group Name</th>
                                            <th>Entity Name</th>
                                            <th>Branch Name</th>                                          
                                            <th>Month & Year</th>                                     
                                        </tr>  </thead><tbody><tr>
                                            <td>1</td>
                                            <td>Greentick</td>
                                            <td>Greentick H R</td>
                                            <td>Greentick H R solutions</td>                                          
                                            <td>    <button type="button" class="btn btn-primary btn-sm" >
                                                   Jan 2025
                                                </button>  </td>                                       </tr></tbody>
                                  
                                    
                                 
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Wrapper End -->

<!-- DataTables JS and CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script>
window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});

$(document).ready(function () {
    $('#uploadFileButton').on('click', function () {
        $('#uploadModal').modal('show');
    });
});


</script>

<!-- Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>