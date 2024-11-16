$(document).ready(function () {
    $("#entity_pincode").on('blur', function () {
        var pincode = $(this).val();
    
        if (pincode.length === 6) { // Ensure the pin code is 6 digits
            $.ajax({
                url: `https://api.postalpincode.in/pincode/${pincode}`, // API to get state and city by pin code
                type: "GET",
                success: function (data) {
                    if (data[0].Status === "Success") {
                        var postOffices = data[0].PostOffice;
    
                        if (postOffices.length > 0) {
                            var state = postOffices[0].State; // Assuming all locations have the same state
                            var city = postOffices[0].District; // Using district as city
    
                            console.log('State from Pincode API:', state);
                            console.log('City from Pincode API:', city);
    
                            // Fetch and populate states
                            $.ajax({
                                url: "/get-states", // Endpoint to fetch states
                                type: "GET",
                                success: function (statesData) {
                                    $("#entity_state_id").empty().append('<option value="">Select State</option>');
    
                                    var stateFound = false;
                                    $.each(statesData, function (key, value) {
                                        if (state === value.state_name) {
                                            $("#entity_state_id").append('<option value="' + value.state_id + '" selected>' + value.state_name + '</option>');
                                            stateFound = true;
                                        } else {
                                            $("#entity_state_id").append('<option value="' + value.state_id + '">' + value.state_name + '</option>');
                                        }
                                    });
    
                                    if (stateFound) {
                                        $("#entity_state_id").trigger('change', { city: city }); // Pass city as data to the event
                                    } else {
                                        alert('State from Pincode API not found in the states list.');
                                    }
                                },
                                error: function () {
                                    alert("Error retrieving states. Please try again.");
                                }
                            });
                        }
                    } else {
                        alert("Invalid Pincode or No Data Found!");
                    }
                },
                error: function () {
                    alert("Error retrieving data. Please try again.");
                }
            });
        } else {
            alert("Please enter a valid 6-digit pin code.");
        }
    });
    
    $("#entity_state_id").on('change', function (event, data) {
        var stateId = $(this).val();
        var city = data ? data.city : null; // Retrieve city from event data if available
    
        if (stateId) {
            $.ajax({
                url: `/get-cities/${stateId}`,
                type: "GET",
                success: function (citiesData) {
                    console.log('Cities data:', citiesData);
                    $("#entity_city_id").empty().append('<option value="">Select City</option>');
    
                    if (citiesData.length > 0) {
                        var cityFound = false;
                        $.each(citiesData, function (key, value) {
                            if (city && city === value.city_name) {
                                $("#entity_city_id").append('<option value="' + value.city_id + '" selected>' + value.city_name + '</option>');
                                cityFound = true;
                            } else {
                                $("#entity_city_id").append('<option value="' + value.city_id + '">' + value.city_name + '</option>');
                            }
                        });
    
                        if (!cityFound && city) {
                            alert("City from Pincode API not found in the cities list.");
                        }
                    } else {
                        alert("No cities found for this state.");
                    }
                },
                error: function () {
                    alert("Error retrieving cities. Please try again.");
                }
            });
        }
    });
    

    $("#branch_state_id").change(function () {
        var state_id = $(this).val();
        $("#branch_city_id")
            .empty()
            .append('<option value="">Select a City</option>');
        $.ajax({
            url: "/get-cities?state_id=" + state_id,
            type: "GET",
            success: function (data) {
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        $("#branch_city_id").append(
                            '<option value="' +
                                value.id +
                                '">' +
                                value.city_name +
                                "</option>"
                        );
                    });
                    setCityData();
                }
            }
        });
    });
 // Current Address State Change
 $("#current_state").change(function () {
    var state_id = $(this).val();
    $("#current_city")
        .empty()
        .append('<option value="">Select City</option>');
    $.ajax({
        url: "/get-cities?state_id=" + state_id,
        type: "GET",
        success: function (data) {
            if (data.length > 0) {
                $.each(data, function (key, value) {
                    $("#current_city").append(
                        '<option value="' + value.id + '">' + value.city_name + "</option>"
                    );
                });
            }
        }
    });
});




// Copy address functionality
$("#copyAddress").change(function () {
    const isChecked = $(this).is(":checked");

    // Set or clear permanent address fields based on checkbox state
    const fields = [
        "country",
        "state",
        "city",
        "zip_code",
        "address_line1"
    ];

    fields.forEach(field => {
        const currentField = $("#current_" + field);
        const permanentField = $("#permanent_" + field);

        if (isChecked) {
            permanentField.val(currentField.val()).change(); // Trigger change to load dependent data if necessary
        } else {
            permanentField.val('').change(); // Clear and trigger change
        }
    });
});

// Permanent Address State Change
$("#permanent_state").change(function () {
    const stateId = $(this).val();
    $("#permanent_city").append('<option value="">Select City</option>');

    $.ajax({
        url: "/get-cities?state_id=" + stateId,
        type: "GET",
        success: function (data) {
            if (data.length > 0) {
                data.forEach(function (value) {
                    $("#permanent_city").append(
                        '<option value="' + value.id + '">' + value.city_name + "</option>"
                    );
                });
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error("Error fetching cities: ", textStatus, errorThrown);
            alert("Failed to load cities. Please try again.");
        }
    });
});


        // Zone change event - Fetch states based on selected zone
        $("#zone").change(function () {
            var zone_id = $(this).val();
            $("#statutory_state").empty().append('<option value="">Select State</option>');
            $("#statutory_city").empty().append('<option value="">Select City</option>');

            if (zone_id) {
                $.ajax({
                    url: "/get-states/" + zone_id,
                    type: "GET",
                    success: function (data) {
                        if (data.length > 0) {
                            $.each(data, function (key, value) {
                                $("#statutory_state").append(
                                    '<option value="' + value.id + '">' + value.state_name + "</option>"
                                );
                            });
                        }
                    },
                    error: function () {
                        alert("Error fetching states. Please try again.");
                    }
                });
            }
        });
      

var preSelectedWorkingStateId = $('#working_state').data('pre-selected');
var preSelectedWorkingCityId = $('#working_city').data('pre-selected');
var preSelectedWorkingZoneId = $('#working_zone').data('pre-selected');

// Function to fetch cities and zones
function fetchCitiesAndZones(state_id) {
    var $workingCity = $("#working_city");
    var $workingZone = $("#working_zone");

    // Clear and disable the city and zone dropdowns initially
    $workingCity.empty().append('<option value="">Select City</option>').prop('disabled', true);
    $workingZone.empty().append('<option value="">Select Zone</option>').prop('disabled', true);

    // Exit early if no state is selected
    if (!state_id) return;

    // Show loading state (Optional)
    $workingCity.append('<option value="">Loading cities...</option>');
    $workingZone.append('<option value="">Loading zones...</option>');

    // Fetch cities based on selected state
    $.ajax({
        url: "/get-cities?state_id=" + state_id,
        type: "GET",
        success: function (data) {
            $workingCity.empty(); // Clear loading message
            if (data.length > 0) {
                // Populate city dropdown
                $workingCity.append('<option value="">Select City</option>');

                $.each(data, function (key, value) {

                    $workingCity.append('<option value="' + value.id + '">' + value.city_name + "</option>");
                });

                // Set the pre-selected city if available
                if (preSelectedWorkingCityId) {
                    $workingCity.val(preSelectedWorkingCityId);
                }

                $workingCity.prop('disabled', false); // Enable city dropdown after loading cities
            } else {
                $workingCity.append('<option value="">No cities available</option>').prop('disabled', true);
            }
        },
        error: function () {
            $workingCity.empty().append('<option value="">Error fetching cities. Try again later.</option>').prop('disabled', true);
        }
    });

    // Fetch zones based on selected state
    $.ajax({
        url: "/get-zones?state_id=" + state_id,
        type: "GET",
        success: function (data) {
            $workingZone.empty(); // Clear loading message
            if (data.length > 0) {
                // Populate zone dropdown
                $.each(data, function (key, value) {
                    $workingZone.append('<option value="' + value.id + '">' + value.zone_name + '</option>');
                });

                // Set the pre-selected zone if available
                if (preSelectedWorkingZoneId) {
                    $workingZone.val(preSelectedWorkingZoneId);
                }

                $workingZone.prop('disabled', false); // Enable zone dropdown after loading zones
            } else {
                $workingZone.append('<option value="">No zones available</option>').prop('disabled', true);
            }
        },
        error: function () {
            $workingZone.empty().append('<option value="">Error fetching zones. Try again later.</option>').prop('disabled', true);
        }
    });
}

// Working State change event - Fetch cities and zones based on selected working state
$("#working_state").change(function () {
    var state_id = $(this).val();
    fetchCitiesAndZones(state_id);
});

// If a working state is pre-selected on page load, fetch cities and zones for that state
if (preSelectedWorkingStateId) {
    // Set the working state dropdown to pre-selected value
    $("#working_state").val(preSelectedWorkingStateId);
    // Call the function to fetch cities and zones
    fetchCitiesAndZones(preSelectedWorkingStateId);
}
// Pre-selected IDs for statutory state, city, and zone
var preSelectedStatutoryStateId = $('#statutory_state').data('pre-selected');
var preSelectedStatutoryCityId = $('#statutory_city').data('pre-selected');
var preSelectedStatutoryZoneId = $('#statutory_zone').data('pre-selected');

// Function to fetch statutory cities and zones based on state
function fetchStatutoryCitiesAndZones(state_id) {
    var $statutoryCity = $("#statutory_city");
    var $statutoryZone = $("#statutory_zone");

    // Clear and disable city and zone dropdowns initially
    $statutoryCity.empty().append('<option value="">Select City</option>').prop('disabled', true);
    $statutoryZone.empty().append('<option value="">Select Zone</option>').prop('disabled', true);

    // Exit early if no state is selected
    if (!state_id) return;

    // Fetch cities based on selected state
    $.ajax({
        url: "/get-cities?state_id=" + state_id,
        type: "GET",
        success: function (data) {
            $statutoryCity.empty(); // Clear loading message
            if (data.length > 0) {
                // Populate city dropdown
                $statutoryCity.append('<option value="">Select City</option>');

                $.each(data, function (key, value) {

                    $statutoryCity.append('<option value="' + value.id + '">' + value.city_name + "</option>");
                });

                // Set the pre-selected city if available
                if (preSelectedStatutoryCityId) {
                    $statutoryCity.val(preSelectedStatutoryCityId).change();
                }
                $statutoryCity.prop('disabled', false); // Enable city dropdown after loading cities
            } else {
                $statutoryCity.append('<option value="">No cities available</option>').prop('disabled', true);
            }
        },
        error: function () {
            $statutoryCity.empty().append('<option value="">Error fetching cities. Try again later.</option>').prop('disabled', true);
        }
    });

    // Fetch zones based on selected state
    $.ajax({
        url: "/get-zones?state_id=" + state_id,
        type: "GET",
        success: function (data) {
            $statutoryZone.empty(); // Clear loading message
            if (data.length > 0) {
                // Populate zone dropdown
                $.each(data, function (key, value) {
                    $statutoryZone.append('<option value="' + value.id + '">' + value.zone_name + '</option>');
                });

                // Set the pre-selected zone if available
                if (preSelectedStatutoryZoneId) {
                    $statutoryZone.val(preSelectedStatutoryZoneId).change();
                }
                $statutoryZone.prop('disabled', false); // Enable zone dropdown after loading zones
            } else {
                $statutoryZone.append('<option value="">No zones available</option>').prop('disabled', true);
            }
        },
        error: function () {
            $statutoryZone.empty().append('<option value="">Error fetching zones. Try again later.</option>').prop('disabled', true);
        }
    });
}

// Statutory State change event - Fetch cities and zones based on selected statutory state
$("#statutory_state").change(function () {
    var state_id = $(this).val();
    fetchStatutoryCitiesAndZones(state_id);
});

// If a statutory state is pre-selected on page load, fetch cities and zones for that state
if (preSelectedStatutoryStateId) {
    // Set the statutory state dropdown to pre-selected value without triggering the change event
    $("#statutory_state").val(preSelectedStatutoryStateId);
    // Call the function to fetch cities and zones
    fetchStatutoryCitiesAndZones(preSelectedStatutoryStateId);
}

var preSelectedCompanyId = $('#company_id').data('pre-selected');
var preSelectedCompanyEntityId = $('#company_entity_id').data('pre-selected');
var preSelectedBranchId = $('#company_branch_id').data('pre-selected');
console.log(preSelectedCompanyEntityId);

if ( $('#company_entity_id').length > 0) {
    // Handle company selection change
    $("#company_id").change(function () {
        var companyId = $(this).val();
        $("#company_entity_id")
            .empty()
            .append('<option value="">Select a Company Entity</option>')
            .prop('disabled', false);

        // Fetch company entities based on the selected company ID
        if (companyId) {
            $.ajax({
                url: "/get-company-entities/" + companyId,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    if (data.length > 0) { 
                        // Populate the company_entity_id dropdown
                        $.each(data, function (key, value) {
                            // Set the selected attribute based on preSelectedCompanyEntityId
                            var selected = value.company_entity_id == preSelectedCompanyEntityId ? 'selected' : '';
                            $("#company_entity_id").append(
                                '<option value="' + value.company_entity_id + '" ' + selected + '>' + value.entity_name + '</option>'
                            );
                        });

                        // Set the pre-selected company entity if available
                        if (preSelectedCompanyEntityId) {
                            $("#company_entity_id").val(preSelectedCompanyEntityId).change();
                        }
                    } else {
                        alert("We don't have any entity names for this company.");
                    }
                },
                error: function () {
                    alert("Error retrieving company entities.");
                },
            });
        }
    });

    // Handle company entity selection change
    $('#company_entity_id').change(function () {
        var entityId = $(this).val();
        $('#company_branch_id').empty().append('<option value="">Select branch</option>').prop('disabled', false);

        // Fetch branches based on the selected company entity ID
        if (entityId) {
            $.ajax({
                url: '/get-branches/' + entityId, // Adjust the URL according to your route
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    if (data.length > 0) {
                        // Populate the company_branch_id dropdown
                        $.each(data, function (index, branch) {
                            // Set the selected attribute based on preSelectedBranchId
                            var selected = branch.branch_entity_id == preSelectedBranchId ? 'selected' : '';
                            $('#company_branch_id').append(
                                '<option value="' + branch.branch_entity_id + '" ' + selected + '>' + branch.branch_name + '</option>'
                            );
                        });

                        // Set the pre-selected branch if available
                        if (preSelectedBranchId) {
                            $('#company_branch_id').val(preSelectedBranchId);
                        }
                    } else {
                        alert("No branches available for this entity.");
                    }
                },
                error: function () {
                    console.error("Unable to fetch branches.");
                }
            });
        }
    });

    // Trigger the initial change event to populate the dropdowns on page load
    if (preSelectedCompanyId) {
        $("#company_id").val(preSelectedCompanyId).change();
    } else if ($("#company_id").val()) {
        $("#company_id").trigger("change");
    }
}



    document.getElementById("pan").addEventListener("input", function () {
        var panInput = this.value;
        var panError = document.getElementById("panError");

        // Regular expression for valid PAN format
        var panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;

        // Validate PAN as the user types
        if (panRegex.test(panInput)) {
            panError.style.display = "none"; // Hide error message
            this.classList.remove("is-invalid"); // Remove invalid class
            this.classList.add("is-valid"); // Add valid class
        } else {
            panError.style.display = "block"; // Show error message
            this.classList.remove("is-valid"); // Remove valid class
            this.classList.add("is-invalid"); // Add invalid class
        }
    });
    document.getElementById("tan").addEventListener("input", function () {
        var tanInput = this.value;
        var tanError = document.getElementById("tanError");

        // Regular expression for valid TAN format
        var tanRegex = /^[A-Z]{4}[0-9]{5}[A-Z]{1}$/;

        // Validate TAN as the user types
        if (tanRegex.test(tanInput)) {
            tanError.style.display = "none"; // Hide error message
            this.classList.remove("is-invalid"); // Remove invalid class
            this.classList.add("is-valid"); // Add valid class
        } else {
            tanError.style.display = "block"; // Show error message
            this.classList.remove("is-valid"); // Remove valid class
            this.classList.add("is-invalid"); // Add invalid class
        }
    });
    document
        .getElementById("pf_code_number")
        .addEventListener("input", function () {
            var pfCodeInput = this.value;
            var pfCodeError = document.getElementById("pfCodeError");

            // Regular expression for valid PF Code format
            var pfCodeRegex = /^[A-Z]{2}[A-Z]{3}[0-9]{7}[A-Z0-9]{0,3}$/;

            // Validate PF Code as the user types
            if (pfCodeRegex.test(pfCodeInput)) {
                pfCodeError.style.display = "none"; // Hide error message
                this.classList.remove("is-invalid"); // Remove invalid class
                this.classList.add("is-valid"); // Add valid class
            } else {
                pfCodeError.style.display = "block"; // Show error message
                this.classList.remove("is-valid"); // Remove valid class
                this.classList.add("is-invalid"); // Add invalid class
            }
        });
    document
        .getElementById("lin_number")
        .addEventListener("input", function () {
            var linInput = this.value;
            var linError = document.getElementById("linError");
            // Regular expression for valid LIN format (example: L1234567)
            var linRegex = /^[A-Z]{1}[0-9]{7}$/;

            // Validate LIN as the user types
            if (linRegex.test(linInput)) {
                linError.style.display = "none"; // Hide error message
                this.classList.remove("is-invalid"); // Remove invalid class
                this.classList.add("is-valid"); // Add valid class
            } else {
                linError.style.display = "block"; // Show error message
                this.classList.remove("is-valid"); // Remove valid class
                this.classList.add("is-invalid"); // Add invalid class
            }
        });
    document
        .getElementById("gst_number")
        .addEventListener("input", function () {
            var gstInput = this.value;
            var gstError = document.getElementById("gstError");

            // Regular expression for valid GST Number format
            var gstRegex =
                /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;

            // Validate GST Number as the user types
            if (gstRegex.test(gstInput)) {
                gstError.style.display = "none"; // Hide error message
                this.classList.remove("is-invalid"); // Remove invalid class
                this.classList.add("is-valid"); // Add valid class
            } else {
                gstError.style.display = "block"; // Show error message
                this.classList.remove("is-valid"); // Remove valid class
                this.classList.add("is-invalid"); // Add invalid class
            }
        });
});
