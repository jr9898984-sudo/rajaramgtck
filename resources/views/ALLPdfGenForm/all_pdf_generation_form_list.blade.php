<div class="wrapper">
    {{-- Overlay for PDF Preview --}}
    <div class="overlay" id="overlay" style="display: none;">
        <div class="iframe-container">
            <button class="close-btn btn btn-danger" onclick="closeIframe()">✖ Close</button>
            <iframe id="iframe" src="" width="100%" height="100%" frameborder="0"></iframe>
        </div>
    </div>

    <div class="container-fluid px-4">
        <h1 class="mt-4">PDF Generation</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard / PDF Generation</li>
        </ol>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Attendance PDF Generation List</h4>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ url('All-pdf-generation-forms-list') }}" method="GET">
                    @include('states.state_wise_format')
                </form>

                <div class="table-responsive mt-4">
                    <table id="Att_PAYTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>State Name</th>
                                <th>Branch Code</th>
                                <th>Branch Name</th>
                                <th>Form Name</th>
                                <th>Periodic Cycle</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            @foreach($attendanceRegExists as $attendance)
                                @foreach($attendance['branches'] as $branch)
                                    @foreach($branch['monthly_attendance_recordss'] as $register)
                                        @foreach($register['forms'] as $form)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $attendance['state_name'] }}</td>
                                                <td>{{ $branch['branch_prefix'] }}</td>
                                                <td>{{ $branch['branch_name'] }}</td>
                                                <td>{{ $form->form_name ?? 'N/A' }}</td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($register['start_date'])->format('d M Y') }}
                                                    to
                                                    {{ \Carbon\Carbon::parse($register['end_date'])->format('d M Y') }}
                                                </td>
                                                <!-- <td>



                                                                    <a class="btn btn-primary btn-sm"
                                                                        href="{{ route('attendance.pdf.generate', [
                                                                            $attendance['state_id'],              // ✅ Use state_id from current attendance loop
                                                                            $branch['branch_entity_id'],          // branchId
                                                                            $register['start_date'],              // fromdate
                                                                            $register['end_date'],             // todate
                                                                            's3save'
                                                                        ]) }}">
                                                                        View PDF
                                                                        </a>
                                                                    </td> -->
                                                <td>

                                                    @if (!empty($register['registered_url']))
                                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                                            onclick="getS3FileUrl('{{ $register['registered_url']}}')">
                                                            View PDF
                                                        </button>
                                                    @else
                                                        <form action="{{ '/save-pdf-data' }}" method="post" enctype="multipart/form-data">
                                                            <!-- CSRF Token -->
                                                            @csrf
                                                            <input type="hidden" name="state_id" value="{{ $attendance['state_id'] }}">
                                                            <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                            <input type="hidden" name="method" value="Processdfgenerate">
                                                            <input type="hidden" name="formtype" value="monthly_attendance">
                                                            <input type="hidden" name="fromDateCheck" value="{{ $register['start_date'] }}">
                                                            <input type="hidden" name="branch_entity_id"
                                                                value="{{ $branch['branch_entity_id'] }}">
                                                            <input type="hidden" name="start_date" value="{{ $register['start_date'] }}">
                                                            <input type="hidden" name="end_date" value="{{ $register['end_date'] }}">
                                                            <button type="submit" class="btn btn-primary btn-sm">View PDF</button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts and DataTable --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>

    <script>
        function getS3FileUrl(filePath) {
            $.ajax({
                url: "/get-private-file-url?filePath=" + filePath,
                type: "GET",
                success: function (data) {
                    if (data.status) {
                        document.getElementById("iframe").src = data.url;
                        document.getElementById("overlay").style.display = "flex";
                        document.getElementById("mainContent").classList.add("blur");
                    }
                },
                error: function () {
                    showError("Error fetching data from the API.");
                },
                complete: function () { },
            });
        }

        function closeIframe() {
            document.getElementById("overlay").style.display = "none";
            document.getElementById("mainContent").classList.remove("blur");
        }
    </script>

    {{-- Optional Styling --}}
    <style>
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .iframe-container {
            position: relative;
            width: 80%;
            height: 85%;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            z-index: 10000;
        }
    </style>
</div>
