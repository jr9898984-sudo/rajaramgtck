
<div class="wrapper">
    <div class="content-page">
    <h1 class="mt-4">State Wise  Forms</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/State Wise  Forms List </li>
            </ol>
            
            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">State wise  All Forms List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                            <a href="{{ route('statewise-form.create') }}" class="btn btn-primary">Add State Wise Forms</a>
                           
                            </div>
                            <form action="{{ url('statewise-form') }}" method="GET">
                                <div class="row">

                                    <!-- State Filter -->
                                    <div class="form-floating col-md-4 mt-3">
                                        <select class="form-control" id="state_id" name="state_id">
                                            <option value="">Select State</option>
                                            @foreach($states as $state)
                                                <option value="{{ $state->id }}" 
                                                    {{ request('state_id') == $state->id ? 'selected' : '' }}>
                                                    {{ $state->state_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="state_id" class="ps-4">State</label>
                                    </div>

                                    <!-- Form Name Filter -->
                                    <div class="form-floating col-md-4 mt-3">
                                        <select class="form-control" id="form_name" name="form_name">
                                            <option value="">Select Form Name</option>
                                            @foreach($formNames as $form)
                                                <option value="{{ $form->form_name }}" 
                                                    {{ request('form_name') == $form->form_name ? 'selected' : '' }}>
                                                    {{ $form->form_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="form_name" class="ps-4">Form Name</label>
                                    </div>

                                </div>
                            <br>
                                <!-- Submit Button -->
                                <div class="form-group mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    <a href="{{ url('statewise-form') }}" class="btn btn-dark ms-2">List All</a>
                                </div>

                            </form>

                         

                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">State id</th>
                                            <th scope="col">Form Name</th>
                                            <th scope="col">Form Prefix</th>
                                           
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($statewise as $statewiseForm)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $statewiseForm->state_name }}</td>
                                                <td>{{ $statewiseForm->form_name }}</td>
                                                <td>{{ $statewiseForm->form_prefix }}</td>
                                              
                                               
                                               
                                              
                                               
                                                <td>
                                                    <div class="d-flex justify-content-around"> 
                                                        <a href="{{ route('statewise-form.create', ['id' => $statewiseForm->id]) }}" class="btn btn-warning btn-sm">Edit</a>
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deletestatewiseforms({{ $statewiseForm->id }})">
                                                            Delete
                                                        </button>

                                                       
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
   var deleteStatewiseFormsUrl = "{{ url('/delete-statewise') }}";

function deletestatewiseforms(sId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
        title: 'Are you sure?',
        html: `Do you really want to deactivate the Statewise for "<span style="color:red;">${sId}</span>"?`, // Optional: display ID or name here
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Correct URL construction using string interpolation
            window.location.href = `${deleteStatewiseFormsUrl}/${sId}`;
        }
    });
}



</script>
        </div>
    </div>
</div>


