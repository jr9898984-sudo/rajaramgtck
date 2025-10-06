// flatpickr-modal.js
// Reusable Flatpickr initialization for modals
// Generalized Flatpickr modal handler for multiple modals and inputs
document.addEventListener('DOMContentLoaded', function() {
    // Listen for any modal being shown
    document.querySelectorAll('.modal').forEach(function(modal) {
        let flatpickrInstance = null;
        modal.addEventListener('shown.bs.modal', function () {
            // Find date range input inside this modal
            const dateInput = modal.querySelector('.flatpickr-input');
            if (dateInput) {
                // Destroy previous instance if exists
                if (flatpickrInstance && flatpickrInstance.destroy) {
                    flatpickrInstance.destroy();
                }
                flatpickrInstance = flatpickr(dateInput, {
                    mode: "range",
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "F j, Y",
                    locale: { firstDayOfWeek: 1 },
                    allowInput: true,
                    disableMobile: true,
                    maxDate: new Date(),
                    onChange: function (selectedDates) {
                        if (selectedDates.length === 2) {
                            const startDate = selectedDates[0];
                            const endDate = selectedDates[1];
                            const dayDifference = (endDate - startDate) / (1000 * 60 * 60 * 24);
                            // Uncomment for validation:
                            // if (dayDifference < 30 || dayDifference > 31) {
                            //     alert("The date range must be between 30 and 31 days.");
                            //     flatpickrInstance.clear();
                            // }
                        }
                    }
                });
                // Find calendar icon inside this modal and bind click
                const icon = modal.querySelector('.input-group-text');
                if (icon) {
                    icon.addEventListener('click', function () {
                        flatpickrInstance.open();
                    });
                }
            }
        });
        // Form validation for file upload and date range inside this modal
        const uploadForm = modal.querySelector('form');
        if (uploadForm) {
            uploadForm.addEventListener("submit", function (event) {
                const dateInput = modal.querySelector('.flatpickr-input');
                const dateRange = dateInput ? dateInput.value : '';
                const fileInput = modal.querySelector('#fileInput');
                const file = fileInput && fileInput.files ? fileInput.files[0] : null;
                if (dateInput) {      
                    if (!dateRange || dateRange.split(" to ").length !== 2) {
                        event.preventDefault();
                        alert("Please select a valid date range.");
                        return;
                    }
                } 
                if (!file) {
                    event.preventDefault();
                    alert("Please upload a file.");
                    fileInput.classList.add("is-invalid");
                    return;
                }
                fileInput.classList.remove("is-invalid");
            });
        }
    });
});
