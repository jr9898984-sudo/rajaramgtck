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
        <h1 class="mt-4">PDF Generation</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard / PDF Generation</li>
        </ol>

        <div class="content-page">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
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
                            <h4 class="card-title">
                                Form-6 – Employee Register (Quarterly Wise) PDF Generation List
                            </h4>
                        </div>

                        <div class="card-body">
                            <form action="{{ url('employee_register_listing') }}" method="GET">
                                @include('states.state_wise_format')
                            </form>

                            <div class="table-responsive mt-4">
                                <table id="FSCLEAVELSIT" data-datatable class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Company Name</th>
                                            <th>Branch Code</th>
                                            <th>Branch Name</th>
                                            <th>Form Name</th>
                                            <th>Periodic Cycle</th>
                                            <th>PDF Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp

                                        @foreach($attendanceRegExists as $year => $companies)
                                            @foreach($companies as $companyName => $branches)
                                                @foreach($branches as $branchId => $branch)

                                                    @php
                                                        $periods = [
                                                            'Apr-Sep' => [
                                                                'month' => $branch['april_to_sep'],
                                                                'url'   => $branch['april_to_sep_url'] ?? null,
                                                            ],
                                                            'Oct-Mar' => [
                                                                'month' => $branch['oct_to_mar'],
                                                                'url'   => $branch['oct_to_mar_url'] ?? null,
                                                            ],
                                                        ];
                                                    @endphp

                                                    @foreach($periods as $periodName => $data)
                                                        @if($data['month'])
                                                            <tr>
                                                                <td>{{ $i++ }}</td>
                                                                <td>{{ $companyName }}</td>
                                                                <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                                <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                                <td>{{ $branch['form_name'] ?? 'N/A' }}</td>
                                                                <td>{{ $periodName }} {{ $year }}</td>
                                                                <td>
                                                                    <div class="d-flex gap-2">
                                                                        @if(!empty($data['url']))
                                                                            <button type="button" class="btn btn-outline-primary btn-sm"
                                                                                    onclick="getS3FileUrl('{{ $data['url'] }}')">
                                                                                View PDF
                                                                            </button>

                                                                            <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline">
                                                                                @csrf
                                                                                <input type="hidden" name="controller" value="HaryanaController">
                                                                                <input type="hidden" name="method" value="Processdfgenerateform6">
                                                                                <input type="hidden" name="state_id" value="{{ $branch['state_id'] }}">
                                                                                <input type="hidden" name="branch_entity_id" value="{{ $branchId }}">
                                                                                <input type="hidden" name="month" value="{{ $data['month'] }}">
                                                                                <input type="hidden" name="year" value="{{ $year }}">
                                                                                <input type="hidden" name="formtype" value="Haryan_Form6">
                                                                                <button type="submit" class="btn btn-warning btn-sm">Regenerate PDF</button>
                                                                            </form>
                                                                        @else
                                                                            <form action="{{ url('/save-pdf-data') }}" method="post" class="d-inline">
                                                                                @csrf
                                                                                <input type="hidden" name="controller" value="HaryanaController">
                                                                                <input type="hidden" name="method" value="Processdfgenerateform6">
                                                                                <input type="hidden" name="state_id" value="{{ $branch['state_id'] }}">
                                                                                <input type="hidden" name="branch_entity_id" value="{{ $branchId }}">
                                                                                <input type="hidden" name="month" value="{{ $data['month'] }}">
                                                                                <input type="hidden" name="year" value="{{ $year }}">
                                                                                <input type="hidden" name="formtype" value="Haryan_Form6">
                                                                                <button type="submit" class="btn btn-primary btn-sm">Generate PDF</button>
                                                                            </form>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                 <!-- <a class="btn btn-secondary btn-sm"
                                                        href="{{ route('employee.pdf.f6', [$branch['state_id'], $branchId, \Carbon\Carbon::create()->month((int)$data['month'])->month, $year]) }}">
                                                        Generate
                                                        </a> -->

                                                        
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

<script>
function getS3FileUrl(filePath) {
    $.ajax({
        url: "/get-private-file-url?filePath=" + filePath,
        type: "GET",
        success: function (data) {
            if (data.status) {
                document.getElementById("iframe").src = data.url;
                document.getElementById("overlay").style.display = "flex";
            }
        },
        error: function () {
            alert("Error fetching PDF.");
        }
    });
}

function closeIframe() {
    document.getElementById("overlay").style.display = "none";
}
</script>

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
