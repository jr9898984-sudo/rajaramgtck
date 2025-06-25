<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">PDF Generation</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / PDF Generation</li>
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
                                <h4 class="card-title">Leave And Holiday List - PDF Generation</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Filter Form -->
                            <form action="{{ url('/emp-pay-reg-list') }}" method="GET">
                                @include('states.state_wise_format')
                            </form>

                            <!-- Table Display -->
                            <div class="table-responsive mt-4">
                                <table id="datatablesSimple" class="table table-striped table-bordered">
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

                                        @if (!empty($LeaveAndHoliday) && count($LeaveAndHoliday))
                                            @foreach ($LeaveAndHoliday as $LAH)
                                                <tr>
                                                    <td>{{ $serialNumber++ }}</td>
                                                    <td>{{ $LAH->state_name }}</td>
                                                    <td>{{ $LAH->branch_prefix ?? 'N/A' }}</td>
                                                    <td>{{ $LAH->branch_name ?? 'N/A' }}</td>
                                                    <td>{{ $LAH->form_name ?? 'N/A' }}</td>
                                                    <td>{{ $LAH->month_name ?? 'N/A' }} {{ $LAH->year ?? 'N/A' }}</td>

                                                    <td>
                                                        <a href="{{ url('emp-pay-reg-list/' . $LAH->branch_entity_id . '/' . $LAH->year . '/' . $LAH->month . '/' . $LAH->form_prefix . '/' . $LAH->id) }}" class="btn btn-primary">
                                                            Download
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" class="text-center text-danger">No records found</td>
                                            </tr>
                                        @endif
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

<!-- JS Assets -->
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

<!-- Pass PHP variables to JS -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

<script>
    let selectedCompanyId = @json(old('company', isset($childLabour) ? $childLabour->company_id : ''));
    let selectedEntityId = @json(old('entity', isset($childLabour) ? $childLabour->company_entity_id : ''));
    let selectedBranchId = @json(old('branch', isset($childLabour) ? $childLabour->branch_entity_id : ''));
</script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
@include('states.select_state_wise_company_details')
