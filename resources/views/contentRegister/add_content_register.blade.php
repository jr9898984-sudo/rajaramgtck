<div class="content-page">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">
                            {{ isset($content) ? 'Edit Content Register' : 'Add Content Register' }}
                        </h4>
                    </div>

                    <div class="card-body">
                    <form id="contentForm" action="{{ isset($content) ? route('content-register.storeOrUpdate', $content->id) : route('content-register.storeOrUpdate') }}" method="POST" novalidate>
                            @csrf
                            <meta name="csrf-token" content="{{ csrf_token() }}">

                            <div class="row">
                                <!-- Page Name Dropdown -->
                                <div class="form-floating col-md-4 mb-3">
                                    <select class="form-control @error('page_name') is-invalid @enderror" id="page_name" name="page_name" required>
                                        <option value="">Select Page Name</option>
                                        @foreach($pageNames as $page)
                                            <option value="{{ $page->page_name }}" {{ old('page_name', $content->page_name ?? '') == $page->page_name ? 'selected' : '' }}>
                                                {{ ucfirst(str_replace('-', ' ', $page->page_name)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="page_name" class="ps-4">Page Name<span class="requiredClass">*</span></label>
                                    @error('page_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <br>

                            <!-- Dynamic Headers Section -->
                            <div id="headerContainer">
                                @if(isset($headerDetails) && count($headerDetails) > 0)
                                    @foreach($headerDetails as $index => $header)
                                        <div class="row header-row">
                                            <div class="form-floating col-md-4 mb-3">
                                                <input type="text" class="form-control header-name" id="header_name_{{ $index }}" name="header_names[]" value="{{ $index }}" required>
                                                <label for="header_name_{{ $index }}" class="ps-4">Header Name<span class="requiredClass">*</span></label>
                                            </div>

                                            <!-- Yes/No Radio Buttons -->
                                            <div class="col-md-4 mb-3">
                                                <label class="d-block"><span class="requiredClass">*</span></label>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="header_details[{{ $index }}]" value="Yes" {{ $header == "required" ? 'checked' : '' }} required>
                                                    <label class="form-check-label">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="header_details[{{ $index }}]" value="No" {{ $header == "" ? 'checked' : '' }} required>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4 d-flex align-items-center">
                                                <button type="button" class="btn btn-danger remove-header">Remove</button>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <!-- Default empty header row -->
                                    <div class="row header-row">
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control header-name" id="header_name_0" name="header_names[]" placeholder="Enter Header Name" required>
                                            <label for="header_name_0" class="ps-4">Header Name<span class="requiredClass">*</span></label>
                                        </div>

                                        <!-- Yes/No Radio Buttons -->
                                        <div class="col-md-4 mb-3">
                                            <label class="d-block"><span class="requiredClass">*</span></label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="header_details[0]" value="Yes" required>
                                                <label class="form-check-label">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="header_details[0]" value="No" required>
                                                <label class="form-check-label">No</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4 d-flex align-items-center">
                                            <button type="button" class="btn btn-danger remove-header" style="display: none;">Remove</button>
                                        </div>
                                    </div>
                                @endif
                            </div>



                            <!-- Add Header Button -->
                            <div class="row mt-2 mb-4">
                                <div class="col-md-12 text-center">
                                    <button type="button" class="btn btn-success add-header">Add</button>
                                </div>
                            </div>

                            <br>

                            <!-- Submit and Cancel Buttons -->
                            <div class="form-group col-md-12 text-center">
                                <button class="btn btn-primary bg-dark" type="submit">{{ isset($content) ? "Update" : "Save" }}</button>
                                <a href="{{ route('content-register.index') }}">
                                    <button type="button" class="btn btn-danger">Cancel</button>
                                </a>
                            </div>

                        </form>                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Required Field Styling -->
<style>
    .requiredClass {
        color: red;
    }
</style>

<!-- JavaScript for Dynamic Fields -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    let headerCount = {{ isset($headerDetails) ? count($headerDetails) : 1 }};
    let removedHeaders = [];

    // Function to add a new header field dynamically
    function addHeaderField() {
        let container = document.getElementById("headerContainer");

        let newRow = document.createElement("div");
        newRow.classList.add("row", "header-row");

        newRow.innerHTML = `
            <div class="form-floating col-md-4 mb-3">
                <label for="header_name_${headerCount}" class="ps-4 d-block">Header Name<span class="requiredClass">*</span></label>
                <input type="text" class="form-control header-name" id="header_name_${headerCount}" name="header_names[]" placeholder="Enter Header Name" required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="d-block"><span class="requiredClass">*</span></label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="header_details_new_${headerCount}" value="Yes" required>
                    <label class="form-check-label">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="header_details_new_${headerCount}" value="No" required>
                    <label class="form-check-label">No</label>
                </div>
            </div>

            <div class="col-md-4 d-flex align-items-center">
                <button type="button" class="btn btn-danger remove-header">Remove</button>
            </div>
        `;

        container.appendChild(newRow);
        headerCount++;
    }

    document.querySelector(".add-header").addEventListener("click", function () {
        addHeaderField();
    });

    document.addEventListener("click", function (event) {
        if (event.target.classList.contains("remove-header")) {
            let row = event.target.closest(".header-row");
            let headerName = row.dataset.headerName;

            if (headerName) {
                removedHeaders.push(headerName);
                document.getElementById("removedHeaders").value = JSON.stringify(removedHeaders);
            }

            row.remove();
        }
    });
});

</script>
