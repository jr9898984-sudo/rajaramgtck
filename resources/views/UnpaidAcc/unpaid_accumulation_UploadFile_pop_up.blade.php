<!-- Modal for File Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Upaid Accumulations Upload File</h5>
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            <form action="{{ route('unpaidAccumulations.upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
            @csrf
                    <div class="row">
                         <input type="hidden" name="controller" value="UnpaidAccumulationController">
                        <input type="hidden" name="method" value="processUpload"> 
                    <div class="form-floating col-md-4 mb-3">
                        <!-- Company Dropdown -->
                        <x-company_hierarchy_dropdown
                            label="Group Names"
                            name="companySelect"
                            :options="$companies"
                            valueKey="company_id"
                            displayKey="company_name"
                            defaultOption="Select Group Name"
                            :oldName="old('company_id', $childLabour->company_id ?? '')"
                            :preselect="old('company_id', $_GET['companySelect'] ?? $childLabour->company_id ?? '')"
                        />
                    </div>

                    <div class="form-floating col-md-4 mb-3">
                        <!-- Entity Dropdown -->
                        <x-company_hierarchy_dropdown
                            label="Entity Names"
                            name="entitySelect"
                            :options="[]"
                            valueKey="company_entity_id"
                            displayKey="entity_name"
                            defaultOption="Select Entity Name"
                            :disabled="true"
                            :oldName="old('company_entity_id', $childLabour->company_entity_id ?? '')"
                            :preselect="old('company_entity_id', $childLabour->company_entity_id ?? '')"
                        />
                    </div>

                    <div class="form-floating col-md-4 mb-3">
                        <!-- Branch Dropdown -->
                        <x-company_hierarchy_dropdown
                            label="Branch Names"
                            name="branchSelect"
                            :options="[]"
                            valueKey="branch_entity_id"
                            displayKey="branch_name"
                            defaultOption="Select Branch Name"
                            :disabled="true"
                            :oldName="old('branch_entity_id', $childLabour->branch_entity_id ?? '')"
                            :preselect="old('branch_entity_id', $childLabour->branch_entity_id ?? '')"
                        />
                    </div>

                        <!-- Date Range Input -->
                        <div class="form-floating col-md-4 mb-3">
                            <label for="date_range"> <span class="requiredClass"></span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0" id="date-icon">
                                        <i class="fas fa-calendar-alt"></i> <!-- Calendar Icon -->
                                    </span>
                                </div>
                                <input type="text"
                                    class="form-control flatpickr-input @error('date_range') is-invalid @enderror"
                                    id="date_range"
                                    name="date_range"
                                    placeholder="Select Date Range"
                                    required>
                            </div>

                            @error('date_range')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- File Input -->
                        <div class="form-group col-md-6">
                            <label for="fileInput">Upload File:</label>
                            <input type="file"
                                   name="file"
                                   class="form-control-file @error('file') is-invalid @enderror"
                                   id="fileInput"
                                   required>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit and Download Buttons -->
                    <button type="submit" class="btn btn-primary mt-3">Upload</button>
                    <a href="{{ url('download-unpaid_acc-sample') }}" class="btn btn-danger mt-3" target="_blank">
                        Download Sample
                    </a>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Include jQuery, Bootstrap JS, Flatpickr, and Font Awesome -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="../assets/js/datepicker.js?v1"></script>
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
@include('company.select_company_details')

<script>
    // jQuery to open modal on button click
    $(document).ready(function() {
        $('#uploadFileButton').click(function() {
            $('#uploadModal').modal('show');
        });
    });
</script>
