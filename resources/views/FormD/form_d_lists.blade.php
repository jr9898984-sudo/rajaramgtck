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
            <h1 class="mt-4">PDF Generation</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / PDF Generation</li>
            </ol>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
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
                                <h4 class="card-title">Form D PDF Generation</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/formd-register-list') }}" method="GET">
                                @include('states.state_wise_format')
                            </form>

                            <div class="table-responsive mt-4">
                                <table id="datatablesSimple" data-datatable class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch Name</th>
                                            <th>Branch Code</th>
                                            <th>Periodic Cycle</th>
                                            <th>Form Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $serialNumber = 1; @endphp
                                        @foreach($formdvalbel as $register)
                                            @if($register->has_formd)
                                                <tr>
                                                    <td>{{ $serialNumber++ }}</td>
                                                    <td>{{ $register->state_name }}</td>
                                                    <td>{{ $register->branch_name }}</td>
                                                    <td>{{ $register->branch_prefix }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($register->monthly_start_date)->format('M Y') }}</td>
                                                    <td>{{ $register->formd_name }}</td>

                                                      <td>
                                                        @if (!empty($register['registered_url']))
                                                            <div class="d-flex gap-2 align-items-center">
                                                                <!-- View PDF -->
                                                                <button type="button"
                                                                    class="btn btn-outline-primary btn-sm"
                                                                    onclick="getS3FileUrl('{{ $register['registered_url'] }}')">
                                                                    View PDF
                                                                </button>

                                                                <!-- ReGenerate PDF -->
                                                                <form action="{{ '/save-pdf-data' }}"
                                                                    method="post"
                                                                    enctype="multipart/form-data"
                                                                    class="m-0">
                                                                    @csrf
                                                                    <input type="hidden" name="state_id" value="{{ $register['state_id'] }}">
                                                                    <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                    <input type="hidden" name="method" value="Processdfgenerateformd">
                                                                    <input type="hidden" name="branch_entity_id" value="{{ $register['branch_entity_id'] }}">
                                                                    <input type="hidden" name="start_date" value="{{ $register['monthly_start_date'] }}">
                                                                    <input type="hidden" name="end_date" value="{{ $register['monthly_end_date'] }}">
                                                                    <input type="hidden" name="formtype" value="regformd">
                                                                    <input type="hidden" name="fromDateCheck" value="{{ $register['monthly_start_date'] }}">

                                                                    <button type="submit" class="btn btn-warning btn-sm">
                                                                        ReGenerate PDF
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        @else
                                                            <form action="{{ '/save-pdf-data' }}" method="post" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="state_id" value="{{ $register['state_id'] }}">
                                                                <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                <input type="hidden" name="method" value="Processdfgenerateformd">
                                                                <input type="hidden" name="branch_entity_id" value="{{ $register['branch_entity_id'] }}">
                                                                <input type="hidden" name="start_date" value="{{ $register['monthly_start_date'] }}">
                                                                <input type="hidden" name="end_date" value="{{ $register['monthly_end_date'] }}">
                                                                <input type="hidden" name="formtype" value="regformd">
                                                                <input type="hidden" name="fromDateCheck" value="{{ $register['monthly_start_date'] }}">

                                                                <button type="submit" class="btn btn-primary btn-sm">
                                                                    Generate PDF
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </td>

                                                    <!-- <td>
                                                        @php
                                                            $year = \Carbon\Carbon::parse($register->monthly_start_date)->year;
                                                            $month = \Carbon\Carbon::parse($register->monthly_start_date)->format('m');
                                                        @endphp
                                                        <a href="{{ url('formd-form-generate/' . $register->branch_entity_id . '/' . $register->state_id . '/' . $register->monthly_start_date . '/' . $register->monthly_end_date) }}" class="btn btn-primary">
                                                            Download
                                                        </a>


                                                    </td> -->
                                                </tr>
                                            @endif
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


<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>
@push('scripts')
<!-- form_d_lists: datatable now declarative -->
@endpush

@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

@php
    $selectedCompanyId = old('company', isset($childLabour) ? $childLabour->company_id : '');
    $selectedEntityId = old('entity', isset($childLabour) ? $childLabour->company_entity_id : '');
    $selectedBranchId = old('branch', isset($childLabour) ? $childLabour->branch_entity_id : '');
@endphp
@include('partials.selected-hierarchy')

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
