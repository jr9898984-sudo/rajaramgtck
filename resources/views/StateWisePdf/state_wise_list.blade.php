@foreach($modelPopFiles as $file)
    @include($file)
@endforeach
<div class="wrapper">
    <div class="content-page">
    <h1 class="mt-4">State Wise  Forms</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/State Wise  Forms List </li>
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
                                <h4 class="card-title">State wise  All Forms List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                            <a href="{{ route('statewise-form.create') }}" class="btn btn-primary">Add State Wise Forms</a>

                            </div>


                            <div class="card-body">

                            @includeWhen(isset($includeFiles), $includeFiles)


                            <div class="table-responsive">
                                <table id="datatablesSimple" data-datatable class="table table-striped table-bordered mt-4">
                                <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">State Name</th>
                                            <th scope="col">Forms count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($statewise as $statewiseForm)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $statewiseForm->state_name }}</td>
                                                <td>
                                                    <a href="javascript:void(0)" class="view-forms"
                                                    data-state-id="{{ $statewiseForm->id }}"
                                                    data-state-name="{{ $statewiseForm->state_name }}">
                                                        <span class="badge bg-primary">{{ $statewiseForm->form_count ?? 0 }}</span>
                                                    </a>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>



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


@php
    $selectedCompanyId = old('company', isset($childLabour) ? $childLabour->company_id : '');
    $selectedEntityId  = old('entity', isset($childLabour) ? $childLabour->company_entity_id : '');
    $selectedBranchId  = old('branch', isset($childLabour) ? $childLabour->branch_entity_id : '');
@endphp
@include('partials.selected-hierarchy')

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

@push('scripts')
<script>
queueScript(function(){ /* datatable auto-inits via global script */ });
</script>
@endpush



        </div>
    </div>
</div>

<!-- Load jQuery First -->




<script>
$(document).ready(function () {
    $(".view-forms").click(function () {
        var stateId = $(this).data("state-id");
        var stateName = $(this).data("state-name");

        $("#formsModalLabel").html(`<strong style="font-size: 1.5rem;">Forms for ${stateName}</strong>`);
        $("#formsList").empty();

        $.ajax({
            url: "{{ route('getFormsByState') }}",
            type: "GET",
            data: { state_id: stateId },
            success: function (response) {
                console.log("State ID:", stateId);

                if (response.length > 0) {
                    $("#formsList").empty(); // Clear existing table rows

                    $.each(response, function (index, form) {
                        var formId = form.id || form.form_id || form.ID;
                        if (!formId) { console.error("⚠️ Form ID missing", form); return; }
                        var row = `<tr data-state-id="${form.state_id}" data-form-id="${formId}" data-form-prefix="${form.form_prefix}">
                            <td>${index + 1}</td>
                            <td><span class="editable-text" data-field="form_name">${form.form_name || ""}</span></td>
                            <td><span class="editable-text form_prefix" data-field="form_prefix">${form.form_prefix || ""}</span></td>
                            <td><span class="editable-text" data-field="html_form_name">${form.html_form_name || ""}</span></td>
                            <td><span class="editable-text" data-field="directory_name">${form.directory_name || ""}</span></td>
                            <td><span class="editable-text" data-field="view_file_name">${form.view_file_name || ""}</span></td>
                            <td><span class="editable-text" data-field="function_url_name">${form.function_url_name || ""}</span></td>
                            <td><span class="editable-text" data-field="bulkss3pdfsave_functions">${form.bulkss3pdfsave_functions || ""}</span></td>
                            <td><span class="editable-text" data-field="occurrence">${form.occurrence || ""}</span></td>
                            <td><span class="editable-text" data-field="paper_size">${form.paper_size || ""}</span></td>
                            <td><span class="editable-text" data-field="orientation">${form.orientation || ""}</span></td>

                            <td>
                                <button class="btn btn-success btn-sm edit-form" data-form-id="${formId}">Edit</button>
                                <button class="btn btn-primary btn-sm save-form d-none" data-form-id="${formId}">Save</button>
                                <button class="btn btn-danger btn-sm delete-form" data-form-id="${formId}" data-form-name="${form.form_name || ""}">Delete</button>
                            </td>
                        </tr>`;
                        $("#formsList").append(row);
                    });

                    // ✅ Attach click event to Delete buttons after adding them dynamically
                    $(".delete-form").off("click").on("click", function () {
                        var formId = $(this).data("form-id");
                        var formName = $(this).data("form-name");
                        deletestatewiseforms(formId, formName);
                    });

                    var modal = new bootstrap.Modal(document.getElementById("formsModal"));
                    modal.show();
                } else {
                    $("#formsList").html("<tr><td colspan='3'>No forms available</td></tr>");
                }
            },
            error: function (xhr, status, error) {
                console.log("AJAX Error!", xhr.responseText);
            },
        });
    });
});
    $(document).on("click", ".edit-form", function () {
    var row = $(this).closest("tr");

    row.find(".editable-text").each(function () {
        var value = $(this).text().trim();
        var field = $(this).data("field");

        // Replace text with input field, but keep form_prefix as a non-editable text
        if (field === "form_prefix") {
            return; // Skip form_prefix
        }

        if(field === 'occurrence'){
            const opts = ['', 'monthly','quarterly','half_yearly','yearly'];
            const select = `<select class="form-control edit-input" data-field="occurrence">${opts.map(o=>`<option value="${o}" ${o===value? 'selected':''}>${o? o.replace('_',' ') : 'Select'}</option>`).join('')}</select>`;
            $(this).replaceWith(select);
            return;
        }

        if(field === 'paper_size'){
            const opts = ['', 'A1','A2','A3','A4'];
            const select = `<select class="form-control edit-input" data-field="paper_size">${opts.map(o=>`<option value="${o}" ${o===value? 'selected':''}>${o? o.replace('_',' ') : 'Select'}</option>`).join('')}</select>`;
            $(this).replaceWith(select);
            return;
        }

        if(field === 'orientation'){
            const opts = ['', 'Portrait','Landscape'];
            const select = `<select class="form-control edit-input" data-field="orientation">${opts.map(o=>`<option value="${o}" ${o===value? 'selected':''}>${o? o.replace('_',' ') : 'Select'}</option>`).join('')}</select>`;
            $(this).replaceWith(select);
            return;
        }


        $(this).replaceWith(`<input type="text" class="form-control edit-input" data-field="${field}" value="${value}">`);
    });

    row.find(".edit-form").addClass("d-none"); // Hide Edit button
    row.find(".save-form").removeClass("d-none"); // Show Save button
});

$(document).on("click", ".save-form", function () {
    var row = $(this).closest("tr");
    var formId = row.attr("data-form-id");
    var stateId = row.attr("data-state-id");
    var oldFormPrefix = row.attr("data-form-prefix"); // Get old form prefix (unchanged)

    var updatedData = {
        id: formId,
        state_id: stateId,
        form_name: row.find(".edit-input[data-field='form_name']").val().trim(),
        form_prefix: oldFormPrefix, // ✅ Keep form_prefix unchanged
        html_form_name: row.find(".edit-input[data-field='html_form_name']").val().trim(),
        directory_name: row.find(".edit-input[data-field='directory_name']").val().trim(),
        view_file_name: row.find(".edit-input[data-field='view_file_name']").val().trim(),
        function_url_name: row.find(".edit-input[data-field='function_url_name']").val().trim(),
    bulkss3pdfsave_functions: row.find(".edit-input[data-field='bulkss3pdfsave_functions']").val().trim(),
    occurrence: row.find(".edit-input[data-field='occurrence']").val(),
     paper_size: row.find(".edit-input[data-field='paper_size']").val(),
     orientation: row.find(".edit-input[data-field='orientation']").val(),
        _token: "{{ csrf_token() }}",
    };

    console.log("🔍 Data Sent to Server:", updatedData);

    $.ajax({
        url: "{{ route('statewise-form.storeOrUpdate') }}",
        type: "POST",
        data: updatedData,
        success: function (response) {
            console.log("✅ Update Success!", response);
            if(window.SwalHelpers){ SwalHelpers.success(response.message); } else { Swal.fire("Updated!", response.message, "success"); }

            // Convert inputs back to text
            row.find(".edit-input").each(function () {
                var value = $(this).val();
                var fieldName = $(this).data("field");
                $(this).replaceWith(`<span class="editable-text" data-field="${fieldName}">${value}</span>`);
            });

            row.find(".edit-form").removeClass("d-none"); // Show Edit button
            row.find(".save-form").addClass("d-none"); // Hide Save button
        },
        error: function (xhr) {
            console.error("❌ Update Error:", xhr.responseText);
            if(window.SwalHelpers){ SwalHelpers.error(xhr.responseText); } else { Swal.fire("Error!", xhr.responseText, "error"); }
        },
    });
});


</script>


