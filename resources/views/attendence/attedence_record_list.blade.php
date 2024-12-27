<!-- Include jsPDF for PDF Export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<!-- Include SheetJS for Excel Export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.2/xlsx.full.min.js"></script>
<!-- Include jsPDF library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<!-- Include jsPDF AutoTable Plugin -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.0/jspdf.plugin.autotable.min.js"></script>



<!-- Wrapper Start -->
@include('attendence.attendence-record-UploadFile-pop-up')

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
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <!-- Left Side: Header Title -->
                            <div class="header-title">
                                <h4 class="card-title">Attendance List</h4>
                            </div>

                            <!-- Right Side: Add and Upload buttons -->
                            <div>
                                <button class="btn bg-primary me-2" id="uploadFileButton">
                                    Upload File
                                </button>
                                <a href="{{ route('attendence-record.create') }}" class="btn btn-success ms-auto">Add New Attendance</a>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form action="{{ '/attendence-record' }}" method="GET">
                                            <div class="form-row">
                                                <x-company_hierarchy_dropdown
                                                    label="Group Names"
                                                    name="companySelect"
                                                    :options="$companies"
                                                    valueKey="company_id"
                                                    displayKey="company_name"
                                                    defaultOption="Select Group Name"
                                                    colSize="3"
                                                    :oldName="old('company_id')"
                                                />

                                                <x-company_hierarchy_dropdown
                                                    label="Entity Names"
                                                    name="entitySelect"
                                                    :options="[]"
                                                    valueKey="company_entity_id"
                                                    displayKey="entity_name"
                                                    defaultOption="Select Entity Name"
                                                    colSize="3"
                                                    :disabled="true"
                                                    :oldName="old('company_entity_id')"
                                                />

                                                <x-company_hierarchy_dropdown
                                                    label="Branch Names"
                                                    name="branchSelect"
                                                    :options="[]"
                                                    valueKey="company_branch_id"
                                                    displayKey="branch_name"
                                                    defaultOption="Select Branch Name"
                                                    colSize="3"
                                                    :disabled="true"
                                                    :oldName="old('company_branch_id')"
                                                />

                                                <div class="d-flex justify-content-between align-items-center w-100">
                                                    <div>
                                                        <button class="btn btn-primary" id="searchButton">Search</button>
                                                    </div>

                                                <!-- Right-aligned button -->
                                                <a href="{{ route('attendence-record.create') }}" class="btn btn-primary ms-auto">Add New Attendence</a>
                                            </div>

                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div><br>

                            <!-- Buttons for Print, Excel, and PDF -->

                            <div class="user-list-files d-flex">
                                <a class="bg-primary" href="javascript:void();" id="printBtn">
                                    Print
                                </a>
                                <a class="bg-primary" href="javascript:void();" id="excelBtn">
                                    Excel
                                </a>
                                <a class="bg-primary" href="javascript:void();" id="pdfBtn">
                                    Pdf
                                </a>
                            </div>
                            <div class="card-body">
                                <!-- DataTable -->
                                <div class="table-responsive">
                                    <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                        <thead>
                                            <tr>
                                                <th>SI No</th>
                                                <th>Employee ID</th>
                                                <th>Date</th>
                                                <th>Check In</th>
                                                <th>Check Out</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1; ?>
                                            @foreach($attendance as $attendences)
                                                <tr>
                                                    <td>{{$i++}}</td>
                                                    <td>{{ $attendences->employee_id ?? 'N/A' }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($attendences->date)->format('d M, Y') }}</td>
                                                    <td>{{ $attendences->check_in ? \Carbon\Carbon::parse($attendences->check_in)->format('h:i A') : 'N/A' }}</td>
                                                    <td>{{ $attendences->check_out ? \Carbon\Carbon::parse($attendences->check_out)->format('h:i A') : 'N/A' }}</td>
                                                    <td>{{ $attendences->status ?? 'N/A' }}</td>
                                                    <td>
                                                        <a href="{{ route('attendence-record.create', ['emp_attendance_record_id' => $attendences->emp_attendance_record_id]) }}" class="btn btn-warning btn-sm">Edit</a>
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteAttendence({{ $attendences->emp_attendance_record_id }}, '{{ $attendences->employee_id }}')">Delete</button>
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

<!-- Include Custom JavaScript -->
<script src="{{ asset('assets/js/attendence-record.js') }}"></script>

<script>
    // Print function
    document.getElementById("printBtn").addEventListener("click", function() {
        window.print();
    });

    // Excel function using SheetJS
    document.getElementById("excelBtn").addEventListener("click", function() {
        var wb = XLSX.utils.table_to_book(document.getElementById("user-list-table"), {sheet: "Attendance"});
        XLSX.writeFile(wb, "attendance.xlsx");
    });

    // PDF function using jsPDF
    document.getElementById("pdfBtn").addEventListener("click", function() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Get table data
        var table = document.getElementById("user-list-table");
        var rows = table.rows;

        var data = [];
        for (var i = 1; i < rows.length; i++) { // Skip the header row
            var row = rows[i].cells;
            var rowData = [];
            for (var j = 0; j < row.length; j++) {
                rowData.push(row[j].innerText);
            }
            data.push(rowData);
        }

        // Add table to PDF
        doc.autoTable({
            head: [["SI No", "Employee ID", "Date", "Check In", "Check Out", "Status", "Action"]],
            body: data
        });

        // Save the PDF
        doc.save("attendance.pdf");
    });
</script>
