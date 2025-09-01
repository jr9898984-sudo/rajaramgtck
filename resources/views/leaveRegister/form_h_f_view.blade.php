{{-- Overlay for PDF Preview --}}
<div class="overlay" id="overlay" style="display: none;">
    <div class="iframe-container">
        <button class="close-btn btn btn-danger" onclick="closeIframe()">✖ Close</button>
        <iframe id="iframe" src="" width="100%" height="100%" frameborder="0"></iframe>
    </div>
</div>

<div class="container-fluid px-4">
    <!-- Welcome Section -->
    <h1 class="mt-4">Leave Register Generation</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard / Leave Register </li>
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
                            <h4 class="card-title">Leave Register List</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-between">
                            <div class="col-sm-8 col-md-12">
                                <div id="user_list_datatable_info" class="dataTables_filter">



                                    <div class="table-responsive" id="mainContent">
                                        <table id="formHF" class="table table-striped table-bordered mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Group Name</th>
                                                    <th>Entity Name</th>
                                                    <th>Branch Name</th>
                                                    <th>Download Form</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $sno = 1; @endphp
                                                @foreach($companies as $company)
                                                    @foreach($company['entities'] as $entity)
                                                        @foreach($entity['branches'] as $branch)
                                                            <tr>
                                                                <td>{{ $sno++ }}</td>
                                                                <td>{{ $company['company_name'] }}</td>
                                                                <td>{{ $entity['entity_name'] }}</td>
                                                                <td>{{ $branch['branch_name'] }}</td>
                                                                <td>
                                                                    @foreach($branch['attendance'] as $attendance)
                                                                        @php
                                                                        $form=$attendance['type'];
                                                                        //dd($form);
                                                                            $viewFile = $form['view_file_name'];
                                                                            $function_url_name = $form['function_url_name'];
                                                                            $formPrefix = $form['name'];
                                                                            $formParts = explode(',', $form['form_name']);
                                                                            $formShortName = $formParts[2] ?? $formPrefix;

                                                                            $url = in_array($formPrefix, ['KALR', 'KALH'])
                                                                                ? url("$viewFile/{$branch['company_branch_id']}/{$branch['branch_state_id']}/0")
                                                                                : url("$viewFile/{$branch['company_branch_id']}/{$branch['branch_state_id']}");

                                                                            $values = in_array($formPrefix, ['KALR', 'KALH']) ? 0 : '';

                                                                            // Map existing PDFs by month-year

                                                                        @endphp

                                                                        <form method="POST" action="{{ url('/save-pdf-data') }}"
                                                                            enctype="multipart/form-data">
                                                                            @csrf
                                                                            <input type="hidden" name="url" value="{{ $url }}">
                                                                            <input type="hidden" name="branch_entity_id"
                                                                                value="{{ $branch['company_branch_id'] }}">
                                                                            <input type="hidden" name="state_id"
                                                                                value="{{ $branch['branch_state_id'] }}">
                                                                            <input type="hidden" name="month" class="monthInput">
                                                                            <input type="hidden" name="formtype"
                                                                                value="{{ $formPrefix }}">
                                                                            <input type="hidden" class="fromDateCheck" name="fromDateCheck"
                                                                                value="">
                                                                            <input type="hidden" name="year" class="yearInput">
                                                                            <input type="hidden" name="method"
                                                                                value="{{ $function_url_name }}">
                                                                            <input type="hidden" name="controller"
                                                                                value="LeaveRegisterController">
                                                                            <input type="hidden" name="employee_id"
                                                                                value="{{ $values }}">

                                                                            <select class="form-select"
                                                                                onchange="handleSelection(this)">
                                                                                <option value="">Select Month/Year
                                                                                    ({{ $formShortName }})</option>
                                                                                @foreach($form['month_year_dropdown'] as $month)
                                                                                    @php $pdfOption = $month['url'] ?? null; @endphp
                                                                                    @php
                                                                                                $monthParts = explode('-', $month['month']);
                                                                                                $formattedMonth = '';
                                                                                                if(count($monthParts) === 2) {
                                                                                                    $formattedMonth = date('M', mktime(0, 0, 0, (int)$monthParts[0], 1)) . '-' . $monthParts[1];
                                                                                                } else {
                                                                                                    $formattedMonth = $month['month'];
                                                                                                }
                                                                                            @endphp
                                                                                    @if($pdfOption)
                                                                                        <option value="pdf::{{ $pdfOption }}" >
                                                                                            PDF: {{ $formattedMonth }}
                                                                                        </option>
                                                                                    @else
                                                                                        <option value="month::{{ $month['month'] }}">

                                                                                            {{ $formattedMonth }}
                                                                                        </option>
                                                                                    @endif
                                                                                @endforeach
                                                                            </select>
                                                                        </form>
                                                                    @endforeach
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div> <!-- table-responsive -->

                                </div> <!-- user_list_datatable_info -->
                            </div>
                        </div> <!-- row justify-content-between -->
                    </div> <!-- card-body -->
                </div> <!-- card -->
            </div>
        </div> <!-- row -->
    </div> <!-- content-page -->
</div> <!-- container-fluid -->

<script>
    function handleSelection(select) {
        var value = select.value;
        if (!value) return;

        if (value.startsWith('pdf::')) {
            var filePath = value.replace('pdf::', '');
            getS3FileUrl(filePath);
        } else if (value.startsWith('month::')) {
            var monthYear = value.replace('month::', '');
            var parts = monthYear.split('-'); // assuming MM-YYYY format
            var month = parts[0];
            var year = parts[1];

            var form = select.closest('form');
            form.querySelector('.monthInput').value = month;
            form.querySelector('.yearInput').value = year;
            form.querySelector('.fromDateCheck').value = year + '-' + month + '-00'; // Set fromDateCheck
            form.submit(); // Submit via POST
        }
    }

    function getS3FileUrl(filePath) {
        $.ajax({
            url: "/get-private-file-url",
            type: "GET",
            data: { filePath: filePath },
            success: function (data) {
                if (data.status) {
                    document.getElementById("iframe").src = data.url;
                    document.getElementById("overlay").style.display = "flex";
                    document.getElementById("mainContent").classList.add("blur");
                } else {
                    alert("Unable to fetch the file URL.");
                }
            },
            error: function () {
                alert("Error fetching data from the API.");
            }
        });
    }

    function closeIframe() {
        document.getElementById("overlay").style.display = "none";
        document.getElementById("mainContent").classList.remove("blur");
    }
</script>
