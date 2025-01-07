$(document).ready(function () {
    // Fetch the pre-selected pincode value
    var preSelectedPincode = $("#pincode").data('pre-selected')?.toString().trim();
    // console.log("Pre-selected Pincode:", preSelectedPincode);

    // Trigger API call if pre-selected pincode is valid
    if (preSelectedPincode && preSelectedPincode.length === 6 && /^\d+$/.test(preSelectedPincode)) {
        // console.log("Fetching details for pre-selected Pincode:", preSelectedPincode);
        fetchPincodeDetails(preSelectedPincode);
    }

    // Handle blur event for user-entered pincode
    $("#pincode").on('blur', function () {
        var pincode = $(this).val().trim();
        // console.log("Entered Pincode:", pincode);
        fetchPincodeDetails(pincode);
    });

    function fetchPincodeDetails(pincode) {
        // Validate the pincode
        if (pincode.length === 6 && /^\d+$/.test(pincode)) {
            // console.log("Fetching data for Pincode:", pincode);
            $.ajax({
                url: `https://api.postalpincode.in/pincode/${pincode}`,
                type: "GET",
                success: function (data) {
                    // console.log("API Response:", data);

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

                            // console.log("State:", state, "City:", city);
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

$(document).ready(function () {
    // Fetch the pre-selected pincode value
    var preSelectedPincode = $("#Secondpincode").data('pre-selected')?.toString().trim();
    // console.log("Pre-selected Pincode:", preSelectedPincode);

    // Trigger API call if pre-selected pincode is valid
    if (preSelectedPincode && preSelectedPincode.length === 6 && /^\d+$/.test(preSelectedPincode)) {
        // console.log("Fetching details for pre-selected Pincode:", preSelectedPincode);
        fetchPincodeDetails(preSelectedPincode);
    }

    // Handle blur event for user-entered pincode
    $("#Secondpincode").on('blur', function () {
        var pincode = $(this).val().trim();
        // console.log("Entered Pincode:", pincode);
        fetchPincodeDetails(pincode);
    });

    function fetchPincodeDetails(pincode) {
        // Validate the pincode
        if (pincode.length === 6 && /^\d+$/.test(pincode)) {
            // console.log("Fetching data for Pincode:", pincode);
            $.ajax({
                url: `https://api.postalpincode.in/pincode/${pincode}`,
                type: "GET",
                success: function (data) {
                    // console.log("API Response:", data);

                    if (data[0].Status === "Success") {
                        var postOffices = data[0].PostOffice;

                        if (postOffices.length > 0) {
                            var state = postOffices[0].State;
                            var city = postOffices[0].District;

                            // Update the dropdowns
                            $("select[name='SecondStateSelect']")
                                .html(`<option value="${state}" selected>${state}</option>`)
                                .prop('disabled', false);
                            $("select[name='SecondCitySelect']")
                                .html(`<option value="${city}" selected>${city}</option>`)
                                .prop('disabled', false);

                            // console.log("State:", state, "City:", city);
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
        $("select[name='SecondStateSelect']").html('<option value="">Select State Name</option>').prop('disabled', true);
        $("select[name='SecondCitySelect']").html('<option value="">Select City Name</option>').prop('disabled', true);
    }
});

