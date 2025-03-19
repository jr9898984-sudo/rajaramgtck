<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Modal for File Upload -->
<div class="modal fade" id="uploadModalmail" tabindex="-1" aria-labelledby="uploadModalmailLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl w-100" style="max-width: 1300px;">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalmailLabel">Mail Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="uploadForm" action="{{ route('mail.storeOrUpdate', ['mail_id' => $mail_id ?? null]) }}" method="POST">
                    @csrf

                    <div class="row">
                        <!-- State Dropdown -->
                                            <!-- State Dropdown -->
                        <div class="col-md-3 mb-3">
                            <label for="state_id" class="form-label">Select State <span class="text-danger">*</span></label>
                            <select class="form-select" id="state_id" name="state_id" onchange="populateCompanyDropdown()">
                                <option value="">Select State</option>
                                <option value="0">All</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}">{{ $state->state_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Company Dropdown -->
                        <div class="col-md-3 mb-3">
                            <label for="company_id" class="form-label">Group Name <span class="text-danger">*</span></label>
                            <select id="company_id" name="company_id" class="form-select" onchange="updateEntityDropdown()">
                                <option value="">Select Group</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->company_id }}">{{ $company->company_name }}</option>
                                @endforeach
                            </select>
                        </div>

                      
                        <!-- Email Input -->
                        <div class="col-md-6 mb-3">
                            <label for="emailInput" class="form-label">Add Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="email" id="emailInput" class="form-control" placeholder="Enter email">
                                <button type="button" class="btn btn-success" onclick="addEmail()">Add</button>
                            </div>
                        </div>

                        <!-- Email List -->
                        <div class="col-md-6 mb-3">
                            <div id="emailList" class="d-flex flex-wrap gap-2"></div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                            <textarea id="subject" name="subject" class="form-control" rows="3" placeholder="Enter subject here..."></textarea>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-primary" onclick="submitForm()">Upload</button>
                    </div>

                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const emailSet = new Set();

    function addEmail() {
        const emailInput = document.getElementById("emailInput");
        const emailList = document.getElementById("emailList");
        const email = emailInput.value.trim();

        if (email === "") {
            alert("Please enter an email address.");
            return;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            alert("Please enter a valid email.");
            return;
        }

        if (emailSet.has(email)) {
            alert("This email is already added.");
            return;
        }

        emailSet.add(email);
        updateEmailList();
        emailInput.value = "";
    }

    function removeEmail(email) {
        emailSet.delete(email);
        updateEmailList();
    }

    function updateEmailList() {
        const emailList = document.getElementById("emailList");
        emailList.innerHTML = "";

        emailSet.forEach(email => {
            const emailDiv = document.createElement("div");
            emailDiv.className = "d-flex align-items-center border p-2 rounded bg-light";
            emailDiv.innerHTML = `
                <span class="me-2">${email}</span>
                <button class="btn btn-sm btn-danger" onclick="removeEmail('${email}')">Remove</button>
            `;
            emailList.appendChild(emailDiv);
        });
    }
    
        function submitForm() {
        const form = document.getElementById("uploadForm");
        let emailInputField = document.getElementById("emailHiddenInput");

        // If input field does not exist, create it
        if (!emailInputField) {
            emailInputField = document.createElement("input");
            emailInputField.type = "hidden";
            emailInputField.id = "emailHiddenInput";
            emailInputField.name = "sending_mail";  // Match the database field name
            form.appendChild(emailInputField);
        }

        // Convert email list to JSON format
        emailInputField.value = JSON.stringify(Array.from(emailSet));

        form.submit();
    }

</script>
