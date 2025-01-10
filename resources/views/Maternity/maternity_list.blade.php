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
                                <h4 class="card-title">FORM 'B' L-W-F List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- New Form with Year Picker -->
                            <!-- <form action="{{ url('/maternity-list') }}" method="GET">
                                <div class="form-row">
                                    @include('CompanyEntityBranch.company_entity_branch')
                                    
                                    <div class="form-group col-md-4">
                                        <label for="year">Year:</label>
                                        <input type="text" id="yearPicker" name="year" class="form-control" placeholder="Select Year">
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
                            </form> -->
                            <form action="{{ url('/maternity-list') }}" method="GET">
                                <div class="form-row">
                                    <!-- Include company entity and branch selection -->
                                    @include('CompanyEntityBranch.company_entity_branch')

                                    <!-- <div class="form-group col-md-4">
                                        <label for="year">Year:</label>
                                        <input type="text" id="yearPicker" name="year" class="form-control" placeholder="Select Year" value="{{ request('year') }}">
                                        @error('year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> -->

                                    <div class="form-group mb-4">
                                        <!-- <button class="btn btn-primary" type="submit">Search</button>
                                        @if (request()->has('branchSelect'))
                                            <a href="{{ url('maternity-list') }}" class="btn btn-dark ms-2">List All</a>
                                        @endif -->
                                        <button class="btn btn-primary" type="submit">Search</button>
                                        {!! request()->has('branchSelect') ? '<a href="'.url('maternity-list').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                    </div>
                                </div>
                            </form>


                            <!-- Existing Table -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Employee Id</th>
                                            <th>Employee Name</th>
                                            <th>Form Name</th>
                                            <th>Year</th>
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
                                            <td>{{ $maternary->maternity_start_date ?? 'N/A' }}</td>
                                            <td>
                                            <a class="btn btn-primary btn-sm" href="{{ url('maternity-form-generate/maternity/' . $maternary->branch_entity_id . '/' . $maternary->employee_id) }}">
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
