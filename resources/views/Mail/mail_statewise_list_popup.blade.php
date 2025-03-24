<div class="modal fade" id="mailDetailsModal" tabindex="-1" aria-labelledby="mailDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mailDetailsModalLabel">Mail Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>To</th>
                            <th>Subject</th>
                        </tr>
                    </thead>
                    <tbody id="mailDetailsTableBody">
                        <!-- Mail details will be inserted here dynamically -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    document.body.addEventListener("click", function (event) {
        // View Mails List
        if (event.target.classList.contains("view-mails-btn")) {
            let mailsJson = event.target.getAttribute("data-mails");

            if (!mailsJson || mailsJson === "null") {
                console.error(" No mail data found.");
                return;
            }

            let mails;
            try {
                mails = JSON.parse(mailsJson);
            } catch (error) {
                console.error("Error parsing JSON:", error);
                return;
            }

            let modalBody = document.querySelector("#mailDetailsModal .modal-body");
            modalBody.innerHTML = `
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>SI</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Subject</th>
                            <th>Action</th>  
                        </tr>
                    </thead>
                    <tbody id="mailDetailsTableBody"></tbody>
                </table>
            `;

            let tableBody = document.querySelector("#mailDetailsTableBody");

            if (mails.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="5" class="text-center">No mails found</td></tr>`;
                return;
            }

            mails.forEach((mail, index) => {
                tableBody.insertAdjacentHTML('beforeend', `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${mail.from_address ?? 'N/A'}</td>
                        <td>${mail.sending_mail ?? 'N/A'}</td>
                        <td>${mail.subject ?? 'N/A'}</td>
                        <td>
                            <button class="btn btn-primary btn-sm edit-mail-btn"
                                data-mail='${JSON.stringify(mail)}'
                                data-bs-toggle="modal"
                                data-bs-target="#uploadModalmail">
                                Edit
                            </button>
                            <button class="btn btn-danger btn-sm delete-mail-btn"
                                data-mail-id="${mail.mail_id}"
                                data-mail-subject="${mail.subject}">
                                Delete
                            </button>
                        </td>
                    </tr>
                `);
            });
        }

        // Handle Edit Button Click
        if (event.target.classList.contains("edit-mail-btn")) {
            let mailJson = event.target.getAttribute("data-mail");
            let mailData;
            try {
                mailData = JSON.parse(mailJson);
            } catch (error) {
                console.error("Error parsing mail data:", error);
                return;
            }

            console.log("📝 Editing Mail:", mailData);

            //Set Form Field Values
            document.getElementById("from_address").value = mailData.from_address ?? "";
            document.getElementById("sending_mail").value = mailData.sending_mail ?? "";
            document.getElementById("subject").value = mailData.subject ?? "";

            // Set State Dropdown Value Efficiently
            let stateDropdown = document.getElementById("state_id");
            if (stateDropdown) {
                stateDropdown.value = mailData.state_id?.toString() ?? ""; // Direct assignment (no loop needed)

                if (!Array.from(stateDropdown.options).some(opt => opt.value === mailData.state_id?.toString())) {
                    console.warn("⚠️ State ID not found in dropdown:", mailData.state_id);
                }
            } else {
                console.error("State dropdown not found.");
            }

            // Initialize Summernote Correctly
            setTimeout(() => {
                let summernoteElement = $("#summernote");

                if (typeof $.fn.summernote !== "function") {
                    console.error("Summernote is not loaded. Check your script imports.");
                    return;
                }

                if (summernoteElement.length) {
                    if (summernoteElement.hasClass("note-editor")) {
                        summernoteElement.summernote("destroy"); // Destroy only if initialized
                    }

                    summernoteElement.summernote({
                        placeholder: "Enter email content...",
                        tabsize: 2,
                        height: 200,
                        toolbar: [
                            ["style", ["style"]],
                            ["font", ["bold", "underline", "clear"]],
                            ["color", ["color"]],
                            ["para", ["ul", "ol", "paragraph"]],
                            ["table", ["table"]],
                            ["insert", ["link", "picture", "video"]],
                            ["view", []]
                        ],
                        callbacks: {
                            onChange: function (contents) {
                                document.getElementById("body").value = contents;
                            }
                        }
                    });

                    summernoteElement.summernote("code", mailData.body ?? ""); // Set body content correctly
                }
            }, 300); // Reduce timeout for faster execution

            //Update Form Action for Editing
            let uploadForm = document.getElementById("uploadForm");
            if (uploadForm && mailData.mail_id) {
                uploadForm.action = `/mail-store-or-update/${mailData.mail_id}`;
            } else {
                console.warn("⚠️ Mail ID not found. Form action not updated.");
            }
        }
    });
});
</script>
<script>
    setTimeout(() => {
        if (typeof $.fn.summernote !== "function") {
            let script = document.createElement("script");
            script.src = "https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js";
            script.onload = () => console.log("✅ Summernote Loaded Successfully!");
            document.head.appendChild(script);
        }
    }, 1000);

    var deleteMailUrl = "{{ url('/delete-mail') }}"; // Laravel delete route

    document.body.addEventListener("click", function (event) {
    if (event.target.classList.contains("delete-mail-btn")) {
        let mailId = event.target.getAttribute("data-mail-id");
        let mailSubject = event.target.getAttribute("data-mail-subject");

        Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate this mail "<span style="color:red;">${mailSubject}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, deactivate it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `${deleteMailUrl}/${mailId}`,
                    type: "POST", // Keep POST for security
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content') // ✅ Pass CSRF token
                    },
                    success: function(response) {
                        Swal.fire({
                            title: 'Deactivated!',
                            text: 'The mail has been deactivated.',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // ✅ Delay page reload to allow success message display
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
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
});

</script>



