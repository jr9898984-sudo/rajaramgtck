<!-- Modal for adding/editing director information -->
<div class="modal fade" id="editDirectorModal" tabindex="-1" role="dialog" aria-labelledby="editDirectorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDirectorModalLabel">Edit Directors</h5>
                <button type="button" class="btn btn-dark" data-dismiss="modal">  <span aria-hidden="true">&times;</span></button>

                  
               
            </div>
            <div class="modal-body">
                <!-- Form for adding/editing director -->
                <form action="" method="POST" id="directorForm" novalidate>
                    @csrf
                    <input type="hidden" id="director_id" name="director_id">
                    <input type="hidden" id="company_entity_id" name="company_entity_id">

                    <!-- Table for displaying director details -->
                    <table class="table table-bordered">
                        <thead>
                            <tr class = "bg-secondary">
                                <th>S.No</th>
                                <th>Director Name</th>
                                <th colspan="2" style="text-align: center;">Action</th>
                                </tr>
                        </thead>
                        <tbody>
                            <!-- Directors will be dynamically inserted here -->
                        </tbody>
                    </table>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
$(document).on('click', '.edit-director', function(event) {
    event.preventDefault(); // Prevent the page from refreshing

    var directorId = $(this).data('director-id'); // Get the Director ID
    var directorKey = $(this).data('director-key'); // Get the Director Key (ID or other unique identifier)
    var directorName = $(this).data('director-name'); // Get the Director Name from button data

    // Trigger SweetAlert for editing
    Swal.fire({
    title: 'Edit Director Details - ' + directorKey,  // Append directorKey to the title
    html: `
        <div style="text-align: left;">
            <label for="director_name">Director Name:</label>
            <input type="text" id="director_name" class="swal2-input" value="${directorName}" placeholder="Enter Director Name">
            
            <label for="joining_date">Director Joining Date:</label>
            <input type="date" id="joining_date" class="swal2-input">
        </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Save',
    cancelButtonText: 'Cancel',
    preConfirm: () => {
        const directorName = document.getElementById('director_name').value;
        const joiningDate = document.getElementById('joining_date').value;

        // Validate input fields
        if (![directorName, joiningDate].every(Boolean)) {
            Swal.showValidationMessage('Both fields are required.');

            // Custom CSS to adjust the validation message size
            const validationMessage = document.querySelector('.swal2-validation-message');
            validationMessage.style.fontSize = '14px';  // Adjust font size
            validationMessage.style.padding = '10px';  // Adjust padding
            validationMessage.style.maxWidth = '400px';  // Adjust max width
            validationMessage.style.textAlign = 'right';  // Center-align the text
            validationMessage.style.marginLeft = '40px';  // Adjust margin-left as needed

            return false;
        }

        return { directorName, joiningDate, directorKey };
    }
}).then((result) => {
        if (result.isConfirmed) {
            const { directorName, joiningDate, directorKey } = result.value;

            // Show the "form filling" (loading) alert
            Swal.fire({
                title: 'Please wait...',
                text: 'Saving your details, please wait.',
                showConfirmButton: false,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading(); // Show loading spinner
                }
            });

            // AJAX request to update the director details
            $.ajax({
                url: '/update-director/' + directorId, // Ensure this URL is correct
                method: 'POST',
                data: {
                    director_name: directorName,
                    joining_date: joiningDate,
                    _token: $('meta[name="csrf-token"]').attr('content'), // Add CSRF token
                    director_key: directorKey // Sending the director key if necessary for backend logic
                },
                success: function(response) {
                    // After successful update, close the loading alert and show success message
                    Swal.close(); // Close the loading alert
                    Swal.fire('Success', 'Director details updated successfully', 'success').then(() => {
                        // Update director details in the table without reloading
                        var row = $('tr').find('.edit-director[data-director-id="'+directorId+'"]').closest('tr');
                        row.find('td').eq(1).text(directorName);  // Update Director Name in the table
                        row.find('td').eq(2).text(joiningDate); // Update Joining Date in the table
                    });
                },
                error: function(error) {
                    Swal.close(); // Close the loading alert
                    Swal.fire('Error', 'Failed to update director details', 'error');
                }
            });
        }
    });
});
</script>
