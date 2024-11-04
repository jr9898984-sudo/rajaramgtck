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
                                <h4 class="card-title">Group of Company</h4>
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
                                            Add new company
                                        </a>

                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row justify-content-between">

                                    <div class="table-responsive">
                                        <table id="table" class="table table-striped table-bordered mt-4"
                                            role="grid" aria-describedby="user-list-page-info">
                                            <thead>
                                                <tr>
                                                    <th scope="col">S.No</th>
                                                    <th scope="col">Company Name</th>
                                                    <th scope="col">Registered Address</th>
                                                    <th scope="col">Registered Date</th>
                                                    <th scope="col">Company Prefix</th>

                                                    <th scope="col">Entity Count</th>
                                                    <th scope="col">Action</th>

                                                </tr>
                                            </thead>
                                            <tr>
                                                <?php $i = 1; ?>
                                                @foreach($companies as $company)
                                                    <tr>
                                                        <td>{{ $i++ }}</td>
                                                        <td>{{ $company['company_name'] }}</td>
                                                        <td>{{$company['company_address']}}</td>
                                                        <td>{{date('d M, Y', strtotime($company['company_registered_date']))}} </td>
                                                        <td>{{strtoupper($company['prefix'])}}</td>

                                                        <td>
                                                        <a class="btn btn-primary btn-sm" href="{{ ('company-entity?company_id='.$company->company_id) }}">
                                                            <i class="ri-eye-line"></i>{{ $company->entities_count }}
                                                        </a>

                                                        </td>
                                                        <td>
                                                            <div class="d-flex justify-content-around">
                                                                <a class="btn btn-primary btn-sm" href="{{ route('companies.edit', $company->company_id) }}" aria-label="Edit Company">
                                                                    <i class="ri-pencil-line"></i>Edit Company
                                                                </a>
                                                                <form action="{{ route('companies.destroy', $company->company_id) }}" method="POST" style="display:inline-block;">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">

                                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this company?')" aria-label="Delete Company">Delete</button>
                                                                    </form>

                                                            </div>
                                                        </td>



                                                        
                                                    </tr>
                                                @endforeach

                                            </tr>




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
