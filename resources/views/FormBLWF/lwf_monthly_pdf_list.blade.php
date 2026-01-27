<div class="wrapper">

    {{-- Overlay for PDF Preview --}}
    <div class="overlay" id="overlay" style="display: none;">
        <div class="iframe-container">
            <button class="close-btn btn btn-danger" onclick="closeIframe()">✖ Close</button>
            <iframe id="iframe" src="" width="100%" height="100%" frameborder="0"></iframe>
        </div>
    </div>

    <div class="content-page">
        <div class="container-fluid px-4">
            <!-- Page Header -->
            <h1 class="mt-4">LWF Monthly Wages</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / LWF Monthly Wages</li>
            </ol>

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
                            <h4 class="card-title">LWF Monthly List</h4>
                        </div>

                        <div class="card-body">
                            <form action="{{ url('/lwf-monthly-list') }}" method="GET">
                                @include('states.state_wise_format')
                            </form>

                            <div class="table-responsive mt-4">
                                <table id="datatablesSimple" data-datatable class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch Code</th>
                                            <th>Branch Name</th>
                                            <th>Form Name</th>
                                            <th>Period</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $serialNumber = 1; @endphp

                                        {{-- ===================== YEARWISE LWF ===================== --}}
                                        @foreach($lwfwages_yearwise as $state)
                                            @foreach($state['grouped_data'] as $year => $records)
                                                @foreach($records as $record)
                                                    <tr>
                                                        <td>{{ $serialNumber++ }}</td>
                                                        <td>{{ $state['state_name'] }}</td>
                                                        <td>{{ $record['branch_code'] ?? 'N/A' }}</td>
                                                        <td>{{ $record['branch_name'] ?? 'N/A' }}</td>

                                                        <td>{!! $record['form_name'] ?? 'N/A' !!}</td>
                                                        <td>{{ $year }}</td>
                                                        <td>
                                                            @php
                                                                $urls = [
                                                                    'jan-jun' => $record['pdf_jan_jun'] ?? null,
                                                                    'jul-dec' => $record['pdf_jul_dec'] ?? null,
                                                                ];
                                                            @endphp

                                                              @php
                                                                $now = now();

                                                                $showDate = \Carbon\Carbon::create($year, 7, 1);
                                                                $ishowJul=$now->greaterThanOrEqualTo($showDate) ? 1 : 0;
                                                            @endphp
                                                            {{-- Jan-Jun --}}
                                                            @if($urls['jan-jun'])
                                                                <div class="d-flex align-items-center gap-2">

                                                                <button type="button" class="btn btn-outline-primary btn-sm mb-1"
                                                                    onclick="getS3FileUrl('{{ $urls['jan-jun'] }}')">View PDF Jan-Jun</button>

                                                                     <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline me-2">
                                                                    @csrf
                                                                    <input type="hidden" name="state_id" value="{{ $state['state_id'] }}">
                                                                    <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                    <input type="hidden" name="method" value="Processdfgeneratelwfmonthlytn">
                                                                    <input type="hidden" name="branch_entity_id" value="{{ $record['branch_entity_id'] }}">
                                                                    <input type="hidden" name="start_date" value="{{ $year }}">
                                                                    <input type="hidden" name="month_name" value="jan-jun">
                                                                    <input type="hidden" name="formtype" value="lwfform_jan-jun">
                                                                    <input type="hidden" name="fromDateCheck" value="{{ $year.'00-00' }}">
                                                                    <button type="submit" class="btn btn-warning btn-sm mb-1" style="{{ $ishowJul ? '' : 'display:none;' }}">ReGenerate PDF Jan-Jun</button>
                                                                </form>

                                                            @else
                                                            <div class="d-flex align-items-center gap-2">

                                                                <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline me-2">
                                                                    @csrf
                                                                    <input type="hidden" name="state_id" value="{{ $state['state_id'] }}">
                                                                    <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                    <input type="hidden" name="method" value="Processdfgeneratelwfmonthlytn">
                                                                    <input type="hidden" name="branch_entity_id" value="{{ $record['branch_entity_id'] }}">
                                                                    <input type="hidden" name="start_date" value="{{ $year }}">
                                                                    <input type="hidden" name="month_name" value="jan-jun">
                                                                    <input type="hidden" name="formtype" value="lwfform_jan-jun">
                                                                    <input type="hidden" name="fromDateCheck" value="{{ $year.'00-00' }}">
                                                                    <button type="submit" class="btn btn-warning btn-sm mb-1" style="{{ $ishowJul ? '' : 'display:none;' }}">Generate PDF Jan-Jun</button>
                                                                </form>

                                                            @endif
                                                        </div>

                                                            {{-- Jul-Dec --}}
                                                            @php
                                                            $now = now();
                                                                $showDate = \Carbon\Carbon::create($year + 1, 1, 1); // Jan 1st of next year
                                                                $ishowDec=$now->greaterThanOrEqualTo($showDate) ? 1 : 0;
                                                            @endphp
                                                            @if($urls['jul-dec'])
                                                            <div class="d-flex align-items-center gap-2">

                                                                <button type="button" class="btn btn-outline-primary btn-sm"
                                                                    onclick="getS3FileUrl('{{ $urls['jul-dec'] }}')">View PDF Jul-Dec</button>


                                                                     <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline me-2">
                                                                    @csrf
                                                                    <input type="hidden" name="state_id" value="{{ $state['state_id'] }}">
                                                                    <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                    <input type="hidden" name="method" value="Processdfgeneratelwfmonthlytn">
                                                                    <input type="hidden" name="branch_entity_id" value="{{ $record['branch_entity_id'] }}">
                                                                    <input type="hidden" name="start_date" value="{{ $year }}">
                                                                    <input type="hidden" name="month_name" value="jul-dec">
                                                                    <input type="hidden" name="formtype" value="lwfform_jul-dec">
                                                                    <input type="hidden" name="fromDateCheck" value="{{ $year.'00-00' }}">
                                                                    <button type="submit" class="btn btn-warning btn-sm" style="{{ $ishowDec ? '' : 'display:none;' }}">Re Generate PDF Jul-Dec</button>
                                                                </form>
                                                            @else
                                                            
                                                            <div class="d-flex align-items-center gap-2">
                                                                <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline me-2">
                                                                    @csrf
                                                                    <input type="hidden" name="state_id" value="{{ $state['state_id'] }}">
                                                                    <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                    <input type="hidden" name="method" value="Processdfgeneratelwfmonthlytn">
                                                                    <input type="hidden" name="branch_entity_id" value="{{ $record['branch_entity_id'] }}">
                                                                    <input type="hidden" name="start_date" value="{{ $year }}">
                                                                    <input type="hidden" name="month_name" value="jul-dec">
                                                                    <input type="hidden" name="formtype" value="lwfform_jul-dec">
                                                                    <input type="hidden" name="fromDateCheck" value="{{ $year.'00-00' }}">
                                                                    <button type="submit" class="btn btn-warning btn-sm" style="{{ $ishowDec ? '' : 'display:none;' }}">Generate PDF Jul-Dec</button>
                                                                </form>
                                                            @endif
                                                        <div>

                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        @endforeach

                                        {{-- ===================== MONTHWISE LWF ===================== --}}
                                        @foreach($lwfwages_monthwise as $state)
                                            @foreach($state['grouped_data'] as $monthKey => $records)
                                                @foreach($records as $record)
                                                    <tr>
                                                        <td>{{ $serialNumber++ }}</td>
                                                        <td>{{ $state['state_name'] }}</td>
                                                        <td>{{ $record['branch_code'] ?? 'N/A' }}</td>
                                                        <td>{{ $record['branch_name'] ?? 'N/A' }}</td>
                                                        <td>{!! $record['form_name'] ?? 'N/A' !!}</td>
                                                        <td>{{ \Carbon\Carbon::parse($record['monthly_start_date'])->format('F Y') }}</td>
                                                       <td>
                                                            @php
                                                                $url = $record['pdf_url'] ?? $record['registered_url'] ?? null;
                                                            @endphp

                                                            <div class="d-flex align-items-center gap-2">
                                                                @if($url)
                                                                    <button type="button"
                                                                        class="btn btn-outline-primary btn-sm"
                                                                        onclick="getS3FileUrl('{{ $url }}')">
                                                                        View PDF
                                                                    </button>

                                                                    <form action="{{ url('/save-pdf-data') }}" method="post">
                                                                        @csrf
                                                                        <input type="hidden" name="state_id" value="{{ $state['state_id'] }}">
                                                                        <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                        <input type="hidden" name="method" value="Processdfgeneratelwfmonthly">
                                                                        <input type="hidden" name="branch_entity_id" value="{{ $record['branch_entity_id'] }}">
                                                                        <input type="hidden" name="start_date" value="{{ $record['monthly_start_date'] }}">
                                                                        <input type="hidden" name="formtype" value="lwfform">
                                                                        <input type="hidden" name="fromDateCheck" value="{{ $record['monthly_start_date'] }}">
                                                                        <button type="submit" class="btn btn-warning btn-sm">
                                                                            Regenerate PDF
                                                                        </button>
                                                                    </form>
                                                                @else
                                                                    <form action="{{ url('/save-pdf-data') }}" method="post">
                                                                        @csrf
                                                                        <input type="hidden" name="state_id" value="{{ $state['state_id'] }}">
                                                                        <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                        <input type="hidden" name="method" value="Processdfgeneratelwfmonthly">
                                                                        <input type="hidden" name="branch_entity_id" value="{{ $record['branch_entity_id'] }}">
                                                                        <input type="hidden" name="start_date" value="{{ $record['monthly_start_date'] }}">
                                                                        <input type="hidden" name="formtype" value="lwfform">
                                                                        <input type="hidden" name="fromDateCheck" value="{{ $record['monthly_start_date'] }}">
                                                                        <button type="submit" class="btn btn-primary btn-sm">
                                                                            Generate PDF
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </td>

                                                    </tr>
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

{{-- Scripts --}}
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>
@push('scripts')
<!-- lwf_monthly_pdf_list: datatable now declarative -->
@endpush

@if(isset($companies) && !empty($companies))
<script>
    const companyData = @json($companies);
</script>
@endif

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
@include('states.select_state_wise_company_details')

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
                alert("Error fetching PDF.");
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
        background: rgba(0,0,0,0.75);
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
