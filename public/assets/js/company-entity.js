

$(document).on('click', '#viewDirectorsBtn', function() {
    // Get the company_entity_id and entity_name from the data attributes
    var company_entity_id = $(this).data('company_entity_id');
    var entity_name = $(this).data('entity_name');

    console.log("Company Entity ID:", company_entity_id);
    console.log("Entity Name:", entity_name);

    // Set the modal title dynamically based on the entity_name
    $('#editDirectorModal .modal-title').text('Edit Directors for ' + entity_name);

    // Show the modal
    $('#editDirectorModal').modal('show');

    // Make AJAX request to get the directors list
    $.ajax({
        url: '/get-directors/' + company_entity_id, // Replace with your actual route
        type: 'GET',
        data: { company_entity_id: company_entity_id },
        dataType: 'json',
        beforeSend: function() {
            // Optional: Show loading spinner
            $('#editDirectorsForm').html('<p>Loading directors...</p>');
        },
        success: function(response) {
            console.log("AJAX Response:", response);

            // Check if response.success is true and directors data is available
            if (response.success && response.directors && response.directors.length > 0) {
                var formHtml = '<table class="table table-bordered"><thead><tr><th>S.No</th><th>Director Name</th><th>Action</th></tr></thead><tbody>';

                // Loop through the directors in the response and generate rows
                $.each(response.directors, function(index, director) {
                    formHtml += '<tr>';
                    formHtml += '<td>' + (index + 1) + '</td>';
                    formHtml += '<td>' + director.name + '</td>';
                    formHtml += '<td><button class="btn btn-primary btn-sm">Edit</button></td>';
                    formHtml += '</tr>';
                });

                formHtml += '</tbody></table>';

                // Populate the form with the generated HTML
                $('#editDirectorsForm').html(formHtml);
            } else {
                // If no directors are available or empty list
                $('#editDirectorsForm').html('<p>No directors data available to edit.</p>');
            }
        },
        error: function(xhr, status, error) {
            console.error("Error fetching directors:", error);
            // Show a generic error message if the AJAX request fails
            $('#editDirectorsForm').html('<p>Failed to load directors. Please try again later.</p>');
        }
    });
});


// let entity_pincode = $(this).data('entity_pincode');

// $("#entity_pincode").on('blur', function () {
//     var pincode = $(this).val().trim();
//     console.log(pincode);

//     // Clear previous errors and reset dropdowns if not already selected
//     $('#errorContainer').html('');
//     if (!$("select[name='StatutoryStateSelect']").val()) {
//         $("select[name='StatutoryStateSelect']").empty().append('<option value="">Select State Name</option>').prop('disabled', true);
//     }
//     if (!$("select[name='StatutoryCitySelect']").val()) {
//         $("select[name='StatutoryCitySelect']").empty().append('<option value="">Select City Name</option>').prop('disabled', true);
//     }

//     if (pincode.length === 6 && !isNaN(pincode)) {
//         $.ajax({
//             url: `https://api.postalpincode.in/pincode/${pincode}`,
//             type: "GET",
//             success: function (data) {
//                 if (data[0].Status === "Success") {
//                     var postOffices = data[0].PostOffice;

//                     if (postOffices.length > 0) {
//                         var state = postOffices[0].State;
//                         var city = postOffices[0].District;

//                         // Check and set state dropdown if not already selected
//                         if (!$("select[name='StatutoryStateSelect']").val()) {
//                             $("select[name='StatutoryStateSelect']")
//                                 .append(`<option value="${state}" selected>${state}</option>`)
//                                 .prop('disabled', false);
//                         }

//                         // Check and set city dropdown if not already selected
//                         if (!$("select[name='StatutoryCitySelect']").val()) {
//                             $("select[name='StatutoryCitySelect']")
//                                 .append(`<option value="${city}" selected>${city}</option>`)
//                                 .prop('disabled', false);
//                         }
//                     }
//                 } else {
//                     showError("Invalid Pincode. Please try again.");
//                 }
//             },
//             error: function () {
//                 showError("Error retrieving data. Please try again.");
//             }
//         });
//     } else {
//         showError("Please enter a valid 6-digit Pincode.");
//     }
// });

// // Function to display errors
// function showError(message) {
//     $('#errorContainer').html(`<div class="error-message">${message}</div>`);
// }



$(document).ready(function() {
    // Apply input masks and convert input to uppercase
    if ($('#pan').length) {
        $('#pan').mask('AAAAA9999A', {
            translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
            placeholder: "AAAAA9999A"
        }).on('input', function() { this.value = this.value.toUpperCase(); });
    }
    $('#esic_number').mask('AA999999999999999', {
        translation: { '9': { pattern: /[0-9]/ }, 'A': { pattern: /[A-Za-z]/ } },
        placeholder: "YY677676767676767"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#gst_number').mask('99AAAA9999A9Z9', {
        translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
        placeholder: "XXAAAA9999A1Z9"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#tan').mask('AAAA99999A', {
        translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
        placeholder: "AAAAXXXXXA"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#lin_number').mask('A9999999', {
        translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
        placeholder: "AXXXXXXX"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#pf_code_number').mask('AAAAA9999999A', {
        translation: { 'A': { pattern: /[A-Za-z]/ }, '9': { pattern: /[0-9]/ } },
        placeholder: "AAAAAXXXXXXXA"
    }).on('input', function() { this.value = this.value.toUpperCase(); });

    $('#entity_pincode').mask('000000', {
    translation: {
        '0': { pattern: /[0-9]/, optional: false }
    },
        placeholder: ""  // Placeholder with underscores
    }).on('input', function() {
        // You can add any custom logic here if needed, such as validation
    });

    // validateField('tan', 'tanError', /^[A-Z]{4}[0-9]{5}[A-Z]{1}$/);
    // validateField('lin_number', 'linError', /^[A-Z]{1}[0-9]{7}$/);

});

document.addEventListener('DOMContentLoaded', function () {
    const originalGstNumber = document.getElementById('original_gst_number')?.value || '';

    function toggleGstDocumentField() {
        const gstRegisteredDropdown = document.getElementById('gst_registered');
        const gstDocumentField = document.getElementById('gst_document_field');
        const gstNumberField = document.getElementById('gst_number_field');
        const gstDocumentInput = document.getElementById('gst_document');
        const gstNumberInput = document.getElementById('gst_number');
        const updateGstDocumentField = document.getElementById('update_gst_document_field');

        if (!gstRegisteredDropdown) return;

        const isGstRegisteredYes = gstRegisteredDropdown.value === 'Yes';

        // Show or hide GST fields based on 'Yes' selection
  // Show or hide GST fields based on 'Yes' selection
if (gstDocumentField) {
    gstDocumentField.style.display = isGstRegisteredYes ? 'block' : 'none';
}
if (gstNumberField) {
    gstNumberField.style.display = isGstRegisteredYes ? 'block' : 'none';
}
if (updateGstDocumentField) {
    updateGstDocumentField.style.display = isGstRegisteredYes ? 'block' : 'none';
}

        // Set 'required' attribute based on selection
        if (isGstRegisteredYes) {
            gstNumberInput.setAttribute('required', 'required');
        } else {
            gstDocumentInput.removeAttribute('required');
            gstNumberInput.removeAttribute('required');
        }
    }

    function validateGstDocumentOnSubmit(event) {
        const gstRegisteredDropdown = document.getElementById('gst_registered');
        const gstNumberInput = document.getElementById('gst_number');
        const gstDocumentInput = document.getElementById('gst_document');
        const formNameValue = document.getElementById('form_name_value'); // Add/Edit form type

        if (!gstRegisteredDropdown || !gstNumberInput || !gstDocumentInput) return;

        const gstNumberChanged = gstNumberInput.value !== originalGstNumber;

        // Case 1: GST Registered is 'Yes', GST number changed, but GST document is not provided
        if (
            gstRegisteredDropdown.value === 'Yes' &&
            formNameValue?.value === '1' &&
            gstNumberChanged &&
            !gstDocumentInput.value
        ) {
            event.preventDefault();
            alert("Please upload the GST document due to the change in GST number.");
            gstDocumentInput.setAttribute('required', 'required');
            return; // Stop further validation
        }

        // Case 2: GST Registered is 'Yes', GST Number provided, but GST Document missing
        if (
            gstRegisteredDropdown.value === 'Yes' &&
            gstNumberInput.value &&
            !gstDocumentInput.value
        ) {
            event.preventDefault();
            alert("Please upload the GST document.");
            return; // Stop further validation
        }

        // Case 3: If 'Yes' is selected and no GST document entered in Add form
        if (
            gstRegisteredDropdown.value === 'Yes' &&
            !gstDocumentInput.value &&
            formNameValue?.value === '1' // Add form
        ) {
            event.preventDefault();
            alert("Please upload the GST document as GST is registered.");
            gstDocumentInput.setAttribute('required', 'required');
        }

        // Case 4: If 'Yes' is selected and GST number is not entered
        if (
            gstRegisteredDropdown.value === 'Yes' &&
            !gstNumberInput.value
        ) {
            event.preventDefault();
            alert("Please enter the GST number as GST is registered.");
            gstNumberInput.setAttribute('required', 'required');
        }
    }

    // Add event listeners
    document.getElementById('gst_registered')?.addEventListener('change', toggleGstDocumentField);
    document.querySelector('form')?.addEventListener('submit', validateGstDocumentOnSubmit);

    // Trigger the toggle function initially
    toggleGstDocumentField();
});

document.addEventListener('DOMContentLoaded', function () {
    const originalEsicNumber = document.getElementById('original_esic_number')?.value || '';

    function toggleEsicDocumentField() {
        const esicRegisteredDropdown = document.getElementById('esic_registered');
        const esicDocumentField = document.getElementById('esic_document_field');
        const esicNumberField = document.getElementById('esic_number_field');
        const esicDocumentInput = document.getElementById('esic_document');
        const esicNumberInput = document.getElementById('esic_number');
        const updateEsicDocumentField = document.getElementById('update_esic_document_field');

        if (!esicRegisteredDropdown) return;

        const isEsicRegisteredYes = esicRegisteredDropdown.value === 'Yes';
// Show or hide ESIC fields based on 'Yes' selection
if (esicDocumentField) {
    esicDocumentField.style.display = isEsicRegisteredYes ? 'block' : 'none';
}
if (esicNumberField) {
    esicNumberField.style.display = isEsicRegisteredYes ? 'block' : 'none';
}
if (updateEsicDocumentField) {
    updateEsicDocumentField.style.display = isEsicRegisteredYes ? 'block' : 'none';
}

        // Set 'required' attribute based on selection
        if (isEsicRegisteredYes) {
            esicNumberInput.setAttribute('required', 'required');
        } else {
            esicDocumentInput.removeAttribute('required');
            esicNumberInput.removeAttribute('required');
        }
    }

    function validateEsicDocumentOnSubmit(event) {
        const esicRegisteredDropdown = document.getElementById('esic_registered');
        const esicNumberInput = document.getElementById('esic_number');
        const esicDocumentInput = document.getElementById('esic_document');
        const formNameValue = document.getElementById('form_name_value'); // Add/Edit form type

        if (!esicRegisteredDropdown || !esicNumberInput || !esicDocumentInput) return;

        const esicNumberChanged = esicNumberInput.value !== originalEsicNumber;

        // Case 1: ESIC Registered is 'Yes', ESIC number changed, but ESIC document is not provided
        if (
            esicRegisteredDropdown.value === 'Yes' &&
            formNameValue?.value === '1' &&
            esicNumberChanged &&
            !esicDocumentInput.value
        ) {
            event.preventDefault();
            alert("Please upload the ESIC document due to the change in ESIC number.");
            esicDocumentInput.setAttribute('required', 'required');
            return; // Stop further validation
        }

        // Case 2: ESIC Registered is 'Yes', ESIC Number provided, but ESIC Document missing
        if (
            esicRegisteredDropdown.value === 'Yes' &&
            esicNumberInput.value &&
            !esicDocumentInput.value
        ) {
            event.preventDefault();
            alert("Please upload the ESIC document.");
            return; // Stop further validation
        }

        // Case 3: If 'Yes' is selected and no ESIC number entered in Add form
        if (
            esicRegisteredDropdown.value === 'Yes' &&
            !esicNumberInput.value &&
            formNameValue?.value === '1' // Add form
        ) {
            event.preventDefault();
            alert("Please enter the ESIC number as ESIC is registered.");
            esicNumberInput.setAttribute('required', 'required');
        }

        // Case 4: If 'Yes' is selected and ESIC number is not entered
        if (
            esicRegisteredDropdown.value === 'Yes' &&
            !esicNumberInput.value
        ) {
            event.preventDefault();
            alert("Please enter the ESIC number as ESIC is registered.");
            esicNumberInput.setAttribute('required', 'required');
        }
    }

    // Add event listeners
    document.getElementById('esic_registered')?.addEventListener('change', toggleEsicDocumentField);
    document.querySelector('form')?.addEventListener('submit', validateEsicDocumentOnSubmit);

    // Trigger the toggle function initially
    toggleEsicDocumentField();
});

function toggleTanDocumentField() {
    // Get the TAN Registered dropdown and TAN fields
    const tanRegisteredDropdown = document.getElementById('tan_registered');
    const tanNumberField = document.getElementById('tan_field');

    // Show or hide the TAN fields based on the selected value
    if (tanRegisteredDropdown.value === 'Yes') {
        tanNumberField.style.display = 'block';
        tanNumberField.setAttribute('required', 'required'); // Set TAN number required
    } else {
        tanNumberField.style.display = 'none';
        tanNumberField.removeAttribute('required'); // Remove TAN number required
    }
}

// Call the function on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleTanDocumentField(); // Check initial state
});

// Add event listener for changes in the TAN Registered dropdown
document.getElementById('tan_registered').addEventListener('change', toggleTanDocumentField);
function toggleLinDocumentField() {
    // Get the LIN Registered dropdown and LIN fields
    const linRegisteredDropdown = document.getElementById('lin_registered');
    const linNumberField = document.getElementById('lin_number_field'); // LIN number field

    // Show or hide the LIN fields based on the selected value
    if (linRegisteredDropdown.value === 'Yes') {
        linNumberField.style.display = 'block';
        linNumberField.setAttribute('required', 'required'); // Set LIN number required
    } else {
        linNumberField.style.display = 'none';
        linNumberField.removeAttribute('required'); // Remove LIN number required
    }
}

// Call the function on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleLinDocumentField(); // Check initial state
});

// Add event listener for changes in the LIN Registered dropdown
document.getElementById('lin_registered').addEventListener('change', toggleLinDocumentField);


function togglepanDocumentField() {
    // Get the GST Registered dropdown and GST fields
    const panRegisteredDropdown = document.getElementById('pan_registered');
    const panDocumentField = document.getElementById('pan_file_field');
    const panNumberField = document.getElementById('pan_code_number_field');
    const panDocumentInput = document.getElementById('pan_file'); // GST Document input field

    // Show or hide the GST fields based on the selected value
    if (panRegisteredDropdown.value === 'Yes') {
        panDocumentField.style.display = 'block';
        panNumberField.style.display = 'block';
    // Set GST number required
    } else {
        panDocumentField.style.display = 'none';
        panNumberField.style.display = 'none';
        panDocumentField.removeAttribute('required'); // Remove document required
        panNumberField.removeAttribute('required'); // Remove GST number required
    }
}

// Function to check for GST document after form submission
function validatepanDocumentOnSubmit(event) {
    const panRegisteredDropdown = document.getElementById('pan_registered');
    const panNumberInput = document.getElementById('pan');
    const DocumentInput = document.getElementById('pan_file');

    // Check if GST Registered is "Yes" and GST Number is entered but GST Document is missing
    if (panRegisteredDropdown.value === 'Yes'  && panNumberInput.value && !panDocumentInput.value) {
        event.preventDefault(); // Prevent form submission
        alert("Please upload the pan document.");
    }
}
document.addEventListener('DOMContentLoaded', function () {
    const originalPanNumber = document.getElementById('original_pan_number')?.value || '';

    function togglePanDocumentField() {
        const panRegisteredDropdown = document.getElementById('pan_registered');
        const panDocumentField = document.getElementById('pan_code_number_field');
        const panNumberField = document.getElementById('pan_file_field');
        const panDocumentInput = document.getElementById('pan_file');
        const panNumberInput = document.getElementById('pan');
        const updatePanDocumentField = document.getElementById('update_pan_document_field');

        if (!panRegisteredDropdown) return;

        const isPanRegisteredYes = panRegisteredDropdown.value === 'Yes';

        // Show or hide PAN fields based on 'Yes' selection
        const fields = [panDocumentField, panNumberField, updatePanDocumentField];
        fields.forEach(field => {
            if (field) field.style.display = isPanRegisteredYes ? 'block' : 'none';
        });

        // Set 'required' attribute based on selection
        if (isPanRegisteredYes) {
            panNumberInput.setAttribute('required', 'required');
        } else {
            panDocumentInput.removeAttribute('required');
            panNumberInput.removeAttribute('required');
        }
    }

    function validatePanDocumentOnSubmit(event) {
        const panRegisteredDropdown = document.getElementById('pan_registered');
        const panNumberInput = document.getElementById('pan');
        const panDocumentInput = document.getElementById('pan_file');
        const formNameValue = document.getElementById('form_name_value'); // Add/Edit form type

        if (!panRegisteredDropdown || !panNumberInput || !panDocumentInput) return;

        const panNumberChanged = panNumberInput.value !== originalPanNumber;
        const isPanRegisteredYes = panRegisteredDropdown.value === 'Yes';

        // Case 1: PAN Registered is 'Yes', PAN number changed, but PAN document is not provided
        if (isPanRegisteredYes && formNameValue?.value === '1' && panNumberChanged && !panDocumentInput.value) {
            event.preventDefault();
            alert("Please upload the PAN document due to the change in PAN number.");
            panDocumentInput.setAttribute('required', 'required');
            return; // Stop further validation
        }

        // Case 2: PAN Registered is 'Yes', PAN Number provided, but PAN Document missing
        if (isPanRegisteredYes && panNumberInput.value && !panDocumentInput.value) {
            event.preventDefault();
            alert("Please upload the PAN document.");
            return; // Stop further validation
        }

        // Case 3: If 'Yes' is selected and no PAN number entered in Add form
        if (isPanRegisteredYes && !panNumberInput.value && formNameValue?.value === '1') {
            event.preventDefault();
            alert("Please enter the PAN number as PAN is registered.");
            panNumberInput.setAttribute('required', 'required');
        }

        // Case 4: If 'Yes' is selected and PAN number is not entered
        if (isPanRegisteredYes && !panNumberInput.value) {
            event.preventDefault();
            alert("Please enter the PAN number as PAN is registered.");
            panNumberInput.setAttribute('required', 'required');
        }
    }

    // Add event listeners
    document.getElementById('pan_registered')?.addEventListener('change', togglePanDocumentField);
    document.querySelector('form')?.addEventListener('submit', validatePanDocumentOnSubmit);

    // Trigger the toggle function initially
    togglePanDocumentField();
});


document.addEventListener('DOMContentLoaded', function () {
    const originalPfNumber = document.getElementById('original_pf_number')?.value || '';

    function togglePfDocumentField() {
        const pfRegisteredDropdown = document.getElementById('pf_registered');
        const pfDocumentField = document.getElementById('pf_file_field');
        const pfNumberField = document.getElementById('pf_code_number_field');
        const pfDocumentInput = document.getElementById('pf_file');
        const pfNumberInput = document.getElementById('pf_code_number');
        const updatePfDocumentField = document.getElementById('update_pf_document_field');

        if (!pfRegisteredDropdown) return;

        const isPfRegisteredYes = pfRegisteredDropdown.value === 'Yes';

       // Show or hide PF fields based on 'Yes' selection
if (pfDocumentField) {
    pfDocumentField.style.display = isPfRegisteredYes ? 'block' : 'none';
}
if (pfNumberField) {
    pfNumberField.style.display = isPfRegisteredYes ? 'block' : 'none';
}
if (updatePfDocumentField) {
    updatePfDocumentField.style.display = isPfRegisteredYes ? 'block' : 'none';
}

        // Set 'required' attribute based on selection
        if (isPfRegisteredYes) {
            pfNumberInput.setAttribute('required', 'required');
        } else {
            pfDocumentInput.removeAttribute('required');
            pfNumberInput.removeAttribute('required');
        }
    }

    function validatePfDocumentOnSubmit(event) {
        const pfRegisteredDropdown = document.getElementById('pf_registered');
        const pfNumberInput = document.getElementById('pf_code_number');
        const pfDocumentInput = document.getElementById('pf_file');
        const formNameValue = document.getElementById('form_name_value'); // Add/Edit form type

        if (!pfRegisteredDropdown || !pfNumberInput || !pfDocumentInput) return;

        const pfNumberChanged = pfNumberInput.value !== originalPfNumber;

        // Case 1: PF Registered is 'Yes', PF number changed, but PF document is not provided
        if (
            pfRegisteredDropdown.value === 'Yes' &&
            formNameValue?.value === '1' && // Add form
            pfNumberChanged &&
            !pfDocumentInput.value
        ) {
            event.preventDefault();
            alert("Please upload the PF document due to the change in PF number.");
            pfDocumentInput.setAttribute('required', 'required');
            return; // Stop further validation
        }

        // Case 2: PF Registered is 'Yes', PF Number provided, but PF Document missing
        if (
            pfRegisteredDropdown.value === 'Yes' &&
            pfNumberInput.value &&
            !pfDocumentInput.value
        ) {
            event.preventDefault();
            alert("Please upload the PF document.");
            return; // Stop further validation
        }

        // Case 3: If 'Yes' is selected and no PF number entered in Add form
        if (
            pfRegisteredDropdown.value === 'Yes' &&
            !pfNumberInput.value &&
            formNameValue?.value === '1' // Add form
        ) {
            event.preventDefault();
            alert("Please enter the PF number as PF is registered.");
            pfNumberInput.setAttribute('required', 'required');
        }

        // Case 4: If 'Yes' is selected and PF number is not entered
        if (
            pfRegisteredDropdown.value === 'Yes' &&
            !pfNumberInput.value
        ) {
            event.preventDefault();
            alert("Please enter the PF number as PF is registered.");
            pfNumberInput.setAttribute('required', 'required');
        }
    }

    // Add event listeners
    document.getElementById('pf_registered')?.addEventListener('change', togglePfDocumentField);
    document.querySelector('form')?.addEventListener('submit', validatePfDocumentOnSubmit);

    // Trigger the toggle function initially
    togglePfDocumentField();
});

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('companyEntityForm');
    if (form) {
        form.addEventListener('submit', function (event) {
            const fileInput = document.getElementById('incorp_file');
            if (!fileInput || !fileInput.files.length) {
                event.preventDefault();
                alert('Please upload the incorporation file before submitting.');
            }
        });
    }
});
