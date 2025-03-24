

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
                                <h4 class="card-title">Workmen PDF List</h4>
                            </div>
                        </div>




                        <div class="card-body">
                        
                                            
                        <form action="{{ url('/workmen-form-pdf') }}" method="GET">
                            @include('states.state_wise_format')                                        
                        </form>

                                    <div class="table-responsive">
                                <table id="suspensionpdf" class="table table-striped table-bordered mt-4">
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

                                @foreach($detailsData as $detail)
                                    @foreach($detail['branches'] as $branches)
                                        @foreach($branches as $branch)
                                            <tr>
                                                <td>{{ $serialNumber++ }}</td>
                                                <td>{{ $detail['state_name'] }}</td>
                                                <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                <td>{{ $branch['form_name'] ?? 'N/A' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($branch['month'])->format('F Y') }}</td>
                                                <td>
                                                    @if(!empty($branch['form_prefix']))
                                                        <a class="btn btn-primary btn-sm" 
                                                        href="{{ url('workmen-form-generate/' . $branch['form_prefix'] . '/' . $branch['branch_entity_id'] . '/' . $branch['month'] . '/' . $detail['state_id']) }}">
                                                            Download
                                                        </a>
                                                    @else
                                                        <span>Not Available</span>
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

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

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



<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
const datatablesSimple = document.getElementById('suspensionpdf');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
@include('states.select_state_wise_company_details')

