<div class="modal fade" id="uploadEducationModal" tabindex="-1" aria-labelledby="uploadEducationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadEducationModalLabel">Upload Education Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form action="{{ url('employees-education-store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div class="row">

                    <div class="form-floating col-md-4 mb-3">
                        <!-- Company Dropdown -->
                        <x-company_hierarchy_dropdown
                            label="Group Names"
                            name="companyNames"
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
                            name="entityNames"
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
                            name="branchNames"
                            :options="[]" 
                            valueKey="branch_entity_id"
                            displayKey="branch_name"
                            defaultOption="Select Branch Name"
                            :disabled="true"
                            :oldName="old('branch_entity_id', $childLabour->branch_entity_id ?? '')"
                            :preselect="old('branch_entity_id', $childLabour->branch_entity_id ?? '')"
                        />
                    </div>
                        <!-- File Input -->
                        <div class="form-floating col-md-4 mb-3">
                            <label for="fileInput"></label>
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
                    <a href="{{ url('download-sample-education') }}" class="btn btn-danger mt-3" target="_blank">
                        Download Sample
                    </a>
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
@include('company.select_company_details')