<!-- Wrapper Start -->

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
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
                                <h4 class="card-title">Branch List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form action="{{'/branch'}}" method="get" class="mr-3 position-relative">
                                            <div class="form-group mb-0">
                                            <label class="required" for="company_id">Group of Companies:</label>
                                            <select class="form-control @error('company_id') is-invalid @enderror" 
                                                            id="company_id" 
                                                            name="company_id" 
                                                            required 
                                                            @if(isset($branchentity) && sizeof($branchentity) > 0)
                                                                data-pre-selected="{{ $branchentity[0]->company_id }}"
                                                            @elseif(isset($company->company_id))
                                                                data-pre-selected="{{ $company->company_id }}"
                                                            @endif>

                                                        <option value="">Group of Companies List</option>

                                                        @foreach ($companies as $company)
                                                            <option value="{{ $company->company_id }}" 
                                                                    @if(isset($_GET['company_entity_id']) && isset($branchentity) && sizeof($branchentity) > 0 && $branchentity[0]->company_id == $company->company_id)
                                                                        selected
                                                                    @elseif(isset($companies_id_selected) && $companies_id_selected->company_id == $company->company_id)
                                                                        selected
                                                                    @endif >
                                                                {{ $company->company_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                <label class="required" for="company_entity_id">Entity List:</label>
                                                <select class="form-control @error('company_entity_id') is-invalid @enderror" 
                                                        id="company_entity_id" 
                                                        name="company_entity_id" 
                                                        required 

                                                        @if(isset($brachentity) && sizeof($brachentity) > 0)
                                                            data-pre-selected="{{ $brachentity[0]->company_entity_id }}"
                                                        @elseif(isset($companies_id_selected) )
                                                            data-pre-selected="{{ $companies_id_selected->company_entity_id }}"
                                                        @endif>
                                                    <option value="">Select Entity</option>
                                                </select>

                                                <br>
                                                <div class="form-group mb-0">
                                            <button class="btn btn-primary" type="submit">Search</button>
                                            </div>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">
                                       
                                    <a class="bg-primary" href="{{ url('/branch/create') }}?company_entity_id={{ request()->get('company_entity_id') }}">
                                                    Add Branch
                                                </a>

                                        <a class="bg-primary" href="{{ 'upload-branch' }}">
                                            Upload File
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
                                                    <th scope="col">Branch Name</th>
                                                    <th scope="col">Branch Address</th>

                                                    <th scope="col">View</th>

                                                </tr>
                                            </thead>
                                            <tr>
                                                <?php $i=1; ?>

                                                        @forelse($brachentity as $branch)
                                                            <tr>
                                                                <td>{{$i++ }}</td>
                                                                <td>{{$branch['branch_name'] }}</td>
                                                                <td>{{$branch['branch_address']}}</td>

                                                                <td>
                                                                    <div class="d-flex justify-content-around">
                                                                    <a class="btn btn-secondary btn-sm" href="{{ isset($branch['branch_entity_id']) ? route('view_branches', $branch['branch_entity_id']) : route('view_branches') }}">
                                                                    <i class="ri-eye-line"></i>View branch</a>

                                                                    <a class="btn btn-primary btn-sm" href="{{'branch/'}}{{$branch['branch_entity_id']}}"><i class="ri-pencil-line"></i>Edit Branch</a>

                                                    
                                                                  
                                                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                                                onclick="deleteBranch({{ $branch['branch_entity_id'] }}, '{{ $branch['branch_name'] }}')" 
                                                                                aria-label="Delete Branch">Delete
                                                                        </button>   

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @empty
                                                                <tr class = "bg-info-light pl-3 pr-3 pt-2 pb-2 rounded">
                                                                    <td colspan="4" class="text-center">No  Branch records found.</td>
                                                                </tr>
                                                            @endforelse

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

    <script>
$(document).ready(function () {
    $.ajax({
        url: '/get-all-company-entity',
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            if (data.length > 0) {
                $.each(data, function (key, value) {
                    $('#company_entity_id').append('<option value="' + value.company_entity_id + '">' + value.entity_name + '</option>');
                });
            } else {
                alert('We don\'t have any company names available.');
            }
        },
    });
});

$(document).ready(function() {
        $('#user-list-table').DataTable({
            // Optional: You can customize the DataTable options here
            "paging": true,
            "ordering": true,
            "info": true,
            "lengthChange": true,
            "pageLength": 10,
        });
    });
   

    function deleteBranch(branch_entity_id, branch_name) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `company "${branch_name}" contains branches. Do you really want to delete it?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX call to delete the company entity
                        $.ajax({
                            url: '/delete-branches/' + branch_entity_id, // Assuming this matches your delete route
                            type: 'GET',
                            dataType: 'json', 
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include CSRF token if using Laravel
                            },
                            success: function () {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: 'The branch has been successfully deleted.',
                                    icon: 'success'
                                }).then(() => {
                                    // Redirect to the list page
                                    window.location.href = '/branch'; 
                                });
                            },
                            error: function () {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'An error occurred while deleting the  branch.',
                                    icon: 'error'
                                });
                            }
                        });
                    }
                });
            }


</script>
</div>
