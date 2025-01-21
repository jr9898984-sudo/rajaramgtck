@include('suspension.suspension_view_all_pop_up')
<div class="wrapper">
    <div class="content-page">
    <h1 class="mt-4">Maternity </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Maternity </li>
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
                                <h4 class="card-title">Maternity List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                            <a href="{{ route('maternity-form.create') }}" class="btn btn-primary">Add Maternity</a>
                            </div>
                            <form action="{{ url('maternity-form') }}" method="GET">
                            <div class="row">

                            <div class="form-floating col-md-4 mb-3">
                                            <x-company_hierarchy_dropdown
                                                label="Group Names"
                                                name="companySelectFilter"
                                                :options="$companies"
                                                valueKey="company_id"
                                                displayKey="company_name"
                                                defaultOption="Select Group Name"
                                                colSize="4"
                                                :oldName="old('company_id', $childLabour->company_id ?? '')" 
                                                :preselect="old('company_id', $_GET['companySelectFilter'] ?? $childLabour->company_id ?? '')"
                                            />
                                        </div>

                                        <!-- Entity Names Dropdown -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <x-company_hierarchy_dropdown
                                                label="Entity Names"
                                                name="entitySelectFilter"
                                                :options="[]"  
                                                valueKey="company_entity_id"
                                                displayKey="entity_name"
                                                defaultOption="Select Entity Name"
                                                :disabled="true"
                                                :oldName="old('company_entity_id', $childLabour->company_entity_id ?? '')" 
                                                :preselect="old('company_entity_id', $_GET['entitySelectFilter'] ?? $childLabour->company_entity_id ?? '')" 
                                            />
                                        </div>

                                        <!-- Branch Names Dropdown -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <x-company_hierarchy_dropdown
                                                label="Branch Names"
                                                name="branchSelectFilter"
                                                :options="[]"  
                                                valueKey="company_branch_id"
                                                displayKey="branch_name"
                                                defaultOption="Select Branch Name"
                                                :disabled="true"
                                                :oldName="old('company_branch_id', $childLabour->company_branch_id ?? '')" 
                                                :preselect="old('company_branch_id', $_GET['branchSelectFilter'] ?? $childLabour->company_branch_id ?? '')"
                                            />
                                        </div>                            </div>
                            <br>
                            <div class="form-group mb-4">
                                <button class="btn btn-primary" type="submit">Search</button>
                                {!! request()->has('branchSelectFilter') ? '<a href="'.url('maternity-form').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                </div>
                            </form>
                         

                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Branch Name</th>
                                            <th scope="col">Employee Id</th>
                                            <th>Month and Year</th>
                                            <th scope="col">Periodic Cycle</th>
                                           
                                            <th scope="col">Women Gives Notice  date</th>
                                            <th scope="col">Child Birth date</th>
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                       
      
                                              <?php $i = 1; ?>
                                              @foreach($maternity as $maternary)
                                                  <tr>
                                                      <td>{{ $i++ }}</td>
                                                      <td>{{ $maternary->branch_name }}</td>
                                                      <td>{{ $maternary->employee_id }}</td>
                                                      <td>
                                                        {{ $maternary->maternity_start_date ? \Carbon\Carbon::parse($maternary->maternity_start_date)->format('M Y') : 'N/A' }}
                                                    </td>

                                                      <td>
                                                          {{ $maternary->maternity_start_date ? \Carbon\Carbon::parse($maternary->maternity_start_date)->format('d, M Y') : 'N/A' }} 
                                                          - 
                                                          {{ $maternary->maternity_end_date ? \Carbon\Carbon::parse($maternary->maternity_end_date)->format('d, M Y') : 'N/A' }}
                                                      </td>
                                                      <td>
                                                          {{ $maternary->women_notice_date ? \Carbon\Carbon::parse($maternary->women_notice_date)->format('d, M Y') : 'N/A' }}
                                                      </td>
                                                      <td>
                                                          {{ $maternary->child_birth_date ? \Carbon\Carbon::parse($maternary->child_birth_date)->format('d, M Y') : 'N/A' }}
                                                      </td>
                                                     

                                                      <td>
                                                      <div class="d-flex justify-content-around"> 
                                                  <a href="{{ route('maternity-form.create', ['maternity_id' => $maternary->maternity_id]) }}" class="btn btn-warning btn-sm">Edit</a>
      
                                                  <button type="button" class="btn btn-danger btn-sm" onclick="deletematernity({{ $maternary->maternity_id }}, '{{ $maternary->employee_id }}')">
                                                              Delete
                                                               </button>
                                                               <a class="btn btn-primary btn-sm" href="{{ route('maternity-view-all', $maternary->maternity_id) }}">
                                                          <i class="ri-pencil-line"></i> View all
                                                      </a>
                                                    </div>
      
                                                      </td>
                                                  </tr>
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

<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

<script>
    var deletematernityUrl = "{{ url('/delete-maternity')}}";

function deletematernity(maternityId, employeeId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
        title: 'Are you sure?',
        html: `Do you really want to deactivate the maternity for "<span style="color:red;">${employeeId}</span>"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Correct URL construction using string interpolation
            window.location.href = `${deletematernityUrl}/${maternityId}`;
        }
    });
}


</script>
        </div>
    </div>
</div>


