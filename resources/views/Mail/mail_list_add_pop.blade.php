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
                <meta name="csrf-token" content="{{ csrf_token() }}">
                    @csrf

                    <div class="row">
                        <!-- State Dropdown -->
                        <div class="form-floating col-md-6 mb-3">
                            <select class="form-select" id="state_id" name="state_id">
                                <option value="" {{ empty($selectedStateId) ? 'selected' : '' }}>Select State</option>
                                <option value="0" {{ isset($selectedStateId) && $selectedStateId == 0 ? 'selected' : '' }}>All</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}" {{ isset($selectedStateId) && $selectedStateId == $state->id ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="state_id" class="ps-4">Select State <span class="text-danger">*</span></label>
                        </div>

                      
                        <!-- Email Input -->
                        <div class="form-floating col-md-6">
                            <input type="text" id="from_address" name="from_address" class="form-control" placeholder="Enter from address">
                            <label for="from_address" class="ps-4">From Address <span class="text-danger">*</span></label>
                        </div>

                        <div class="form-floating col-md-6 mb-3">
                            <input type="text" id="sending_mail" name="sending_mail" class="form-control" placeholder="Enter to address">
                            <label for="sending_mail" class="ps-4">To Address <span class="text-danger">*</span></label>
                        </div>
                       
                        <div class="form-floating col-md-6 mb-3">
                            <input type="text" id="subject" name="subject" class="form-control" placeholder="Enter subject">
                            <label for="subject" class="ps-4">Subject <span class="text-danger">*</span></label>
                        </div>

                        <div class="form-floating col-md-12 mb-3">
                            <div id="summernote" style="height: 300px;"></div>
                            <input type="hidden" id="body" name="body">  <!-- Use the correct ID for submission -->
                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>

                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ url('mail-list') }}'">
                    Close
                </button>
            </div>


        </div>
    </div>
</div>

<style>
    /* Override Bootstrap's floating label `::after` to remove white space */
    .form-floating label::after {
        background-color: transparent !important; /* Removes white overlay */
    }
</style>



<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
   document.addEventListener("DOMContentLoaded", function () {
    let addMailButton = document.getElementById("uploadFileButton"); // Ensure you have an "Add Mail" button
    let summernoteInitialized = false; // Track if Summernote is initialized

    if (addMailButton) {
        addMailButton.addEventListener("click", function () {
            if (!summernoteInitialized) {
                $('#summernote').summernote({
                    placeholder: 'Description',
                    tabsize: 2,
                    height: 120,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', []]
                    ],
                    callbacks: {
                        onChange: function (contents, $editable) {
                            $('#body').val(contents);  // Update hidden input correctly
                        }
                    }
                });

                $('.note-btn[data-toggle="dropdown"]').each(function () {
                    $(this).attr('data-bs-toggle', 'dropdown').removeAttr('data-toggle');
                });

                summernoteInitialized = true; // Ensure it initializes only once
            }
        });
    }
});

</script>

<!-- Bootstrap JS -->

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