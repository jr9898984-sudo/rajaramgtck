<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Entity List</h4>

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form action="{{'/branch'}}" method="get" class="mr-3 position-relative">
                                            <div  class="form-group mb-4">
                                                <!-- <input type="search" class="form-control" id="exampleInputSearch"
                                                    placeholder="Search" aria-controls="user-list-table"> -->

                                                <label for="company_id">Select Company:</label>
                                                <select id="company_id" name="company_id" class="form-control">
                                                    <option value="">Select Company</option>
                                                    @foreach ($companies as $company)
                                                        <option value="{{ $company->company_id }}"  @if(isset($_GET['company_id']) && $_GET['company_id']== $company->company_id)  {{'selected'}} @endif >
                                                            {{ $company->company_name }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                            <div class="form-group mb-0">
                                                <input type="search" class="form-control" id="exampleInputSearch"
                                                    placeholder="Search" aria-controls="user-list-table">
                                            </div>

                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{'/company-entity/create'}}">
                                            Add Entity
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
                                                    <th scope="col">ClientID</th>
                                                    <th scope="col">Entity Name</th>
                                                    <th scope="col">Branch Count</th>
                                                    <th scope="col">Action</th>

                                                </tr>
                                            </thead>
                                            <tr>
                                                <?php $i = 1; ?>
                                                @foreach($entity as $entities)
                                                    <tr>
                                                        <td>{{ $i++ }}</td>
                                                        <td>{{$entities['prefix'].'#'.$entities['company_entity_id']}}</td>
                                                        <td>{{$entities['entity_name']}}</td>
                                                        <td>
                                                        <div class="d-flex justify-content-around">

                                                        <a class="btn btn-primary btn-sm" href="{{ 'branch/' . $entities->company_entity_id }}">
                                                        <i class="ri-eye-line"></i>{{ $entities->branches_count }}
                                                                </a>
                                                        </div>
                                                        </td>


                                                        <td>
                                                            <div class="d-flex justify-content-around">


                                                                <a class="btn btn-primary btn-sm"
                                                                    href="{{'company-entity/'}}{{$entities['company_entity_id']}}"><i
                                                                        class="ri-pencil-line"></i>Edit entity</a>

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
