
@foreach($modelPopFiles as $file)
    @include($file)
@endforeach


<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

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
                                <h4 class="card-title"> Pay Register List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <!-- Action Buttons -->
                                <div class="col-sm-12">
                                <div class="user-list-files d-flex">
                                    <!-- Button to Trigger Upload File Modal with spacing on the right -->
                                    <button class="btn bg-primary me-2" id="uploadFileButton">
                                        Upload File
                                    </button>
                                            &nbsp    &nbsp    &nbsp    &nbsp
                                    <!-- Button for Add New with spacing on the left -->
                                    <!-- <button class="btn bg-success" id="AddNewButton">
                                        Add New
                                    </button> -->

                                </div>

                                </div>
                            </div><br>
                            <?php
                                $currentDate = \Carbon\Carbon::parse(\Carbon\Carbon::now()->startOfMonth()->format('M d Y'));
                                $nextMonthDate = \Carbon\Carbon::parse(\Carbon\Carbon::now()->addMonth()->startOfMonth()->format('M d Y'));
                                ?>

                                <h3>Month : {{ $currentDate->format('M Y') }} AND {{ $nextMonthDate->format('M  Y') }}</h3>
                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Branch Name</th>
                                            <th>Employee No</th>
                                            <th>Gross Salary</th>
                                            <th>Deduction </th>
                                            <th>Net Salary</th>
                                            <th>View </th>

                                    

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($employees) && count($employees) )
                                            @foreach ($employees as $index => $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->branch_name }}</td>
                                                    <td>{{ $item->employee_id }}</td>
                                                    <td>{{ json_decode($item->emp_details)->{'TOTAL_GROSS'} }}</td>
                                                    <td>{{ json_decode($item->emp_details)->{'DEDUCTIONS'} }}</td>

                                                    <td>{{ json_decode($item->emp_details)->{'NET_SALARY'} }}</td>
                                                    <td>
                                                    <button class="btn bg-primary" id="ViewAllButton" data-pay_reg_id-id="{{ $item->pay_reg_id }}">
                                                        View All
                                                    </button>
                                                   
                                                    </td>
                                                </tr>
                                            @endforeach
                                   
                                        @endif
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
<!-- Wrapper End -->

<!-- DataTables JS and CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<!-- DataTable Initialization -->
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


$(document).ready(function() {
    // When the "View All" button is clicked
    $('#user-list-table').on('click', '#ViewAllButton', function() {
        var payRegId = $(this).data('pay_reg_id-id'); // Get the pay_reg_id
        var modal = $('#viewAllModal'); // The modal

        // AJAX request to get the employee details
        $.ajax({
            url: '/getEmployeeDetails/' + payRegId, // Replace with the correct route
            method: 'GET',
            success: function(response) {
                // Check if response is valid
                if (!response || !response[0]) {
                    alert('Invalid data received. Please check the server response.');
                    return;
                }

                var empDetails = response[0]; // Assume response[0] contains the required details

                // Populate modal with employee data
                modal.find('#emp_id').text(empDetails['EMPLOYEE_ID'] || 'N/A');
                modal.find('#name').text(empDetails['NAME'] || 'N/A');
                modal.find('#branch_name').text(empDetails['branch_name'] || 'N/A');
                modal.find('#gross_salary').text(empDetails['GROSS_SALARY'] || 'N/A');
                modal.find('#deductions').text(empDetails['DEDUCTIONS'] || 'N/A');
                modal.find('#net_salary').text(empDetails['NET_SALARY'] || 'N/A');
                modal.find('#department').text(empDetails['DEPARTMENT'] || 'N/A');
                modal.find('#designation').text(empDetails['DESIGNATION'] || 'N/A');
                modal.find('#grade').text(empDetails['GRADE'] || 'N/A');
                modal.find('#gender').text(empDetails['GENDER'] || 'N/A');
                modal.find('#grade_based_designation').text(empDetails['GRADE_BASED_DESIGNATION'] || 'N/A');
                modal.find('#uan_no').text(response[0]['UAN_NO'] || 'N/A');
                modal.find('#pan_no').text(empDetails['PAN_NO'] || 'N/A');
                modal.find('#name_as_per_pan_no').text(empDetails['NAME_AS_PER_PAN_NO'] || 'N/A');
                modal.find('#pan_status').text(empDetails['PAN_StATUS'] || 'N/A');
                modal.find('#region').text(empDetails['REGION'] || 'N/A');
                modal.find('#state').text(empDetails['STATE'] || 'N/A');
                modal.find('#city').text(empDetails['LOCATION_OR_CITY'] || 'N/A');
                modal.find('#join_date').text(empDetails['JOIN_DATE'] || 'N/A');
                modal.find('#status').text(empDetails['STATUS'] || 'N/A');
                modal.find('#last_working_day').text(response[0]['LAST_WORKING_DAY'] || 'N/A');
                modal.find('#totak_worked_days').text(empDetails['TOTAL_WORKED_DAYS'] || 'N/A');
                modal.find('#basic').text(empDetails['BASIC'] || 'N/A');
                modal.find('#basic_arrears').text(empDetails['BASIC_ARREARS'] || 'N/A');
                modal.find('#hra').text(empDetails['H_R_A'] || 'N/A');
                modal.find('#hra_arrears').text(empDetails['H_R_A_ARREARS'] || 'N/A');
                modal.find('#special_allowace').text(empDetails['SPECIAL_ALLOWANCE'] || 'N/A');
                modal.find('#special_allowance_arrears').text(empDetails['SPECIAL_ALLOWANCE_ARREARS'] || 'N/A');
                modal.find('#variable_pay').text(empDetails['VARIABLE_PAY'] || 'N/A');
                modal.find('#lta').text(empDetails['L_T_A'] || 'N/A');
                modal.find('#lta_arrears').text(empDetails['L_T_A_ARREARS'] || 'N/A');
                modal.find('#other_earnings').text(empDetails['OTHER_EARNINGS'] || 'N/A');
                modal.find('#ex_gratia').text(empDetails['EX_GRATIA'] || 'N/A');
                modal.find('#leave_enchasement').text(empDetails['LEAVE_ENCASHMENT'] || 'N/A');
                modal.find('#gratuity').text(empDetails['GRATUITY'] || 'N/A');
                modal.find('#beamacs_saving_payable').text(empDetails['BEAMACS_SAVING_PAYABLE'] || 'N/A');
                modal.find('#notice_period_days').text(empDetails['NOTICE_PERIOD_DAYS'] || 'N/A');
                modal.find('#lop').text(empDetails['LOP'] || 'N/A');
                modal.find('#notice_period_payable').text(empDetails['NOTICE_PERIOD_PAYABLE'] || 'N/A');
                modal.find('#arrear_gross_pay').text(empDetails['ARREAR_GROSS_PAY'] || 'N/A');
                modal.find('#total_gross').text(empDetails['TOTAL_GROSS'] || 'N/A');
                modal.find('#epf').text(empDetails['EPF'] || 'N/A');
                modal.find('#epf_arrears').text(empDetails['EPF_ARREARS'] || 'N/A');
                modal.find('#esic').text(empDetails['ESIC'] || 'N/A');
                modal.find('#esic_arrears').text(empDetails['ESIC_ARREARS'] || 'N/A');
                modal.find('#prof_tax').text(empDetails['PROF_TAX'] || 'N/A');
                modal.find('#income_tax').text(empDetails['INCOME_TAX'] || 'N/A');
                modal.find('#ops_deduction').text(empDetails['OPS_DEDUCTION'] || 'N/A');
                modal.find('#pf_wages').text(empDetails['PF_WAGES'] || 'N/A');

                // Show the modal
                modal.modal('show');
            },
            error: function() {
                alert('Error fetching employee details.');
            }
        });
    });
});

</script>


