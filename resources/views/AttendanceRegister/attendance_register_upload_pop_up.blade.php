<!-- Modal for File Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Attendance Register Upload File</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- File upload form -->
                <form action="{{ url('attendance-store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div class="row">

                        <!-- Group Names Dropdown -->
                        <div class="form-group col-md-4">
                            <label for="companySelect">Group Names</label>
                            <x-company_hierarchy_dropdown
                                name="companySelect"
                                :options="$companies"
                                valueKey="company_id"
                                displayKey="company_name"
                                defaultOption="Select Group Name"
                                :oldName="old('company_id')" 
                            />
                        </div>

                        <!-- Entity Names Dropdown -->
                        <div class="form-group col-md-4">
                            <label for="entitySelect">Entity Names</label>
                            <x-company_hierarchy_dropdown
                                name="entitySelect"
                                :options="[]" 
                                valueKey="company_entity_id"
                                displayKey="entity_name"
                                defaultOption="Select Entity Name"
                                :disabled="true"
                                :oldName="old('company_entity_id')" 
                            />
                        </div>

                        <!-- Branch Names Dropdown -->
                        <div class="form-group col-md-4">
                            <label for="branchSelect">Branch Names</label>
                            <x-company_hierarchy_dropdown
                                name="branchSelect"
                                :options="[]"  
                                valueKey="company_branch_id"
                                displayKey="branch_name"
                                defaultOption="Select Branch Name"
                                :disabled="true"
                                :oldName="old('company_branch_id')" 
                            />
                        </div>

                        <!-- Date Range Input -->
                        <div class="form-group col-md-6">
                            <label for="date_range">Select Date Range <span class="requiredClass">*</span>:</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0" id="date-icon">
                                        <i class="fas fa-calendar-alt"></i>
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
                    <a href="{{ url('download-sample-employee') }}" class="btn btn-danger mt-3" target="_blank">
                        Download Sample
                    </a>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="../assets/js/datepicker.js"></script>
