<!-- Modal -->
<div class="modal fade" id="formsModal" tabindex="-1" aria-labelledby="formsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl w-100" style="max-width: 1300px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formsModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 id="modalStateName"></h6>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>SI No</th>
                            <th>Form Names</th>
                            <th>Form Prefix</th>
                            <th>HTML Form Name</th>
                            <th>Directory Name</th>
                            <th>View File Name</th>
                            <th>Function URL Name</th>
                            <th>Bulk pdf save function</th>
                            <th>Occurrence</th>
                            <th>Paper Size</th>
                            <th>Orientation</th>

                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="formsList">
                        <!-- Forms will be inserted dynamically here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>



<script>
    var deleteStatewiseFormsUrl = "{{ url('/delete-statewise') }}";
    // Helper to inject occurrence select when editing
    function buildOccurrenceSelect(current){
        const opts = ['', 'monthly','quarterly','half_yearly','yearly'];
        return `<select class="form-control edit-input" data-field="occurrence">${opts.map(o=>`<option value="${o}" ${o===current? 'selected':''}>${o? o.replace('_',' ') : 'Select'}</option>`).join('')}</select>`;
    }
    function deletestatewiseforms(sId,formName) {
    Swal.fire({
        title: 'Are you sure?',
        html: `Do you really want to deactivate this form "<span style="color:red;">${formName}</span>"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, deactivate it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `${deleteStatewiseFormsUrl}/${sId}`, // ✅ Use the correct Laravel route
                type: "GET", // Adjust if using POST
                success: function(response) {
                    Swal.fire({
                        title: 'Deactivated!',
                        text: 'The Statewise form has been deactivated.',
                        icon: 'success',
                        timer: 2000, // Auto-close after 2 seconds
                        showConfirmButton: false
                    });

                    // ✅ Remove the row from the table without reloading
                    $(`.delete-form[data-form-id="${sId}"]`).closest("tr").fadeOut();
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Something went wrong. Please try again.',
                        icon: 'error'
                    });
                    console.error("Delete Error:", xhr.responseText);
                }
            });
        }
    });
}

    </script>
