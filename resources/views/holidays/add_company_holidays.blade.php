<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        <div class="container-fluid">
        <h1 class="mt-4">Company Holidays</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Company Holidays</li>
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
                                <h4 class="card-title">Add Company Holidays</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                    <form action="{{ route('company-holidays.store') }}" method="POST">
                                    <meta name="csrf-token" content="{{ csrf_token() }}">
                                    @csrf
                                        <div class="row">
                                            <div class="mt-4 mb-2 text-end">
                                                <button type="submit" class="btn btn-primary">Add Holidays</button>
                                            </div>


                                          <div class="form-floating col-md-4 mb-3">
                                                <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                                    <option value="" >Select Group</option>
                                                    <!-- Company options will be populated by JavaScript -->
                                                </select>
                                                <label for="company" class="ps-4">  Group Name <span class="text-danger-dark">*</span>  </label>
                                                @error('company')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-floating col-md-4 mb-3">
                                                <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                                    <option value="" class="ps-4">Select Entity</option>
                                                    <!-- Entity options will be populated based on selected company -->
                                                </select>
                                                <label for="entity" class="ps-4">Entity Name <span class="text-danger-dark">*</span> </label>
                                                @error('entity')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-floating col-md-4 mb-3">
                                                <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                                    <option value="">Select Branch</option>
                                                    <!-- Branch options will be populated based on selected entity -->
                                                </select>
                                                <label for="branch" class="ps-4">Branch Name<span class="text-danger-dark">*</span> </label>
                                                @error('branch')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                </div>
                                                <div class="table-responsive" id="holiday-table" style="display: none;">

                                                    <table id="datatablesSimple" class="table table-striped table-bordered mt-4" role="grid">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">S.No</th>
                                                                <th scope="col" class="text-center">Holiday</th>
                                                                <th scope="col" class="text-center">Holiday Date</th>
                                                                <th scope="col" class="text-center">CheckBox</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr>
                                                                <td colspan="4" class="text-center">No holidays available for the selected branch.</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </form>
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

    <script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>

    <script>
    // Pre-selected values
    let selectedCompanyId = @json(old('company',isset($holidayData) ? $holidayData->company_id : '',));
    let selectedEntityId = @json(old('entity', isset($holidayData) ? $holidayData->company_entity_id : ''));
    let selectedBranchId = @json(old('branch', isset($holidayData) ? $holidayData->branch_entity_id : ''));
    </script>
        @include('company.select_company_details')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const companyBranchSelect = document.getElementById('branch');
            if (companyBranchSelect) {
                companyBranchSelect.addEventListener('change', function () {
                    const holidayTable = document.getElementById('holiday-table');

                    if (this.value) {
                        // Show holiday table and hide other table
                        holidayTable.style.display = 'block';
                    } else {
                        // Hide holiday table and show other table if no branch is selected
                        holidayTable.style.display = 'none';
                    }
                });
            }
        });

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
                    url: '/delete-company-holiday/' + company_holidays_id, // Ensure this matches your route
                    type: 'GET',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include CSRF token
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'The holiday has been successfully marked as inactive.',
                                icon: 'success'
                            }).then(() => {
                                // Uncheck the checkbox for the deleted holiday
                                $('input[type="checkbox"][data-holiday-id="' + company_holidays_id + '"]').prop('checked', false);

                                // Optionally, you can update the row to reflect the holiday is now inactive
                                $('tr[data-holiday-id="' + company_holidays_id + '"]')
                                    .find('.holiday-status')  // Assuming you have a status column or similar
                                    .text('Inactive')
                                    .css('color', 'gray');
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: response.message,  // Show error message from the backend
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
    document.addEventListener('DOMContentLoaded', function () {
        const branchDropdown = document.getElementById('branch');
        if (branchDropdown) {
            branchDropdown.addEventListener('change', function () {
                const branchId = this.value.trim(); // Trim to avoid whitespace issues

                const holidayTableBody = document.querySelector('#holiday-table tbody');
                holidayTableBody.innerHTML = '';

                if (branchId) {
                    // Fetch branch details (state_id and branch_entity_id)
                    fetch(`/get-branch-state-id/${branchId}`, {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.state_id && data.branch_entity_id) {
                            const branchStateId = data.state_id;
                            const branchEntityId = data.branch_entity_id; // Get branch_entity_id from response

                            // Fetch holidays based on branch_state_id and branch_entity_id
                            return fetch('/get-holidays-by-state', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                },
                                body: JSON.stringify({ 
                                    branch_state_id: branchStateId, 
                                    branch_entity_id: branchEntityId // Send branch_entity_id
                                }),
                            });
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Holidays Response:', data); // Debugging console log

                        if (data && data.holidays && data.holidays.length) {
                            let rows = '';
                            data.holidays.forEach((holiday, index) => {
                                let formattedDate = holiday.date;

                                try {
                                    const date = new Date(holiday.date);
                                    if (!isNaN(date.getTime())) {
                                        formattedDate = date.toLocaleDateString('en-GB', {
                                            day: '2-digit',
                                            month: 'short',
                                            year: 'numeric',
                                        });
                                    }
                                } catch (error) {
                                    console.error('Invalid date format:', holiday.date);
                                }

                                let isChecked = (holiday.company_holidays_id && holiday.company_holidays_list_isactive != 0) ? 'checked' : '';
                                rows += `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${holiday.holiday_name}</td>
                                        <td>${formattedDate}</td>
                                        <td>
                                            <input type="checkbox" name="select_row[]" value="${holiday.holiday_id}" ${isChecked}>
                                        </td>
                                    </tr>
                                `;
                            });
                            holidayTableBody.innerHTML = rows;
                        } else {
                            holidayTableBody.innerHTML = '<tr><td colspan="4" class="text-center">No holidays available for the selected branch.</td></tr>';
                        }
                    })
                    .catch(error => console.error('Error fetching holidays:', error));
                }
            });
        } else {
            console.error('Element with ID "branch" not found in the DOM.');
        }

    });
</script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {

    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
