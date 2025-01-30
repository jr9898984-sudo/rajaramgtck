$(document).ready(function () {
    // Fetch the pre-selected pincode, state, and city values
    const preSelectedPincode = $("#pincode").data("pre-selected")?.toString().trim();
    const preSelectedState = $("select[name='StateSelect']").data("pre-selected-state");
    const preSelectedCity = $("select[name='CitySelect']").data("pre-selected-city");

    // Pre-select state and city if already available
    if (preSelectedState && preSelectedCity) {
        updateDropdowns(preSelectedState, preSelectedCity);
    } else if (preSelectedPincode && validatePincode(preSelectedPincode)) {
        fetchPincodeDetails(preSelectedPincode);
    }

    // Handle blur event for user-entered pincode
    $("#pincode").on("blur", function () {
        const pincode = $(this).val().trim();
        if (validatePincode(pincode)) {
            fetchPincodeDetails(pincode);
        } else {
            showError("Please enter a valid 6-digit Pincode.");
        }
    });

    // Validate Pincode
    function validatePincode(pincode) {
        return pincode.length === 6 && /^\d+$/.test(pincode);
    }

    // Fetch state and city details based on pincode
    function fetchPincodeDetails(pincode) {
        showLoading();
        $.ajax({
            url: `https://api.postalpincode.in/pincode/${pincode}`,
            type: "GET",
            success: function (data) {
                if (data[0]?.Status === "Success") {
                    const postOffices = data[0].PostOffice;

                    if (postOffices.length > 0) {
                        const state = postOffices[0].State;
                        const city = postOffices[0].District;

                        updateDropdowns(state, city);
                    } else {
                        showError("No data found for the given Pincode.");
                    }
                } else {
                    showError("Invalid Pincode. Please try again.");
                }
            },
            error: function () {
                showError("Error fetching data from the API.");
            },
            complete: function () {
                hideLoading();
            }
        });
    }

    // Update state and city dropdowns
    function updateDropdowns(state, city) {
        $("select[name='StateSelect']")
            .html(`<option value="${state}" selected>${state}</option>`)
            .prop("disabled", false);

        $("select[name='CitySelect']")
            .html(`<option value="${city}" selected>${city}</option>`)
            .prop("disabled", false);

        clearError();
    }

    // Show loading indicator
    function showLoading() {
        $("#loadingIndicator").show(); // Assume a loading element exists
        $("select[name='StateSelect'], select[name='CitySelect']").prop("disabled", true);
    }

    // Hide loading indicator
    function hideLoading() {
        $("#loadingIndicator").hide();
    }

    // Show error message
    function showError(message) {
        console.error("Error:", message);
        $("#errorContainer").html(`<span class="text-danger">${message}</span>`);
        $("select[name='StateSelect'], select[name='CitySelect']")
            .html('<option value="">Select an option</option>')
            .prop("disabled", true);
    }

    // Clear error message
    function clearError() {
        $("#errorContainer").html("");
    }
});




$(document).ready(function () {
    // Fetch the pre-selected pincode, state, and city values
    const preSelectedPincode = $("#Secondpincode").data("pre-selected")?.toString().trim();
    const preSelectedState = $("select[name='SecondStateSelect']").data("pre-selected-state");
    const preSelectedCity = $("select[name='SecondCitySelect']").data("pre-selected-city");

    // Pre-select state and city if already available
    if (preSelectedState && preSelectedCity) {
        updateDropdowns(preSelectedState, preSelectedCity);
    } else if (preSelectedPincode && validatePincode(preSelectedPincode)) {
        fetchPincodeDetails(preSelectedPincode);
    }

    // Handle blur event for user-entered pincode
    $("#Secondpincode").on("blur", function () {
        const pincode = $(this).val().trim();
        if (validatePincode(pincode)) {
            fetchPincodeDetails(pincode);
        } else {
            showError("Please enter a valid 6-digit Pincode.");
        }
    });

    // Validate Pincode
    function validatePincode(pincode) {
        return pincode.length === 6 && /^\d+$/.test(pincode);
    }

    // Fetch state and city details based on pincode
    function fetchPincodeDetails(pincode) {
        showLoading();
        $.ajax({
            url: `https://api.postalpincode.in/pincode/${pincode}`,
            type: "GET",
            success: function (data) {
                if (data[0]?.Status === "Success") {
                    const postOffices = data[0].PostOffice;

                    if (postOffices.length > 0) {
                        const state = postOffices[0].State;
                        const city = postOffices[0].District;

                        updateDropdowns(state, city);
                    } else {
                        showError("No data found for the given Pincode.");
                    }
                } else {
                    showError("Invalid Pincode. Please try again.");
                }
            },
            error: function () {
                showError("Error fetching data from the API.");
            },
            complete: function () {
                hideLoading();
            }
        });
    }

    // Update state and city dropdowns
    function updateDropdowns(state, city) {
        $("select[name='SecondStateSelect']")
            .html(`<option value="${state}" selected>${state}</option>`)
            .prop("disabled", false);

        $("select[name='SecondCitySelect']")
            .html(`<option value="${city}" selected>${city}</option>`)
            .prop("disabled", false);

        clearError();
    }

    // Show loading indicator
    function showLoading() {
        $("#loadingIndicator").show(); // Assume a loading element exists
        $("select[name='SecondStateSelect'], select[name='SecondStateSelect']").prop("disabled", true);
    }

    // Hide loading indicator
    function hideLoading() {
        $("#loadingIndicator").hide();
    }

    // Show error message
    function showError(message) {
        console.error("Error:", message);
        $("#errorContainer").html(`<span class="text-danger">${message}</span>`);
        $("select[name='SecondCitySelect'], select[name='SecondCitySelect']")
            .html('<option value="">Select an option</option>')
            .prop("disabled", true);
    }

    // Clear error message
    function clearError() {
        $("#errorContainer").html("");
    }
});



$(document).ready(function () {
    // Fetch the pre-selected pincode, state, and city values
    const preSelectedPincode = $("#exppincode").data("pre-selected")?.toString().trim();
    const preSelectedState = $("select[name='ExpStateSelect']").data("pre-selected-state");
    const preSelectedCity = $("select[name='ExpCitySelect']").data("pre-selected-city");

    // Pre-select state and city if already available
    if (preSelectedState && preSelectedCity) {
        updateDropdowns(preSelectedState, preSelectedCity);
    } else if (preSelectedPincode && validatePincode(preSelectedPincode)) {
        fetchPincodeDetails(preSelectedPincode);
    }

    // Handle blur event for user-entered pincode
    $("#exppincode").on("blur", function () {
        const pincode = $(this).val().trim();
        if (validatePincode(pincode)) {
            fetchPincodeDetails(pincode);
        } else {
            showError("Please enter a valid 6-digit Pincode.");
        }
    });

    // Validate Pincode
    function validatePincode(pincode) {
        return pincode.length === 6 && /^\d+$/.test(pincode);
    }

    // Fetch state and city details based on pincode
    function fetchPincodeDetails(pincode) {
        showLoading();
        $.ajax({
            url: `https://api.postalpincode.in/pincode/${pincode}`,
            type: "GET",
            success: function (data) {
                if (data[0]?.Status === "Success") {
                    const postOffices = data[0].PostOffice;

                    if (postOffices.length > 0) {
                        const state = postOffices[0].State;
                        const city = postOffices[0].District;

                        updateDropdowns(state, city);
                    } else {
                        showError("No data found for the given Pincode.");
                    }
                } else {
                    showError("Invalid Pincode. Please try again.");
                }
            },
            error: function () {
                showError("Error fetching data from the API.");
            },
            complete: function () {
                hideLoading();
            }
        });
    }

    // Update state and city dropdowns
    function updateDropdowns(state, city) {
        $("select[name='ExpStateSelect']")
            .html(`<option value="${state}" selected>${state}</option>`)
            .prop("disabled", false);

        $("select[name='ExpCitySelect']")
            .html(`<option value="${city}" selected>${city}</option>`)
            .prop("disabled", false);

        clearError();
    }

    // Show loading indicator
    function showLoading() {
        $("#loadingIndicator").show(); // Assume a loading element exists
        $("select[name='ExpStateSelect'], select[name='ExpStateSelect']").prop("disabled", true);
    }

    // Hide loading indicator
    function hideLoading() {
        $("#loadingIndicator").hide();
    }

    // Show error message
    function showError(message) {
        console.error("Error:", message);
        $("#errorContainer").html(`<span class="text-danger">${message}</span>`);
        $("select[name='ExpCitySelect'], select[name='ExpCitySelect']")
            .html('<option value="">Select an option</option>')
            .prop("disabled", true);
    }

    // Clear error message
    function clearError() {
        $("#errorContainer").html("");
    }
});
