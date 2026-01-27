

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
            <h1 class="mt-4"> PDF Generation  </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ PDF Generation  </li>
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

            <!-- Search Form -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Workmen PDF List</h4>
                            </div>
                        </div>




                        <div class="card-body">


                        <form action="{{ url('/workmen-form-pdf') }}" method="GET">
                            @include('states.state_wise_format')
                        </form>

                                    <div class="table-responsive">
                                <table id="suspensionpdf" data-datatable class="table table-striped table-bordered mt-4">
                                      <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>State Name</th>
                                        <th>Branch Code</th>
                                        <th>Branch Name</th>
                                        <th>Form Name</th>
                                        <th>Periodic Cycle</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>


                                @php $serialNumber = 1; @endphp

                                @foreach($detailsData as $detail)
                                    @foreach($detail['branches'] as $branches)
                                        @foreach($branches as $branch)
                                            <tr>
                                                <td>{{ $serialNumber++ }}</td>
                                                <td>{{ $detail['state_name'] }}</td>
                                                <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                <td>{{ $branch['form_name'] ?? 'N/A' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($branch['month'])->format('F Y') }}</td>


                                                    <td>
                                                <div class="d-flex gap-2 align-items-center">

                                                    @if (!empty($branch['registered_url']))
                                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                                            onclick="getS3FileUrl('{{ $branch['registered_url']}}')">
                                                            View PDF
                                                        </button>

                                                          <form action="{{ '/save-pdf-data' }}" method="post" enctype="multipart/form-data">
                                                                <!-- CSRF Token -->
                                                                @csrf
                                                                <input type="hidden" name="state_id" value="{{ $detail['state_id'] }}">
                                                                <input type="hidden" name="controller" value="WorkmenForm1Controller">
                                                                <input type="hidden" name="method" value="Processdfgenerateworkmen">
                                                                <input type="hidden" name="formtype" value="workmen">
                                                            <input type="hidden" name="fromDateCheck" value="{{ $branch['month']. '-00' }}">
                                                                <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] }}">
                                                                <input type="hidden" name="start_date" value="{{ $branch['month'] }}">
                                                                <button type="submit" class="btn btn-warning btn-sm">Regenrate PDF</button>
                                                            </form>
                                                            @else
                                                            <form action="{{ '/save-pdf-data' }}" method="post" enctype="multipart/form-data">
                                                                        <!-- CSRF Token -->
                                                                        @csrf
                                                                        <input type="hidden" name="state_id" value="{{ $detail['state_id'] }}">
                                                                        <input type="hidden" name="controller" value="WorkmenForm1Controller">
                                                                        <input type="hidden" name="method" value="Processdfgenerateworkmen">
                                                                        <input type="hidden" name="formtype" value="workmen">
                                                                    <input type="hidden" name="fromDateCheck" value="{{ $branch['month']. '-00' }}">
                                                                        <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] }}">
                                                                        <input type="hidden" name="start_date" value="{{ $branch['month'] }}">
                                                                        <button type="submit" class="btn btn-primary btn-sm">generate PDF</button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                            </td>


<!--
                                                <td>
                                                    @if(!empty($branch['form_prefix']))
                                                        <a class="btn btn-primary btn-sm"
                                                        href="{{ url('workmen-form-generate/' . $branch['form_prefix'] . '/' . $branch['branch_entity_id'] . '/' . $branch['month'] . '/' . $detail['state_id']) }}">
                                                            Download
                                                        </a>
                                                    @else
                                                        <span>Not Available</span>
                                                    @endif
                                                </td> -->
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

<!-- Flatpickr and Font Awesome are now included in the main layout. -->
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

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



@push('scripts')
<!-- workmen_pdf_list: datatable now declarative via data-datatable -->
@endpush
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
