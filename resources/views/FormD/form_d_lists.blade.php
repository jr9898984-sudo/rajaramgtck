<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid px-4">
            <h1 class="mt-4">PDF Generation</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / PDF Generation</li>
            </ol>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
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
                                <h4 class="card-title">Form D PDF Generation</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/formd-register-list') }}" method="GET">
                                @include('states.state_wise_format')
                            </form>

                            <div class="table-responsive mt-4">
                                <table id="datatablesSimple" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch Name</th>
                                            <th>Branch Code</th>
                                            <th>Periodic Cycle</th>
                                            <th>Form Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $serialNumber = 1; @endphp
                                        @foreach($formdvalbel as $register)
                                            @if($register->has_formd)
                                                <tr>
                                                    <td>{{ $serialNumber++ }}</td>
                                                    <td>{{ $register->state_name }}</td>
                                                    <td>{{ $register->branch_name }}</td>
                                                    <td>{{ $register->branch_prefix }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($register->monthly_start_date)->format('M Y') }}</td>
                                                    <td>{{ $register->formd_name }}</td>
                                                    <td>
                                                        @php
                                                            $year = \Carbon\Carbon::parse($register->monthly_start_date)->year;
                                                            $month = \Carbon\Carbon::parse($register->monthly_start_date)->format('m');
                                                        @endphp
                                                        <a href="{{ url('formd-form-generate/' . $register->branch_entity_id . '/' . $register->state_id . '/' . $register->monthly_start_date . '/' . $register->monthly_end_date) }}" class="btn btn-primary">
                                                            Download
                                                        </a>


                                                    </td>
                                                </tr>
                                            @endif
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

<script>
    let selectedCompanyId = @json(old('company', isset($childLabour) ? $childLabour->company_id : ''));
    let selectedEntityId = @json(old('entity', isset($childLabour) ? $childLabour->company_entity_id : ''));
    let selectedBranchId = @json(old('branch', isset($childLabour) ? $childLabour->branch_entity_id : ''));
</script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
@include('states.select_state_wise_company_details')
