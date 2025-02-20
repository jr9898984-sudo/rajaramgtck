@include('payrolls.payroll_uploadFile_pop_up')

<div class="wrapper">
    <div class="container-fluid px-4">
        <h1 class="mt-4">PDF Generation</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard / PDF Generation</li>
        </ol>

        <div class="content-page">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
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
                            <h4 class="card-title">State Wise PDF Generation</h4>
                        </div>

                        <div class="card-body">
                        <form action="{{ route('State-wise-form-generation') }}" method="GET">
                            <div class="row">
                                <!-- State Dropdown -->
                                <div class="form-floating col-md-4 mb-3">
                                    <select class="form-control @error('state') is-invalid @enderror" id="state" name="state" onchange="populateCompanyDropdown()">
                                        <option value="">Select State</option>
                                        <!-- State options populated by JavaScript -->
                                    </select>
                                    <label for="state" class="ps-4">Select State<span class="requiredClass">*</span></label>
                                    @error('state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Company Dropdown -->
                                <div class="form-floating col-md-4 mb-3">
                                    <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                        <option value="">Select Group</option>
                                        <!-- Company options populated by JavaScript -->
                                    </select>
                                    <label for="company" class="ps-4">Group Name</label>
                                    @error('company')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Entity Dropdown -->
                                <div class="form-floating col-md-4 mb-3">
                                    <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                        <option value="">Select Entity</option>
                                        <!-- Entity options populated by JavaScript -->
                                    </select>
                                    <label for="entity" class="ps-4">Entity Name</label>
                                    @error('entity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Branch Dropdown -->
                                <div class="form-floating col-md-4 mb-3">
                                    <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                        <option value="">Select Branch</option>
                                        <!-- Branch options populated by JavaScript -->
                                    </select>
                                    <label for="branch" class="ps-4">Branch Name</label>
                                    @error('branch')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit Button & List All -->
                                <div class="form-floating col-md-4 mb-3 d-flex align-items-center">
                                    <button type="submit" class="btn btn-primary me-2 mt-2">Search</button>

                                    @if(request()->has('entity'))
                                        <a href="{{ url('State-wise-form-generation') }}" class="btn btn-dark mt-2">List All</a>
                                    @endif
                                </div>
                            </div>
                        </form>


                            <!-- PDF Generation Table -->
                            <table id="statewiseformsPdf" class="table table-striped table-bordered mt-4">
                                <thead>
                                    <tr>
                                        <th>SI No.</th>
                                        <th>State Name</th>
                                        <th>Branch Code</th>
                                        <th>Branch Name</th>
                                        <th>Form Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($FormsData as $forms)
                                        @foreach($forms as $index => $form)
                                            <tr>
                                                <td>{{ $loop->parent->index + $loop->index + 1 }}</td>
                                                <td>{{ $form['state_name'] ?? 'N/A' }}</td>
                                                <td>{{ $form['branch_prefix'] ?? 'N/A' }}</td>
                                                <td>{{ $form['branch_name'] ?? 'N/A' }}</td>
                                                <td>{{ $form['form_name'] ?? 'N/A' }}</td>

                                                <td>
                                                @if(isset($form['view_file_name']) && !empty($form['view_file_name']))
                                                    <a href="{{ $form['view_file_name'] }}" class="btn btn-primary btn-sm">View All</a>
                                                @endif
                                            </td>

                                        @endforeach
                                    @empty
                                        <tr><td colspan="7" class="text-center">No records found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .requiredClass {
        color: red;
        font-weight: bold;
    }
</style>
@include('states.select_state_wise_company_details')

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const datatableElement = document.getElementById('statewiseformsPdf');
        if (datatableElement) {
            new simpleDatatables.DataTable(datatableElement);
        }
    });
</script>
