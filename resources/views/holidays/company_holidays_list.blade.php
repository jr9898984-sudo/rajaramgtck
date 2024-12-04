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
                                    <form action="{{ route('company-holidays.store') }}" method="POST">
                                    <meta name="csrf-token" content="{{ csrf_token() }}">
                                    @csrf
                                        <div class="form-row">

                                        <div class="form-group col-md-4">
                                        <label for="company_id">Group Name:</label>
                                        <select class="form-control @error('company_id') is-invalid @enderror" id="company_id" name="company_id" required>
                                            <option value="">Select Group Name</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ old('company_id', $company->company_id) }}" {{ (isset($holidayData) && $holidayData->company_id == $company->company_id) ? 'selected' : '' }}>
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('company_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-group col-md-4">
                                        <label for="company_entity_id">Entity Name:</label>
                                        <select class="form-control @error('company_entity_id') is-invalid @enderror" id="company_entity_id" name="company_entity_id" data-pre-selected="{{ $holidayData->entity_id ?? '' }}" required disabled>
                                            <option value="">Select entity</option>
                                            @if(isset($entities))
                                                @foreach($entities as $entity)
                                                    <option value="{{ old('company_entity_id', $entity->company_entity_id) }}" {{ (isset($holidayData) && $holidayData->company_entity_id == $entity->company_entity_id) ? 'selected' : '' }}>
                                                        {{ $entity->entity_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('company_entity_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Branch Name -->
                                    <div class="form-group col-md-4">
                                        <label for="company_branch_id">Branch Name:</label>
                                        <select class="form-control @error('company_branch_id') is-invalid @enderror" id="company_branch_id" name="company_branch_id" data-pre-selected="{{ $holidayData->branch_id ?? '' }}" required disabled>
                                            <option value="">Select branch</option>
                                            @if(isset($branches))
                                                @foreach($branches as $branch)
                                                    <option value="{{ old('company_branch_id', $branch->company_branch_id) }}" {{ (isset($holidayData) && $holidayData->company_branch_id == $branch->company_branch_id) ? 'selected' : '' }}>
                                                        {{ $branch->branch_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('company_branch_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    </div>


                                    <div class="table-responsive" id="holiday-table" style="{{ isset($edit) ? '' : 'display: none;' }}">
                                    <div class="col-md-12 text-right">
                                        <button type="submit" class="btn btn-primary">{{ isset($edit) ? 'Update' : 'Save' }}</button>
                                    </div>
                                    <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid">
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
                                    @foreach($holidays as $holiday)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $holiday->holiday_name }}</td>
                                            <td>{{ \Carbon\Carbon::parse($holiday->date)->format('d M, Y') }}</td>
                                            <td>
                                                <input
                                                    type="checkbox"
                                                    name="select_row[]"
                                                    value="{{ $holiday->holiday_id }}"
                                                    checked>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                                    </table>
                                </div>



                                </form>

                                @if (!isset($edit) || !$edit)
                            <div class="table-responsive" id="other-table">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Branch Name</th>
                                            <th scope="col">Holiday</th>
                                            <th scope="col" class="text-center" >Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @if (isset($companyholiday) && count($companyholiday) > 0)
                                        @foreach($companyholiday as $companyholidays)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $companyholidays->branch_name }}</td>
                                                <td>{{ $companyholidays->holiday_name }}</td>
                                                <td>
                                                <div class="d-flex justify-content-around">
                                                <a class="btn btn-primary btn-sm" href="{{ 'company-holidays/' . $companyholidays['company_holidays_id'] }}">
                                                        <i class="ri-pencil-line"></i> Edit Holiday
                                                    </a>

                                                <button class="btn btn-danger btn-sm" onclick="deleteHoliday({{ $companyholidays->company_holidays_id }}, '{{ $companyholidays->branch_name }}')" aria-label="Delete Holiday">Delete</button>


                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6" class="text-center">No Data Available</td>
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
