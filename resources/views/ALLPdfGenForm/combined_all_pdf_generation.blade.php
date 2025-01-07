
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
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
                                <h4 class="card-title">Combined All PDF Generation Forms</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form action="{{ url('/combined-pdf-generation-forms/search') }}" method="get">
                                            <div class="form-row">
                                                @include('CompanyEntityBranch.company_entity_branch')

                                                <div class="form-group col-md-3"><br>
                                                    <button type="submit" class="btn btn-primary mt-2">Search</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            @if(isset($combinedRegExists) && count($combinedRegExists)  > 0)
                            <div class="row mt-4">
                                    <div class="col-sm-12">
                                        <h5 class="mb-3">Combined Attendance and Pay Register List</h5>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>SI NO</th>
                                                    <th>Form Name</th>
                                                    <th>Periodic</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1; ?>
                                                @foreach($combinedRegExists as $combined)
                                                    <td>{{ $i++}}</td>
                                                    <td>Form 'T' Combined Pay and Attendance Register</td>
                                                    <td>{{ \Carbon\Carbon::parse($combined->monthly_start_date)->format('d M, Y') }} TO {{ \Carbon\Carbon::parse($combined->monthly_end_date)->format('d M, Y') }}
                                                    <td>
                                                            <a class="btn btn-primary btn-sm" href="{{ url('combined-pdf-generate/combinedAttendancePay/' . $combined->branch_entity_id . '/' . $combined->monthly_start_date . ' to ' . $combined->monthly_end_date) }}">
                                                            Download
                                                                </a>
                                                            </td>      
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                            <!-- End of Results -->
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
<script src="../assets/js/pdf-generate-datepicker.js"></script>


