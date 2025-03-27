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
                               <!-- Page Name Input -->
                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('page_name') is-invalid @enderror" 
                                        id="page_name" name="page_name" 
                                        value="{{ old('page_name', $content->page_name ?? '') }}" 
                                        required placeholder="Enter Page Name">
                                    <label for="page_name">Page Name<span class="requiredClass">*</span></label>
                                </div>
                                @error('page_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            </div>
                            <br>
                            
                         <!-- Dynamic Headers Section -->
                        <div id="headerContainer">
                            @if(isset($headerDetails) && count($headerDetails) > 0)
                                @foreach($headerDetails as $headerName => $headerValue)
                                    <div class="row header-row">
                                      
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control header-name" id="header_name_{{ $loop->index }}" 
                                                name="header_names[]" 
                                                value="{{ old('header_names.'.$loop->index, $headerName) }}" 
                                                placeholder="Enter Header Name" required>
                                            <label for="header_name_{{ $loop->index }}" class="ps-4">Header Name<span class="requiredClass">*</span></label>
                                        </div>


                                        <!-- Yes/No Radio Buttons -->
                                        <div class="col-md-4 mb-3">
                                            <label class="d-block"><span class="requiredClass">*</span></label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="header_details[{{ $loop->index }}]" value="Yes" 
                                                    {{ old("header_details.$loop->index", $headerValue) === "required" ? 'checked' : '' }} required>
                                                <label class="form-check-label">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="header_details[{{ $loop->index }}]" value="No" 
                                                    {{ old("header_details.$loop->index", $headerValue) === "" ? 'checked' : '' }} required>
                                                <label class="form-check-label">No</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4 d-flex align-items-center">
                                            <button type="button" class="btn btn-danger remove-header">Remove</button>
                                        </div>
                                    </div>
                                @endforeach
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
    let headerCount = document.querySelectorAll(".header-row").length;
    
  
    function addHeaderField(headerName = '', headerValue = '') {
    let container = document.getElementById("headerContainer");

    let newRow = document.createElement("div");
    newRow.classList.add("row", "header-row");

    newRow.innerHTML = `
        <div class="form-floating col-md-4 mb-3">
            <input type="text" class="form-control header-name" id="header_name_${headerCount}" 
                   name="header_names[]" value="${headerName}" 
                   placeholder="Enter Header Name" required>
            <label for="header_name_${headerCount}" class="ps-4">Header Name<span class="requiredClass">*</span></label>
        </div>

        <div class="col-md-4 mb-3">
            <label class="d-block"><span class="requiredClass">*</span></label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="header_details[${headerCount}]" 
                       value="Yes" ${headerValue === 'Yes' ? 'checked' : ''} required>
                <label class="form-check-label">Yes</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="header_details[${headerCount}]" 
                       value="No" ${headerValue === 'No' ? 'checked' : ''} required>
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
            row.remove();
        }
    });
});
document.addEventListener("click", function (event) {
    if (event.target.classList.contains("remove-header")) {
        let row = event.target.closest(".header-row");
        let headerNameInput = row.querySelector(".header-name");

        if (headerNameInput && headerNameInput.value.trim() !== "") {
            let hiddenInput = document.createElement("input");
            hiddenInput.type = "hidden";
            hiddenInput.name = "headers_to_remove[]";
            hiddenInput.value = headerNameInput.value;
            document.getElementById("contentForm").appendChild(hiddenInput);
        }

        row.remove();
    }
});

</script>

<style>
    .form-floating label::after {
        background-color: transparent !important; /* Removes white overlay */
    }
    </style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


