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
                                        <form action="{{ '/company-entity' }}" method="get" class="mr-3 position-relative">
                                            <div class="form-group mb-4">
                                                <label for="company_id">Select Company:</label>
                                                <select id="company_id" name="company_id" class="form-control">
                                                    <option value="">Select Company</option>
                                                    @foreach ($companies as $company)
                                                        <option value="{{ $company->company_id }}" @if(isset($_GET['company_id']) && $_GET['company_id'] == $company->company_id) selected @endif>
                                                            {{ $company->company_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-0">
                                            <button class="btn btn-primary" type="submit">Search</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ '/company-entity/create' }}">
                                            Add Entity
                                        </a>
                                        <a class="bg-primary" href="{{ 'upload-entity' }}">
                                            Upload File
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">ClientID</th>
                                            <th scope="col">Entity Name</th>
                                            <th scope="col">Branch Count</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($entity as $entities)
                                            <tr>
                                              
                                                <td>{{ $i++ }}</td>
                                                <td>{{ strtoupper($entities['prefix']).'#'.$entities['company_entity_id'] }}</td>
                                                <td>{{ $entities['entity_name'] }}</td>
                                                <td>
                                                    <div class="d-flex justify-content-around">
                                                        <a class="btn btn-primary btn-sm" href="{{ 'branch?company_entity_id=' . $entities->company_entity_id }}">
                                                            <i class="ri-eye-line"></i>{{ $entities->branches_count }}
                                                        </a>
                                                    </div>
                                                </td>
                                               
                                                <td>
                                                <div class="d-flex justify-content-around">
                                                <a class="btn btn-secondary btn-sm" href="{{ isset($entities['company_entity_id']) ? route('view_entity', $entities['company_entity_id']) : route('view_entity') }}">
                                                <i class="ri-eye-line"></i>View entity</a>
</a>


                                                     <a class="btn btn-primary btn-sm" href="{{ 'company-entity/' }}{{ $entities['company_entity_id'] }}">
                                                            <i class="ri-pencil-line"></i>Edit entity
                                                        </a>
                                                               
                                                        <form action="{{ route('company-entity.destroy', $entities->company_entity_id) }}" method="POST" style="display:inline-block;">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}"> <!-- Improved user ID handling -->

                                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this company?')" aria-label="Delete Company">Delete</button>
                                                                    </form>
                                                        </div>
                                                    
                                                    <!-- <div class="d-flex justify-content-start">
                                                    <a class="btn btn-secondary btn-sm" href="{{ 'company-entity/view/' }}{{ $entities['company_entity_id'] }}">
                                                        <i class="ri-eye-line"></i>View entity
                                                     </a>
                                                    

                                                        <a class="btn btn-primary btn-sm" href="{{ 'company-entity/' }}{{ $entities['company_entity_id'] }}">
                                                            <i class="ri-pencil-line"></i>Edit entity
                                                        </a>
                                                    </div> -->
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

    <!-- Include DataTables CSS and JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <!-- Initialize DataTables -->
    <script>
        $(document).ready(function() {
            $('#user-list-table').DataTable({
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "lengthChange": false,
                "pageLength": 10 // Default number of rows per page
            });
        });
    </script>
</div>
<!-- Wrapper End -->
