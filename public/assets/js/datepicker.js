(function () {
    // Get the current date
    const currentDate = new Date();
    const currentDay = currentDate.getDate();
    const currentMonth = currentDate.getMonth(); // Current month (0-based)
    const currentYear = currentDate.getFullYear();

    // Set the start date as the first day of the previous month
    const previousMonthStart = new Date(currentYear, currentMonth - 1, 1);
    const currentDateLimit = new Date(currentYear, currentMonth, currentDay); // Limit to today's date

    // Initialize Flatpickr
    const flatpickrInstance = flatpickr("#date_range", {
        mode: "range", // Enable range selection
        dateFormat: "Y-m-d", // Set date format
        altInput: true, // Display alternative input
        altFormat: "F j, Y", // User-friendly display
        locale: {
            firstDayOfWeek: 1 // Start week on Monday
        },
        allowInput: true, // Allow manual input
        disableMobile: true, // Disable mobile-specific view
       // minDate: previousMonthStart, // Start from the first day of the previous month
        maxDate: currentDateLimit, // Restrict to today's date
        onChange: function (selectedDates) {
            if (selectedDates.length === 2) {
                const startDate = selectedDates[0];
                const endDate = selectedDates[1];
                const dayDifference = (endDate - startDate) / (1000 * 60 * 60 * 24);

                // if (dayDifference < 30 || dayDifference > 31) {
                //     alert("The date range must be between 30 and 31 days.");
                //     flatpickrInstance.clear(); // Clear invalid selection
                // }
            }
        }
    });

    // Open Flatpickr when clicking the calendar icon
    document.getElementById("date-icon").addEventListener("click", function () {
        flatpickrInstance.open();
    });

    // Form validation for file upload and date range
    document.getElementById("uploadForm").addEventListener("submit", function (event) {
        const dateRange = document.getElementById("date_range").value;
        const fileInput = document.getElementById("fileInput");
        const file = fileInput.files[0];

        // Validate if the date range is selected
        if (!dateRange || dateRange.split(" to ").length !== 2) {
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
