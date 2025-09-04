// Wait until the DOM is fully loaded
document.addEventListener('DOMContentLoaded', function () {
    const branchSelect = document.getElementById('branchSelect');

    if (branchSelect) {
        branchSelect.addEventListener('change', function () {
            const branchId = this.value; // Get the selected branch ID
             const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');


            if (branchId) {
                fetch('/get-employees-by-branch', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ branch_id: branchId })
                })
                .then(response => response.json())
                .then(data => {
                    const employeeDropdown = document.getElementById('employee_id');
                    employeeDropdown.innerHTML = '<option value="">Select Employee ID</option>'; // Reset dropdown

                    if (data.error) {
                        console.error(data.error); // Log error if any
                        return;
                    }

                    // Populate the dropdown with employee data
                    data.forEach(employee => {
                        if (employee.employee_personal_idid && employee.employee_id) {
                            employeeDropdown.innerHTML += `<option value="${employee.employee_personal_id}">${employee.employee_id}</option>`;
                        }
                    });

                    employeeDropdown.disabled = false; // Enable the dropdown
                })
                .catch(error => {
                    console.error('Error:', error); // Log errors
                });
            } else {
                const employeeDropdown = document.getElementById('employee_id');
                employeeDropdown.innerHTML = '<option value="">Select Employee ID</option>';
                employeeDropdown.disabled = true; // Disable the dropdown
            }
        });
    } 
});


function deleteAttendence(attendenceId, employeeId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate the attendence record for "<span style="color: red;">${employeeId}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `/delete-attendence-record/${attendenceId}`;


                
            }
        });
    }