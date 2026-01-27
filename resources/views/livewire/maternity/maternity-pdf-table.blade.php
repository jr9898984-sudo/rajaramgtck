<link rel="stylesheet" href="/assets/css/pagination-fix.css?v=1">
<div class="row">
    <div class="row mb-3">
@php
echo $this->msg;
@endphp
        <div class="col">
            <label>State</label>
            <select wire:model.live="stateFilter" class="form-control">
                <option value="">All</option>
                @foreach($states as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col">
            <label>Company</label>
            <select wire:model.live="companyFilter" class="form-control" @if(!$stateFilter) disabled @endif>
                <option value="">All</option>
                @if($stateFilter)
                    @foreach($this->filteredCompanies as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                @endif
            </select>
        </div>
        <div class="col">
            <label>Entity</label>
            <select wire:model.live="entityFilter" class="form-control" @if(!$companyFilter) disabled @endif>
                <option value="">All</option>
                @if($companyFilter)
                    @foreach($this->filteredEntities as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                @endif
            </select>
        </div>
        <div class="col">
            <label>Branch</label>
            <select wire:model.live="branchFilter" class="form-control" @if(!$entityFilter) disabled @endif>
                <option value="">All</option>
                @if($entityFilter)
                    @foreach($this->filteredBranches as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Company Name</th>
                <th>Entity Name</th>
                <th>Branch Name</th>
                <th>Month/Year</th>
                <th>Employee Count</th>
                <th>PDF</th>
            </tr>
        </thead>
        <tbody>
            @foreach($filteredRows as $row)
                <tr>
                    <td>{{ $row['company_name'] }}</td>
                    <td>{{ $row['entity_name'] }}</td>
                    <td>{{ $row['branch_name'] }}</td>
                    <td>{{ \Carbon\Carbon::create($row['year'], $row['month'], 1)->format('M Y') }}</td>
                    <td>
                        <a href="#" class="emp-count-link"
                           data-emp='@json($row["employees"] ?? [])'
                           onclick="showEmpList(this); return false;">
                            {{ $row['total_employees'] }}
                        </a>
                    </td>
                    <td>
                        @if($row['has_pdf'])
                            <div style="display: flex; align-items: center; gap: 8px;">

                                <button type="button" class="btn btn-success btn-sm"
                                        onclick="getS3FileUrl('{{ $row['pdf_url'] }}')">
                                    View PDF
                                </button>

                                <form action="{{ url('/save-pdf-data') }}" method="POST" enctype="multipart/form-data" style="margin: 0;">
                                    @csrf

                                   <input type="hidden" name="state_id" value="{{ $row['state_id'] ?? '' }}">
                                    <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                    <input type="hidden" name="method" value="MaternityPdf">
                                    <input type="hidden" name="formtype" value="maternity">
                                    <input type="hidden" name="fromDateCheck" value="{{ $row['year'].'-'.\Carbon\Carbon::create(null, $row['month'], 1)->format('m').'-01' }}">
                                    <input type="hidden" name="branch_entity_id" value="{{ $row['branch_id'] ?? '' }}">
                                    <input type="hidden" name="month" value="{{ !empty($row['month']) ? \Carbon\Carbon::create(null, $row['month'], 1)->format('m') : '' }}">
                                    <input type="hidden" name="monthName" value="{{ !empty($row['month']) ? \Carbon\Carbon::create(null, $row['month'], 1)->format('M') : '' }}">
                                    <input type="hidden" name="year" value="{{ !empty($row['year']) ? $row['year'] : '' }}">

                                    <button type="submit" class="btn btn-warning btn-sm">Regenerate PDF</button>
                                </form>

                            </div>

                        @else
                            <form action="{{ url('/save-pdf-data') }}" method="POST" enctype="multipart/form-data" style="display:inline;">
                                @csrf
                                <input type="hidden" name="state_id" value="{{ $row['state_id'] ?? '' }}">
                                <input type="hidden" name="controller" value="AllPdfGenrationForms">
                                <input type="hidden" name="method" value="MaternityPdf">
                                <input type="hidden" name="formtype" value="maternity">
                                <input type="hidden" name="fromDateCheck" value="{{ $row['year'].'-'.\Carbon\Carbon::create(null, $row['month'], 1)->format('m').'-01' }}">
                                <input type="hidden" name="branch_entity_id" value="{{ $row['branch_id'] ?? '' }}">
                                <input type="hidden" name="month" value="{{ !empty($row['month']) ? \Carbon\Carbon::create(null, $row['month'], 1)->format('m') : '' }}">
                                 <input type="hidden" name="monthName" value="{{ !empty($row['month']) ? \Carbon\Carbon::create(null, $row['month'], 1)->format('M') : '' }}">
                                <input type="hidden" name="year" value="{{ !empty($row['year']) ? $row['year'] : '' }}">
                                <button type="submit" class="btn btn-primary btn-sm">Generate PDF</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div>
             {{ $filteredRows->links('livewire.bootstrap-4') }}

<!-- Employee List Modal -->
<div class="modal fade" id="empListModal" tabindex="-1" aria-labelledby="empListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="empListModalLabel">Employee List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                        </tr>
                    </thead>
                    <tbody id="empListTableBody">
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function showEmpList(link) {
        var employees = [];
        try {
                employees = JSON.parse(link.getAttribute('data-emp'));
        } catch (e) {}
        var tbody = document.getElementById('empListTableBody');
        tbody.innerHTML = '';
        if (employees.length === 0) {
                tbody.innerHTML = '<tr><td colspan="2">No employees found.</td></tr>';
        } else {
                employees.forEach(function(emp) {
                        var row = document.createElement('tr');
                        var idCell = document.createElement('td');
                        var nameCell = document.createElement('td');
                        idCell.textContent = emp.id || emp.employee_id || '';
                        nameCell.textContent = emp.name || emp.fullname || '';
                        row.appendChild(idCell);
                        row.appendChild(nameCell);
                        tbody.appendChild(row);
                });
        }
        var modal = new bootstrap.Modal(document.getElementById('empListModal'));
        modal.show();
}
</script>
    </div>
    </table>
</div>

