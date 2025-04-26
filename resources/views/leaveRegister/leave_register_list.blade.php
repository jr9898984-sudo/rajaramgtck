

<div class="wrapper">
   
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
                                <h4 class="card-title">Leave Register</h4>
                            </div>
                        </div>
                        <div class="card-body">

                        
                      
                            <form action="{{ url('leave-register-list') }}" method="GET">
                                @include('states.state_wise_format')

                                </form>
                  
                            <div class="table-responsive">
                            <table id="leaveReg" class="table table-striped table-bordered mt-4">                                <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>State Name</th>
                                        <th>Branch Code</th>
                                        <th>Branch Name</th>
                                        <th>Employee Name</th>
                                        <th>Employee ID</th>
                                        <th>Year</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; ?>
                                @foreach($leave_register as $stateData)
                                    @foreach($stateData['branches'] as $branchCollection)
                                        @foreach($branchCollection as $detail)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $detail['state_name'] ?? '--' }}</td>
                                                <td>{{ $detail['branch_prefix'] ?? '--' }}</td>
                                                <td>{{ $detail['branch_name'] ?? '--' }}</td>
                                                <td>{{ $detail['fullname'] ?? '--' }}</td>
                                                <td>
                                                    @php
                                                        $showEmployeeId = collect($detail['forms'] ?? [])->contains(function ($form) {
                                                            return in_array($form['form_prefix'], ['KALR', 'KALH']);
                                                        });
                                                    @endphp

                                                    {{ $showEmployeeId ? ($detail['employee_id'] ?? '--') : '--' }}
                                                </td>

                                                @php
                                                    $year = \Carbon\Carbon::parse($detail['month_year'])->format('Y');
                                                    $month = \Carbon\Carbon::parse($detail['month_year'])->format('m');
                                                    $formAvailable = false;

                                                    $isKALRorKALH = collect($detail['forms'] ?? [])->contains(function ($form) {
                                                        return in_array($form['form_prefix'], ['KALR', 'KALH']);
                                                    });
                                                @endphp

                                                <td>
                                                    @if($isKALRorKALH)
                                                        {{ $year }}
                                                    @else
                                                        {{ $month . '-' . $year }}
                                                    @endif
                                                </td>

                                                <td>
                                                    @php
                                                        $buttonColors = ['btn-primary', 'btn-success', 'btn-warning', 'btn-info', 'btn-secondary', 'btn-dark'];
                                                        $colorCount = count($buttonColors);
                                                        $colorIndex = 0;
                                                    @endphp

                                                    @foreach($detail['forms'] ?? [] as $form)
                                                        @php
                                                            $viewFile = $form['view_file_name'] ?? null;
                                                            $formPrefix = $form['form_prefix'] ?? null;

                                                            if (!$viewFile) continue;

                                                            $buttonClass = $buttonColors[$colorIndex % $colorCount];
                                                            $colorIndex++;

                                                            if (in_array($formPrefix, ['KALR', 'KALH'])) {
                                                                $url = url("$viewFile/{$detail['branch_entity_id']}/{$detail['employee_id']}/$year/$month");
                                                            } else {
                                                                $url = url("$viewFile/{$detail['branch_entity_id']}/$year/$month");
                                                            }
                                                        @endphp

                                                        <a class="btn {{ $buttonClass }} btn-sm mb-1" href="{{ $url }}">
                                                            @if ($formPrefix === 'KALH')
                                                                Download (Form H)
                                                            @elseif ($formPrefix === 'KALR')
                                                                Download (Form F)
                                                                @elseif ($formPrefix === 'TNLR')
                                                                Download (Form X)
                                                                @else
                                                                Download 
                                                            @endif
                                                        </a>

                                                        @php $formAvailable = true; @endphp
                                                    @endforeach

                                                    @unless($formAvailable)
                                                        <span>No forms available</span>
                                                    @endunless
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

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>


<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('leaveReg');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
@include('states.select_state_wise_company_details')
