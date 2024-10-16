


<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">  
                                <h4 class="card-title">Branch List</h4>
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
                                                    <th scope="col">Branch Name</th>
                                                    <!-- <th scope="col">Registered office Address</th> -->
                                                    <th scope="col">Branch Address</th>
                                                    <th scope="col">Branch State</th>
                                                    <!-- <th scope="col">Number of states</th> -->
                                                    <th scope="col">Branch Code</th>


                                                </tr>
                                            </thead>
                                            <?php $i=1; ?>
                                            @foreach($brachentity as $entities)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                   
                                                    <td>{{$entities['branch_name']}}</td>
                                                    <!-- <td>{{$entities['registered_office_address']}}</td> -->
                                                    <td>{{$entities['branch_address']}}</td>
                                                    <td>{{$entities['branch_state']}}</td>
                                                    <!-- <td>{{$entities['number_of_states']}}</td> -->
                                                    <td>{{$entities['branch_code']}}</td>
                                                    
                                                
                                                

                                               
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
    <!-- Wrapper End-->   
  

    <!-- End Footer -->


