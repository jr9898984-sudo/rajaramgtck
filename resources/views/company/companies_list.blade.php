<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Company List</h4>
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
                                        <a class="bg-primary" href="{{'/company/create'}}">
                                            Add new company
                                        </a>

                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row justify-content-between">

                                    <div class="table-responsive">
                                        <table id="user-list-table" class="table table-striped table-bordered mt-4 "
                                            role="grid" aria-describedby="user-list-page-info">
                                            <thead>
                                                <tr>
                                                    <th scope="col">S.No</th>
                                                    <th scope="col">Company Name</th>
                                                    <th scope="col">registered Address</th>
                                                    <th scope="col">registered Date</th>
                                                    <th scope="col">View</th>

                                                </tr>
                                            </thead>
                                            <tr>
                                                <?= $i=1; ?>
                                            @foreach($companies as $company)
                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $company['company_name'] }}</td>
                                                    <td>{{$company['registered Address']}}</td>
                                                    <td>{{$company['registered Date']}}</td>
                                                    <td>
                                                        <div class="d-flex justify-content-around">
                                                            <a class="btn btn-primary btn-sm" href="{{'company-entity'}}">
                                                                <i class="ri-eye-line"></i>ViewEntity
                                                            </a>
                                                            <button class="btn btn-secondary btn-sm">
                                                                <a href="update-entity" href="{{'company'}}"><i class="ri-pencil-line"></i></a>
                                                                EditCompany </button>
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
    <!-- Wrapper End-->
    @extends('admin-footer-view')

    <!-- End Footer -->
