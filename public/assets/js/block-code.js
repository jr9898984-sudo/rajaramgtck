

$(document).ready(function () {



    
    $(document).on('click', '#viewDirectorsButton', function () {
        let companyEntityId = $(this).data('company_entity_id');
        let entityName = $(this).data('entity_name');
        let directorsUrl = `/directors/${companyEntityId}`;
    
        
        // Open the modal immediately
        $('#editDirectorModal .modal-title').text('Directors for ' + entityName);
        var myModal = new bootstrap.Modal(document.getElementById('editDirectorModal'));
        myModal.show();
    
        // Empty the table before filling it (but avoid this if the data is already cached)
        let tableBody = $('#directorForm tbody');
        tableBody.empty();
    
        // Show placeholder loading message or empty state
        tableBody.append('<tr><td colspan="5" class="text-center">Loading directors...</td></tr>');

        $('#editDirectorModal .modal-footer a').attr('href', directorsUrl);


        
    
        // Fetch directors asynchronously
        $.ajax({
            url: "/get-storedirectors-details/" + companyEntityId, // Correct URL endpoint
            type: "GET",
            success: function (data) {
                console.log(data); // Debugging the response data
    
                // Remove the loading placeholder
                tableBody.empty();
    
                // Check if directors data is available
                if (data && Array.isArray(data) && data.length > 0) {
                    // Initialize a global counter for S.No
                    let serialNumber = 1;
                    let rows = ''; // Store rows in a variable to append all at once
    
                    // Loop through the directors and add a row for each
                    data.forEach(function (directorData) {
                        // Check if `directorData` contains the necessary fields
                        if (directorData.director_id && directorData.director_names) {
                            // Build each row in a variable (not yet adding to DOM)
                            var lastWorkingDate = directorData.dir_last_working_date ? directorData.dir_last_working_date : ''; // Use an empty string if no date is found
                            

                            rows += '<tr data-director-id="' + directorData.director_id + '">'; // Add data-director-id to the <tr>
                            rows += '<td>' + serialNumber + '</td>';
                            rows += '<td><input type="text" class="form-control director-name-input" value="' + directorData.director_names + '" data-director-id="' + directorData.director_id + '" disabled></td>';
                            rows += '<td><input type="text" class="form-control director-joining-date-input" value="' + formatDisplayDate(directorData.dir_date_of_joining) + '" data-director-id="' + directorData.director_id + '" data-original-value="' + directorData.dir_date_of_joining + '" disabled></td>';
                            rows += '<td><input type="text" class="form-control director-last-working-date-input" value="' + (lastWorkingDate ? formatDisplayDate(lastWorkingDate) : "Present") + '" data-director-id="' + directorData.director_id + '" data-original-value="' + lastWorkingDate + '" disabled><td>';
                            rows += '<td style="text-align: center;"><button class="btn btn-warning edit-director" data-joining-date="' + directorData.dir_date_of_joining + '" data-director-id="' + directorData.director_id + '" data-director-name="' + directorData.director_names + '">EDIT</button></td>';
                                 // rows += '<td style="text-align: center;"><button class="btn btn-danger delete-director" data-director-id="' + directorData.director_id + '" data-url="/destroydirectors/' + directorData.director_id + '">DELETE</button></td>';
                            rows += '</tr>';
    
                            // Increment the serial number for the next row
                            serialNumber++;
                        } else {
                            console.warn("Incomplete director data:", directorData);
                        }
                    });
    
                    // Append all rows at once after the loop
                    tableBody.append(rows);
    
                } else {
                    tableBody.append('<tr><td colspan="5" class="text-center">No directors found.</td></tr>');
                }
            },
            error: function () {
                alert('Error fetching directors. Please try again later.');
            }
        });
    });
    $(document).on('click', '.edit-director', function (event) {
        event.preventDefault(); // Prevent form submission or page refresh
        
        var $row = $(this).closest('tr');
    
        // Enable the inputs for editing
        $row.find('.director-name-input').prop('disabled', false);
        $row.find('.director-joining-date-input')
            .prop('disabled', false)
            .val($row.find('.director-joining-date-input').data('original-value')) // Restore original value
            .attr('type', 'date');
        $row.find('.director-last-working-date-input')
            .prop('disabled', false)
            .val($row.find('.director-last-working-date-input').data('original-value')) // Restore original value
            .attr('type', 'date');
    
        // Change button text and class to indicate update mode
        $(this).text('UPDATE').removeClass('btn-warning edit-director').addClass('btn-success update-director');
    });
    
    
    function formatDisplayDate(dateString) {
        if (!dateString) return 'Present'; // Default for empty or null dates
        const date = new Date(dateString);
        const options = { day: 'numeric', month: 'short', year: 'numeric' }; // Formatting options
        return date.toLocaleDateString('en-US', options);
    }



    $(document).on('click', '.update-director', function (event) {
        event.preventDefault();
    
        var $row = $(this).closest('tr');
        var directorId = $row.find('.director-name-input').data('director-id');
        var updatedName = $row.find('.director-name-input').val();
        var updatedJoiningDate = $row.find('.director-joining-date-input').val();
        var updatedLastWorkingDate = $row.find('.director-last-working-date-input').val(); // Get Last Working Date
    
        var $button = $(this);
    
        // Normalize Last Working Date to treat empty or null as a default empty string
        var originalLastWorkingDate = $row.find('.director-last-working-date-input').data('original-last-working-date') || '';
    
        // Only trigger the AJAX request if there was a change in the director details
        if (updatedName !== $row.find('.director-name-input').data('original-name') ||
            updatedJoiningDate !== $row.find('.director-joining-date-input').data('original-joining-date') ||
            updatedLastWorkingDate !== originalLastWorkingDate) {
    
            $.ajax({
                url: '/update-director/' + directorId, // Dynamic URL with directorId
                type: 'GET', // Use POST for updating
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                    _method: 'GET', // Simulate PUT request using _method
                    director_names: updatedName,
                    dir_date_of_joining: updatedJoiningDate,
                    dir_last_working_date: updatedLastWorkingDate // Send Last Working Date
                },
                success: function (response) {
                    if (response.success) {
                        // Disable inputs and update button text
                        $row.find('.director-name-input').prop('disabled', true);
                        $row.find('.director-joining-date-input').prop('disabled', true);
                        $row.find('.director-last-working-date-input').prop('disabled', true); // Disable Last Working Date
    
                        $button.text('EDIT').removeClass('btn-success update-director').addClass('btn-warning edit-director');
    
                        // Optionally, save the updated data to data-original-attributes for future comparison
                        $row.find('.director-name-input').data('original-name', updatedName);

                        // Format and update the joining date
                        $row.find('.director-joining-date-input').data('original-joining-date', updatedJoiningDate).attr('type', 'text') // Change input type to text for formatted display.val(formatDisplayDate(updatedJoiningDate)); // Format the date
                        
                        // Format and update the last working date
                        $row.find('.director-last-working-date-input')
                            .data('original-last-working-date', updatedLastWorkingDate)
                            .attr('type', 'text') // Change input type to text for formatted display
                            .val(updatedLastWorkingDate ? formatDisplayDate(updatedLastWorkingDate) : 'Present'); // Format the date or show "Present"
                        
                        alert('Director details updated successfully!');
                    } else {
                        alert('Failed to update director details.');
                    }
                },
                error: function (error) {
                    alert('Error: ' + (error.responseJSON.message || 'An unknown error occurred.'));
                }
            });
        } else {
            // If no changes are detected, just append the current values and disable the fields again
            $row.find('.director-name-input').prop('disabled', true).val(updatedName);
            $row.find('.director-joining-date-input').prop('disabled', true).val(updatedJoiningDate);
            
            // If the Last Working Date has no value, ensure it’s treated as empty
            $row.find('.director-last-working-date-input')
            .data('original-last-working-date', updatedLastWorkingDate)
            .attr('type', updatedLastWorkingDate ? 'date' : 'text') // Set input type
            .prop('disabled', true)
            .val(updatedLastWorkingDate || 'Present'); // Set value to 'Present' if empty

    
            // Change the button back to 'EDIT'
            $button.text('EDIT').removeClass('btn-success update-director').addClass('btn-warning edit-director');
    
            // Optionally, save the updated data to data-original-attributes for future comparison
            $row.find('.director-name-input').data('original-name', updatedName);
            $row.find('.director-joining-date-input').data('original-joining-date', updatedJoiningDate);
            $row.find('.director-last-working-date-input').data('original-last-working-date', updatedLastWorkingDate); // Store Last Working Date
    
            alert('No changes detected, values retained.');
        }
    });
    
   // Handle DELETE action for directors
$(document).on('click', '.delete-director', function(event) {
    event.preventDefault();  // Prevent default behavior (form submission or link click)

    var directorId = $(this).data('director-id');  // Get the director's ID
    var url = $(this).data('url');  // Get the URL from the data-url attribute

    console.log('Director ID:', directorId); // Verify if directorId is correct

    // Confirm before deleting
    if (confirm('Are you sure you want to delete this director?')) {
        // Make the AJAX request to delete the director
        $.ajax({
            url: url, // Use the dynamic URL
            type: 'GET', // Use POST instead of GET to handle deletion properly
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                _method: 'GET' // Simulate DELETE request using _method
            },
            success: function(response) {
                // Optionally, remove the row from the table (without closing the modal)
                var $row = $('tr[data-director-id="' + directorId + '"]');
                if ($row.length) {
                    $row.remove();  // Remove the row if it exists
                } else {
                    console.log('Row not found for director ID:', directorId); // Debugging message
                }

                // Reassign serial numbers after removal
                reassignSerialNumbers();

                // Show success message
                alert(response.message);

                // Keep the modal open by not closing it here
            },
            error: function(error) {
                alert('Error: ' + (error.responseJSON.message || 'An unknown error occurred.'));
            }
        });
    }
});

// Function to reassign serial numbers after row removal
function reassignSerialNumbers() {
    // Loop through all rows in the table and update the serial number
    $('#directorForm tbody tr').each(function(index) {
        // Update the serial number in the first column (index + 1)
        $(this).find('td:first').text(index + 1);
    });
}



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
                const startDateField = document.getElementById('position_start_date_field');
                const endDateField = document.getElementById('position_end_date_field');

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






// Utility function to clear or populate form fields
function clearOrPopulateFields(fields, data = {}) {
    fields.forEach(field => {
        document.getElementById(field).value = data[field] || '';
    });  
}

// Function to handle form submission and validation
function handleFormSubmit(form) {
    form.addEventListener('submit', function(event) {
        // Check for validity before submission
        if (!form.checkValidity()) {
            event.preventDefault(); // Prevent form submission
            event.stopPropagation(); // Stop further event propagation
            // Optional: alert the user
            // alert("Please fill out all required fields correctly.");
        }
        form.classList.add('was-validated'); // Add validation class
    });
}

// Initialize forms
const contactForm = document.getElementById('contactForm');
handleFormSubmit(contactForm);

const addressForm = document.getElementById('addressForm');
handleFormSubmit(addressForm);

const paymentForm = document.getElementById('paymentForm');
handleFormSubmit(paymentForm);

// const allIdentityForm = document.getElementById('allIdentityForm');
// handleFormSubmit(allIdentityForm);

const identityForm = document.getElementById('identityForm');
handleFormSubmit(identityForm);
const jobForm = document.getElementById('jobForm');
handleFormSubmit(jobForm);

// Function to set contact data
function setContactData(contact = {}) {
    const contactFields = [
        'mobile_number',
        'alternate_mobile_number',
        'official_email',
        'personal_email',
        'work_phone_number'
    ];

    clearOrPopulateFields(contactFields, contact);

    const modalTitle = document.getElementById('editContactModalLabel');
    const submitButton = document.getElementById('updateContactBtn');

    if (Object.keys(contact).length > 0) {
        contactForm.action = `{{ url('store-contact-info') }}/${contact.con_id}`;
        modalTitle.innerText = 'Edit Contact Information';
        submitButton.innerText = 'Update';
        document.getElementById('con_id').value = contact.con_id;
    } else {
        contactForm.action = "{{ url('store-contact-info') }}";
        modalTitle.innerText = 'Add Contact Information';
        submitButton.innerText = 'Submit';
        document.getElementById('con_id').value = '';
    }
}

function setEducationData(education = {}) {
    const educationFields = [
        'employee_personal_id',
        'degree_name',
        'college_name',
        'branch_name',
        'degree_joining_date',
        'degree_ending_date',
        'degree_status',
        'cgpa',
    ];

    clearOrPopulateFields(educationFields, education);

    const modalTitle = $('#editEducationModalLabel');
    const submitButton = $('#updateEducationtBtn');
    const educationForm = $('#educationForm'); // Make sure this is the form's ID

    if (Object.keys(education).length > 0) {
        educationForm.attr('action', `{{ url('store-education-info') }}/${education.education_id}`); // Use .attr() for setting attributes
        modalTitle.text('Edit Education Information');
        submitButton.text('Update');
        $('#education_id').val(education.education_id);
    } else {
        educationForm.attr('action', "{{ url('store-education-info') }}"); // Set the default form action
        modalTitle.text('Add Education Information');
        submitButton.text('Submit');
        $('#education_id').val('');
    }
}




$('#degree_status').change(function() {
    if ($(this).val() === 'completed') {
        $('#degree_ending_date_field').show();
        $('#degree_ending_date').attr('required', 'required');
    } else {
        $('#degree_ending_date_field').hide();
        $('#degree_ending_date').removeAttr('required');
    }
     });



function setexpData(exp = {}) {
    const expFields = [
        'company_name',
        'job_title',
        'date_of_joining',
        'date_of_relieving',
        'pincode',
        'state_id',
        'city_id',
    ];

    clearOrPopulateFields(expFields, exp);

    const modalTitle = $('#editexpModalLabel');
    const submitButton = $('#updateexpBtn');
    const expForm = $('#expForm'); // Ensure this is the form's ID

    if (Object.keys(exp).length > 0) {
        expForm.attr('action', `{{ url('store-exp-info') }}/${exp.exp_id}`); // Use .attr() to set action attribute
        modalTitle.text('Edit Experience Information');
        submitButton.text('Update');
        $('#exp_id').val(exp.exp_id);
    } else {
        expForm.attr('action', "{{ url('store-exp-info') }}"); // Default form action for adding new data
        modalTitle.text('Add Experience Information');
        submitButton.text('Submit');
        $('#exp_id').val(''); // Clear the exp_id for new entry
    }
}



document.addEventListener('DOMContentLoaded', function() {
    // Function to handle PF member selection
    const pfMemberSelect = document.getElementById('pf_member');
    const pfDetails = document.getElementById('pf_details');
    const pfDetailsUan = document.getElementById('pf_details_uan');
    const pfDetailsPfNumber = document.getElementById('pf_details_current_pf_number');

    // Function to handle ESIC member selection
    const esicSelect = document.getElementById('select_esic_member');
    const esicDetails = document.getElementById('esic_details');

    // Function to toggle the display of PF fields based on selection
    function togglePfDetails() {
        const isPfMember = pfMemberSelect.value === 'yes';
        pfDetails.style.display = isPfMember ? '' : 'none';
        pfDetailsUan.style.display = isPfMember ? '' : 'none';
        pfDetailsPfNumber.style.display = isPfMember ? '' : 'none';
    }

    // Function to toggle the display of ESIC fields based on selection
    function toggleEsicDetails() {
        const isEsicMember = esicSelect.value === 'yes';
        esicDetails.style.display = isEsicMember ? '' : 'none';
    }

    // Initial toggle based on current values
    togglePfDetails();
    toggleEsicDetails();

    // Add event listeners for dynamic updating
    pfMemberSelect.addEventListener('change', togglePfDetails);
    esicSelect.addEventListener('change', toggleEsicDetails);
});


document.addEventListener("DOMContentLoaded", function() {
    const experienceSelect = document.getElementById('experience');
    const yearsOfExperienceContainer = document.getElementById('years_of_experience_container');
    const yearsOfExperienceField = document.getElementById('years_of_experience'); // Assume this is the ID of the input field
    
    // Show/Hide the "Years of Experience" field based on the selected option
    experienceSelect.addEventListener('change', function() {
        if (experienceSelect.value === 'yes') {
            yearsOfExperienceContainer.style.display = 'block';
            yearsOfExperienceField.setAttribute('required', 'required');
        } else {
            yearsOfExperienceContainer.style.display = 'none';
            yearsOfExperienceField.removeAttribute('required');
        }
    });

    // Initial check for the pre-selected value
    if (experienceSelect.value === 'yes') {
        yearsOfExperienceContainer.style.display = 'block';
        yearsOfExperienceField.setAttribute('required', 'required');
    }
});

// JavaScript to Toggle Fields Based on Selection
document.addEventListener('DOMContentLoaded', function() {
    // Toggle PF details
    const pfMember = document.getElementById('pf_member');
    const pfDetails = document.getElementById('pf_details');
    const pfUanField = document.getElementById('pf_details_uan'); // Assuming this is UAN input
    const pfNumberField = document.getElementById('pf_details_current_pf_number'); // Assuming this is PF number input
    const uan_linked_field = document.getElementById('uan_linked_field'); // Assuming this is PF number input

    uan_linked_field


    pfMember.addEventListener('change', function() {
        if (pfMember.value === 'yes') {
            pfDetails.style.display = '';
            pfUanField.style.display = '';
            pfNumberField.style.display = '';
            uan_linked_field.style.display = '';

            uan_linked_field.setAttribute('required', 'required');
            pfUanField.setAttribute('required', 'required');
            pfNumberField.setAttribute('required', 'required');
        } else {
            pfDetails.style.display = 'none';
            pfUanField.style.display = 'none';
            pfNumberField.style.display = 'none';
            uan_linked_field.style.display = 'none';

            uan_linked_field.removeAttribute('required', 'required');
            pfUanField.removeAttribute('required');
            pfNumberField.removeAttribute('required');
        }   
    });

      // Toggle ESIC details visibility and required attribute
const esicMember = document.getElementById('select_esic_member');
const esicDetails = document.getElementById('esic_details');
const esicNumberField = document.getElementById('esic_number'); // ESIC number input

esicMember.addEventListener('change', function() {
    // Show or hide the ESIC details based on the selected value
    if (esicMember.value === 'yes') {
        esicDetails.style.display = ''; // Show the ESIC number field
        esicNumberField.setAttribute('required', 'required'); // Make the ESIC number input required
    } else {
        esicDetails.style.display = 'none'; // Hide the ESIC number field
        esicNumberField.removeAttribute('required'); // Remove the required attribute
    }
});

// Optionally, initialize the form state based on the current selection
if (esicMember.value === 'yes') {
    esicDetails.style.display = ''; // Show the ESIC number field
    esicNumberField.setAttribute('required', 'required'); // Ensure it's required
} else {
    esicDetails.style.display = 'none'; // Hide the ESIC number field
    esicNumberField.removeAttribute('required'); // Ensure it's not required
}
});

document.addEventListener('DOMContentLoaded', function () {
    const allIdentityForm = document.getElementById('identityForm');
    const aadhaarFile = document.getElementById('aadhaar_edit_file');
    const aadhaarNumberInput = document.getElementById('aadhaar_card_number');
    const panFile = document.getElementById('pan_edit_file');
    const panNumberInput = document.getElementById('pan_card_number');

    // Original Aadhaar and PAN numbers for comparison
    const originalAadhaarNumber = aadhaarNumberInput.value;
    const originalPanNumber = panNumberInput.value;

    // Initial required settings
    aadhaarFile.required = false;
    aadhaarNumberInput.required = false;
    panFile.required = false;
    panNumberInput.required = false;

    allIdentityForm.addEventListener('submit', function (e) {
        let valid = true;

        // Check if Aadhaar number has changed and no Aadhaar document is uploaded
        if (aadhaarNumberInput.value !== originalAadhaarNumber && aadhaarFile.files.length === 0) {
            e.preventDefault();
            aadhaarFile.required = true;
            aadhaarNumberInput.required = true;
            valid = false;

            showAlert('Please upload the Aadhaar document.');
        } else {
            // Reset required fields if the document is uploaded or number is valid
            aadhaarFile.required = false;
            aadhaarNumberInput.required = false;
        }

        // Check if PAN number has changed and no PAN document is uploaded
        if (panNumberInput.value !== originalPanNumber && panFile.files.length === 0) {
            e.preventDefault();
            panNumberInput.required = true;
            panFile.required = true;
            valid = false;

            showAlert('Please upload the PAN document.');
        } else {
            // Reset required fields if the document is uploaded or number is valid
            panFile.required = false;
            panNumberInput.required = false;
        }

        // Additional visual feedback for required fields (if desired)
        if (!valid) {
            if (aadhaarFile.required) {
                aadhaarFile.classList.add('is-invalid'); // Bootstrap class example for styling
            }
            if (panFile.required) {
                panFile.classList.add('is-invalid'); // Bootstrap class example for styling
            }
        }
    });
});

// Function to show custom alert modals instead of standard alert
function showAlert(message) {
    alert(message); // Replace this with your custom modal logic if desired
}


function toggleHandicappedFileGroup() {
        var handicappedSelect = document.getElementById('physical_handicapped');
        var fileGroup = document.getElementById('handicapped_file_group');
        
        // Show the file upload group if 'yes' is selected
        if (handicappedSelect.value === 'yes') {
            fileGroup.style.display = 'block';
        } else {
            fileGroup.style.display = 'none';
        }
    }

    // Initialize the state based on the selected value
    document.addEventListener('DOMContentLoaded', function() {
        toggleHandicappedFileGroup();
    });




    $(document).ready(function() {
        // Mask for Aadhaar number (12 digits)
            $('#aadhaar_card_number').mask('9999 9999 9999', {
                placeholder: "XXXX XXXX XXXX"
            });
            $('#aadhaar_edit_number_input').mask('9999 9999 9999', {
                placeholder: "XXXX XXXX XXXX"
            });
    
        $('#pan_card_number').mask('AAAAA9999A', {
            translation: {
                'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
                '9': { pattern: /[0-9]/ }  // Only digits
            },
        placeholder: "AAAAA9999A"
        });
        $('#pan_card_number').on('input', function() {
        this.value = this.value.toUpperCase();
        });
    
        $('#esic_number').mask('AA999999999999999', {
            translation: {
                'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
                '9': { pattern: /[0-9]/ }  // Only digits
            },
        placeholder: "AA999999999999999"
        });
        $('#esic_number').on('input', function() {
        this.value = this.value.toUpperCase();
        });
    
    
    
    
        $('#pan_edit_card_number_input').mask('AAAAA9999A', {
            translation: {
                'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
                '9': { pattern: /[0-9]/ }  // Only digits
            },
        placeholder: "AAAAA9999A"
        });
        $('#pan_edit_card_number_input').on('input', function() {
        this.value = this.value.toUpperCase();
        });
    
    
         // Mask for Bank Account Number (assuming 10-18 digits)
        $('#bank_account_number').mask('000000000000000000', {
            placeholder: "________________"
        });
    
        $('#ifsc_code_input').mask('AAAA0999999', {
            translation: {
                'A': { pattern: /[A-Za-z]/ },    // Allows only uppercase letters
                '0': { pattern: /0/, fallback: '0' },  // Fixed character '0'
                '9': { pattern: /[0-9]/ }
            },
            placeholder: "XXXX0XXXXXX"  // Placeholder to guide user input
        });
        $('#ifsc_code_input').on('input', function() {
        this.value = this.value.toUpperCase();
        });
    
        $('#official_email').mask("A", {
                    translation: {
                        "A": { pattern: /[\w@\-.+]/, recursive: true }
                    },
                    placeholder: "example@domain.com"
                });
        $('#personal_email').mask("A", {
            translation: {
                "A": { pattern: /[\w@\-.+]/, recursive: true }
        },
            placeholder: "example@domain.com"
        });
    });

    $('#paymentForm').on('submit', function(e) {
        e.preventDefault(); // Prevent the default form submission first to handle validation
    
        var bankFile = $('#bank_file')[0].files.length;
        var bankNumber = $('#bank_account_number'); // Bank number input field
        var originalBankNumber = $('#bank_account_number').data('original'); // Original bank number from data attribute
        var isEditMode = $('#paymentForm').data('edit-mode'); // Edit mode check from a data attribute
    
        // Check if in edit mode and bank number has changed
        if (isEditMode && bankNumber.val() !== originalBankNumber && bankFile === 0) {
            alert('Please upload a bank document because the bank number was changed.');
            return; // Prevent form submission
        }
    
        // Check if not in edit mode and no bank file is uploaded
        if (!isEditMode && bankFile === 0) {
            alert('Please upload a bank document before submitting the form.');
            return; // Prevent form submission
        }
    
        // Now, handle dynamic validation for bank account number
        var accountNumberField = $('#bank_account_number');
        var accountNumberError = $('#bank_account_number_error');
        var accountNumberRegex = /^\d{10,16}$/; // Regex for valid account number (10-16 digits)
    
        // Run the validation function
        validateInput(accountNumberField, accountNumberError, accountNumberRegex);
    
        // If input is valid, proceed with the form submission
        if (accountNumberError.is(':hidden')) {
            this.submit(); // Submit the form if everything is valid
        }
    });
    
    // Reusable input validation function
    function validateInput(inputElement, errorElement, regex) {
        var inputValue = inputElement.val();
    
        // Validate the input based on the regex pattern
        if (regex.test(inputValue)) {
            errorElement.hide(); // Hide error message
            inputElement.removeClass('is-invalid').addClass('is-valid'); // Update classes
        } else {
            errorElement.show(); // Show error message
            inputElement.removeClass('is-valid').addClass('is-invalid'); // Update classes
        }
    }

    
    

    


