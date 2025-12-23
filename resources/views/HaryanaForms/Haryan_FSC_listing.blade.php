<!-- Wrapper Start -->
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
            <li class="breadcrumb-item active">Dashboard / PDF Generation</li>
        </ol>

        <div class="content-page">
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
                                <h4 class="card-title">
                                    FORM B - (Festival Casual Sick) Leave PDF Generation List
                                </h4>
                            </div>
                        </div>

                        <div class="card-body">

                            <form action="{{ url('festival-casual-sick-leave-list') }}" method="GET">
                                @include('states.state_wise_format')
                            </form>

                            <div class="table-responsive">
                                <table id="FSCLEAVELSIT" data-datatable class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>State Name</th>
                                            <th>Branch Code</th>
                                            <th>Branch Name</th>
                                            <th>Form Name</th>
                                            <th>Periodic Cycle</th>
                                            <th>PDF Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @foreach ($attendanceRegExists as $attendance)
                                            @foreach ($attendance['branches'] as $branch)
                                                @foreach ($branch['monthly_attendance_records'] as $register)
                                                    @foreach ($register['forms'] as $form)
                                                        @php
                                                            $monthYear = $register['month_year'];
                                                            if (str_contains($monthYear, '-')) {
                                                                [$year, $month] = explode('-', $monthYear);
                                                            } else {
                                                                $timestamp = strtotime($monthYear);
                                                                $year = date('Y', $timestamp);
                                                                $month = date('m', $timestamp);
                                                            }

                                                            $formData = [
                                                                'state_id' => $attendance['state_id'],
                                                                'controller' => 'HaryanaController',
                                                                'method' => 'ProcessdfgenerateformBSFC',
                                                                'formtype' => 'Haryan_FormBSFC',
                                                                'month' => $month,
                                                                'branch_entity_id' => $branch['branch_entity_id'],
                                                                'year' => $year,
                                                            ];
                                                        @endphp

                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>{{ $attendance['state_name'] }}</td>
                                                            <td>{{ $branch['branch_prefix'] }}</td>
                                                            <td>{{ $branch['branch_name'] }}</td>
                                                            <td>{{ $form['form_name'] ?? 'N/A' }}</td>
                                                            <td>{{ $register['formatted_month'] ?? $register['month_year'] }}</td>
                                                            <td>
                                                                <div class="d-flex gap-2">
                                                                    @if (!empty($register['registered_url']))
                                                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                                                                onclick="getS3FileUrl('{{ $register['registered_url'] }}')">
                                                                            View PDF
                                                                        </button>

                                                                        <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline">
                                                                            @csrf
                                                                            @foreach ($formData as $name => $value)
                                                                                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                                            @endforeach
                                                                            <button type="submit" class="btn btn-warning btn-sm">Regenerate PDF</button>
                                                                        </form>
                                                                    @else
                                                                        <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline">
                                                                            @csrf
                                                                            @foreach ($formData as $name => $value)
                                                                                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                                            @endforeach
                                                                            <button type="submit" class="btn btn-primary btn-sm">Generate PDF</button>
                                                                        </form>
                                                                    @endif

                                                                    <!-- <a class="btn btn-secondary btn-sm"
                                                                       href="{{ route('process.pdf.fsfc', [$attendance['state_id'], $branch['branch_entity_id'], $month, $year]) }}">
                                                                        Generate
                                                                    </a> -->
                                                                </div>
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

<!-- Pass PHP variables to JavaScript -->
@if (isset($companies) && !empty($companies))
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

@push('scripts')
    <script>queueScript(function(){ /* datatable auto-init */ });</script>
@endpush

@include('states.select_state_wise_company_details')

{{-- Scripts and DataTable --}}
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
            }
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
