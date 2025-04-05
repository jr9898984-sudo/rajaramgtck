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
<div class="container-fluid px-4">
        @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">
                            {{ isset($companycontent) ? 'Edit  company Content Register' : 'Add company Content Register' }}
                        </h4>
                    </div>
                    <div class="card-body">
                    <form id="contentForm" action="{{ isset($companycontent) ? route('company-content-register.storeOrUpdate', $companycontent->id) : route('company-content-register.storeOrUpdate') }}" method="POST" novalidate>
                            @csrf
                            
                            <meta name="csrf-token" content="{{ csrf_token() }}">
                            <div class="row">
                           
                         

                            <!-- Company Dropdown -->
                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                <select class="form-control" id="company_id" name="company_id" required>
                                        <option value="">Select Company</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->company_id }}" 
                                                {{ old('company_id', $companycontent->company_id ?? '') == $company->company_id ? 'selected' : '' }}>
                                                {{ $company->company_name }}
                                            </option>
                                        @endforeach
                                    </select>



                                    <label for="company_id">Company<span class="requiredClass">*</span></label>
                                </div>
                                @error('company_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Entity Dropdown -->
                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                <select class="form-control" id="entity_id" name="entity_id" required>
                                        <option value="">Select Entity</option>
                                        @if(isset($companycontent))
                                            <option value="{{ $companycontent->entity_id }}" selected>{{ $companycontent->entity_name }}</option>
                                        @endif
                                    </select>


                                    <label for="entity_id">Entity<span class="requiredClass">*</span></label>
                                </div>
                                @error('entity_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Branch Dropdown -->
                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                            
                                <select class="form-control" id="branch_id" name="branch_id" required>
                                <option value="">Select Branch</option>
                                @if(isset($companycontent))
                                    <option value="{{ $companycontent->branch_id }}" selected>{{ $companycontent->branch_name }}</option>
                                @endif
                            </select>


                                    <label for="branch_id">Branch<span class="requiredClass">*</span></label>
                                </div>
                                @error('branch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                <select class="form-control" id="page_id" name="page_id" required>
                                    <option value="">Select Page</option>
                                    @foreach($pages as $page)
                                        <option value="{{ $page->id }}" 
                                            {{ old('page_id', $companycontent->page_id ?? '') == $page->id ? 'selected' : '' }}>
                                            {{ $page->page_name }}
                                        </option>
                                    @endforeach
                                </select>

                                <label for="page_id">Page Name<span class="requiredClass">*</span></label>

                                </div>
                                @error('page_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12 mt-3" id="dynamicHeadersContainer">
    <!-- Dynamic headers will be appended here -->
</div>

                            </div>
                            <br>
                            
                         <!-- Dynamic Headers Section -->
                       
                            <br>
                            <!-- Submit and Cancel Buttons -->
                            <div class="form-group col-md-12 text-center">
                            <button class="btn btn-primary bg-dark" type="submit">
                                        {{ isset($companycontent) ? "Update" : "Save" }}
                                    </button>
                                <a href="{{ route('Company-content-register.index') }}">
                                    <button type="button" class="btn btn-danger">Cancel</button>
                                </a>
                            </div>
                        </form>                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        // Function to load entities & branches when editing
        function loadEntitiesAndBranches(companyId, selectedEntityId, selectedBranchId) {
            if (companyId) {
                $.ajax({
                    url: '/get-entities-branches/' + companyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        $('#entity_id').html('<option value="">Select Entity</option>');
                        $.each(response.entities, function (key, entity) {
                            $('#entity_id').append('<option value="' + entity.company_entity_id + '"' + 
                                (entity.company_entity_id == selectedEntityId ? ' selected' : '') + 
                                '>' + entity.entity_name + '</option>');
                        });

                        $('#branch_id').html('<option value="">Select Branch</option>');
                        $.each(response.branches, function (key, branch) {
                            $('#branch_id').append('<option value="' + branch.branch_entity_id + '"' + 
                                (branch.branch_entity_id == selectedBranchId ? ' selected' : '') + 
                                '>' + branch.branch_name + '</option>');
                        });
                    }
                });
            }
        }

        // On company change, load new entities & branches
        $('#company_id').change(function () {
            var companyId = $(this).val();
            $('#entity_id').html('<option value="">Select Entity</option>');
            $('#branch_id').html('<option value="">Select Branch</option>');
            loadEntitiesAndBranches(companyId, null, null);
        });

        // Preload values when editing
        @if(isset($companycontent))
            loadEntitiesAndBranches(
                "{{ $companycontent->company_id }}",
                "{{ $companycontent->entity_id }}",
                "{{ $companycontent->branch_id }}"
            );
        @endif
    });
</script>

<script>
    $(document).ready(function () {
    $('#company_id').change(function () {
        var company_id = $(this).val();

        // Clear previous selections
        $('#entity_id').html('<option value="">Select Entity</option>');
        $('#branch_id').html('<option value="">Select Branch</option>');

        if (company_id) {
            $.ajax({
                url: '/get-entities-branches/' + company_id,
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    $.each(response.entities, function (key, entity) {
                        $('#entity_id').append('<option value="' + entity.company_entity_id + '">' + entity.entity_name + '</option>');
                    });

                    $.each(response.branches, function (key, branch) {
                        $('#branch_id').append('<option value="' + branch.branch_entity_id + '">' + branch.branch_name + '</option>');
                    });
                }
            });
        }
    });
});

    </script>
    <!-- <script>
    $(document).ready(function () {
        $('#page_id').change(function () {
            var selectedPageId = $(this).val();
            var headers = @json($pages->pluck('header_details', 'id'));

            // Clear previous headers
            $('#dynamicHeadersContainer').html('');

            if (headers[selectedPageId]) {
                let headerArray = headers[selectedPageId].split(',');

                headerArray.forEach(function(header, index) {
                    let headerId = 'header_' + index;

                    let html = `
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">${header.trim()}</label>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input header-radio" type="radio" name="header_options[${index}]" id="${headerId}_yes" value="yes" required>
                                    <label class="form-check-label" for="${headerId}_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input header-radio" type="radio" name="header_options[${index}]" id="${headerId}_no" value="no">
                                    <label class="form-check-label" for="${headerId}_no">No</label>
                                </div>
                                <input type="hidden" name="header_labels[${index}]" value="${header.trim()}">
                            </div>
                        </div>
                    `;
                    $('#dynamicHeadersContainer').append(html);
                });
            }
        });
    });
</script> -->
<script>
    $(document).ready(function () {
        const pages = @json($pages->keyBy('id'));

        function renderHeaders(headerDetailsJson) {
            let headerDetails = {};

            try {
                headerDetails = JSON.parse(headerDetailsJson);
            } catch (e) {
                console.error("Invalid JSON:", e);
                return;
            }

            $('#dynamicHeadersContainer').html('');

            Object.entries(headerDetails).forEach(([label, required], index) => {
                const headerKey = label.replace(/\s+/g, '_').toLowerCase(); // Create safe input name
                const isCheckedYes = required === 'required' ? 'checked' : '';
                const isCheckedNo = required !== 'required' ? 'checked' : '';

                let headerHtml = `
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <input type="hidden" name="header_labels[]" value="${label}">
                            <label class="form-label">${label}</label>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="header_options[${label}]" value="yes" ${isCheckedYes} required>
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="header_options[${label}]" value="no" ${isCheckedNo}>
                                <label class="form-check-label">No</label>
                            </div>
                        </div>
                    </div>
                `;
                $('#dynamicHeadersContainer').append(headerHtml);
            });
        }

        $('#page_id').change(function () {
            const pageId = $(this).val();
            if (pageId && pages[pageId] && pages[pageId].header_details) {
                renderHeaders(pages[pageId].header_details);
            } else {
                $('#dynamicHeadersContainer').html('');
            }
        });

        // If editing, render headers immediately
        @if(isset($companycontent))
            renderHeaders(@json($companycontent->header_details));
        @endif
    });
</script>


<!-- Required Field Styling -->
<style>
    .requiredClass {
        color: red;
    }
</style>
<!-- JavaScript for Dynamic Fields -->

<style>
    .form-floating label::after {
        background-color: transparent !important; /* Removes white overlay */
    }
    </style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


