<!-- Modal for Child Labour File Upload -->
<div class="modal fade" id="childLabourModalUpload" tabindex="-1" aria-labelledby="childLabourModalUploadLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="childLabourModalUploadLabel">Child Labour Upload Form</h5>
                <button type="button" class="btn btn-dark" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('upload-cl-file') }}" method="POST" enctype="multipart/form-data" id="childLabourForm">
                    @csrf
                    <div class="row">
                    @include('PayRegister.common_ceb_files')

                    <div class="form-group col-md-4">
                            <label for="month_year">Select Month <span class="requiredClass">*</span>:</label>
                            <input type="month" class="form-control @error('month_year') is-invalid @enderror" 
                                id="month_year" 
                                name="month_year" 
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
<script src="../assets/js/datepicker.js"></script>
