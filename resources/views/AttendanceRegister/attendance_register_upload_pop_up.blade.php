<!-- Modal for File Upload -->
<!-- Modal for File Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Attendance Upload File</h5>
                <button type="button" class="btn btn-dark" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- File upload form -->
                <form action="{{ url('attendance-store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div class="row">
                                <x-company_hierarchy_dropdown
                                        label="Group Names"
                                        name="companySelect"
                                        :options="$companies"
                                        valueKey="company_id"
                                        displayKey="company_name"
                                        defaultOption="Select Group Name"
                                        colSize="4"
                                        :oldName="old('company_id', $attendance->company_id ?? '')" 
                                        :preselect="old('company_id', $_GET['companySelect'] ?? $attendance->company_id ?? '')"   
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Entity Names"
                                        name="entitySelect"
                                        :options="[]" 
                                        valueKey="company_entity_id"
                                        displayKey="entity_name"
                                        defaultOption="Select Entity Name"
                                        :disabled="true"
                                        :oldName="old('company_entity_id', $attendance->company_entity_id ?? '')" 
                                        :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $attendance->company_entity_id ?? '')"  
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Branch Names"
                                        name="branchSelect"
                                        :options="[]"  
                                        valueKey="company_branch_id"
                                        displayKey="branch_name"
                                        defaultOption="Select Branch Name"
                                        :disabled="true"
                                        :oldName="old('company_branch_id', $attendance->company_branch_id ?? '')" 
                                        :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $attendance->company_branch_id ?? '')" 
                                    />
                                    

                                    <div class="form-group col-md-4">
                                    <label for="starting_date">Starting Date Cycle<span class="requiredClass">*</span>:</label>
                                    <input type="date" class="form-control @error('starting_date') is-invalid @enderror" id="starting_date" name="starting_date" value="{{ old('starting_date', $attendance->starting_date ?? '') }}" required>
                                    @error('starting_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="ending_date">Ending Date Cycle<span class="requiredClass">*</span>:</label>
                                    <input type="date" class="form-control @error('ending_date') is-invalid @enderror" id="ending_date" name="ending_date" value="{{ old('ending_date', $attendance->ending_date ?? '') }}" required>
                                    @error('ending_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="form-group col-md-4">
                                    <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" id="file">
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                </div>
                            <button type="submit" class="btn btn-primary mt-3">Upload</button>
                            <!-- <a href="{{ url('download-payroll-sample')}}"  class="btn btn-danger mt-3" target="_blank">
                            Download Sample
                            </a> -->
                    

                </form>
            
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>




<!-- Add JavaScript for client-side validation -->
<script>
    document.getElementById("uploadForm").addEventListener("submit", function(event) {
        var fileInput = document.getElementById("fileInput");
        var file = fileInput.files[0];

        // Check if the file is empty
        if (!file) {
            // Prevent form submission
            event.preventDefault();
            fileInput.classList.add("is-invalid");
        } else {
            // Clear any previous validation errors
            fileInput.classList.remove("is-invalid");
        }
    });
    
document.addEventListener('DOMContentLoaded', function() {
    const startingDate = document.getElementById('starting_date');
    const endingDate = document.getElementById('ending_date');

    endingDate.addEventListener('change', function() {
        const start = new Date(startingDate.value);
        const end = new Date(endingDate.value);

        if (start && end && end < start) {
            alert('Ending Date Cycle cannot be earlier than Starting Date Cycle!');
            endingDate.value = ''; // Clear the ending date input
        }
    });
});

    
</script>
