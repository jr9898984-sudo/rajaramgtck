$(document).ready(function () {
    // Fetch the pre-selected pincode value
    var preSelectedPincode = $("#pincode").data('pre-selected')?.toString().trim();
    var preSelectedState = $("select[name='StateSelect']").data('pre-selected-state');
    var preSelectedCity = $("select[name='CitySelect']").data('pre-selected-city');
    // If state and city are already available, preselect them
    if (preSelectedState && preSelectedCity) {
        $("select[name='StateSelect']")
            .html(`<option value="${preSelectedState}" selected>${preSelectedState}</option>`)
            .prop('disabled', false);

        $("select[name='CitySelect']")
            .html(`<option value="${preSelectedCity}" selected>${preSelectedCity}</option>`)
            .prop('disabled', false);
    } else if (preSelectedPincode && preSelectedPincode.length === 6 && /^\d+$/.test(preSelectedPincode)) {
        // Trigger API call for valid pre-selected pincode
        fetchPincodeDetails(preSelectedPincode);
    }

    // Handle blur event for user-entered pincode
    $("#pincode").on('blur', function () {
        var pincode = $(this).val().trim();
        fetchPincodeDetails(pincode);
    });

    function fetchPincodeDetails(pincode) {
        // Validate the pincode
        if (pincode.length === 6 && /^\d+$/.test(pincode)) {
            $.ajax({
                url: `https://api.postalpincode.in/pincode/${pincode}`,
                type: "GET",
                success: function (data) {
                    if (data[0].Status === "Success") {
                        var postOffices = data[0].PostOffice;

                        if (postOffices.length > 0) {
                            var state = postOffices[0].State;
                            var city = postOffices[0].District;

                            // Update the dropdowns
                            $("select[name='StateSelect']")
                                .html(`<option value="${state}" selected>${state}</option>`)
                                .prop('disabled', false);
                            $("select[name='CitySelect']")
                                .html(`<option value="${city}" selected>${city}</option>`)
                                .prop('disabled', false);
                        } else {
                            showError("No data found for the given Pincode.");
                        }
                    } else {
                        showError("Invalid Pincode. Please try again.");
                    }
                },
                error: function () {
                    showError("Error fetching data from the API.");
                }
            });
        } else {
            showError("Please enter a valid 6-digit Pincode.");
        }
    }

    function showError(message) {
        console.log("Error:", message);
        $('#errorContainer').html(`<span class="text-danger">${message}</span>`);
        $("select[name='StateSelect']").html('<option value="">Select State Name</option>').prop('disabled', true);
        $("select[name='CitySelect']").html('<option value="">Select City Name</option>').prop('disabled', true);
    }
});
