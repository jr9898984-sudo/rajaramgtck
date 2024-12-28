
$(document).ready(function() {
    // Add validation before form submission
    $('#leavemanageForm').on('submit', function(e) {
        e.preventDefault(); // Prevent the default form submission

        // Flag to track if all required fields are filled
        let isValid = true;

        // List of field IDs to check for validation
        const requiredFields = ['leave_type'];

        // Loop through each field to check if it's required and filled
        requiredFields.forEach(function(field) {
            const fieldElement = $(`#${field}`);
            const errorElement = $(`#${field}_error`); // Assuming error elements have '_error' suffix

            if (fieldElement.prop('required') && fieldElement.val().trim() === '') {
                // If the field is required and empty, add an error message below the field
                fieldElement.addClass('is-invalid');
                if (errorElement.length) {
                    errorElement.text('This field is required').show();
                } else {
                }
                isValid = false;
            } else {
                // Remove the error class and hide the error message if the field is valid
                fieldElement.removeClass('is-invalid');
                if (errorElement.length) {
                    errorElement.hide();
                }
            }
        });

        // If all fields are valid, submit the form
        if (isValid) {
            $('#leavemanageForm').off('submit').submit(); // Remove the event listener and submit the form
        }
    });
});

function deleteleavemanage(leaveId, leaveTypename) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate the deleteleavemanage  for "<span style="color: red;">${leaveId}</span>" under the Leavemanage "<span style="color: red;">${leaveTypename}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                 window.location.href = `${deleteleavemanageUrl}/${leaveId}`;


                
            }
        });
    }