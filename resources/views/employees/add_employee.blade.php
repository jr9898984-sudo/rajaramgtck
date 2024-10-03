<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <!-- Primary Details Card -->
                <div class="card bg-secondary" id="primaryDetailsCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Bank Details</h4>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="primaryDetailsForm">
                                <!-- CSRF Token -->
                                @csrf

                                <div class="row">
                                   
                                    <div class="form-group col-md-4">
                                        <label class="required" for="Bank Name">Bank Name :</label>
                                        <input type="text" class="form-control" id="Bank Name" name="Bank Name" placeholder="Bank Name" required>
                                    </div>

                                   
                                    <div class="form-group col-md-4">
                                        <label class="required" for="Account Holder Name">Account Holder Name:</label>
                                        <input type="text" class="form-control" id="Account Holder Name" name="Account Holder Name" placeholder="Account Holder Name" required>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="Bank Account">Bank Account:</label>
                                        <input type="text" class="form-control" id="Bank Account" name="Bank Account" placeholder="Bank Account">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="required" for="IFSC Code">IFSC Code:</label>
                                        <input type="text" class="form-control" id="last_name" name="IFSC Code" placeholder="IFSC Code" required>
                                    </div>

                                  

                                 
                            </form>
                        </div>
                    </div>
                </div>

                

<!-- JavaScript for section navigation -->
<script>
$(document).ready(function () {
    // When "Save & Next" is clicked, hide the Primary Details form and show the Address Details form
    $('#saveNextBtn').click(function () {
        $('#primaryDetailsCard').hide(); // Hide Primary Details card
        $('#addressDetailsCard').show();  // Show Address Details card
    });

    // When "Save & Next" is clicked on Address Details, hide Address Details and show Contact Details
    $('#addressSaveNextBtn').click(function () {
        $('#addressDetailsCard').hide(); // Hide Address Details card
        $('#contactDetailsCard').show();  // Show Contact Details card
    });

    // When "Back" is clicked on Contact Details, hide Contact Details and show Address Details
    $('#contactBackBtn').click(function () {
        $('#contactDetailsCard').hide(); // Hide Contact Details card
        $('#addressDetailsCard').show();  // Show Address Details card
    });

    // When "Back" is clicked, hide Address Details and show Primary Details
    $('#backBtn').click(function () {
        $('#addressDetailsCard').hide();  // Hide Address Details card
        $('#primaryDetailsCard').show();  // Show Primary Details card
    });

    // Clicking on Primary Details in the breadcrumb returns to the Primary Details form
    $('#primaryDetailsLink').click(function () {
        $('#addressDetailsCard').hide();  // Hide Address Details card
        $('#contactDetailsCard').hide();  // Hide Contact Details card
        $('#primaryDetailsCard').show();  // Show Primary Details card
    });

    // Clicking on Primary Details in the Contact breadcrumb returns to the Primary Details form
    $('#primaryDetailsLinkContact').click(function () {
        $('#addressDetailsCard').hide();  // Hide Address Details card
        $('#contactDetailsCard').hide();  // Hide Contact Details card
        $('#primaryDetailsCard').show();  // Show Primary Details card
    });
});
</script>
