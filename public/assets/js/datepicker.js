(function () {
    // Get the current date
    const currentDate = new Date();
    const currentMonth = currentDate.getMonth(); // Current month (0-based)
    const currentYear = currentDate.getFullYear();

    // Set the start and end dates for November and December
    const novemberStart = new Date(currentYear, 10, 1); // Start of November
    const novemberEnd = new Date(currentYear, 10, 30); // End of November
    const decemberStart = new Date(currentYear, 11, 1); // Start of December
    const decemberEnd = new Date(currentYear, 11, 31); // End of December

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
        maxDate: decemberEnd, // End at December 31st
        disable: [
            function(date) {
                // Disable dates outside of November and December
                return date < novemberStart || date > decemberEnd;
            }
        ],
        onChange: function(selectedDates) {
            if (selectedDates.length === 2) {
                const startDate = selectedDates[0];
                const endDate = selectedDates[1];
                const dayDifference = (endDate - startDate) / (1000 * 60 * 60 * 24);

                // Validate date range length
                if (dayDifference < 30) {
                    alert("The date range is too short. Please select a range of at least 30 days.");
                    flatpickrInstance.clear(); // Clear the invalid selection
                    document.getElementById("submitBtn").disabled = true; // Disable submit button
                } else if (dayDifference > 31) {
                    alert("The date range cannot exceed 31 days. Please select a valid range.");
                    flatpickrInstance.clear(); // Clear the invalid selection
                    document.getElementById("submitBtn").disabled = true; // Disable submit button
                } else {
                    document.getElementById("submitBtn").disabled = false; // Enable submit button if valid
                }
            }
        }
    });

    // Open Flatpickr when clicking the calendar icon
    document.getElementById('date-icon').addEventListener('click', function() {
        flatpickrInstance.open();
    });

    // Form validation for file upload and date range
    document.getElementById("uploadForm").addEventListener("submit", function(event) {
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

        // Validate file type (e.g., CSV, XLSX)
        const validExtensions = ['csv', 'xlsx', 'xls'];
        const fileExtension = file.name.split('.').pop().toLowerCase();
        if (!validExtensions.includes(fileExtension)) {
            event.preventDefault();
            alert("Invalid file type. Please upload a CSV or Excel file.");
            return;
        }

        // Validate file size (e.g., 2MB max)
        const maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            event.preventDefault();
            alert("The file is too large. Please upload a file smaller than 2MB.");
            return;
        }

        // Clear any previous validation errors
        fileInput.classList.remove("is-invalid");
    });
})();
