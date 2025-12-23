<!-- Wrapper Start -->
@foreach($modelPopFiles as $file)
    @include($file)
@endforeach

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid px-4">
            <h1 class="mt-4">Deduction & Bonus</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / Deduction & Bonus</li>
            </ol>

            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <!-- Filter & Actions -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Deduction & Bonus  List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                                <a href="{{ route('deduction.create') }}" class="btn btn-primary">Add Deduction & Bonus</a>
                                <button class="btn bg-success text-white" data-bs-toggle="modal" data-bs-target="#uploadAdvanceButton">
                                    Upload Deduction & Bonus File
                                </button>
                            </div>

                            <form action="{{ route('deduction-reg.index') }}" method="GET">
                                <div class="row">
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                        </select>
                                        <label for="company" class="ps-4">Group Name</label>
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                        </select>
                                        <label for="entity" class="ps-4">Entity Name</label>
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control">
                                            <option value="">Select Branch</option>
                                        </select>
                                        <label for="branch" class="ps-4">Branch Name</label>
                                    </div>

                                    <div class="mb-4">
                                        <button class="btn btn-primary" type="submit">Search</button>
                                        @if(request()->has('branch'))
                                            <a href="{{ route('deduction-reg.index') }}" class="btn btn-dark ms-2">List All</a>
                                        @endif
                                    </div>
                                </div>
                            </form>

                            <!-- Deduction & Bonus Table -->
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch Name</th>
                                            <th>Employee Id</th>
                                            <th>Periodic Cycle (Wage Period)</th>
                                            <th>Deduction</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php $i = 1; @endphp
                                    @foreach($deduction as $amount)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $amount->state_name ?? 'N/A' }}</td>
                                            <td>{{ $amount->branch_name ?? 'No Branch' }}</td>
                                            <td>{{ $amount->employee_id ?? 'N/A' }}</td>
                                            <td>
                                                @if($amount->wage_start_date && $amount->wage_end_date)
                                                    {{ \Carbon\Carbon::parse($amount->wage_start_date)->format('d M Y') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($amount->wage_end_date)->format('d M Y') }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ $amount->amount_deducted ?? 'N/A' }}</td>
                                            <td>
                                                <button type="button" id = "view-deduction" class="btn btn-primary btn-sm view-deduction" data-ded_reg_id="{{ $amount->ded_reg_id }}">
                                                    View
                                                </button>
                                                <a href="{{ route('deduction.create', ['ded_reg_id' => $amount->ded_reg_id]) }}" class="btn btn-warning btn-sm">Edit</a>
                                              <button type="button" class="btn btn-danger btn-sm delete-deduction" 
                                                    data-ded_reg_id="{{ $amount->ded_reg_id }}" 
                                                    data-employee_id="{{ $amount->employee_id }}">
                                                Delete
                                            </button>


                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div> <!-- table-responsive -->

                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div> <!-- col -->
            </div> <!-- row -->
        </div> <!-- container-fluid -->
    </div> <!-- content-page -->
</div> <!-- wrapper -->

<!-- Pass PHP variables to JS -->
<script>
    const companyData = @json($companies ?? []);
    const selectedCompanyId = "{{ old('company', '') }}";
    const selectedEntityId  = "{{ old('entity', '') }}";
    const selectedBranchId  = "{{ old('branch', '') }}";
    const selectedBranchCode = "{{ old('branch_code', '') }}";
    const selectedEmployeeId = "{{ old('employee_id', '') }}";
</script>

<!-- Scripts -->
<script src="{{ asset('assets/js/select-compines.js') }}"></script>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<script>
    // Populate Company Dropdown
    function populateCompanyDropdown() {
        const companyDropdown = document.getElementById('company');
        companyData.forEach(company => {
            const option = document.createElement('option');
            option.value = company.company_id;
            option.textContent = company.company_name;
            if (company.company_id == selectedCompanyId) option.selected = true;
            companyDropdown.appendChild(option);
        });
        updateEntityDropdown();
    }

    // Populate Entity Dropdown
    function updateEntityDropdown() {
        const companyId = document.getElementById('company').value;
        const entityDropdown = document.getElementById('entity');
        entityDropdown.innerHTML = '<option value="">Select Entity</option>';

        const selectedCompany = companyData.find(c => c.company_id == companyId);
        if(selectedCompany) {
            selectedCompany.entities.forEach(entity => {
                const option = document.createElement('option');
                option.value = entity.company_entity_id;
                option.textContent = entity.entity_name;
                if(entity.company_entity_id == selectedEntityId) option.selected = true;
                entityDropdown.appendChild(option);
            });
            updateBranchDropdown();
        }
    }

    // Populate Branch Dropdown
    function updateBranchDropdown() {
        const entityId = document.getElementById('entity').value;
        const branchDropdown = document.getElementById('branch');
        branchDropdown.innerHTML = '<option value="">Select Branch</option>';

        const selectedCompany = companyData.find(c => c.company_id == document.getElementById('company').value);
        if(selectedCompany) {
            const selectedEntity = selectedCompany.entities.find(e => e.company_entity_id == entityId);
            if(selectedEntity) {
                selectedEntity.branches.forEach(branch => {
                    const option = document.createElement('option');
                    option.value = branch.company_branch_id;
                    option.textContent = branch.branch_name;
                    if(branch.company_branch_id == selectedBranchId) option.selected = true;
                    branchDropdown.appendChild(option);
                });
            }
        }
    }




    $(document).on('click', '.view-deduction', function () {
        const ded_reg_id = $(this).data('ded_reg_id');

        $.ajax({
            url: '/get-deduction-details',
            method: 'GET',
            data: { ded_reg_id },
            success: function(response) {
                // Branch & Employee
                $('#branch_name').text(response.branch_entity?.branch_name || 'N/A');
                $('#employee_id').text(response.employee_id || 'N/A');
                $('#employee_name').text(
                    [response.first_name, response.middle_name, response.last_name].filter(Boolean).join(' ')
                );

                // Deduction Details
                $('#wage_start_date').text(response.wage_start_date ? new Date(response.wage_start_date).toLocaleDateString('en-GB') : 'N/A');
                $('#wage_end_date').text(response.wage_end_date ? new Date(response.wage_end_date).toLocaleDateString('en-GB') : 'N/A');
                $('#wages_payable').text(response.wages_payable ?? 'N/A');
                $('#amount_deducted').text(response.amount_deducted ?? 'N/A');
                $('#fault_for_which_deduction_made').text(response.fault_for_which_deduction_made ?? 'N/A');
                $('#date_of_deduction').text(response.date_of_deduction ? new Date(response.date_of_deduction).toLocaleDateString('en-GB') : 'N/A');
                $('#emp_cause').text(response.emp_cause ?? 'N/A');
                $('#amount_deduction_utilized_purpose').text(response.amount_deduction_utilized_purpose ?? 'N/A');
                $('#date_of_utilization').text(response.date_of_utilization ? new Date(response.date_of_utilization).toLocaleDateString('en-GB') : 'N/A');
                $('#balance_employer').text(response.balance_employer ?? 'N/A');
                $('#acts_approved').text(response.acts_approved ?? 'N/A');
                $('#remarks').text(response.remarks ?? 'N/A');

                // Bonus & Tax Details
                $('#bonus_exgratia_amount').text(response.bonus_exgratia_amount ?? 'N/A');
                $('#other_bonus_paid').text(response.other_bonus_paid ?? 'N/A');
                $('#total_bonus_paid').text(response.total_bonus_paid ?? 'N/A');
                $('#bonus_paid_date').text(response.bonus_paid_date ? new Date(response.bonus_paid_date).toLocaleDateString('en-GB') : 'N/A');
                $('#bonus_advance_amount').text(response.bonus_advance_amount ?? 'N/A');
                $('#bonus_advance_date').text(response.bonus_advance_date ? new Date(response.bonus_advance_date).toLocaleDateString('en-GB') : 'N/A');
                $('#income_tax_deducted').text(response.income_tax_deducted ?? 'N/A');

                // Show modal
                showBsModal('#deductionModal');
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('Error loading Deduction & Bonus Amount details');
            }
        });
    });


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Handle Delete Click
    $(document).on('click', '.delete-deduction', function() {
        const deductionId = $(this).data('ded_reg_id');
        const employeeId = $(this).data('employee_id');

        Swal.fire({
            title: `Delete Deduction & Bonus for Employee ID: ${employeeId}?`,
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/delete-deduction/${deductionId}`,
                    type: 'DELETE',
                    success: function(response) {
                        Swal.fire(
                            'Deleted!',
                            response.success,
                            'success'
                        ).then(() => location.reload());
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.error || 'Delete failed.';
                        Swal.fire('Error!', msg, 'error');
                    }
                });
            }
        });
    });
</script>

