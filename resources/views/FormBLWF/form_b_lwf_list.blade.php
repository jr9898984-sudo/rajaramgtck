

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

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">FORM 'B' L-W-F List</h4>
                            </div>
                        </div>

                        <div class="card-body">

                            <form action="{{ url('form-b-lwf-list') }}" method="GET">
                                <div class="row">
                                <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity"  class="ps-4">Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch"  class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    @if (request()->has('branchSelectFilter'))
                                        <a href="{{ url('form-b-lwf-list') }}" class="btn btn-dark ms-2">List All</a>
                                    @endif
                                </div>
                            </form>

                            <div class="table-responsive">
                            <table id="formB" data-datatable class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch Code</th>
                                            <th>Branch Name</th>
                                            <th>Form Name</th>
                                            <th>Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @php $serialNumber = 1; @endphp

                                        @foreach($formblwfdata as $state)
                                            @foreach($state['branches'] as $branches)
                                                @foreach($branches as $branch)
                                                    <tr>
                                                        <td>{{ $serialNumber++ }}</td>
                                                        <td>{{ $state['state_name'] }}</td>
                                                        <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                        <td>   FORM - B REGISTER OF FINES REALISED AND UNPAID ACCUMULATIONS FOR THE YEAR {{ $branch['year']  }} <br> {!! $branch['form_name'] ?? 'N/A' !!}</td>
                                                        <td>{{ $branch['year'] }}</td>

                                                         <td>

                                                        @if (!empty($branch['registered_url']))
                                                           <div style="display: flex; align-items: center; gap: 8px;">

                                                                <button type="button" class="btn btn-outline-primary btn-sm"
                                                                    onclick="getS3FileUrl('{{ $branch['registered_url'] }}')">
                                                                    View PDF
                                                                </button>

                                                                <form action="{{ url('/save-pdf-data') }}" method="POST" enctype="multipart/form-data" style="margin: 0;">
                                                                    @csrf

                                                                    <input type="hidden" name="state_id" value="{{ $branch['state_id'] ?? '' }}">
                                                                    <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                    <input type="hidden" name="formtype" value="formb_qf">
                                                                    <input type="hidden" name="fromDateCheck" value="{{ $branch['year'].'-00-00' }}">
                                                                    <input type="hidden" name="method" value="ProcessdfgenerateformB">
                                                                    <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] ?? '' }}">
                                                                    <input type="hidden" name="year" value="{{ $branch['year'] ?? '' }}">

                                                                    <button type="submit" class="btn btn-secondary btn-sm">
                                                                        Regenerate PDF
                                                                    </button>
                                                                </form>

                                                            </div>


                                                        @else
                                                            <form action="{{ url('/save-pdf-data') }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="state_id" value="{{ $branch['state_id']?? '' }}">
                                                                <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                <input type="hidden" name="formtype" value="formb_qf">
                                                            <input type="hidden" name="fromDateCheck" value="{{ $branch['year'].'-00-00' }}">
                                                                <input type="hidden" name="method" value="ProcessdfgenerateformB">
                                                                <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] ?? '' }}">
                                                                <input type="hidden" name="year" value="{{ $branch['year'] ?? '' }}">
                                                                <button type="submit" class="btn btn-primary btn-sm">Generate PDF</button>
                                                            </form>
                                                        @endif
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
<br>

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


<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>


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
        complete: function () {},
    });
}

function closeIframe() {
    document.getElementById("overlay").style.display = "none";
    document.getElementById("mainContent").classList.remove("blur");
}
</script>
