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
                                            @foreach($state['branches'] as $branches)
                                                @foreach($branches as $branch)
                                                    <tr>
                                                        <td>{{ $serialNumber++ }}</td>
                                                        <td>{{ $state['state_name'] }}</td>
                                                        <td>{{ $branch['branch_code'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['form_name'] ?? 'N/A' }}</td>
                                                        <td>{{ isset($branch['monthly_start_date']) ? \Carbon\Carbon::parse($branch['monthly_start_date'])->format('M Y') : 'N/A' }}</td>
                                                        <td>
                                                            @if (!empty($branch['form_prefixes']))
                                                                <div class="d-flex flex-row flex-nowrap overflow-auto">
                                                                    @foreach ($branch['form_prefixes'] as $prefix)
                                                                        <a class="btn btn-primary btn-sm me-2"
                                                                        href="{{ url('lwf-form-generate/' . $branch['branch_entity_id'] . '/' . \Carbon\Carbon::parse($branch['monthly_start_date'])->year . '/' . \Carbon\Carbon::parse($branch['monthly_start_date'])->month . '/' . $prefix . '/' . $branch['state_id']) }}">
                                                                            Download {{ $branch['form_names'][$prefix] ?? '' }}
                                                                        </a>
                                                                    @endforeach
                                                                </div>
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