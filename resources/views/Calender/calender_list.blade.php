
@foreach($modelPopFiles as $file)
        @include($file)
    @endforeach
<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">Calender</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Calender</li>
            </ol>
            
        @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif


            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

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
                                <h4 class="card-title">Calender List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                            <div class="mt-4 mb-2 text-end">
                            <button class="btn bg-success me-2" id="uploadFileButton">
                                        Upload File
                                    </button>
                                            &nbsp    &nbsp    &nbsp    &nbsp
                                            
                                       <a href="add-calendar-list" class="btn btn-primary">
                                            Add New 
                                        </a>
                                  </div>
                                <!-- Action Buttons -->
                                <div class="col-sm-12">

                                </div>
                            </div><br>

                         <!-- DataTable -->
                                    <div class="table-responsive">
                                        <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                            <thead class="text-center">
                                                <tr>
                                                    <th class="text-center">Sno</th>
                                                    <th class="text-center">Activity Type</th>
                                                    <th class="text-center">State</th>
                                                    <th class="text-center">Count</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                            @php $sno = 1; @endphp
                                            @foreach($calenderData as $data)
                                                <tr class="text-center">
                                                    <td>{{ $sno++ }}</td>  <!-- Serial Number -->
                                                    <td>{{ $data['activity_type'] }}</td>  <!-- Activity Type -->
                                                    <td>{{ $data['state_name'] }}</td>  <!-- State Name -->
                                                    <td>
                                                        <a href="{{ route('View-all-calendar.list', ['stateId' => $data['stateId'], 'activityType' => $data['activity_type']]) }}"
                                                        class="btn btn-dark btn-sm">
                                                            <i class="ri-eye-line"></i> {{ $data['count'] ?? 0 }} <!-- Ensure count exists -->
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


<!-- DataTables JS and CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

<script>


    // Ensure modal is properly removed on close
    $('#uploadModal').on('hidden.bs.modal', function () {
        $('.modal-backdrop').remove(); // Remove any leftover backdrop
        $('body').removeClass('modal-open'); // Remove body class that prevents scrolling
    });

    
    $(document).ready(function () {
        $('#uploadFileButton').on('click', function () {
            $('#uploadModalcalender').modal('show');
        });
        
    });

    $(document).ready(function () {
        $('#AddNewButton').on('click', function () {
            $('#addNewModal').modal('show');
        });
        
    });
    
</script>



<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

