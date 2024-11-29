<!-- Wrapper Start -->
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
                                <h4 class="card-title">Excel List</h4>
                            </div>
                            <div>
                                <form id="excelForm" action="{{ url('file-display-view') }}" method="post" enctype="multipart/form-data">
                                    @csrf <!-- Add CSRF token for security -->
                                    <label class="form-label" for="file">Upload File:</label><br>
                                    <input type="file" class="@error('file') is-invalid @enderror" id="file" name="file" accept=".csv, .xlsx, .xls">
                                    <button class="btn btn-primary" type="submit">Submit</button>

                                    
                                    <a href="#" class="btn btn-success">Add New</a>

                                
                                </form>

                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="excelDataTable">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>State</th>
                                            <th>Holiday</th>
                                            <th>Date</th>
                                            <th>Day</th>
                                            <th>Type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($insertedData) && count($insertedData) > 0)
                                            @foreach ($insertedData as $index => $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->state_name }}</td>
                                                    <td>{{ $item->holiday_name }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->date)->format('l') }}</td>
                                                    <td>{{ $item->holiday_type }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6" class="text-center">No Data Available</td>
                                            </tr>
                                        @endif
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
<!-- Wrapper End -->

