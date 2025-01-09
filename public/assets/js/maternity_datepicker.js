(function () {
    // Initialize Flatpickr for the start date
    const startDatePicker = flatpickr("#maternity_start_date", {
        dateFormat: "Y-m-d", // Set date format for the input
        altInput: true, // Display alternative input
        altFormat: "F j, Y", // User-friendly display (e.g., January 2, 2025)
        locale: "en", // Locale for the date format
        allowInput: true, // Allow manual input
        disableMobile: true, // Disable mobile-specific view
        minDate: "1900-01-01", // Allow any date from 1900 onward
        onChange: function (selectedDates) {
            if (selectedDates.length === 1) {
                const startDate = selectedDates[0];
                // Get the start date's year and month
                const startYear = startDate.getFullYear();
                const startMonth = startDate.getMonth(); // 0-based (January is 0)

                // Calculate the end date (6 months after the selected start month)
                const endDate = new Date(startYear, startMonth + 6, 1); // Set the end date 6 months after the start month

                // Set the end date in the end date field
                endDatePicker.setDate(endDate, true);

                // Restrict the end date to be no more than 6 months after the start date
                endDatePicker.set("maxDate", endDate); 
            }
        }
    });

    // Initialize Flatpickr for the end date
    const endDatePicker = flatpickr("#maternity_end_date", {
        dateFormat: "Y-m-d", // Set date format for the input
        altInput: true, // Display alternative input
        altFormat: "F j, Y", // User-friendly display (e.g., January 2, 2025)
        locale: "en", // Locale for the date format
        allowInput: true, // Allow manual input
        disableMobile: true, // Disable mobile-specific view
        minDate: "1900-01-01", // Allow any date from 1900 onward
    });

    // Open Flatpickr for start date when clicking the calendar icon
    document.getElementById("start-date-icon").addEventListener("click", function () {
        startDatePicker.open();
    });

    // Open Flatpickr for end date when clicking the calendar icon
    document.getElementById("end-date-icon").addEventListener("click", function () {
        endDatePicker.open();
    });
})();
