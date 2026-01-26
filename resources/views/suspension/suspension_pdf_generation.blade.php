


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
                                <h4 class="card-title">Suspension List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                             <form action="{{ url('/suspension-register-list') }}" method="GET">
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

                                        @foreach($SuspensionData as $state)
                                            @foreach($state['branches'] as $branches)
                                                @foreach($branches as $branch)
                                                    <tr>
                                                        <td>{{ $serialNumber++ }}</td>
                                                        <td>{{ $state['state_name'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['form_name'] ?? 'N/A' }}</td>
                                                        <td>
                                                            @if(!empty($branch['month_year']))
                                                                {{ \Carbon\Carbon::parse($branch['month_year'])->format('M, Y') }}
                                                                @php
                                                                    $month = \Carbon\Carbon::parse($branch['month_year'])->format('n');
                                                                @endphp
                                                                @else
                                                                N/A
                                                            @endif
                                                        </td>

                                                        <td>
                                                            @if (!empty($branch['registered_url']))
                                                                 <div class="d-flex gap-2 align-items-center">

                                                                <button type="button"
                                                                class="btn btn-outline-primary btn-sm"
                                                                onclick="getS3FileUrl('{{ $branch['registered_url'] }}')">
                                                                View PDF
                                                            </button>


                                                                <form action="{{ url('/save-pdf-data') }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="state_id" value="{{ $branch['state_id'] ?? '' }}">
                                                                <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                                <input type="hidden" name="formtype" value="suspension">
                                                                <input type="hidden" name="fromDateCheck" value="{{ $branch['month_year'].'-00' }}">
                                                                <input type="hidden" name="method" value="Processdfgeneratesuspension ">
                                                                <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] ?? '' }}">
                                                                <input type="hidden" name="month_year" value="{{  $branch['month_year']  ?? '' }}">
                                                                <button type="submit" class="btn btn-warning btn-sm">
                                                                Regenerate Pdf
                                                                </button>
                                                            </form>


                                                            @else
                                                                {{-- If no PDF exists yet, show Generate PDF form --}}
                                                            <form action="{{ url('/save-pdf-data') }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="state_id" value="{{ $branch['state_id'] ?? '' }}">
                                                                <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                                               <input type="hidden" name="formtype" value="suspension">
                                                               <input type="hidden" name="fromDateCheck" value="{{ $branch['month_year'].'-00' }}">
                                                                <input type="hidden" name="method" value="Processdfgeneratesuspension ">
                                                                <input type="hidden" name="branch_entity_id" value="{{ $branch['branch_entity_id'] ?? '' }}">
                                                                <input type="hidden" name="month_year" value="{{  $branch['month_year']  ?? '' }}">
                                                                <button type="submit" class="btn btn-primary btn-sm">
                                                                Generate Pdf
                                                                </button>
                                                            </form>

                                                            @endif
                                                            </div>
                                                        </td>

                                                         <!-- <td>
                                                        <a class="{{ !empty($branch['date_of_suspension']) ? 'btn btn-primary btn-sm' : 'btn btn-dark btn-sm' }}"
                                                        href="{{ url('suspension-form-generate/' . $branch['branch_entity_id'] . '/' . $branch['state_id'] . '/' . $branch['month_year'] . '/' . $branch['form_prefix']) }}">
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





<!-- Bootstrap JS & jQuery -->



<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif


@php
    $selectedCompanyId = old('company', isset($suspension) ? $suspension->company_id : '');
    $selectedEntityId  = old('entity', isset($suspension) ? $suspension->company_entity_id : '');
    $selectedBranchId  = old('branch', isset($suspension) ? $suspension->branch_entity_id : '');
@endphp
@include('partials.selected-hierarchy')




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


