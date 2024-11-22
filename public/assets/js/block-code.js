

$(document).ready(function () {
    $(document).on('click', '#viewDirectorsButton', function () {
        let companyEntityId = $(this).data('company_entity_id');
        let entityName = $(this).data('entity_name');
    
        $.ajax({
            url: "/get-storedirectors-details/" + companyEntityId, // Correct URL endpoint
            type: "GET",
            success: function (data) {
                console.log(data); // Debugging the response data
    
                // Check if directors data is available
                if (data && Array.isArray(data) && data.length > 0) {
                    // Clear the existing rows before adding the new ones
                    $('#directorForm tbody').empty();
    
                    // Initialize a global counter for S.No
                    let serialNumber = 1;
    
                    // Loop through the directors and add a row for each
                    data.forEach(function (directorData) {
                        // Check if `directorData` contains the necessary fields
                        console.log(directorData);
                        if (directorData.director_id && directorData.director_names) {
                            // Create a new row
                            let row = $('<tr>');
    
                            // Add table data for each column
                            row.append('<td>' + serialNumber + '</td>'); // Incremental S.No
                            row.append('<td>' + directorData.director_names + '</td>'); // Director Name
    
                            // Add action buttons (for ADD, EDIT, DELETE)
                            row.append('<td style="text-align: center;"><button class="btn btn-warning edit-director"  data-joining-date="' + directorData.dir_date_of_joining + '" + data-director-id="' + directorData.director_id + '" data-director-name="' + directorData.director_names + '">EDIT</button></td>');
                            row.append('<td style="text-align: center;"><button class="btn btn-danger delete-director" data-director-id="' + directorData.director_id + '" data-url="/destroydirectors/' + directorData.director_id + '">DELETE</button></td>');
    
                            // Append the row to the table body
                            $('#directorForm tbody').append(row);
    
                            // Increment the serial number for the next row
                            serialNumber++;
                        } else {
                            console.warn("Incomplete director data:", directorData);
                        }
                    });
    
                    // Open the modal dynamically
                    $('#editDirectorModal .modal-title').text(' Directors for ' + entityName);
                    var myModal = new bootstrap.Modal(document.getElementById('editDirectorModal'));
                    myModal.show();
                } else {
                    alert('No directors found for this entity.');
                }
            },
            error: function () {
                alert('Error fetching directors. Please try again later.');
            }
        });
    });
    
    // Handle DELETE action for directors
    $(document).on('click', '.delete-director', function() {
        var directorId = $(this).data('director-id');
        var url = $(this).data('url'); // Get the URL from the data-url attribute
    
        console.log(directorId);
        // Confirm before deleting
        if (confirm('Are you sure you want to delete this director?')) {
            // Make the AJAX request to delete the director
            $.ajax({
                url: url, // Use the dynamic URL
                type: 'GET',
                success: function(response) {
                    alert(response.message);
                    // Optionally, remove the row from the table or refresh the data
                    // $(this).closest('tr').remove();
                },
                error: function(error) {
                    alert('Error: ' + error.responseJSON.message);
                }
            });
        }
    });
    
    
 
$(document).on('click', '.edit-director', function(event) {
    event.preventDefault(); // Prevent the page from refreshing

    let directorId = $(this).data('director-id');
    let directorName = $(this).data('director-name');
    let joiningDate = $(this).data('joining-date');

    // Populate the form fields
    $('#editDirectorForm #directorId').val(directorId);
    $('#editDirectorForm #directorName').val(directorName);
    $('#editDirectorForm #joiningDate').val(joiningDate);


    // Trigger SweetAlert for editing
    Swal.fire({
    title: 'Edit Director Details - ' + directorId,  // Append directorKey to the title
    html: `
        <div style="text-align: left;">
            <label for="director_name">Director Name:</label>
            <input type="text" id="director_name" class="swal2-input" value="${directorName}" placeholder="Enter Director Name">
            
            <label for="joining_date">Director Joining Date:</label>
            <input type="date" id="joining_date" class="swal2-input" value="${joiningDate}">
        </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Save',
    cancelButtonText: 'Cancel',
    preConfirm: () => {
        const directorName = document.getElementById('director_name').value;
        const joiningDate = document.getElementById('joining_date').value;

        // Validate input fields
        if (![directorName, joiningDate].every(Boolean)) {
            Swal.showValidationMessage('Both fields are required.');

            // Custom CSS to adjust the validation message size
            const validationMessage = document.querySelector('.swal2-validation-message');
            validationMessage.style.fontSize = '14px';  // Adjust font size
            validationMessage.style.padding = '10px';  // Adjust padding
            validationMessage.style.maxWidth = '400px';  // Adjust max width
            validationMessage.style.textAlign = 'right';  // Center-align the text
            validationMessage.style.marginLeft = '40px';  // Adjust margin-left as needed

            return false;
        }

        return { directorName, joiningDate, directorKey };
    }
}).then((result) => {
        if (result.isConfirmed) {
            const { directorName, joiningDate, directorKey } = result.value;

            // Show the "form filling" (loading) alert
            Swal.fire({
                title: 'Please wait...',
                text: 'Saving your details, please wait.',
                showConfirmButton: false,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading(); // Show loading spinner
                }
            });

            // AJAX request to update the director details
            $.ajax({
                url: '/update-director/' + directorId, // Ensure this URL is correct
                method: 'POST',
                data: {
                    director_name: directorName,
                    joining_date: joiningDate,
                    _token: $('meta[name="csrf-token"]').attr('content'), // Add CSRF token
                    director_key: directorKey // Sending the director key if necessary for backend logic
                },
                success: function(response) {
                    // After successful update, close the loading alert and show success message
                    Swal.close(); // Close the loading alert
                    Swal.fire('Success', 'Director details updated successfully', 'success').then(() => {
                        // Update director details in the table without reloading
                        var row = $('tr').find('.edit-director[data-director-id="'+directorId+'"]').closest('tr');
                        row.find('td').eq(1).text(directorName);  // Update Director Name in the table
                        row.find('td').eq(2).text(joiningDate); // Update Joining Date in the table
                    });
                },
                error: function(error) {
                    Swal.close(); // Close the loading alert
                    Swal.fire('Error', 'Failed to update director details', 'error');
                }
            });
        }
    });
});






    


    $("#entity_pincode").on('blur', function () {
        var pincode = $(this).val();
    
        // Clear previous error message and reset dropdowns
        $('#errorContainer').html('');
        $("#entity_state_id").empty().append('<option value="">Select State</option>');
        $("#entity_city_id").empty().append('<option value="">Select City</option>');
    
        if (pincode.length === 6) {
            // First AJAX call to Pincode API
            $.ajax({
                url: `https://api.postalpincode.in/pincode/${pincode}`,
                type: "GET",
                success: function (data) {
                    if (data[0].Status === "Success") {
                        var postOffices = data[0].PostOffice;
                        if (postOffices.length > 0) {
                            var state = postOffices[0].State;
                            var city = postOffices[0].District;
    
                            $.ajax({
                                url: "/states-and-cities",
                                type: "GET",
                                success: function (statesData) {
                                    $("#entity_state_id").empty().append('<option value="">Select State</option>');
                                    $("#entity_city_id").empty().append('<option value="">Select City</option>');
    
                                    var stateFound = false;
                                    var stateId = null;
                                    var cityFound = false;
    
                                    // Populate state dropdown
                                    $.each(statesData.states, function (key, value) {
                                        if (state === value.state_name) {
                                            $("#entity_state_id").append('<option value="' + value.state_id + '" selected>' + value.state_name + '</option>');
                                            stateFound = true;
                                            stateId = value.state_id;
                                        } else {
                                            $("#entity_state_id").append('<option value="' + value.state_id + '">' + value.state_name + '</option>');
                                        }
                                    });
    
                                    if (!stateFound) {
                                        showError("State from Pincode API not found in the list.");
                                    }
    
                                    // If state is found, populate cities
                                    if (stateFound && stateId) {
                                        $.each(statesData.cities_by_state[stateId] || [], function (key, value) {
                                            var selected = (city === value.city_name || city === value.alternate_city_name) ? 'selected' : '';
                                            $("#entity_city_id").append('<option value="' + value.city_id + '" ' + selected + '>' + value.city_name + '</option>');
                                            if (city === value.city_name || city === value.alternate_city_name ) {
                                                cityFound = true;
                                            }
                                        });
    
                                        if (!cityFound) {
                                            showError("City from Pincode API not found in the list.");
                                        }
                                    }
                                },
                                error: function () {
                                    showError("Error retrieving states and cities. Please try again.");
                                }
                            });
                        }
                    } else {
                        showError("Invalid Pincode or No Data Found!");
                    }
                },
                error: function () {
                    showError("Error retrieving data. Please try again.");
                }
            });
        }
    });
    
    function showError(message) {
        // Display error message
        var errorMessage = `<div class="alert alert-danger">${message}</div>`;
        $('#errorContainer').html(errorMessage); // Assuming an element with ID errorContainer exists to hold the error message
    }
    
    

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
                url: "/get-cities-details/" + state_id,  // Updated URL for correct API
                type: "GET",
                success: function (data) {
                    $workingCity.empty(); // Clear loading message
                    if (data.length > 0) {
                        // Populate city dropdown
                        $workingCity.append('<option value="">Select City</option>');
        
                        $.each(data, function (key, value) {
                            $workingCity.append('<option value="' + value.city_id + '">' + value.city_name + "</option>");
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

                // Function to fetch cities and zones based on selected state
                function statutoryfetchCitiesAndZones(state_id) {
                    var $statutoryCity = $("#statutory_city");
                    var $statutoryZone = $("#statutory_zone");

                    // Clear and disable the city and zone dropdowns initially
                    $statutoryCity.empty().append('<option value="">Select City</option>').prop('disabled', true);
                    $statutoryZone.empty().append('<option value="">Select Zone</option>').prop('disabled', true);

                    // Exit early if no state is selected
                    if (!state_id) return;

                    // Show loading state (Optional)
                    $statutoryCity.append('<option value="">Loading cities...</option>');
                    $statutoryZone.append('<option value="">Loading zones...</option>');

                    // Fetch cities based on selected state
                    $.ajax({
                        url: "/get-cities-details/" + state_id,  // Updated URL for correct API
                        type: "GET",
                        success: function (data) {
                            $statutoryCity.empty(); // Clear loading message
                            if (data.length > 0) {
                                // Populate city dropdown
                                $statutoryCity.append('<option value="">Select City</option>');

                                $.each(data, function (key, value) {
                                    $statutoryCity.append('<option value="' + value.city_id + '">' + value.city_name + "</option>");
                                });

                                // Set the pre-selected city if available
                                if (preSelectedStatutoryCityId) {
                                    $statutoryCity.val(preSelectedStatutoryCityId);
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
                                    $statutoryZone.val(preSelectedStatutoryZoneId);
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
                    statutoryfetchCitiesAndZones(state_id);
                });

                // If a statutory state is pre-selected on page load, fetch cities and zones for that state
                if (preSelectedStatutoryStateId) {
                    // Set the statutory state dropdown to pre-selected value
                    $("#statutory_state").val(preSelectedStatutoryStateId);

                    // Call the function to fetch cities and zones only if the state ID is valid
                    statutoryfetchCitiesAndZones(preSelectedStatutoryStateId);
                }




            var preSelectedCompanyId = $('#company_id').data('pre-selected');
            var preSelectedCompanyEntityId = $('#company_entity_id').data('pre-selected');
            var preSelectedBranchId = $('#company_branch_id').data('pre-selected');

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





            // START --> This code is for employee details, specifically in the job details section, to handle employment inactivity and registration codes.



            document.addEventListener('DOMContentLoaded', function () {
                const employeeStatus = document.getElementById('employee_status');
                const reasonForResignationField = document.getElementById('reason_for_resignation_field');
                const reasonForResignationSelect = document.getElementById('reason_for_resignation');
                const resignationDateField = document.getElementById('resignation_date_field');
                const lastWorkingDayField = document.getElementById('last_working_day_field');
            
                const resignationDateInput = resignationDateField.querySelector('input');
                const lastWorkingDayInput = lastWorkingDayField.querySelector('input');
            
                const resignationDateLabel = resignationDateField.querySelector('label');
                const lastWorkingDayLabel = lastWorkingDayField.querySelector('label');
                var preSelectedReason_for_resignation = $('#reason_for_resignation').data('pre-selected');

                // Function to reset all fields
                function resetFields() {
                    resignationDateField.style.display = 'none';
                    lastWorkingDayField.style.display = 'none';
            
                    resignationDateInput.removeAttribute('required');
                    lastWorkingDayInput.removeAttribute('required');
            
                    resignationDateField.setAttribute('id', 'resignation_date_field');
                    lastWorkingDayField.setAttribute('id', 'last_working_day_field');
                }
            
                // Function to update the fields and IDs based on the selected reason
                function updateFieldsForReason(reason) {
                    resetFields(); // Reset fields first
            
                    if (reason === 'Resignation') {
                        resignationDateField.style.display = 'block';
                        lastWorkingDayField.style.display = 'block';
            
                        resignationDateLabel.innerText = 'Date of Resignation:';
                        lastWorkingDayLabel.innerText = 'Date of Last Working Day:';
            
                        resignationDateInput.setAttribute('required', 'required');
                        lastWorkingDayInput.setAttribute('required', 'required');
            
                        resignationDateField.setAttribute('id', 'resignation_date_resignation');
                        lastWorkingDayField.setAttribute('id', 'last_working_day_resignation');
                    } else if (reason === 'Absconding') {
                        resignationDateField.style.display = 'block';
                        lastWorkingDayField.style.display = 'block';
            
                        resignationDateLabel.innerText = 'Absconding Date:';
                        lastWorkingDayLabel.innerText = 'Last Working Day:';
            
                        resignationDateInput.setAttribute('required', 'required');
                        lastWorkingDayInput.setAttribute('required', 'required');
            
                        resignationDateField.setAttribute('id', 'resignation_date_absconding');
                        lastWorkingDayField.setAttribute('id', 'last_working_day_absconding');
                    } else if (reason === 'Immediate Termination') {
                        resignationDateField.style.display = 'block';
            
                        resignationDateLabel.innerText = 'Termination Date:';
                        resignationDateInput.setAttribute('required', 'required');
            
                        resignationDateField.setAttribute('id', 'resignation_date_termination');
                    } else if (reason === 'Personal') {
                        resignationDateField.style.display = 'block';
                        lastWorkingDayField.style.display = 'block';
            
                        resignationDateLabel.innerText = 'Resignation Date:';
                        lastWorkingDayLabel.innerText = 'Last Working Day:';
            
                        resignationDateInput.setAttribute('required', 'required');
                        lastWorkingDayInput.setAttribute('required', 'required');
            
                        resignationDateField.setAttribute('id', 'resignation_date_personal');
                        lastWorkingDayField.setAttribute('id', 'last_working_day_personal');
                    } else if (reason === 'Death') {
                        resignationDateField.style.display = 'block';
            
                        resignationDateLabel.innerText = 'Death Date:';
                        resignationDateInput.setAttribute('required', 'required');
            
                        resignationDateField.setAttribute('id', 'resignation_date_death');
                    }
                }
            
                // Function to toggle fields based on employee status
                function toggleFields() {
                    const isInactive = employeeStatus.value === '0';
                    reasonForResignationField.style.display = isInactive ? 'block' : 'none';
            
                    if (!isInactive) {
                        resetFields();
                    }
                }
            
                // Initial toggle on page load
                toggleFields();
            
                // If there's a pre-selected reason, update fields accordingly
                if (preSelectedReason_for_resignation) {
                    reasonForResignationSelect.value = preSelectedReason_for_resignation;
                    updateFieldsForReason(preSelectedReason_for_resignation);
                }
            
                // Event listeners
                employeeStatus.addEventListener('change', () => {
                    toggleFields();
                });
            
                reasonForResignationSelect.addEventListener('change', () => {
                    const selectedReason = reasonForResignationSelect.value;
                    updateFieldsForReason(selectedReason);
                });
            });
            


            // International Worker If Yes, Passport to be uploaded
            document.addEventListener('DOMContentLoaded', function () {
                const internationalWorker = document.getElementById('international_worker');
                const passportUploadField = document.getElementById('passport_upload_field');
                const passportEditFile = document.getElementById('passport_doc_path');
                const jobForm = document.getElementById('jobForm'); // Use jobForm as the form identifier.
            
                // Function to toggle passport upload field visibility and required attribute
                function togglePassportField() {
                    if (internationalWorker.value === 'yes') {
                        passportUploadField.style.display = 'block';
                        passportEditFile.setAttribute('required', 'required');
                    } else {
                        passportUploadField.style.display = 'none';
                        passportEditFile.removeAttribute('required');
                    }
                }
            
                // Add event listener for form submission to validate passport field
                jobForm.addEventListener('submit', function (e) {
                    if (internationalWorker.value === 'yes' && !passportEditFile.value) {
                        e.preventDefault(); // Prevent form submission
                        showAlert('Please upload the passport document.'); // Alert if the field is empty
                    }
                });
            
                // Initialize on page load
                togglePassportField();
            
                // Add event listener for dropdown change
                internationalWorker.addEventListener('change', togglePassportField);
            });
            
            // Function to show an alert
            function showAlert(message) {
                alert(message); // Simple alert; you can replace this with a custom modal if needed
            }
                        
            

            //END





            //THIS IS employment_type
            document.addEventListener('DOMContentLoaded', function() {
                const employmentType = document.getElementById('employment_type');
                const entityDateOfJoiningField = document.getElementById('entity_date_of_joining_field');
                const groupDateOfJoiningField = document.getElementById('group_date_of_joining_field');
                const startDateField = document.getElementById('start_date_field');
                const endDateField = document.getElementById('end_date_field');

                // Function to toggle visibility based on selected Employment Type
                function toggleEmploymentFields() {
                    const selectedType = employmentType.value;

                    if (selectedType === 'full_time') { 
                        // Show entity and group date of joining
                        entityDateOfJoiningField.style.display = 'block';
                        groupDateOfJoiningField.style.display = 'block';

                        // Hide start and end date fields
                        startDateField.style.display = 'none';
                        endDateField.style.display = 'none';

                        // Set required attributes for entity and group dates
                        entityDateOfJoiningField.querySelector('input').setAttribute('required', 'required');
                        groupDateOfJoiningField.querySelector('input').setAttribute('required', 'required');

                        // Remove required attributes from start and end dates
                        startDateField.querySelector('input').removeAttribute('required');
                        endDateField.querySelector('input').removeAttribute('required');
                    } else if (['contract', 'part_time', 'internship'].includes(selectedType)) {
                        // Show start and end date fields
                        startDateField.style.display = 'block';
                        endDateField.style.display = 'block';

                        // Hide entity and group date of joining fields
                        entityDateOfJoiningField.style.display = 'none';
                        groupDateOfJoiningField.style.display = 'none';

                        // Set required attributes for start and end dates
                        startDateField.querySelector('input').setAttribute('required', 'required');
                        endDateField.querySelector('input').setAttribute('required', 'required');

                        // Remove required attributes from entity and group dates
                        entityDateOfJoiningField.querySelector('input').removeAttribute('required');
                        groupDateOfJoiningField.querySelector('input').removeAttribute('required');
                    } else {
                        // Hide all fields if no employment type is selected
                        entityDateOfJoiningField.style.display = 'none';
                        groupDateOfJoiningField.style.display = 'none';
                        startDateField.style.display = 'none';
                        endDateField.style.display = 'none';
                    }
                }

                // Initial toggle on page load
                toggleEmploymentFields();

                // Event listener to toggle fields when employment type changes
                employmentType.addEventListener('change', toggleEmploymentFields);
            });

            function syncGroupDate() {
                const entityDate = document.getElementById('entity_date_of_joining').value;
                const groupDate = document.getElementById('group_date_of_joining');
                
                // Ensure the Group Date of Joining is not empty and sync the value
                if (entityDate) {
                    groupDate.value = entityDate;
                }
            }


// code for add entity no of directors

function updateDirectorFields() {
    const numDirectors = Math.min(5, Math.max(1, document.getElementById('no_of_directors').value)); // Ensure value is between 1 and 5
    document.getElementById('no_of_directors').value = numDirectors; // Update input value to stay within the allowed range

    for (let i = 1; i <= 5; i++) {
        const directorField = document.getElementById('director-field-' + i);
        if (i <= numDirectors) {
            directorField.style.display = 'block';
        } else {
            directorField.style.display = 'none';
        }
    }
}

// Initialize the director fields based on the initial value
updateDirectorFields();


