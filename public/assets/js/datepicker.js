(function () {
    // Get the current date
    const currentDate = new Date();
    const currentDay = currentDate.getDate();
    const currentMonth = currentDate.getMonth(); // Current month (0-based)
    const currentYear = currentDate.getFullYear();

    // Set the start and end dates for November and December
    const novemberStart = new Date(currentYear, 10, 1); // Start of November
    const decemberStart = new Date(currentYear, 11, 1); // Start of December
    const currentDateLimit = new Date(currentYear, currentMonth, currentDay); // Limit to today's date

    // Initialize Flatpickr with constraints
    const flatpickrInstance = flatpickr("#date_range", {
        mode: "range", // Enable range selection
        dateFormat: "Y-m-d", // Set date format
        altInput: true, // Display alternative input
        locale: {
            firstDayOfWeek: 1 // Start week on Monday
        },
        allowInput: true, // Allow manual input
        disableMobile: true, // Disable mobile-specific view
        minDate: novemberStart, // Start from November 1st
        maxDate: currentDateLimit, // Restrict to today's date
        disable: [
            function (date) {
                // Disable dates outside of November and December or after today's date
                return date < novemberStart || date > currentDateLimit;
            }
        ],
        onChange: function (selectedDates) {
            if (selectedDates.length === 2) {
                const startDate = selectedDates[0];
                const endDate = selectedDates[1];
                const dayDifference = (endDate - startDate) / (1000 * 60 * 60 * 24);

                // Check if the selected range includes February (month index 1)
                const includesFebruary = (startDate.getMonth() === 1 || endDate.getMonth() === 1);

                if (includesFebruary) {
                    // If February is selected, ensure the range is at least 28 or 29 days
                    const februaryDays = (new Date(currentYear, 1, 29).getDate() === 29) ? 29 : 28;
                    if (dayDifference < februaryDays) {
                        alert(`The date range must be at least ${februaryDays} days when February is included.`);
                        flatpickrInstance.clear(); // Clear the invalid selection
                    }
                } else {
                    // Validate date range length if February is not selected
                    if (dayDifference < 30) {
                        alert("The date range is too short. Please select a range of at least 30 days.");
                        flatpickrInstance.clear(); // Clear the invalid selection
                    } else if (dayDifference > 31) {
                        alert("The date range cannot exceed 31 days. Please select a valid range.");
                        flatpickrInstance.clear(); // Clear the invalid selection
                    }
                }
            }
        }
    });

    // Open Flatpickr when clicking the calendar icon
    document.getElementById('date-icon').addEventListener('click', function () {
        flatpickrInstance.open();
    });

    // Form validation for file upload and date range
    document.getElementById("uploadForm").addEventListener("submit", function (event) {
        const dateRange = document.getElementById("date_range").value;
        const fileInput = document.getElementById("fileInput");
        const file = fileInput.files[0];

        // Validate if the date range is selected
        if (!dateRange || dateRange.split(' to ').length !== 2) {
            event.preventDefault();
            alert("Please select a valid date range.");
            return;
        }

        // Validate if a file is selected
        if (!file) {
            event.preventDefault();
            alert("Please upload a file.");
            fileInput.classList.add("is-invalid");
            return;
        }

        // Clear any previous validation errors
        fileInput.classList.remove("is-invalid");
    });
})();
