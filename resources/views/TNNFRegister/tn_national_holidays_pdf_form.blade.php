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
            <!-- Welcome Section -->
            <h1 class="mt-4">PDF Genration</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/PDF Genration</li>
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
                            <div class="header-title">
                                <h4 class="card-title">Register of National and Festival Holidays PDF Genration</h4>
                            </div>
                        </div>
                       <div class="card-body">
                             <form action="{{ url('/nf-register-list') }}" method="GET">
                             @include('states.state_wise_format')
                            </form>


                            <!-- Existing Table -->
                            <div class="table-responsive mt-4"> <!-- Added margin-top class for spacing -->
                                <table id="datatablesSimple" data-datatable class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch code</th>
                                            <th>Branch Name</th>
                                            <th> Periodic cycle</th>
                                            <th>Form Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php
                                        $serialNumber = 1;
                                    @endphp

                                    @foreach($nfregister as $nf)
                                        @if($nf->has_nf_form) <!-- Only display if NF form is available -->
                                            <tr>
                                                <td>{{ $serialNumber++ }}</td> <!-- Serial Number Column -->
                                                <td>{{ $nf->state_name }}</td>
                                                <td>{{ $nf->branch_prefix ?? 'N/A' }}</td>
                                                <td>{{ $nf->branch_name ?? 'N/A' }}</td>
                                                <td>{{ isset($nf->monthly_start_date) ? \Carbon\Carbon::parse($nf->monthly_start_date)->format('M Y') : 'N/A' }}</td>

                                                <!-- Display NF form name -->
                                                <td>
                                                    {{ $nf->nf_form_name }}
                                                </td>

                                                <td>
                                                    @if (!empty($nf['registered_url']))
                                                        <div class="d-flex gap-2 align-items-center">
                                                            <!-- View PDF -->
                                                            <button type="button"
                                                                class="btn btn-outline-primary btn-sm"
                                                                onclick="getS3FileUrl('{{ $nf['registered_url'] }}')">
                                                                View PDF
                                                            </button>

                                                            <!-- Regenerate PDF -->
                                                            <form action="{{ '/save-pdf-data' }}" method="post" enctype="multipart/form-data" class="m-0">
                                                                @csrf
                                                                <input type="hidden" name="state_id" value="{{ $nf['state_id'] }}">
                                                                <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                <input type="hidden" name="method" value="Processdfgeneratenfform">
                                                                <input type="hidden" name="branch_entity_id" value="{{ $nf['branch_entity_id'] }}">
                                                                <input type="hidden" name="start_date" value="{{ $nf['monthly_start_date'] }}">
                                                                <input type="hidden" name="formtype" value="nfform">
                                                                <input type="hidden" name="fromDateCheck" value="{{ $nf['monthly_start_date'] }}">

                                                                <button type="submit" class="btn btn-warning btn-sm">
                                                                    Regenerate PDF
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @else
                                                        <form action="{{ '/save-pdf-data' }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <input type="hidden" name="state_id" value="{{ $nf['state_id'] }}">
                                                            <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                            <input type="hidden" name="method" value="Processdfgeneratenfform">
                                                            <input type="hidden" name="branch_entity_id" value="{{ $nf['branch_entity_id'] }}">
                                                            <input type="hidden" name="start_date" value="{{ $nf['monthly_start_date'] }}">
                                                            <input type="hidden" name="formtype" value="nfform">
                                                            <input type="hidden" name="fromDateCheck" value="{{ $nf['monthly_start_date'] }}">

                                                            <button type="submit" class="btn btn-primary btn-sm">
                                                                Generate PDF
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>


                                                <!-- Show the "Download" button -->
                                                <!-- <td>
                                                    @php
                                                        $year = \Carbon\Carbon::parse($nf->monthly_start_date)->year;
                                                        $month = \Carbon\Carbon::parse($nf->monthly_start_date)->format('m');
                                                    @endphp

                                                    <a href="{{ url('nf-form-generate/' . $nf->branch_entity_id . '/' . $year . '/' . $month . '/' . $nf->nf_form_prefix . '/' . $nf->state_id) }}" class="btn btn-primary">
                                                        Download
                                                    </a>
                                                </td> -->




                                            </tr>
                                        @endif
                                    @endforeach

                                    @if(empty($nfregister) || count($nfregister->where('has_nf_form', true)) === 0)
                                        <tr>
                                            <td colspan="7" class="text-center text-danger">No records found</td>
                                        </tr>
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
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

@push('scripts')
<!-- tn_national_holidays_pdf_form: datatable now declarative -->
@endpush

<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif


@php
    $selectedCompanyId = old('company', isset($childLabour) ? $childLabour->company_id : '');
    $selectedEntityId  = old('entity', isset($childLabour) ? $childLabour->company_entity_id : '');
    $selectedBranchId  = old('branch', isset($childLabour) ? $childLabour->branch_entity_id : '');
@endphp
@include('partials.selected-hierarchy')

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
@include('states.select_state_wise_company_details')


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
            showError("Error fetching data from the API.");
        },
        complete: function () {},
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
