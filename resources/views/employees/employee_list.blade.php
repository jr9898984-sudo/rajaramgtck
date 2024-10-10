<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title"> Employee List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form class="mr-3 position-relative">
                                            <div class="form-group mb-0">
                                                <input type="search" class="form-control" id="exampleInputSearch"
                                                    placeholder="Search" aria-controls="user-list-table">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{'/companies/create'}}">
                                            Add new employee
                                        </a>

                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row justify-content-between">

                                    <div class="table-responsive">
                                        <table id="user-list-table" class="table table-striped table-bordered mt-4"
                                            role="grid" aria-describedby="user-list-page-info">
                                            <thead>
                                                <tr>
                                                <th scope="col">S.No</th>
                                            <th scope="col">Employee ID</th>
                                            <th scope="col">Employee Name</th>
                                            <th scope="col">Company</th>
                                            <th scope="col">Action</th>

                                                </tr>
                                                <tbody>
                                        @php $i = 1; @endphp
                                        @foreach($employee as $employees)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $employee->employee_id }}</td>
                                                <td>{{ $employee->employee_name }}</td>
                                                <td>{{ $employee->company->company_name }}</td> <!-- Assuming relationship exists -->
                                                <td>
                                                   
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
    </div>
</div>
