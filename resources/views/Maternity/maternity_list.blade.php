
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


            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title"> Maternity List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                            
                            <form action="{{ url('/maternity-list') }}" method="GET">
                                <div class="form-row">
                                    <!-- Include company entity and branch selection -->
                                    @include('CompanyEntityBranch.company_entity_branch')

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" id="yearPicker" name="year" class="form-control" placeholder="Select Year" value="{{ request('year') }}">
                                        <label for="year">Year:</label>

                                        @error('year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <button class="btn btn-primary" type="submit">Search</button>
                                        @if (request()->has('branchSelect'))
                                            <a href="{{ url('maternity-list') }}" class="btn btn-dark ms-2">List All</a>
                                        @endif
                                    </div>
                                </div>
                            </form>



                            <!-- Existing Table -->
                            <div class="table-responsive">
                            <table id="menternityListTable" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Employee Id</th>
                                            <th>Employee Name</th>
                                            <th>Form Name</th>
                                            <th> Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php $i = 1; @endphp
                                    @foreach($maternity as $maternary)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $maternary->employee_id ?? 'N/A' }}</td>
                                            <td>{{ $maternary->fullname ?? 'N/A' }}</td>

                                            <td>Maternity</td>
                                            <td>{{ $maternary->maternity_start_date ? \Carbon\Carbon::parse($maternary->maternity_start_date)->format('Y') : 'N/A' }}</td>

                                            <td>
                                            <a class="btn btn-primary btn-sm" href="{{ url('maternity-form-generate/maternity/' . $maternary->branch_entity_id . '/' . $maternary->employee_id . '/' . \Carbon\Carbon::parse($maternary->maternity_start_date)->year . '/' . \Carbon\Carbon::parse($maternary->maternity_start_date)->month) }}">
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



<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('menternityListTable');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
