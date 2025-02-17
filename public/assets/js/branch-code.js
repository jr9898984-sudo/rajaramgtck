document.addEventListener('DOMContentLoaded', function () {
    const companyBranch = document.getElementById('branch');
    
    if (companyBranch) {
        companyBranch.addEventListener('change', function () {
            const branchId = this.value;
            console.log("Selected Branch ID:", branchId);

            if (branchId) {
                const csrfTokenElement = document.querySelector('meta[name="csrf-token"]');
                if (!csrfTokenElement) {
                    console.error("CSRF Token not found!");
                    return;
                }
                const csrfToken = csrfTokenElement.getAttribute('content');

                // Use FormData (if backend expects multipart/form-data)
                let formData = new FormData();
                formData.append('branch_entity_id', branchId);
                console.log("Sending Data:", { branch_entity_id: branchId });

                fetch('/get-branch-code-by-branch', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log("Response Data:", data);
                    
                    const branchCodeDropdown = document.getElementById('branch_code');
                    branchCodeDropdown.innerHTML = '<option value="">Select Branch Code</option>';

                    if (data.error) {
                        console.error(data.error);
                        return;
                    }

                    data.forEach(branch => {
                        if (branch.branch_prefix) {
                            branchCodeDropdown.innerHTML += `<option value="${branch.branch_prefix}">${branch.branch_prefix}</option>`;
                        }
                    });

                    branchCodeDropdown.disabled = false;
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                });
            } else {
                const branchCodeDropdown = document.getElementById('branch_code');
                branchCodeDropdown.innerHTML = '<option value="">Select Branch Code</option>';
                branchCodeDropdown.disabled = true;
            }
        });
    }
});
