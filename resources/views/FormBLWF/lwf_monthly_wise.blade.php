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
                                <div class="row">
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
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity" class="ps-4">Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch" class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    {!! request()->has('branch') ? '<a href="'.url('lwf-monthly-list').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                </div>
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
                                    @php 
                                            $i = 1; 
                                            $processedStates = []; // Array to track processed states
                                        @endphp

                                        @foreach($lwfwages as $lwf)
                                            @if(!in_array($lwf->state_name, $processedStates)) 
                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $lwf->state_name }}</td>
                                                    <td>{{ $lwf->branch_code }}</td>
                                                    <td>{{ $lwf->branch_name }}</td>
                                                    <td>LWF Wages</td>
                                                    <td>
                                                        @if($lwf->id == 29)
                                                            {{ \Carbon\Carbon::parse($lwf->monthly_start_date)->format('M Y') }}
                                                        @elseif($lwf->id == 31)
                                                            {{ \Carbon\Carbon::parse($lwf->monthly_start_date)->format('Y') }}
                                                        @else
                                                            {{ \Carbon\Carbon::parse($lwf->monthly_start_date)->format('M Y') }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(isset($stateswiseprefix[$lwf->id]))
                                                            @php 
                                                                $formPrefixes = $stateswiseprefix[$lwf->id]; 
                                                                $processedStates[] = $lwf->state_name; // Mark this state as processed
                                                            @endphp

                                                            @if($formPrefixes->contains('KALW'))
                                                                <a class="btn btn-primary btn-sm" 
                                                                    href="{{ url('lwf-form-generate/' . $lwf->branch_entity_id . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->year . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->month . '/KALW') }}">
                                                                    Download
                                                                </a>
                                                            @endif

                                                            @if($formPrefixes->contains('TNLW'))
                                                                <a class="btn btn-primary btn-sm" 
                                                                    href="{{ url('lwf-form-generate/' . $lwf->branch_entity_id . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->year . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->month . '/TNLW') }}">
                                                                    Download (Jan-June)
                                                                </a>
                                                                @endif

                                                                @if($formPrefixes->contains('TNLJ'))

                                                                <a class="btn btn-primary btn-sm" 
                                                                    href="{{ url('lwf-form-generate/' . $lwf->branch_entity_id . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->year . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->month . '/TNLJ') }}">
                                                                    Download (Jul-Dec)
                                                                </a>
                                                            @endif
                                                        @endif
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
<script src="{{ asset('assets/js/select-compines.js') }}"></script>
