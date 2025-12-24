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

            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title">Deduction & Bonus Generation List</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <form action="{{ url('deduction-bonus-pdfreg-list') }}" method="GET">
                                            @include('states.state_wise_format')
                                        </form>

                                        <div class="table-responsive mt-3">
                                            <table id="Att_PAYTable" data-datatable class="table table-striped table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>State Name</th>
                                                        <th>Branch Name</th>
                                                        <th>Form Name</th>
                                                        <th>Periodic Cycle</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                        @php $serial = 1; @endphp

                                                @foreach($dedBonusRegExists as $branch)
                                                    {{-- ================= DEDUCTION REGISTERS ================= --}}
                                                    @if(!empty($branch['deduction_registers']))
                                                        @foreach($branch['deduction_registers'] as $deduction)
                                                            @foreach($deduction['monthly'] as $monthlyData)

                                                                @php
                                                                    $formData = [
                                                                        'state_id'         => $branch['state_id'],
                                                                        'branch_entity_id'=> $branch['branch_entity_id'],
                                                                        'controller'      => 'DeductionRegisterController',
                                                                        'method'          => 'ProcessdfgenerateDeductionBonus',
                                                                        'formtype'        => 'DeductionReg',
                                                                        'form_prefix'        => $monthlyData['form_prefix'],
                                                                        'start_date'      => $monthlyData['wage_start_date'],
                                                                        'end_date'        => $monthlyData['wage_end_date'],
                                                                    ];
                                                                @endphp

                                                                <tr>
                                                                    <td>{{ $serial++ }}</td>
                                                                    <td>{{ $branch['state_name'] }}</td>
                                                                    <td>{{ $branch['branch_name'] }}</td>
                                                                    <td>{!! $monthlyData['form_name'] !!}</td>
                                                                    <td>
                                                                        {{ \Carbon\Carbon::parse($monthlyData['wage_start_date'])->format('d M Y') }}
                                                                        to
                                                                        {{ \Carbon\Carbon::parse($monthlyData['wage_end_date'])->format('d M Y') }}
                                                                    </td>
                                                                    <td>
                                                                        @if(!empty($monthlyData['registered_url']))
                                                                            <button class="btn btn-outline-primary btn-sm"
                                                                                onclick="getS3FileUrl('{{ $monthlyData['registered_url'] }}')">
                                                                                View PDF
                                                                            </button>

                                                                             <form action="{{ url('/save-pdf-data') }}" method="POST" class="d-inline">
                                                                                    @csrf
                                                                                    @foreach($formData as $name => $value)
                                                                                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                                                    @endforeach
                                                                                    <button class="btn btn-primary btn-sm">
                                                                                    Regenerate PDF
                                                                                    </button>
                                                                                </form>
                                                                        @else
                                                                            <form action="{{ url('/save-pdf-data') }}" method="POST" class="d-inline">
                                                                                @csrf
                                                                                @foreach($formData as $name => $value)
                                                                                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                                                @endforeach
                                                                                <button class="btn btn-warning btn-sm">
                                                                                    Generate PDF
                                                                                </button>
                                                                            </form>
                                                                        @endif
                                                                    </td>

                                                                </tr>

                                                            @endforeach
                                                        @endforeach
                                                    @endif


                                                    {{-- ================= BONUS REGISTERS ================= --}}
                                                    @if(!empty($branch['bonus_registers']))

                                                        @foreach($branch['bonus_registers'] as $register)

                                                            @php
                                                                $formData = [
                                                                    'state_id'         => $branch['state_id'],
                                                                    'branch_entity_id'=> $branch['branch_entity_id'],
                                                                    'controller'      => 'DeductionRegisterController',
                                                                    'method'          => 'ProcessdfgenerateDeductionBonus',
                                                                    'formtype'        => 'BonusReg', 
                                                                    'form_prefix'     => $register['form_prefix'],
                                                                    'year'            => $register['year'],
                                                                ];
                                                            @endphp

                                                            <tr>
                                                                <td>{{ $serial++ }}</td>
                                                                <td>{{ $branch['state_name'] }}</td>
                                                                <td>{{ $branch['branch_name'] }}</td>
                                                                <td>{!! $register['form_name'] !!}</td>
                                                                <td>{!! $register['year'] !!}</td>

                                                                <td>
                                                                    @if(!empty($register['registered_url']))
                                                                        <button class="btn btn-outline-primary btn-sm"
                                                                            onclick="getS3FileUrl('{{ $register['registered_url'] }}')">
                                                                            View PDF
                                                                        </button>
                                                                           <form action="{{ url('/save-pdf-data') }}" method="POST" class="d-inline">
                                                                            @csrf
                                                                            @foreach($formData as $name => $value)
                                                                                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                                            @endforeach
                                                                            <button class="btn btn-primary btn-sm">
                                                                               Regenerate PDF
                                                                            </button>
                                                                        </form>
                                                                    @else
                                                                        <form action="{{ url('/save-pdf-data') }}" method="POST" class="d-inline">
                                                                            @csrf
                                                                            @foreach($formData as $name => $value)
                                                                                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                                            @endforeach
                                                                            <button class="btn btn-warning btn-sm">
                                                                                Generate PDF
                                                                            </button>
                                                                        </form>
                                                                    @endif
                                                                </td>
                                                            </tr>

                                                        @endforeach
                                                    @endif

                                                @endforeach

                                                </tbody>
                                            </table>
                                        </div> {{-- /.table-responsive --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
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
                    alert("Error fetching data from the API.");
                }
            });
        }

        function closeIframe() {
            document.getElementById("overlay").style.display = "none";
            document.getElementById("mainContent").classList.remove("blur");
        }
    </script>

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
            width: 90%;
            height: 90%;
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
