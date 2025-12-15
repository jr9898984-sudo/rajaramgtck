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

        <div class="content-page">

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
                <div class="card-header">
                    <h4 class="card-title">Fines & Deduction Generation List</h4>
                </div>

                <div class="card-body">

                    <form action="{{ url('fines-pdf-list') }}" method="GET">
                        @include('states.state_wise_format')
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mt-4">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>State</th>
                                    <th>Branch Code</th>
                                    <th>Branch Name</th>
                                    <th>Form Name</th>
                                    <th>Periodic Cycle</th>
                                    <th>Action</th>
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

    {{-- JS --}}
    <script>
        function getS3FileUrl(filePath) {
            $.get("/get-private-file-url", { filePath }, function (data) {
                if (data.status) {
                    $("#iframe").attr("src", data.url);
                    $("#overlay").show();
                }
            });
        }

        function closeIframe() {
            $("#overlay").hide();
            $("#iframe").attr("src", "");
        }
    </script>

    {{-- Styling --}}
    <style>
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.75);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .iframe-container {
            width: 100%;
            height: 100%;
            background: #fff;
        }
        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            z-index: 10000;
        }
    </style>

</div>
