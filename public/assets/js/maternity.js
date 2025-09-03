// Wait until the DOM is fully loaded
document.addEventListener('DOMContentLoaded', function () {
    const branch = document.getElementById('branch');

    if (branch) {
        branch.addEventListener('change', function () {
            const branchId = this.value; // Get the selected branch ID

            if (branchId) {
                fetch('/get-female-employees-by-branch', {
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

