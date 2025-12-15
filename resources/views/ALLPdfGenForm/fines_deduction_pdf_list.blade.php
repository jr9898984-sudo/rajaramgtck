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
                                        <h4 class="card-title"> Fines & Deduction Generation List</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row justify-content-between">
                                        <div class="col-sm-8 col-md-12">
                                            <form action="{{ url('fines-deductions-pdf-list') }}" method="GET">
                                                @include('states.state_wise_format')
                                            </form>
                                            <div id="user_list_datatable_info" class="dataTables_filter">
                                                <div class="table-responsive" id="other-table">
                                                    <table id="Att_PAYTable" data-datatable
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
                                                        @php $i = 1; @endphp

                                                        @foreach($PayRegExists as $attendance)
                                                            @foreach($attendance['branches'] as $branch)
                                                                @foreach($branch['pay_registers'] as $register)
                                                                    @foreach($register['forms'] as $formKey => $form)

                                                                        @php
                                                                            // LAST 2 CHAR → FI / F2
                                                                            $formSuffix = substr($formKey, -2);

                                                                            $formTypeMap = [
                                                                                'FI' => 'FinesReg',
                                                                                'F2' => 'DamageReg',
                                                                            ];

                                                                            $resolvedFormType = $formTypeMap[$formSuffix] ?? null;

                                                                            $formDataPayReg = [
                                                                                'state_id' => $attendance['state_id'],
                                                                                'controller' => 'AllPdfGenrationForms',
                                                                                'method' => 'ProcesspdfgenerateFinesDeduction',
                                                                                'form_prefix' => $formKey,
                                                                                'formtype' => $resolvedFormType,
                                                                                'fromDateCheck' => $register['start_date'],
                                                                                'branch_entity_id' => $branch['branch_entity_id'],
                                                                                'start_date' => $register['start_date'],
                                                                                'end_date' => $register['end_date'],
                                                                            ];
                                                                        @endphp

                                                                        <tr>
                                                                            <td>{{ $i++ }}</td>
                                                                            <td>{{ $attendance['state_name'] }}</td>
                                                                            <td>{{ $branch['branch_prefix'] }}</td>
                                                                            <td>{{ $branch['branch_name'] }}</td>

                                                                            <td>{{ $form['form_name'] ?? 'N/A' }}</td>

                                                                            <td>
                                                                                {{ \Carbon\Carbon::parse($register['start_date'])->format('d M Y') }}
                                                                                to
                                                                                {{ \Carbon\Carbon::parse($register['end_date'])->format('d M Y') }}
                                                                            </td>

                                                                            <td>
                                                                                @if(!empty($form['registered_url']))
                                                                                    <div class="d-flex gap-2">
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            onclick="getS3FileUrl('{{ $form['registered_url'] }}')">
                                                                                            View PDF
                                                                                        </button>

                                                                                        <form action="{{ url('/save-pdf-data') }}" method="POST">
                                                                                            @csrf
                                                                                            @foreach($formDataPayReg as $k => $v)
                                                                                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                                                                            @endforeach
                                                                                            <button class="btn btn-warning btn-sm">
                                                                                                Regenerate PDF
                                                                                            </button>
                                                                                        </form>
                                                                                    </div>
                                                                                @else
                                                                                    <form action="{{ url('/save-pdf-data') }}" method="POST">
                                                                                        @csrf
                                                                                        @foreach($formDataPayReg as $k => $v)
                                                                                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                                                                        @endforeach
                                                                                        <button class="btn btn-primary btn-sm">
                                                                                            Generate PDF
                                                                                        </button>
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



        <!-- Bootstrap JS & jQuery -->



    @push('scripts')
    <script>queueScript(function(){ /* auto-init */ });</script>
    @endpush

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
