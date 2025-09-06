@foreach($modelPopFiles as $file)
    @include($file)
@endforeach

<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">Holiday Master</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Holiday Master</li>
            </ol>

        @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif


            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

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
                                <h4 class="card-title">Master Holiday List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                            <div class="mt-4 mb-2 text-end">
                            <button class="btn bg-primary me-2" id="uploadFileButton">
                                        Upload File
                                    </button>
                                            &nbsp    &nbsp    &nbsp    &nbsp
                                    <!-- Button for Add New with spacing on the left -->
                                    <button class="btn bg-success" id="AddNewButton">
                                        Add New
                                    </button>
                                  </div>
                                <!-- Action Buttons -->
                                <div class="col-sm-12">

                                </div>
                            </div><br>

                            <!-- DataTable -->
                            <div class="table-responsive">
                            <table id="datatablesSimple" data-datatable class="table table-striped table-bordered mt-4">
                                <thead>
                                    <tr>
                                        <th>Sno</th>
                                        <th>Holiday Type</th>
                                        <th>State</th>
                                        <th>Count</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $sno = 1; @endphp

                                    {{-- National Holidays - Displayed only once with "All" --}}
                                    @if(isset($insertedData['National']))

                                        <tr>
                                            <td>{{ $sno++ }}</td>
                                            <td>National</td>
                                            <td>All</td>
                                            <td>
                                                <button type="button" class="btn btn-dark btn-sm viewHolidayBtn"
                                                    data-state_id="0"
                                                    data-holiday-type="National">
                                                    <i class="ri-eye-line"></i> {{ $insertedData['National']['All']['count'] }}
                                                </button>
                                            </td>
                                        </tr>
                                    @endif

                                    {{-- Regional & Optional Holidays --}}
                                    @foreach($insertedData as $holiday_type => $states)
                                        @if($holiday_type !== 'National')
                                            @foreach($states as $stateId => $details)
                                                @php
                                                    $count = $details['count'] ?? 0; // Extract count correctly
                                                @endphp
                                                <tr>
                                                    <td>{{ $sno++ }}</td>
                                                    <td>{{ $holiday_type }}</td>
                                                    <td>{{ $details['state_name'] ?? 'All' }}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-dark btn-sm viewHolidayBtn"
                                                            data-state_id="{{ $details['state_id'] ?? 0 }}"
                                                            data-holiday-type="{{ $holiday_type }}">
                                                            <i class="ri-eye-line"></i> {{ $details['count'] }}
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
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









<script>


    // Ensure modal is properly removed on close
    $('#uploadModal').on('hidden.bs.modal', function () {
        $('.modal-backdrop').remove(); // Remove any leftover backdrop
        $('body').removeClass('modal-open'); // Remove body class that prevents scrolling
    });


    $(document).ready(function () {
        $('#AddNewButton').on('click', function () {
            showBsModal('#addNewModal');
        });

    });

// Deactivate holiday helper now handled via data attributes + SwalHelpers
function deleteMasterHolidays(holiday_id, holiday_name) {
    // Deprecated path, kept for any legacy calls; forward to helper
    if(window.SwalHelpers){
        SwalHelpers.deleteWithConfirm({
            url: `/delete-master-holiday/${holiday_id}`,
            itemLabel: 'holiday',
            itemName: holiday_name,
            successMessage: 'The holiday has been marked as inactive.',
            redirect: '/master-holidays'
        });
    }
}
    // Unified handler using existing helper to manage instances
    $(document).on('click', '#AddNewButton, .EditButton', function () {
        const isAdd = $(this).attr('id') === 'AddNewButton';
        if (isAdd) {
            $('#addNewModalLabel').text('Add New Master Holiday');
            $('#state_id').val('').change();
            $('#holiday_name').val('');
            $('#holiday_type').val('');
            $('#date').val('');
            $('#holiday_id').val('');
            $('#saveButton').text('Add');
        } else if ($(this).hasClass('EditButton')) {
            $('#addNewModalLabel').text('Edit Master Holiday');
            $('#holiday_id').val($(this).data('holiday-id'));
            $('#state_id').val($(this).data('holiday-state-id')).change();
            $('#holiday_name').val($(this).data('holiday-name'));
            $('#holiday_type').val($(this).data('holiday-type'));
            $('#date').val($(this).data('holiday-date'));
            $('#saveButton').text('Update');
        }
        showBsModal('#addNewModal');
    });


</script>
@push('scripts')
<script>
queueScript(function(){ /* datatable auto-init globally */ });
</script>
@endpush

