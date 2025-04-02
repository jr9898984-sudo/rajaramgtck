
    // Function to toggle visibility of fields based on dropdown selection
    function toggleFields(field) {
        let selectElement = document.getElementById(field + '_available');
        let inputField = document.getElementById(field + '_input');
        let fileField = document.getElementById(field + '_file');
        let editButton = document.querySelector(`#${field} ~ .col-md-2 button.btn-dark`);
        let cancelButton = document.querySelector(`#${field} ~ .cancel`);

        // Check if "No" is selected
        if (selectElement.value === 'No') {
            // Hide input field and file preview when "No" is selected
            inputField.classList.add('d-none');
            fileField.classList.add('d-none');
        } else {
            // Show input field and file preview when "Yes" is selected
            inputField.classList.remove('d-none');
            fileField.classList.remove('d-none');
        }

        // Enable "Edit" button even when "No" is selected
        editButton.classList.remove('d-none');
        cancelButton.classList.add('d-none');  // Hide Cancel button initially
    }

    // Function to toggle Edit mode (Enabling fields)
    function toggleEditMode(field) {
        let inputField = document.getElementById(field);
        let selectElement = document.getElementById(field + '_available');
        let previewDiv = document.getElementById(field + '_preview');
        let fileUpload = document.getElementById(field + '_upload');
        let parentDiv = inputField.closest('.row'); // Get the parent row
        let editButton = parentDiv.querySelector('.btn-dark');
        let cancelButton = parentDiv.querySelector('.cancel');

        // When Edit button is clicked, enable input fields, dropdowns, and file input
        if (inputField.disabled) {
            inputField.disabled = false; // Enable the input field
            selectElement.disabled = false; // Enable dropdown (Yes/No)
            inputField.focus(); // Focus on the input field for editing
            previewDiv.classList.add('d-none'); // Hide image preview
            fileUpload.classList.remove('d-none'); // Show file input
            editButton.classList.add('d-none'); // Hide Edit button
            cancelButton.classList.remove('d-none'); // Show Cancel button
        }
    }

    // Function to cancel editing and revert changes (Disabling fields)
    function cancelEdit(field) {
        let inputField = document.getElementById(field);
        let selectElement = document.getElementById(field + '_available');
        let previewDiv = document.getElementById(field + '_preview');
        let fileUpload = document.getElementById(field + '_upload');
        let parentDiv = inputField.closest('.row'); // Get the parent row
        let editButton = parentDiv.querySelector('.btn-dark');
        let cancelButton = parentDiv.querySelector('.cancel');

        // Revert to initial state: disable input fields and dropdowns, hide file upload, and show preview
        inputField.disabled = true; // Disable the input field
        selectElement.disabled = true; // Disable dropdown (Yes/No)
        previewDiv.classList.remove('d-none'); // Show image preview again
        fileUpload.classList.add('d-none'); // Hide file input
        cancelButton.classList.add('d-none'); // Hide Cancel button
        editButton.classList.remove('d-none'); // Show Edit button
    }


    document.getElementById("companyEntityForm").addEventListener("submit", function () {
        document.querySelectorAll("select.doc-status").forEach((select) => {
            let hiddenInput = document.getElementById(select.name.replace("_select", "_hidden"));
            if (hiddenInput) {
                hiddenInput.value = select.value; // Set hidden input value before submission
            }
        });
    });


function toggleIncorEditMode() {
    document.getElementById("incorporation_date").removeAttribute("disabled");

    // Show file upload input and hide file preview & label
    document.getElementById("incorp_file_upload").classList.remove("d-none");
    document.getElementById("incorp_file_preview").classList.add("d-none");
    document.getElementById("incorp_file_label").classList.add("d-none");

    // Show cancel button, hide edit button
    document.getElementById("incorp_cancel_btn").classList.remove("d-none");
    document.getElementById("incorp_edit_btn").classList.add("d-none");
}

function cancelIncorEdit() {
    document.getElementById("incorporation_date").setAttribute("disabled", true);

    // Hide file upload input and show file preview & label
    document.getElementById("incorp_file_upload").classList.add("d-none");
    document.getElementById("incorp_file_preview").classList.remove("d-none");
    document.getElementById("incorp_file_label").classList.remove("d-none");

    // Hide cancel button, show edit button
    document.getElementById("incorp_cancel_btn").classList.add("d-none");
    document.getElementById("incorp_edit_btn").classList.remove("d-none");
}

