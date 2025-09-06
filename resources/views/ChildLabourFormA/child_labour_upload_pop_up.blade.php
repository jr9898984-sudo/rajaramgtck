<!-- Modal for Child Labour File Upload -->
<div class="modal fade" id="childLabourModalUpload" tabindex="-1" aria-labelledby="childLabourModalUploadLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="childLabourModalUploadLabel">Child Labour Upload Form</h5>
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('upload.file.job') }}" method="POST" enctype="multipart/form-data" id="childLabourForm">
                    @csrf
                    <div class="row">
                          <input type="hidden" name="controller" value="ChildLabourController">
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

                    <div class="form-group col-md-4">
                            <label for="month_year">Select Month <span class="requiredClass">*</span>:</label>
                            <input type="month" class="form-control @error('month_year') is-invalid @enderror"
                                id="month_year"
                                name="date_range"
                                value="{{ old('month_year', $childLabour->month_year ?? '') }}"
                                required>
                            @error('month_year')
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
                    <a href="{{ url('download-cl-sample') }}" class="btn btn-danger mt-3" target="_blank">
                        Download Sample
                    </a>
                </form>
            </div>
            <div class="modal-footer">
            <a href="{{ route('child_labour.index') }}" class="btn btn-dark">
            Cancel
            </a>
            </div>
        </div>
    </div>
</div>


<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="../assets/js/datepicker.js?v1"></script>
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
