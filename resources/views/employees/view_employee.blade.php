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
                                <h4 class="card-title">  View Employee</h4>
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
                                            <th scope="col">phone number</th>
                                            <th scope="col">Email id</th>
                                            <th scope="col">Date of Birth</th>
                                            <th scope="col">Company</th>
                                            <th scope="col" class="text-center" >Action</th>

                                                </tr>
                                                <tbody> 
                                                @php $i = 1; @endphp
                                                @foreach($emp_personal_details as $emp_per_details)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>#</td>
                                                <td>{{ $emp_per_details->title }} . {{ $emp_per_details->first_name }} {{ $emp_per_details->middle_name }} {{ $emp_per_details->last_name }}</td>
                                                <td>#</td> 
                                                <td>#</td> 
                                                <td>{{ $emp_per_details->date_of_birth ? \Carbon\Carbon::parse($emp_per_details->date_of_birth)->format('d-m-Y') : '' }}</td>
                                                <td>#</td>
                                                <!-- Assuming relationship exists -->
                                                <td>
                                                <div class="d-flex justify-content-around">
                                                    <a class="btn btn-primary btn-sm" href="{{ url('employee-all-details?employee_id=' . $emp_per_details->emp_per_id) }}">
                                                        View Details
                                                    </a>
                                                
                                                </div>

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
