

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
                                <h4 class="card-title">Suspension List</h4>
                            </div>
                        </div>




                        <div class="card-body">
                        
                                            
                        <form action="{{ url('/suspension-register-list') }}" method="GET">
                                        <div class="row">
                                            @include('PayRegister.common_ceb_files')
                                        </div>
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="month" class="form-control @error('month') is-invalid @enderror" id="month" name="month" value="{{ old('month') ?: '' }}" required>
                                            @error('month')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <label for="month">Select month<span class="requiredClass">*</span>:</label>

                                        </div>
                                        <div class="form-group mb-4">
                                            <button class="btn btn-primary" type="submit">Search</button>
                                            @if (request()->has('branchSelect'))
                                                <a href="{{ url('form-b-lwf-list') }}" class="btn btn-dark ms-2">List All</a>
                                            @endif
                                        </div>
                                        
                                    </form>

                                    <div class="table-responsive">
                                <table id="suspensionpdf" class="table table-striped table-bordered mt-4">
                                      <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>Form Name</th>
                                        <th>Periodic Cycle</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; ?>
                                    @foreach($detailsData as $detail)
                                        <tr>
                                            <td>{{$i++}}</td>
                                            <td>Suspension Register Form</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->date_of_suspension)->format('M, Y') }}</td>
                                            <td>
                                            <a class="btn btn-primary btn-sm" href="{{ url('suspension-form-generate/suspensionForm/' . ($detail->branch_entity_id ? $detail->branch_entity_id : '') . '/' . $detail->month) }}">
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

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->

<script>
    $(document).ready(function() {
        $('#user-list-table').DataTable({
            // Optional: You can customize the DataTable options here
            "paging": true,
            "ordering": true,
            "info": true,
            "lengthChange": true,
            "pageLength": 10,
        });
    });
</script>



<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
const datatablesSimple = document.getElementById('suspensionpdf');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>


