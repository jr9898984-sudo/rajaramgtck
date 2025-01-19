<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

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
                                <h4 class="card-title">FORM Maternity List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                            
                            <form action="{{ url('/lwf-monthly-list') }}" method="GET">
                                <div class="form-row">
                                    <!-- Include company entity and branch selection -->
                                    @include('CompanyEntityBranch.company_entity_branch')

                                    

                                    <div class="form-group mb-6">
                                        <button class="btn btn-primary" type="submit">Search</button>
                                        @if (request()->has('branchSelect'))
                                            <a href="{{ url('lwf-monthly-list') }}" class="btn btn-dark ms-2">List All</a>
                                        @endif
                                    </div>
                                </div>
                            </form>



                            <!-- Existing Table -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            
                                            <th>Form Name</th>
                                            <th> Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php $i = 1; @endphp
                                    @foreach($lwfwages as $lwf)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                           

                                            <td>LWF Wages</td>
                                            <td>{{ $lwf->monthly_start_date ? \Carbon\Carbon::parse($lwf->monthly_start_date)->format('Y') : 'N/A' }}</td>

                                            <td>
                                            <a class="btn btn-primary btn-sm" href="{{ url('lwf-form-generate/lwfwages/' . $lwf->branch_entity_id . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->year . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->month) }}">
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
