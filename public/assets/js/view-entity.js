// Enable CSRF token for all AJAX requests
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Toggle visibility of fields based on dropdown selection
function toggleFields(field) {
    let selectElement = document.getElementById(field + '_available');
    let inputField = document.getElementById(field + '_input');
    let fileField = document.getElementById(field + '_file');
    let editButton = document.querySelector(`#${field} ~ .col-md-2 button.btn-dark`);
    let cancelButton = document.querySelector(`#${field} ~ .cancel`);

    if (selectElement.value === 'No') {
        inputField.classList.add('d-none');
        fileField.classList.add('d-none');
    } else {
        inputField.classList.remove('d-none');
        fileField.classList.remove('d-none');
    }

    editButton.classList.remove('d-none');
    cancelButton.classList.add('d-none');
}

// Enable edit mode for a given field
function toggleEditMode(field) {
    let inputField = document.getElementById(field);
    let selectElement = document.getElementById(field + '_available');
    let previewDiv = document.getElementById(field + '_preview');
    let fileUpload = document.getElementById(field + '_upload');
    let parentDiv = inputField.closest('.row');
    let editButton = parentDiv.querySelector('.btn-dark');
    let cancelButton = parentDiv.querySelector('.cancel');
    let updateButton = parentDiv.querySelector('.update-btn');

    inputField.disabled = false;
    selectElement.disabled = false;
    inputField.focus();
    previewDiv.classList.add('d-none');
    fileUpload.classList.remove('d-none');

    editButton.classList.add('d-none');
    cancelButton.classList.remove('d-none');
    updateButton.classList.remove('d-none');
}

// Cancel edit mode and revert fields
function cancelEdit(field) {
    let inputField = document.getElementById(field);
    let selectElement = document.getElementById(field + '_available');
    let previewDiv = document.getElementById(field + '_preview');
    let fileUpload = document.getElementById(field + '_upload');
    let parentDiv = inputField.closest('.row');
    let editButton = parentDiv.querySelector('.btn-dark');
    let cancelButton = parentDiv.querySelector('.cancel');
    let updateButton = parentDiv.querySelector('.update-btn');

    inputField.disabled = true;
    selectElement.disabled = true;
    previewDiv.classList.remove('d-none');
    fileUpload.classList.add('d-none');

    cancelButton.classList.add('d-none');
    updateButton.classList.add('d-none');
    editButton.classList.remove('d-none');
}

// Trigger AJAX form submission when update button is clicked
function updateField(field) {
    let parentDiv = document.getElementById(field).closest('.row');
    let form = $(parentDiv).closest('form');

    if (form.length) {
        form.trigger('submit');
    } else {
        alert("Form not found!");
    }
}

// Handle incorporation edit
function toggleIncorEditMode() {
    document.getElementById("incorporation_date").removeAttribute("disabled");
    document.getElementById("incorp_file_upload").classList.remove("d-none");
    document.getElementById("incorp_file_preview").classList.add("d-none");
    document.getElementById("incorp_file_label").classList.add("d-none");

    document.getElementById("incorp_cancel_btn").classList.remove("d-none");
    document.getElementById("incorp_update_btn").classList.remove("d-none");
    document.getElementById("incorp_edit_btn").classList.add("d-none");
}

function cancelIncorEdit() {
    document.getElementById("incorporation_date").setAttribute("disabled", true);
    document.getElementById("incorp_file_upload").classList.add("d-none");
    document.getElementById("incorp_file_preview").classList.remove("d-none");
    document.getElementById("incorp_file_label").classList.remove("d-none");

    document.getElementById("incorp_cancel_btn").classList.add("d-none");
    document.getElementById("incorp_update_btn").classList.add("d-none");
    document.getElementById("incorp_edit_btn").classList.remove("d-none");
}

// Sync select dropdown values to hidden inputs before form submit
document.getElementById("companyEntityForm").addEventListener("submit", function () {
    document.querySelectorAll("select.doc-status").forEach((select) => {
        let hiddenInput = document.getElementById(select.name.replace("_select", "_hidden"));
        if (hiddenInput) {
            hiddenInput.value = select.value;
        }
    });
});

$(document).ready(function () {
    $('#companyEntityForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: '/viewentityupdate',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            cache: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message || "Updated successfully.",
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload(); // Reload the page
                    }
                });
            },
            error: function (xhr) {
                console.error("Error response:", xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Error occurred. Check console.',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
});