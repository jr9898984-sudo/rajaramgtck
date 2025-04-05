<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Company Content Register</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ Company Content Register </li>
            </ol>

            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title"> Company Content Register List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                                <a href="{{ route('company-content-register.create') }}" class="btn btn-primary">Add  Company Content Register</a>
                            </div>
                            <form action="{{'/Company-content-register'}}" method="GET">
                            <div class="row">

                            <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity"  class="ps-4">Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch"  class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>                            <div class="form-group mb-4">
                                <button class="btn btn-primary" type="submit">Search</button>
                                {!! request()->has('branch') ? '<a href="'.route('Company-content-register.index').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                </div>
                            </form>

                            <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Page Name</th>
                                            <th>Company Name</th>
                                            <th>Entity Name</th>
                                            <th>Branch Name</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($companyContentRegisters as $index => $content)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $content->page_name ?? 'N/A' }}</td>
                                            <td>{{ $content->company_name ?? 'N/A' }}</td>
                                            <td>{{ $content->entity_name ?? 'N/A' }}</td>
                                            <td>{{ $content->branch_name ?? 'N/A' }}</td>
                                            <td>
                                            <!-- Add this next to the Edit button -->
                                            <button class="btn btn-info btn-sm view-details" 
                                                    data-page="{{ $content->page_name }}"
                                                    data-headers="{{ $content->header_details }}">
                                                View Details
                                            </button>

                                            <a href="{{ route('company-content-register.create', ['id' => $content->id]) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm" 
                                                    onclick="deleteContentSalary({{ $content->id }}, '{{ $content->page_id }}')">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>


                            </table>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

<!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($childLabour) ? $childLabour->company_id : ''));
let selectedEntityId = @json(old('entity', isset($childLabour) ? $childLabour->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($childLabour) ? $childLabour->branch_entity_id : ''));


</script>
<script src="{{ asset('assets/js/select-compines.js') }}"></script>

<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});

</script>
<script>
    var deletecontenteUrl = "{{ url('/delete-company-content-register')}}";

    function deleteContentSalary(contentId, pageId) {
        Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate the content register for "<span style="color: red;">${pageId}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `${deletecontenteUrl}/${contentId}`;
            }
        });
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<!-- Modal for displaying header details -->
<div class="modal fade" id="headerDetailsModal" tabindex="-1" role="dialog" aria-labelledby="headerDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document"> <!-- Extra-large modal -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="headerDetailsModalLabel">Header Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 id="modalPageName"></h5>
                <div id="modalHeaderDetails" class="text-left p-3 border rounded" 
                     style="max-height: 500px; overflow-y: auto; white-space: pre-wrap;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery & Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".view-details").forEach(button => {
        button.addEventListener("click", function () {
            let pageName = this.getAttribute("data-page");
            let headers = this.getAttribute("data-headers");

            console.log("🟡 Raw headers data:", headers); // Debugging

            document.getElementById("modalPageName").innerText = "Page: " + pageName;
            let modalBody = document.getElementById("modalHeaderDetails");
            modalBody.innerHTML = "";

            if (!headers || headers.trim() === "" || headers === "null") {
                modalBody.innerHTML = `<p class="text-center">No headers available</p>`;
                $("#headerDetailsModal").modal("show");
                return;
            }

            try {
                // 🔹 Fix JSON format (Handle Escape Characters)
                if (headers.startsWith('"') && headers.endsWith('"')) {
                    headers = headers.slice(1, -1);
                }
                headers = headers.replace(/\\u0022/g, '"'); // Convert escaped quotes

                let parsedHeaders = JSON.parse(headers); // ✅ Convert to JSON object

                if (typeof parsedHeaders !== "object" || parsedHeaders === null) {
                    throw new Error("Invalid JSON format");
                }

                // 🔹 Function to format JSON as a structured two-column table
                function formatJsonAsTwoColumnTable(obj) {
                    let keys = Object.keys(obj);
                    let table = `
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Header Name</th>
                                    <th>Status</th>
                                    <th>Header Name</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;

                    for (let i = 0; i < keys.length; i += 2) {
                        let key1 = keys[i];
                        let value1 = obj[key1];

                        let key2 = keys[i + 1] || ""; // Second column key (if available)
                        let value2 = key2 ? obj[key2] || "-" : ""; // Second column value (if available)

                        // 🟢 If value is an object, format it as a nested section
                        if (typeof value1 === "object" && value1 !== null) {
                            value1 = formatJsonAsTwoColumnTable(value1);
                        }
                        if (typeof value2 === "object" && value2 !== null) {
                            value2 = formatJsonAsTwoColumnTable(value2);
                        }

                        table += `
                            <tr>
                                <td style="font-weight: bold;">${key1}</td>
                                <td>${value1 || "-"}</td>
                                ${key2 ? `<td style="font-weight: bold;">${key2}</td><td>${value2}</td>` : "<td colspan='2'></td>"}
                            </tr>
                        `;
                    }

                    table += `</tbody></table>`;
                    return table;
                }

                // 🔹 Generate the two-column table format with headers
                let formattedTable = formatJsonAsTwoColumnTable(parsedHeaders);

                modalBody.innerHTML = formattedTable;
            } catch (error) {
                console.error("❌ JSON Parse Error:", error, "🟠 Raw Headers:", headers);
                modalBody.innerHTML = `<p class="text-danger text-center">Invalid header data</p>`;
            }

            $("#headerDetailsModal").modal("show");
        });
    });
});


</script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script> 


<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

