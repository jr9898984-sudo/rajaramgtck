<!-- Wrapper Start -->
@include('Calender.calender_data_edit_pop_up')
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">Calendar</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / View Calendar List </li>
            </ol>

            <!-- Success and Error Messages -->
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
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
                                <h4 class="card-title"> View Calendar List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                          
                            <br>

                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead class="text-center">
                                        <tr>
                                            <th>SI No</th>
                                            <th>Name of Act</th>
                                            <th>Type of Act</th>
                                            <th>Description</th>
                                            <th>Form Name/Number</th>
                                            <th>State Name</th>
                                            <th>Activity Type</th>
                                            <th>Frequency</th>
                                            <th>Period</th>
                                            <th>Due Date</th>
                                            <th>Applicability</th>
                                            <th>Payment Mode</th>
                                            <th>Type</th>
                                            <th>Remarks</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="calenderformList">
                                        @foreach ($calendarData as $index => $cal)
                                      
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $cal->name_of_act }}</td>
                                                <td>{{ $cal->type_of_act }}</td>
                                                <td>{{ $cal->description }}</td>
                                                <td>{{ $cal->form_name_number }}</td>
                                                <td>{{ $state_name }}</td>
                                                <td>{{ $cal->activity_type }}</td>
                                                <td>{{ $cal->frequency }}</td>
                                                <td>{{ strpos($cal->period, ' to ') !== false ? implode(' to ', array_map(fn($date) => \Carbon\Carbon::parse(trim($date))->format('d M Y'), explode(' to ', $cal->period))) : (\Carbon\Carbon::hasFormat($cal->period, 'Y-m-d') ? \Carbon\Carbon::parse($cal->period)->format('d M Y') : $cal->period) }}</td>  
                                                <td>{{ \Carbon\Carbon::parse($cal->due_date)->format('d M Y') }}</td>
                                                <td>{{ $cal->applicability }}</td>
                                                <td>{{ $cal->payment_mode }}</td>
                                                <td>{{ $cal->type }}</td>
                                                <td>{{ !empty($cal->remarks) ? $cal->remarks : '-' }}</td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2"> <!-- Center actions -->
                                                    <button class="btn btn-dark btn-sm edit-btn"
                                                        data-info='@json($cal)'
                                                        data-state_id="{{ $stateId }}">
                                                        Edit
                                                    </button>


                                                        <button class="btn btn-danger btn-sm" 
                                                            onclick="deletestatewiseforms({{ $cal->id }}, '{{ $cal->name_of_act }}', '{{ $cal->activity_type }}', '{{ $state_name }}')">
                                                            <i class="ri-delete-bin-line"></i> Delete
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            </div> <!-- End of table-responsive -->
                        </div>
                    </div>
                </div>
            </div> <!-- End of row -->
        </div> <!-- End of container-fluid -->
    </div> <!-- End of content-page -->
</div> <!-- End of wrapper -->


<script>
    $(document).on('click', '.edit-btn', function() {
    let calData = $(this).data('info'); 
    let stateId = $(this).data('state_id'); 
    if (calData) {
        $('#calendar_id').val(calData.id);
        $('#name_of_act').val(calData.name_of_act);
        $('#type_of_act').val(calData.type_of_act);
        $('#description').val(calData.description);
        $('#form_name_number').val(calData.form_name_number);
        $('#stateId').val(stateId).trigger('change'); // Ensure state dropdown updates
        let dates = calData.period.split(" to "); 
        let startDate = dates[0]; // "2027-03-02"
        let endDate = dates[1];   // "2027-03-03"
        $('#start_period').val(startDate);
        $('#end_period').val(endDate);
        let dueDate = formatDate(calData.due_date);
        $('#due_date').val(dueDate);
        $('#activity_type').val(calData.activity_type);
        $('#frequency').val(calData.frequency);
        $('#applicability').val(calData.applicability);
        $('#payment_mode').val(calData.payment_mode);
        $('#type').val(calData.type);
        $('#remarks').val(calData.remarks);

        $('#CalenderviewModal').modal('show');
    } else {
        alert('No data found.');
    }
});

// Function to extract start and end period from a string like "25 Jan 2025 to 25 Jun 2025"
function extractPeriodDates(periodString) {
    if (!periodString) return ['', '']; // Return empty if invalid

    let parts = periodString.split(' to '); // Split by "to"
    
    let startPeriod = formatCustomDate(parts[0]); // Convert to YYYY-MM-DD
    let endPeriod = parts[1] ? formatCustomDate(parts[1]) : ''; // Convert if exists

    return [startPeriod, endPeriod];
}

// Function to convert "25 Jan 2025" to "2025-01-25"
function formatCustomDate(dateString) {
    if (!dateString) return '';

    let dateParts = dateString.split(' '); // Split "25 Jan 2025"
    if (dateParts.length === 3) {
        let day = dateParts[0].padStart(2, '0'); // Ensure two-digit day
        let month = dateParts[1];
        let year = dateParts[2];

        let monthMap = {
            'Jan': '01', 'Feb': '02', 'Mar': '03', 'Apr': '04',
            'May': '05', 'Jun': '06', 'Jul': '07', 'Aug': '08',
            'Sep': '09', 'Oct': '10', 'Nov': '11', 'Dec': '12'
        };

        return `${year}-${monthMap[month]}-${day}`; // Return as YYYY-MM-DD
    }
    return ''; // Default return if format is unknown
}

// Function to format normal date fields (YYYY-MM-DD)
function formatDate(dateString) {
    if (!dateString) return '';
    let date = new Date(dateString);
    return !isNaN(date.getTime()) ? date.toISOString().split('T')[0] : '';
}

</script>



<style>
    table {
        border: 2px solid black; /* Bold outer border */
    }
    
   
</style>


<!-- DataTables JS and CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>



<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>


<script>



   var deleteStatewiseFormsUrl = "{{ url('/delete-calender_id_wise') }}";


function deletestatewiseforms(sId, nameOfAct, activityType, stateName) {
    Swal.fire({
        title: 'Are you sure?',
        html: `Do you really want to deactivate "<span style="color:red;">${nameOfAct}</span>" in <b>${stateName}</b> for activity <b>${activityType}</b>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, deactivate it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `${deleteStatewiseFormsUrl}/${sId}`, // Laravel route
                type: "GET",  // Change from GET to POST
                success: function(response) {
                            Swal.fire({
                                title: 'Deactivated!',
                                text: 'The state-wise form has been successfully deactivated.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload(); // Reload the page
                            });
                            // ✅ Remove the row smoothly
                            $(`tr[data-form-id="${sId}"]`).fadeOut("slow", function() {
                                $(this).remove();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Something went wrong. Please try again later.',
                                icon: 'error'
                            });
                            console.error("Delete Error:", xhr.responseText);
                        }
                    });
                }
            });
        }

</script>

