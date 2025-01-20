<!-- Modal for File Upload -->
<!-- Modal for File Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Master Holidays Upload File</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- File upload form -->
                <form action="{{ url('master-holidays') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" id="fileInput">
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Upload</button>
                    <a href="{{ url('download-sample')}}"  class="btn btn-danger mt-3" target="_blank">
                      Download Sample
                    </a>


                </form>
            
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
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
</script>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
