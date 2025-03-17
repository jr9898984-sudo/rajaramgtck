@include('holidays.company_holidays_pop_up')
<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        <div class="container-fluid">
        <h1 class="mt-4">Company Holiday</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Company Holiday</li>
            </ol>
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Company Holidays list</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        
                                        <div class="mt-4 mb-2 text-end">
                                            <div ><a class="btn btn-primary btn-block" href="{{ route('company-holidays.create') }}">Add/Update company Holiday</a></div>
                                        </div>
                                        <form action="{{'/company-holidays'}}" method="GET">
                                          
                                            <div class="row">

                                            <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company" class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity" class="ps-4">Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch" class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>    

                                        </div>
                                        <div class="form-group mb-0">
                                        <button class="btn btn-primary" type="submit">Search</button>
                                        {!! request()->has('branch') ? '<a href="'.route('company-holidays.index').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                        </div>

                                        </form>
                         
                                            <div class="table-responsive" id="other-table">
                                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4"
                                                    >
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <th scope="col">Company Name</th>
                                                            <th scope="col">Entity Name</th>

                                                            <th scope="col">Branch Name</th>
                                                            <th scope="col">Count</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 1; ?>
                                                        @foreach ($companyholiday as $companyholidays)
                                                            <tr>
                                                                <td>{{ $i++ }}</td>
                                                                <td>{{ isset($companyholidays->company_name) ? $companyholidays->company_name : '-' }}</td>
                                                                <td>{{ isset($companyholidays->entity_name) ? $companyholidays->entity_name : '-' }}</td>
                                                                <td>{{ isset($companyholidays->branch_name) ? $companyholidays->branch_name : '-' }}</td>
                                                                <td>
                                                                    <button type="button" class="btn btn-dark btn-sm viewcompanyHolidayBtn" 
                                                                        data-branch_id="{{ isset($companyholidays->branch_id) ? $companyholidays->branch_id : '' }}"  
                                                                        data-branch_name="{{ isset($companyholidays->branch_name) ? $companyholidays->branch_name : '' }}">
                                                                        <i class="ri-eye-line"></i> {{ isset($companyholidays->holiday_count) ? $companyholidays->holiday_count : '0' }}
                                                                    </button>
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
</div>




<!-- DataTables JS and CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>



<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

<!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($childLabour) ? $childLabour->company_id : ''));
let selectedEntityId = @json(old('entity', isset($childLabour) ? $childLabour->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($childLabour) ? $childLabour->branch_entity_id : ''));
</script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<script>
    function showEntity(companies) {
        var selectCompany=$("#company_id").val();
        console.log(selectCompany);
        var index = companies.findIndex(function(company) {
            return company.company_id == selectCompany
        });

        console.log(companies[index]['entities']);
        $("#company_entity_id")
            .empty()
            .append('<option value="">Select a Company Entity</option>')
            .prop('disabled', false);
        $.each(companies[index]['entities'], function (key, value) {

            console.log( value.entity_name);
            // Set the selected attribute based on preSelectedCompanyEntityId
            var selected ="";
            $("#company_entity_id").append(
                '<option value="' + value.company_entity_id + '" ' + selected + '>' + value.entity_name + '</option>'
            );
        });

    }

    function deleteHoliday(company_holidays_id, branch_name) {
        Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to delete the Holiday under this branch "<span style="color: red;">${branch_name}</span>"?`, // Insert the branch_name dynamically
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // AJAX call to delete the company holiday
                $.ajax({
                    url: '/delete-company-holiday/' +
                    company_holidays_id, // Ensure this matches your route
                    type: 'GET',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content') // Include CSRF token
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'The holiday has been successfully marked as inactive.',
                                icon: 'success'
                            }).then(() => {
                                // Uncheck the checkbox for the deleted holiday
                                $('input[type="checkbox"][data-holiday-id="' +
                                    company_holidays_id + '"]').prop('checked', false);

                                // Optionally, you can update the row to reflect the holiday is now inactive
                                $('tr[data-holiday-id="' + company_holidays_id + '"]')
                                    .find(
                                    '.holiday-status') // Assuming you have a status column or similar
                                    .text('Inactive')
                                    .css('color', 'gray');
                                        });
                                    } else {
                                        Swal.fire({
                                            title: 'Error',
                                            text: response
                                            .message, // Show error message from the backend
                                            icon: 'error'
                                        });
                                    }
                                },
                                error: function(xhr, status, error) {
                                    // Handle any unexpected errors from the AJAX request itself
                                    Swal.fire({
                                        title: 'Error',
                                        text: 'An unexpected error occurred: ' + error,
                                        icon: 'error'
                                    });
                                }
                                });
                            }
                        });
                    }
</script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>


