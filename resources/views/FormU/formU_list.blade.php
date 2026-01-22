        @include('payrolls.payroll_uploadFile_pop_up')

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
                    <h1 class="mt-4"> Form U  Pdf Generation</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Dashboard/ Form U  </li>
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
                                        <h4 class="card-title"> Form U List </h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row justify-content-between">
                                        <div class="col-sm-8 col-md-12">
                                            <div id="user_list_datatable_info" class="dataTables_filter">

                                            <form action="{{ url('/formU-list') }}" method="GET">
                                                <div class="row">
                                                    <div class="form-floating col-md-4 mb-3">
                                                        <select class="form-control @error('state') is-invalid @enderror" id="state" name="state" onchange="populateCompanyDropdown()">
                                                            <option value="">Select State</option>
                                                            <!-- State options will be populated by JavaScript -->
                                                        </select>
                                                        <label for="state" class="ps-4">Select State<span class="requiredClass">*</span></label>
                                                        @error('state')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                                            <option value="">Select Group</option>
                                                            <!-- Company options will be populated by JavaScript -->
                                                        </select>
                                                        <label for="company" class="ps-4">Group Name</label>
                                                        @error('company')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <select id="entity" name="entity" class="form-control @error('company') is-invalid @enderror" onchange="updateBranchDropdown()">
                                                            <option value="">Select Entity</option>
                                                            <!-- Entity options will be populated based on selected company -->
                                                        </select>
                                                        <label for="company" class="ps-4">Entity Name</label>
                                                        @error('company')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                                            <option value="">Select Branch</option>
                                                            <!-- Branch options will be populated based on selected company -->
                                                        </select>
                                                        <label for="branch" class="ps-4">Branch Name</label>
                                                        @error('branch')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    @php
                                                        $currentYear = date('Y');
                                                        $startYear = 1900;
                                                        $endYear = $currentYear + 10; // Allows selection of future years
                                                    @endphp

                                                    <div class="form-floating col-md-4 mb-3 d-flex align-items-center">
                                                    <button type="submit" class="btn btn-primary me-2 mt-2">Search</button>
                                                    @if(request()->has('entity'))
                                                        <a href="formU-list" class="btn btn-dark mt-2">List All</a>
                                                    @endif
                                                </div>

                                                </div>
                                            </form>

                                            <div class="table-responsive mt-4">
                                        <table id="datatablesSimple" data-datatable class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>SI No</th>
                                                    <th>state name</th>
                                                    <th>Branch Code</th>
                                                    <th>Branch Name</th>
                                                    <th>Form Name</th>
                                                    <th>Year</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                    @php $serialNumber = 1; @endphp

                                                    @foreach($FormuData as $state)
                                                        @foreach($state['branches'] as $branches)
                                                            @foreach($branches as $branch)
                                                                <tr>
                                                                    <td>{{ $serialNumber++ }}</td>
                                                                    <td>{{ $state['state_name'] }}</td>
                                                                    <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                                    <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                                    <td>{{ $branch['form_name'] ?? 'N/A' }}</td>
                                                                    <td>{{ $branch['year'] ?? 'N/A' }}</td>


                                                                    <td>
                                                                    <div class="d-flex align-items-center gap-2">

                                                                        @if (!empty($branch['registered_url']))

                                                                            <button type="button" class="btn btn-outline-primary btn-sm"
                                                                                onclick="getS3FileUrl('{{ $branch['registered_url'] }}')">
                                                                                View PDF
                                                                            </button>

                                                                            <form action="{{ url('/save-pdf-data') }}" method="post" enctype="multipart/form-data">
                                                                                @csrf
                                                                                <input type="hidden" name="state_id" value="{{ $state['state_id'] }}">
                                                                                <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                                <input type="hidden" name="method" value="{{ $branch['function_url_name'] }}">
                                                                                <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] }}">
                                                                                <input type="hidden" name="start_date" value="{{ $branch['year'] }}">
                                                                                 <input type="hidden" name="formtype" value="formU">
                                                                                <input type="hidden" name="fromDateCheck" value="{{ $branch['year'].'-00-00' }}">
                                                                                <button type="submit" class="btn btn-warning btn-sm">Regenerate PDF</button>
                                                                            </form>
                                                                        @else
                                                                            <form action="{{ url('/save-pdf-data') }}" method="post" enctype="multipart/form-data">
                                                                                @csrf
                                                                                <input type="hidden" name="state_id" value="{{ $state['state_id'] }}">
                                                                                <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                                <input type="hidden" name="method" value="{{ $branch['function_url_name'] }}">
                                                                                <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] }}">
                                                                                <input type="hidden" name="start_date" value="{{ $branch['year'] }}">
                                                                                 <input type="hidden" name="formtype" value="formU">
                                                                                <input type="hidden" name="fromDateCheck" value="{{ $branch['year'].'-00-00' }}">
                                                                                <button type="submit" class="btn btn-primary btn-sm">Generate PDF</button>
                                                                            </form>
                                                                        @endif
                                                                     </div>


                                                                    <!-- <td>
                                                                        <a class="btn btn-primary btn-sm"
                                                                        href="{{ url(($branch['function_url_name'] ?? '') . '/' . ($branch['form_prefix'] ?? '') . '/' . ($branch['branch_entity_id'] ?? '') . '/' . ($branch['year'] ?? '') . '/' . ($state['state_id'] ?? '')) }}">
                                                                            Download
                                                                        </a>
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
            </div>
        </div>
    </div>
</div>

@include('states.select_state_wise_company_details')
@push('scripts')
<!-- formU_list: datatable now declarative -->
@endpush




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
