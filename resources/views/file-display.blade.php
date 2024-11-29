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
                                <!-- Add the correct route for downloading Excel -->
                                <a href="" class="btn btn-primary">Download Excel</a>
                                <!-- Add New button to trigger modal -->
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">Add New</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                           
                                        </tr>

                                        @foreach($excelList as $item)
                                            <tr>

                                                <!-- Loop through each item (assuming item is an array of arrays) -->
                                                @foreach($item as $index => $value)
                                                @if ($index == 0) <!-- Skip SI No (index 1) -->
                                                <th> Sno </th> <!-- SI No -->

                                                @if(is_array($value))
                                                        @foreach($value as $main)

                                                            <th>{{ $main }}</th> <!-- SI No -->
                                                        @endforeach
                                                 
                                                    @endif                                                    @endif
   
                                             

                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </thead>
                                    <tbody>
                                        @foreach($excelList as $item)
                                            <tr>

                                                <!-- Loop through each item (assuming item is an array of arrays) -->
                                                @foreach($item as $index => $value)
                                                @if ($index != 0) <!-- Skip SI No (index 1) -->
                                                <tr>
                                                <td>{{ $loop->iteration -1 }}</td> <!-- SI No -->

                                                @if(is_array($value))
                                                        @foreach($value as $main)

                                                         <td>{{ $main }}</td> 
                                                        @endforeach
                                                 
                                                    @endif                                                    @endif
                                                    </tr>
                                             

                                                @endforeach
                                        
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Pagination -->
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Wrapper End -->
