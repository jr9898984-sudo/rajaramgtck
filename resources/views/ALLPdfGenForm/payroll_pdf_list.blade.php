<div class="wrapper">

    {{-- Overlay for PDF Preview --}}
    <div class="overlay" id="overlay" style="display: none;">
        <div class="iframe-container">
            <button class="close-btn btn btn-danger" onclick="closeIframe()">✖ Close</button>
            <iframe id="iframe" src="" width="100%" height="100%" frameborder="0"></iframe>
        </div>
    </div>

    <div class="container-fluid px-4">
        <!-- Welcome Section -->
        <h1 class="mt-4">PDF Generation</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/ PDF Generation</li>
        </ol>

        <div class="content-page">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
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

            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title"> Payroll PDF Generation List</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row justify-content-between">
                                    <div class="col-sm-8 col-md-12">
                                        <form action="{{ url('All-pdf-generation-forms-list') }}" method="GET">
                                            @include('states.state_wise_format')
                                        </form>
                                        <div id="user_list_datatable_info" class="dataTables_filter">
                                            <div class="table-responsive" id="other-table">
                                                <table id="Att_PAYTable"
                                                    class="table table-striped table-bordered mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <th scope="col">State Name</th>
                                                            <th scope="col">Branch Code</th>
                                                            <th scope="col">Branch Name</th>
                                                            <th scope="col">Form Name</th>
                                                            <th scope="col">Periodic Cycle</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 1; ?>
                                                        @foreach($PayRegExists as $attendance)
                                                            @foreach($attendance['branches'] as $branch)
                                                                @foreach($branch['pay_registers'] as $register)
                                                                    @foreach($register['forms'] as $form)
                                                                        <tr>
                                                                            <td>{{ $i++ }}</td>
                                                                            <td>{{ $attendance['state_name'] }}</td>
                                                                            <td>{{ $branch['branch_prefix'] }}</td>
                                                                            <td>{{ $branch['branch_name'] }}</td>

                                                                            <td>{{ $form->form_name ?? 'N/A' }}</td>
                                                                            <td>{{ \Carbon\Carbon::parse($register['start_date'])->format('d M Y') }}
                                                                                to
                                                                                {{ \Carbon\Carbon::parse($register['end_date'])->format('d M Y') }}
                                                                            </td>

                                                                            <td>

                                                                                @if (!empty($register['registered_url']))
                                                                                    <button type="button"
                                                                                        class="btn btn-outline-primary btn-sm"
                                                                                        onclick="getS3FileUrl('{{ $register['registered_url'] }}')">
                                                                                        View PDF
                                                                                    </button>
                                                                                @else
                                                                                    <form action="{{ url('/save-pdf-data') }}" method="POST"
                                                                                        enctype="multipart/form-data">
                                                                                        @csrf
                                                                                        <input type="hidden" name="state_id"
                                                                                            value="{{ $form->state_id ?? '' }}">
                                                                                        <input type="hidden" name="formtype"
                                                                                            value="Pay_Register">
                                                                                        <input type="hidden" name="fromDateCheck"
                                                                                            value="{{ $register['start_date'] }}">
                                                                                        <input type="hidden" name="controller"
                                                                                            value="AllPdfGenrationForms">
                                                                                        <input type="hidden" name="method"
                                                                                            value="ProcessdfgeneratePayReg">
                                                                                        <input type="hidden" name="branch_entity_id"
                                                                                            value="{{ $branch['branch_entity_id'] ?? '' }}">
                                                                                        <input type="hidden" name="start_date"
                                                                                            value="{{ $register['start_date'] ?? '' }}">
                                                                                        <input type="hidden" name="end_date"
                                                                                            value="{{ $register['end_date'] ?? '' }}">
                                                                                        <button type="submit"
                                                                                            class="btn btn-primary btn-sm">View PDF</button>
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

    <!-- Bootstrap JS & jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('Att_PAYTable'); // Correct ID
            if (datatablesSimple) {
                new simpleDatatables.DataTable(datatablesSimple);
            }
        });
    </script>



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
            width: 100%;
            height: 100%;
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
