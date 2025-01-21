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
                // Calculate the end date (26 weeks after the selected start date)
                const endDate = new Date(startDate);
                endDate.setDate(endDate.getDate() + 182); // 26 weeks = 182 days

                // Set the end date in the end date field
                endDatePicker.setDate(endDate, true);

                // Restrict the end date to be exactly 26 weeks after the start date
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
        maxDate: null // Will be dynamically set based on the start date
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Flatpickr for all input fields with the class 'flatpickr-input'
        document.querySelectorAll('.flatpickr-input').forEach(function (element) {
            flatpickr(element, {
                dateFormat: "d/m/Y", // Display format: day/month/year
                allowInput: true,   // Allow manual input
                disableMobile: true // Disable mobile-specific Flatpickr UI
            });
        });
    });
    
</script>
