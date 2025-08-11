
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
            <h1 class="mt-4"> PDF Genration </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ PDF Genration </li>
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
                                <h4 class="card-title">Maternity PDF Genration </h4>
                            </div>
                        </div>

                        <div class="card-body">
                            
                            <form action="{{ url('/maternity-list') }}" method="GET">
                            @include('states.state_wise_format')
                            </form>

                            <!-- Existing Table -->
                            <div class="table-responsive">
                            <table id="menternityListTable" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch code</th>
                                            <th >Branch Name</th>
                                            <th>Employee Id</th>
                                            <th>Form Name</th>
                                            <th> Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $serialNumber = 1; @endphp

                                        @foreach($maternity as $state)
                                            @foreach($state['branches'] as $branches)
                                                @foreach($branches as $branch)
                                                    <tr>
                                                        <td>{{ $serialNumber++ }}</td>
                                                        <td>{{ $state['state_name'] }}</td>
                                                        <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['employee_id'] ?? 'N/A' }}</td>
                                                        <td> {{ $branch['form_name'] ?? 'N/A' }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($branch['monthly_start_date'])->format('Y') ?? 'N/A' }}</td>
                                                         <td>
                                                        @if (!empty($branch['registered_url']))
                                                            {{-- If a registered PDF URL exists, show View PDF button --}}
                                                            <button type="button" class="btn btn-outline-primary btn-sm"
                                                                onclick="getS3FileUrl('{{ $branch['registered_url'] }}')">
                                                                View PDF
                                                            </button>
                                                        @else
                                                            {{-- If no PDF exists yet, show Generate PDF form --}}
                                                        <form action="{{ url('/save-pdf-data') }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <input type="hidden" name="state_id" value="{{ $branch['state_id'] ?? '' }}">
                                                            <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                            <input type="hidden" name="method" value="Processdfgeneratematernity ">
                                                            <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] ?? '' }}">
                                                            <input type="hidden" name="year" 
                                                                value="{{ !empty($branch['monthly_start_date']) ? \Carbon\Carbon::parse($branch['monthly_start_date'])->format('Y') : '' }}">
                                                            <input type="hidden" name="employee_id" value="{{ $branch['employee_id'] ?? '' }}">
                                                            <button type="submit" class="btn btn-primary btn-sm">
                                                              View Pdf
                                                            </button>
                                                        </form>

                                                        @endif
                                                    </td>

                                                        <!-- <td>
                                                            @if(!empty($branch['form_prefix']))
                                                            <a class="btn btn-primary btn-sm" 
                                                                href="{{ url('maternity-form-generate/' . ($branch['form_prefix'] ?? 'N/A') . '/' . $branch['branch_entity_id'] . '/' . ($branch['employee_id'] ?? 'N/A') . '/' . \Carbon\Carbon::parse($branch['monthly_start_date'])->year . '/' . ($branch['state_id'] ?? 'N/A')) }}">
                                                                    Download
                                                                </a>


                                                            @else
                                                                <span class="text-danger">No Forms Available</span>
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
</div>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

<!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($childLabour) ? $childLabour->company_id : ''));
let selectedEntityId = @json(old('entity', isset($childLabour) ? $childLabour->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($childLabour) ? $childLabour->branch_entity_id : ''));


</script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>


<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('menternityListTable');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
@include('states.select_state_wise_company_details')




    {{-- Scripts and DataTable --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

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


