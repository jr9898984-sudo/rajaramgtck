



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
                                <h4 class="card-title">Nill Genaration</h4>
                            </div>
                        </div>
                        <div class="card-body">
                             <form action="{{ url('/ease-compliance-form') }}" method="GET">
                             @include('states.state_wise_format')
                            </form>
                                    <div class="table-responsive">
                                <table id="easeComplieance" class="table table-striped table-bordered mt-4">
                                 <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>State Name</th>
                                        <th>Branch Code </th>
                                        <th>Branch Name</td>
                                        <th>Periodic Cycle</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                     <tbody>
                                    @php $serialNumber = 1; @endphp
                                    @foreach($states as $stateId => $state)
                                        @foreach($state['branches'] as $branch)
                                            <tr>
                                                <td>{{ $serialNumber++ }}</td>
                                                <td>{{ $state['state_name'] }}</td>
                                                <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                <td>{{ $branch['display_month'] ?? 'N/A' }}</td>
                                                <td>
                                                    @if(!empty($branch['registered_urls']))
                                                            <button type="button" class="btn btn-outline-primary btn-sm"
                                                                    onclick="getS3FileUrls(@json($branch['registered_urls']))">
                                                                View PDF
                                                            </button>
                                                        @else
                                                        <form action="{{ url('/save-pdf-data') }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <input type="hidden" name="state_id" value="{{ $branch['state_id'] ?? '' }}">
                                                            <input type="hidden" name="controller" value="NilRegisterController">
                                                            <input type="hidden" name="method" value="Processdfgeneratenil">
                                                            <input type="hidden" name="formtype" value="nil_generation">
                                                            <input type="hidden" name="fromDateCheck" value="">
                                                            <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] ?? '' }}">
                                                            <input type="hidden" name="month" value="{{ $branch['month'] }}">
                                                            <input type="hidden" name="year" value="{{ $branch['year'] }}">

                                                            <button type="submit" class="btn btn-primary btn-sm">Generate PDF</button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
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

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>



<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {

const datatablesSimple = document.getElementById('easeComplieance');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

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


