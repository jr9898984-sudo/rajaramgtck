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
                    <h4 class="card-title"> FORM C - ( REGISTER OF EMPLOYEES ) LIST</h4>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ url('formC_register_employee_list') }}" method="GET">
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
                                                <td>

                                              @php
                                                    $formData = [
                                                        'state_id' => $attendance['state_id'],
                                                        'controller' => 'HaryanaController',
                                                        'method' => 'ProcessdfgenerateformC',
                                                        'formtype' => 'Haryan_FormCE',
                                                        'fromDateCheck' => $register['start_date'],
                                                        'branch_entity_id' => $branch['branch_entity_id'],
                                                        'start_date' => $register['start_date'],
                                                        'end_date' => $register['end_date'],
                                                    ];
                                                @endphp

                                                @if (!empty($register['registered_url']))
                                                    <div class="d-flex gap-2">
                                                        <!-- View PDF button -->
                                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                                            onclick="getS3FileUrl('{{ $register['registered_url'] }}')">
                                                            View PDF
                                                        </button>

                                                        <!-- Regenerate PDF form button -->
                                                        <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline">
                                                            @csrf
                                                            @foreach($formData as $name => $value)
                                                                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                            @endforeach
                                                            <button type="submit" class="btn btn-warning btn-sm">Regenerate PDF</button>
                                                        </form>
                                                    </div>
                                                @else
                                                   <!-- <a class="btn btn-secondary btn-sm"
                                                    href="{{ route('process-pdf.CE', [
                                                        'state' => $attendance['state_id'],
                                                        'branch' => $branch['branch_entity_id'],
                                                        'year' => \Carbon\Carbon::parse($register['start_date'])->year,
                                                        'start_date' => $register['start_date'],
                                                        'end_date' => $register['end_date']
                                                    ]) }}">
                                                        Generate
                                                    </a> -->



                                                    <!-- Generate PDF if not exists -->
                                                    <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline">
                                                        @csrf
                                                        @foreach($formData as $name => $value)
                                                            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                        @endforeach
                                                        <button type="submit" class="btn btn-primary btn-sm">Generate PDF</button>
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


    <!-- simple-datatables loaded globally in layout; removed local script -->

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
