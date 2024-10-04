


<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title"> View Entity </h4>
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
                                        <!-- <a class="bg-primary" href="{{'/company-entity/create'}}">
                                            Add Entity
                                            </a> -->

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
                                                    <th scope="col">S.No </th>
                                                    <th scope="col">Entity Name</th>
                                                    <th scope="col">Branch Name</th>
                                                    <th scope="col">Branch Code</th>
                                                    <th scope="col">Branch State</th>
                                                    <th scope="col">Branch Address</th>
                                                    <th scope="col">Number of States</th>
                                                    <th scope="col">Number of Branch Offices</th>
                                                    <th scope="col">Number of states</th>
                                                    <th scope="col">View</th>
                                                   
                                                


                                                </tr>
                                            </thead>
                                            
                                            <tr>
                                            <?php $i=1; ?>
                                            @foreach($entity as $entities)
                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{$entities['entity_name']}}</td>
                                                    <td>{{$entities['branch_name']}}</td>
                                                    <td>{{$entities['branch_code']}}</td>
                                                    <td>{{$entities['branch_state']}}</td>
                                                    <td>{{$entities['branch_address']}}</td>
                                                    <td>{{$entities['number_of_states']}}</td>
                                                    <td>{{$entities['number_of_branch_offices']}}</td>
                                                    <td>{{$entities['number_of_states']}}</td>
                                                    
                                                    
                                                                

                                                <td>
                                                        <div class="d-flex justify-content-around">
                                                            <a class="btn btn-primary btn-sm" href="{{'view-entity'}}">
                                                                <i class="ri-eye-line"></i>View Entity
                                                            </a>

                                                                <a class="btn btn-primary btn-sm" href="{{'update-entity'}}"><i class="ri-pencil-line"></i>Edit Entity</a>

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


    <!-- End Footer -->


