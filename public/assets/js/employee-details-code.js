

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

const allIdentityForm = document.getElementById('allIdentityForm');
handleFormSubmit(allIdentityForm);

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





// Function to set personal data
function setPersonalData(personal = {}) {
    const personalFields = [
        'title',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'father_name',
        'mother_name',
        'date_of_birth',
        'place_of_birth',
        'nationality',
        'blood_group',
        'marital_status',
        'physical_handicapped'
    ];

    clearOrPopulateFields(personalFields, personal);

    const modalTitle = document.getElementById('editPersonalModalLabel');
    const personalForm = document.getElementById('personalForm');

    if (Object.keys(personal).length > 0) {
        personalForm.action = `{{ url('store-personal-info') }}/${personal.emp_per_id}`;
        document.getElementById('emp_per_id').value = personal.emp_per_id;
        modalTitle.innerText = 'Edit Personal Details';
    }
}



// Function to toggle document upload sections based on identity type
function toggleDocumentUpload() {
    const identityType = document.getElementById('identity_type').value;

    // Hide all sections
    const sections = ['aadhaar_card_number', 'aadhaar_section', 'pan_section', 'pan_card_number'];
    sections.forEach(section => {
        document.getElementById(section).style.display = 'none';
    });

    // Reset required attributes for inputs and files
    const aadhaarInput = document.getElementById('aadhaar_card_number_input');
    const aadhaarFile = document.getElementById('aadhaar_file');
    const panInput = document.getElementById('pan_card_number_input');
    const panFile = document.getElementById('pan_file');



    aadhaarInput.required = false;
    aadhaarFile.required = false;
    panInput.required = false;
    panFile.required = false;


    // Show the selected section and set required fields
    if (identityType === 'aadhaar') {
        document.getElementById('aadhaar_section').style.display = 'block';
        document.getElementById('aadhaar_card_number').style.display = 'block';
        aadhaarInput.required = true;
        aadhaarFile.required = true;
    } else if (identityType === 'pan') {
        document.getElementById('pan_section').style.display = 'block';
        document.getElementById('pan_card_number').style.display = 'block';
        panInput.required = true;
        panFile.required = true;
    }
}
document.addEventListener('DOMContentLoaded', function() {
    toggleALLDocumentUpload(); // Call on page load
});

function hideIdentityTypeDropdown() {
    document.getElementById('identity_type').style.display = 'none';
}




// Call toggleDocumentUpload on page load to set the initial state
document.addEventListener('DOMContentLoaded', function() {
    toggleDocumentUpload(); // Call on page load
});


// Function to handle form submission
function handleFormSubmission(e) {
    const aadhaarFile = document.getElementById('aadhaar_file');
    const panFile = document.getElementById('pan_file');
    const identityType = document.getElementById('identity_type').value; // Get the currently selected identity type

    const aadhaarFileCount = aadhaarFile.files.length; // Aadhaar file check
    const panFileCount = panFile.files.length; // PAN file check


    // Check for Aadhaar file when Aadhaar is selected
    if (identityType === 'aadhaar' && aadhaarFileCount === 0) {
        e.preventDefault(); // Stop form submission
        alert('Please upload the Aadhaar card document before submitting the form.');
        return;
    }

    // Check for PAN file when PAN is selected
    if (identityType === 'pan' && panFileCount === 0) {
        e.preventDefault(); // Stop form submission
        alert('Please upload the PAN card document before submitting the form.');
        return;
    }

}

// Attach the submit event to the form and log to confirm
document.getElementById('identityForm').addEventListener('submit', function(e) {
    console.log("Event listener triggered for form submission");
    handleFormSubmission(e);
});



    document.getElementById('paymentForm').addEventListener('submit', function (e) {
    var bankFile = document.getElementById('bank_file').files.length;
    var bankNumber = document.getElementById('bank_account_number'); // Bank number input field
    var originalBankNumber = "{{ $payment_data['bank_account_number'] ?? '' }}"; // Original bank number from database
    var isEditMode =" {{ isset($payment_data['bank_id']) ? 'true' : 'false' }}"; 

    // Check if in edit mode and bank number has changed
    if (isEditMode && bankNumber.value !== originalBankNumber && bankFile === 0) {
        e.preventDefault(); // Stop form submission
        alert('Please upload a bank document because the bank number was changed.');
        return;
    }

    // If not in edit mode and no bank file is uploaded
    if (!isEditMode && bankFile === 0) {
        e.preventDefault(); // Stop form submission
        alert('Please upload a bank document before submitting the form.');
    }
});






    function validateInput(inputElement, errorElement, regex) {
    var inputValue = inputElement.value;

    // Validate the input based on the given regex
    if (regex.test(inputValue)) {
        errorElement.style.display = "none"; // Hide error message
        inputElement.classList.remove('is-invalid'); // Remove invalid class
        inputElement.classList.add('is-valid'); // Add valid class
    } else {
        errorElement.style.display = "block"; // Show error message
        inputElement.classList.remove('is-valid'); // Remove valid class
        inputElement.classList.add('is-invalid'); // Add invalid class
    }
}
    $(document).ready(function() {
    // Mask for Aadhaar number (12 digits)
        $('#aadhaar_card_number_input').mask('9999 9999 9999', {
            placeholder: "XXXX XXXX XXXX"
        });
        $('#aadhaar_edit_number_input').mask('9999 9999 9999', {
            placeholder: "XXXX XXXX XXXX"
        });

    $('#pan_card_number_input').mask('AAAAA9999A', {
        translation: {
            'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
            '9': { pattern: /[0-9]/ }  // Only digits
        },
    placeholder: "AAAAA9999A"
    });
    $('#pan_card_number_input').on('input', function() {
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

document.addEventListener('DOMContentLoaded', function () {
    const allIdentityForm = document.getElementById('allIdentityForm');
    const aadhaarFile = document.getElementById('aadhaar_edit_file');
    const aadhaarNumberInput = document.getElementById('aadhaar_edit_number_input');
    const panFile = document.getElementById('pan_edit_file');
    const panNumberInput = document.getElementById('pan_edit_card_number_input');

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

            showAlert('Please upload the Aadhaar document as you have changed the Aadhaar number.');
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

            showAlert('Please upload the PAN document as you have changed the PAN number.');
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

document.addEventListener("DOMContentLoaded", function () {

    // Toggle 'Years of Experience' field visibility
    const experienceSelect = document.getElementById('experience');
    const yearsOfExperienceContainer = document.getElementById('years_of_experience_container');
    const yearsOfExperienceField = document.getElementById('years_of_experience'); // Input field

    function toggleExperienceField() {
        if (experienceSelect.value === 'yes') {
            yearsOfExperienceContainer.style.display = 'block';
            yearsOfExperienceField.setAttribute('required', 'required');
        } else {
            yearsOfExperienceContainer.style.display = 'none';
            yearsOfExperienceField.removeAttribute('required');
        }
    }

    experienceSelect.addEventListener('change', toggleExperienceField);
    toggleExperienceField(); // Initial check

    // Toggle Start Date and End Date fields based on Employment Type
    const employmentType = document.getElementById('employment_type');
    const startDateGroup = document.getElementById('start_date_group');
    const endDateGroup = document.getElementById('end_date_group');
    const startDateField = document.getElementById('start_date');
    const endDateField = document.getElementById('end_date');

    function toggleDateFields() {
        if (['part_time', 'contract', 'internship'].includes(employmentType.value)) {
            startDateGroup.style.display = 'block';
            endDateGroup.style.display = 'block';
            startDateField.setAttribute('required', 'required');
            endDateField.setAttribute('required', 'required');
        } else {
            startDateGroup.style.display = 'none';
            endDateGroup.style.display = 'none';
            startDateField.removeAttribute('required');
            endDateField.removeAttribute('required');
        }
    }

    employmentType.addEventListener('change', toggleDateFields);
    toggleDateFields(); // Initial check

    // Toggle PF details visibility
    const pfMember = document.getElementById('pf_member');
    const pfDetails = document.getElementById('pf_details');
    const pfUanField = document.getElementById('pf_details_uan');
    const pfNumberField = document.getElementById('pf_details_pf_number');

    function togglePfDetails() {
        if (pfMember.value === 'yes') {
            pfDetails.style.display = 'block';
            pfUanField.setAttribute('required', 'required');
            pfNumberField.setAttribute('required', 'required');
        } else {
            pfDetails.style.display = 'none';
            pfUanField.removeAttribute('required');
            pfNumberField.removeAttribute('required');
        }
    }

    pfMember.addEventListener('change', togglePfDetails);
    togglePfDetails(); // Initial check

    // Toggle ESIC details visibility
    const esicMember = document.getElementById('select_esic_member');
    const esicDetails = document.getElementById('esic_details');
    const esicNumberField = document.getElementById('esic_number');

    function toggleEsicDetails() {
        if (esicMember.value === 'yes') {
            esicDetails.style.display = 'block';
            esicNumberField.setAttribute('required', 'required');
        } else {
            esicDetails.style.display = 'none';
            esicNumberField.removeAttribute('required');
        }
    }

    esicMember.addEventListener('change', toggleEsicDetails);
    toggleEsicDetails(); // Initial check

    // Toggle resignation fields based on employee status
    const employeeStatus = document.getElementById('employee_status');
    const resignationDateField = document.getElementById('resignation_date_field');
    const lastWorkingDayField = document.getElementById('last_working_day_field');
    const resignationReasonField = document.getElementById('resignation_reason_field');
    const resignationDateInput = document.getElementById('resignation_date');
    const lastWorkingDayInput = document.getElementById('last_working_day');
    const resignationReasonInput = document.getElementById('resignation_reason');

    function toggleResignationFields() {
        if (employeeStatus.value === '0') { // Inactive status
            resignationDateField.style.display = 'block';
            lastWorkingDayField.style.display = 'block';
            resignationReasonField.style.display = 'block';

            resignationDateInput.setAttribute('required', 'required');
            lastWorkingDayInput.setAttribute('required', 'required');
            resignationReasonInput.setAttribute('required', 'required');
        } else {
            resignationDateField.style.display = 'none';
            lastWorkingDayField.style.display = 'none';
            resignationReasonField.style.display = 'none';

            resignationDateInput.removeAttribute('required');
            lastWorkingDayInput.removeAttribute('required');
            resignationReasonInput.removeAttribute('required');
        }
    }

    employeeStatus.addEventListener('change', toggleResignationFields);
    toggleResignationFields(); // Initial check

});
