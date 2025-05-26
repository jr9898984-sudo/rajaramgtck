<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">LWF Monthly Wages </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/LWF Monthly Wages   </li>
            </ol>
            <!-- Success and Error Messages -->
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
                                <h4 class="card-title">LWF Monthly List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/lwf-monthly-list') }}" method="GET">

                            @include('states.state_wise_format')

                            </form>
                            <div class="table-responsive mt-4">
                                <table id="datatablesSimple" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch code</th>
                                            <th>Branch Name</th>
                                            <th>Form Name</th>
                                            <th>Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     @php $serialNumber = 1; @endphp
                                        @foreach($lwfwages as $state)
                                            @foreach($state['grouped_data'] as $groupKey => $group)
                                                @foreach($group['records'] as $branches)
                                                    @foreach($branches as $record)
                                                        <tr>
                                                            <td>{{ $serialNumber++ }}</td>
                                                            <td>{{ $state['state_name'] }}</td>
                                                            <td>{{ $record['branch_code'] ?? 'N/A' }}</td>
                                                            <td>{{ $record['branch_name'] ?? 'N/A' }}</td>
                                                            <td>{{ $record['form_name'] ?? 'N/A' }}</td>

                                                            {{-- Show Month/Year --}}
                                                            <td>
                                                                @php
                                                                    $displayPeriod = \Str::contains($groupKey, '-')
                                                                        ? \Carbon\Carbon::createFromFormat('Y-m', $groupKey)->format('F Y')
                                                                        : $groupKey;
                                                                @endphp
                                                                {{ $displayPeriod }}
                                                            </td>

                                                            <td>
                                                                {{-- Tamil Nadu: show prefix buttons only if prefixes exist --}}
                                                                @if(strtolower($state['state_name']) == 'tamil nadu')
                                                                    @php
                                                                        $year = $group['group_key'];
                                                                    @endphp
                                                                    @if (!empty($record['form_prefixes']))
                                                                        <div class="d-flex flex-row flex-nowrap overflow-auto">
                                                                            @foreach ($record['form_prefixes'] as $prefix)
                                                                                <a class="btn btn-warning btn-sm me-2"
                                                                                href="{{ url('lwf-form-generate-tn/' . $record['branch_entity_id'] . '/' . $year . '/jan-june/' . $prefix . '/' . $record['state_id']) }}">
                                                                                    Jan - June
                                                                                </a>
                                                                                <a class="btn btn-warning btn-sm me-2"
                                                                                href="{{ url('lwf-form-generate-tn/' . $record['branch_entity_id'] . '/' . $year . '/july-dec/' . $prefix . '/' . $record['state_id']) }}">
                                                                                    July - Dec
                                                                                </a>
                                                                            @endforeach
                                                                        </div>
                                                                    @endif

                                                                {{-- Other states --}}
                                                                @else
                                                                    @if (!empty($record['form_prefixes']))
                                                                        <div class="d-flex flex-row flex-nowrap overflow-auto">
                                                                            @foreach ($record['form_prefixes'] as $prefix)
                                                                                <a class="btn btn-primary btn-sm me-2"
                                                                                href="{{ url('lwf-form-generate/' . $record['branch_entity_id'] . '/' . \Carbon\Carbon::parse($record['monthly_start_date'])->year . '/' . \Carbon\Carbon::parse($record['monthly_start_date'])->month . '/' . $prefix . '/' . $record['state_id']) }}">
                                                                                    Download
                                                                                </a>
                                                                            @endforeach
                                                                        </div>
                                                                    @endif
                                                                @endif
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
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script>
    window.addEventListener('DOMContentLoaded', event => {
        const datatablesSimple = document.getElementById('datatablesSimple');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }
    });
</script>
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif
<script src="{{ asset('assets/js/select-compines.js') }}"></script>

@include('states.select_state_wise_company_details')