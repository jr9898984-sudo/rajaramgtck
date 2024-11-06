$(document).ready(function () {




    $("#entity_state_id").change(function () {
        var state_id = $(this).val();
        $("#entity_city_id")
            .empty()
            .append('<option value="">Select a City</option>');
        $.ajax({
            url: "/get-cities?state_id=" + state_id,
            type: "GET",
            success: function (data) {
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        $("#entity_city_id").append(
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
        
            // Working State change event - Fetch cities based on selected working state
        $("#working_state").change(function () {
            var state_id = $(this).val();
            var $workingCity = $("#working_city");
            var $workingZone = $("#working_zone");
            
            // Clear and disable the city dropdown initially
            $workingCity.empty().append('<option value="">Select City</option>').prop('disabled', true);
            $workingZone.empty().append('<option value="">Select Zone</option>').prop('disabled', true); // Reset zone dropdown

            if (state_id) {
                // Fetch cities based on selected state
                $.ajax({
                    url: "/get-cities?state_id=" + state_id,
                    type: "GET",
                    success: function (data) {
                        if (data.length > 0) {
                            $.each(data, function (key, value) {
                                $workingCity.append('<option value="' + value.id + '">' + value.city_name + "</option>");
                            });
                            $workingCity.prop('disabled', false); // Enable city dropdown after loading cities
                        } else {
                            $workingCity.prop('disabled', true); // Disable if no cities are available
                            alert("No cities available for this state.");
                        }
                    },
                    error: function () {
                        alert("Error fetching cities. Please try again.");
                    }
                });

                // Fetch zones based on selected state
                $.ajax({
                    url: "/get-zones?state_id=" + state_id, // Adjust endpoint as per your backend
                    type: "GET",
                    success: function (data) {
                        if (data.length > 0) {
                            $.each(data, function (key, value) {
                                $workingZone.append('<option value="' + value.id + '"selected>' + value.zone_name + '</option>');
                            });
                            $workingZone.prop('disabled', false); // Enable zone dropdown after loading zones
                        } else {
                            $workingZone.prop('disabled', true); // Disable if no zones are available
                            alert("No zones available for this state.");
                        }
                    },
                    error: function () {
                        alert("Error fetching zones. Please try again.");
                    }
                });
            }
        });



// Statutory State change event - Fetch cities and zones based on selected statutory state
$("#statutory_state").change(function () {
    var state_id = $(this).val();
    var $statutoryCity = $("#statutory_city");
    var $statutoryZone = $("#statutory_zone");

    // Clear and disable city and zone dropdowns initially
    $statutoryCity.empty().append('<option value="">Select City</option>').prop('disabled', true);
    $statutoryZone.empty().append('<option value="">Select Zone</option>').prop('disabled', true);

    // Fetch cities based on selected state
    if (state_id) {
        $.ajax({
            url: "/get-cities?state_id=" + state_id,
            type: "GET",
            success: function (data) {
                if (data.length > 0) {
                    // Populate city dropdown
                    $.each(data, function (key, value) {
                        $statutoryCity.append('<option value="' + value.id + '">' + value.city_name + "</option>");
                    });
                    $statutoryCity.prop('disabled', false); // Enable city dropdown after loading cities
                } else {
                    $statutoryCity.prop('disabled', true); // Disable city dropdown if no cities are available
                    alert("No cities available for this state.");
                }
            },
            error: function () {
                alert("Error fetching cities. Please try again.");
            }
        });

        // Fetch zones based on selected state
        $.ajax({
            url: "/get-zones?state_id=" + state_id, // Adjust the endpoint if needed
            type: "GET",
            success: function (data) {
                if (data.length > 0) {
                    // Populate zone dropdown
                    $.each(data, function (key, value) {
                        $statutoryZone.append('<option value="' + value.id + '"selected>' + value.zone_name + "</option>");
                    });
                    $statutoryZone.prop('disabled', false); // Enable zone dropdown after loading zones
                } else {
                    $statutoryZone.prop('disabled', true); // Disable zone dropdown if no zones are available
                    alert("No zones available for this state.");
                }
            },
            error: function () {
                alert("Error fetching zones. Please try again.");
            }
        });
    }
});







            var preSelectedCompanyEntityId = $('#company_entity_id').data('pre-selected');
            var preSelectedBranchId = $('#company_branch_id').data('pre-selected');

            if($('#company_entity_id').length!=0)
            {
                $("#company_id").change(function () {
                    var companyId = $(this).val();
                    $("#company_entity_id")
                        .empty()
                        .append('<option value="">Select a Company Entity</option>').prop('disabled', false);

                    if (companyId) {
                        $.ajax({
                            url: "/get-company-entities/" + companyId,
                            type: "GET",
                            dataType: "json",
                            success: function (data) {
                                if (data.length > 0) {
                                    $.each(data, function (key, value) {
                                        $("#company_entity_id").append(
                                            '<option value="' +
                                                value.company_entity_id +
                                                '">' +
                                                value.entity_name +
                                                "</option>"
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
            }



            $('#company_entity_id').change(function () {
                var entityId = $(this).val();
                $('#company_branch_id').empty().append('<option value="">Select branch</option>').prop('disabled', false);

                if (entityId) {
                    $.ajax({
                        url: '/get-branches/' + entityId, // Adjust the URL according to your route
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            if (data.length > 0) {
                                $.each(data, function(index, branch) {
                                    var selected = branch.branch_entity_id == preSelectedBranchId ? 'selected' : '';
                                    $('#company_branch_id').append('<option value="' + branch.branch_entity_id + '" ' + selected + '>' + branch.branch_name + '</option>');
                                });

                                // Set the pre-selected branch if available
                                if (preSelectedBranchId) {
                                    $('#company_branch_id').val(preSelectedBranchId).change();
                                }
                            } else {
                                alert("No branches available for this entity.");
                            }
                        },
                        error: function() {
                            console.error("Unable to fetch branches.");
                        }
                    });
                }
            });

            if ($("#company_id").val()) {
                $("#company_id").trigger("change");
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
