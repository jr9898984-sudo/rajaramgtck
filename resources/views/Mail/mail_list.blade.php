
@foreach($modelPopFiles as $file)
        @include($file)
    @endforeach
<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">Mail Deatils </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Mail Deatils List</li>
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
                                <h4 class="card-title">Mail Details List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                            <div class="mt-4 mb-2 text-end">
                            <button class="btn bg-primary me-2" id="uploadFileButton">
                                  Add New 

                            </button>
                                      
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
                                                    <th class="text-center">SI</th>
                                                    <th class="text-center">State Name</th>
                                                    <th class="text-center">Count</th>
                                                </tr>
                                            </thead>
                                            <?php $i = 1; ?>
                                        @foreach($mailData as $mail)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $mail['state_name'] }}</td>
                                                <td>
                                                    <button class="btn view-mails-btn bg-primary badge"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#mailDetailsModal"
                                                        data-mails='@json($mail["mails"])'>
                                                        {{ $mail['count'] }}
                                                    </button>
                                                </td>


                                            </tr>
                                        @endforeach
                                            <tbody>
                                          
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
            $('#uploadModalmail').modal('show');
        });
        
    });

    $(document).ready(function () {
        $('#AddNewButton').on('click', function () {
            $('#addNewModal').modal('show');
        });
        
    });
    
</script>

@include('states.select_state_wise_company_details')


<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

