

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
                                <h4 class="card-title">Ease Compliance LWF</h4>
                            </div>
                        </div>
                        <div class="card-body">
                             <form action="{{ url('/ease-compliance-form') }}" method="GET">
                             @include('states.state_wise_format')
                            </form>
                                    <div class="table-responsive">
                                <table id="easeComplieance" data-datatable class="table table-striped table-bordered mt-4">
                                 <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>State Name</th>
                                        <th>Branch Code </th>
                                        <th>Branch Name</td>
                                        <th>Form Name</th>
                                        <th>Periodic Cycle</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                   <tbody>
                                        @php $i = 1; @endphp

                                        @forelse($compliance_by_cycle as $cycle => $branches)
                                            @foreach($branches as $branch)
                                                <tr>
                                                    <td>{{ $i++ }}</td>

                                                    <td>{{ $branch['state_name'] }}</td>

                                                    <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>

                                                    <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>

                                                    <td>{!! $branch['form_name'] ?? 'N/A' !!}</td>

                                                    <td>
                                                        {{ \Carbon\Carbon::parse($branch['esc_start_date'])->format('d F Y') }}
                                                        –
                                                        {{ \Carbon\Carbon::parse($branch['esc_end_date'])->format(' d F Y') }}
                                                    </td>

                                                    <td>
                                                    <div class="d-flex gap-2"> <!-- flex container with gap -->

                                                        @if (!empty($branch['registered_url']))
                                                            <button type="button"
                                                                class="btn btn-outline-primary btn-sm"
                                                                onclick="getS3FileUrl('{{ $branch['registered_url'] }}')">
                                                                View PDF
                                                            </button>

                                                             <form action="{{ url('/save-pdf-data') }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="state_id" value="{{ $branch['state_id'] }}">
                                                                <input type="hidden" name="controller" value="EaseCompliancePdfController">
                                                                <input type="hidden" name="method" value="Processdfgenerateeasecompliance">
                                                                <input type="hidden" name="formtype" value="ease_compliance">
                                                                <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] }}">
                                                                <input type="hidden" name="start_date" value="{{ $branch['esc_start_date'] }}">
                                                                <input type="hidden" name="end_date" value="{{ $branch['esc_end_date'] }}">

                                                                <button type="submit" class="btn btn-secondary btn-sm">
                                                                    ReGenerate 
                                                                </button>
                                                            </form>
                                                        </div>
                                                        @else
                                                            <form action="{{ url('/save-pdf-data') }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="state_id" value="{{ $branch['state_id'] }}">
                                                                <input type="hidden" name="controller" value="EaseCompliancePdfController">
                                                                <input type="hidden" name="method" value="Processdfgenerateeasecompliance">
                                                                <input type="hidden" name="formtype" value="ease_compliance">
                                                                <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] }}">
                                                                <input type="hidden" name="start_date" value="{{ $branch['esc_start_date'] }}">
                                                                <input type="hidden" name="end_date" value="{{ $branch['esc_end_date'] }}">

                                                                <button type="submit" class="btn btn-primary btn-sm">
                                                                    Generate PDF
                                                                </button>
                                                            </form>

                                                       <!-- <a href="{{ route('save.pdf.data', [
                                                                    'state_id' => $branch['state_id'],
                                                                    'controller' => 'EaseCompliancePdfController',
                                                                    'method' => 'Processdfgenerateeasecompliance',
                                                                    'formtype' => 'ease_compliance',
                                                                    'branch_entity_id' => $branch['branch_entity_id'],
                                                                    'start_date' => $branch['esc_start_date'],
                                                                    'end_date' => $branch['esc_end_date'],
                                                                ]) }}" target="_blank" class="btn btn-primary btn-sm">
                                                                    Generate PDF
                                                                </a> -->


                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-danger">
                                                    No records found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                            </table>
                        </div>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br>

<!-- Include Flatpickr and Font Awesome -->
{{-- Flatpickr globally loaded; removed duplicate script --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
{{-- Flatpickr CSS globally included; removed duplicate --}}
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>



@push('scripts')
<script>queueScript(function(){ /* auto-init */ });</script>
@endpush

<!-- Pass PHP variables to JavaScript -->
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


