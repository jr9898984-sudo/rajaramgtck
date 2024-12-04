<!-- Wrapper Start -->
<script></script>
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
                                <h4 class="card-title">Company Holidays list</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <div class="col-sm-12 col-md-12">

                                            <div class="user-list-files d-flex">

                                                <a class="bg-primary" href="{{ route('company-holidays.create') }}">

                                                    Add/Update company Holiday

                                                </a>

                                            </div>

                                        </div>
                                        <form action="{{ url('company-holidays-details') }}" method="POST">
                                            <meta name="csrf-token" content="{{ csrf_token() }}">
                                            @csrf
                                            <div class="form-row">

                                            <x-company_hierarchy_dropdown
                                                        label="Group Names"
                                                        name="companySelect"
                                                        :options="$companies"
                                                        valueKey="company_id"
                                                        displayKey="company_name"
                                                        defaultOption="Select Group Name"
                                                        colSize="4"
                                                        :oldName="old('company_id', isset($companyData) ? $companyData->company_id : '')"  
                                                    />

                                                    <x-company_hierarchy_dropdown
                                                        label="Entity Names"
                                                        name="entitySelect"
                                                        :options="[]" 
                                                        valueKey="company_entity_id"
                                                        displayKey="entity_name"
                                                        defaultOption="Select Entity Name"
                                                        :disabled="true"
                                                        :oldName="old('company_entity_id', isset($companyData) ? $companyData->company_entity_id : '')"  
                                                    />

                                                    <x-company_hierarchy_dropdown
                                                        label="Branch Names"
                                                        name="branchSelect"
                                                        :options="[]"  
                                                        valueKey="company_branch_id"
                                                        displayKey="branch_name"
                                                        defaultOption="Select Branch Name"
                                                        :disabled="true"
                                                        :oldName="old('company_branch_id', isset($companyData) ? $companyData->company_branch_id : '')" 
                                                    />


                                            </div>
                                           

                                        </form>


                                        <div class="table-responsive" id="holiday-table"
                                            style="{{ isset($edit) ? '' : 'display: none;' }}">
                                            <div class="col-md-12 text-right">
                                                <button type="submit"
                                                    class="btn btn-primary">{{ isset($edit) ? 'Update' : 'Save' }}</button>
                                            </div>
                                            <table id="user-list-table" class="table table-striped table-bordered mt-4"
                                                role="grid">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">S.No</th>
                                                        <th scope="col" class="text-center">Holiday</th>
                                                        <th scope="col" class="text-center">Holiday Date</th>
                                                        <th scope="col" class="text-center">CheckBox</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $i = 1; ?>
                                                    @foreach ($companyholiday as $holiday)
                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>{{ $holiday->holiday_name }}</td>

                                                            <td>{{ \Carbon\Carbon::parse($holiday->date)->format('d M, Y') }}
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" name="select_row[]"
                                                                    value="{{ $holiday->holiday_id }}" checked>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>

                                            </table>
                                        </div>




                                        @if (!isset($edit) || !$edit)
                                            <div class="table-responsive" id="other-table">
                                                <table id="user-list-table"
                                                    class="table table-striped table-bordered mt-4" role="grid">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <th scope="col">Branch Name</th>
                                                            <th scope="col">Holiday</th>
                                                            <th scope="col" class="text-center">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 1; ?>
                                                        @if (isset($companyholiday) && count($companyholiday) > 0)
                                                            @foreach ($companyholiday as $companyholidays)
                                                                <tr>
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>{{ $companyholidays->branch_name }}</td>
                                                                    <td>{{ $companyholidays->holiday_name }}</td>
                                                                    <td>
                                                                        <div class="d-flex justify-content-around">
                                                                            <a class="btn btn-primary btn-sm"
                                                                                href="{{ 'company-holidays/' . $companyholidays['company_holidays_id'] }}">
                                                                                <i class="ri-pencil-line"></i> Edit
                                                                                Holiday
                                                                            </a>

                                                                            <button class="btn btn-danger btn-sm"
                                                                                onclick="deleteHoliday({{ $companyholidays->company_holidays_id }}, '{{ $companyholidays->branch_name }}')"
                                                                                aria-label="Delete Holiday">Delete</button>


                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="6" class="text-center">No Data Available
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endif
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

    document.getElementById('company_branch_id').addEventListener('change', function() {
        const holidayTable = document.getElementById('holiday-table');
        const otherTable = document.getElementById('other-table');

        if (this.value) {
            // Show holiday table and hide other table
            holidayTable.style.display = 'block';
            otherTable.style.display = 'none';
        } else {
            // Hide holiday table and show other table if no branch is selected
            holidayTable.style.display = 'none';
            otherTable.style.display = 'block';
        }
    });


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
