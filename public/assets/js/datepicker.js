    // Get the current date and determine the limits
    const currentDate = new Date();
    const currentMonthStart = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
    const nextMonthEnd = new Date(currentDate.getFullYear(), currentDate.getMonth() + 2, 0); // End of the next month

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
        minDate: currentMonthStart, // Start of the current month
        maxDate: nextMonthEnd, // End of the next month
        disable: [
            function(date) {
                // Disable dates before the current month and after the next month
                return (
                    date < currentMonthStart || 
                    date > nextMonthEnd
                );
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
                } else if (dayDifference > 31) {
                    alert("The date range cannot exceed 31 days. Please select a valid range.");
                    flatpickrInstance.clear(); // Clear the invalid selection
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

        // Clear any previous validation errors
        fileInput.classList.remove("is-invalid");
    });
