
<div class="modal fade" id="viewCompanyHolidayModal" tabindex="-1" aria-labelledby="viewCompanyHolidayModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewCompanyHolidayModalLabel">Company Holidays List</h5>
                <button type="button" class="close  btn btn-dark " data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Holiday Type</th>
                            <th>Holiday Name</th>
                            <th>Holiday Date</th>
                        </tr>
                    </thead>
                    <tbody id="companyHolidayTableBody">
                        <!-- Data will be loaded dynamically -->
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).on('click', '.viewcompanyHolidayBtn', function () {
    let branch_id = $(this).data('branch_id');
    let branch_name = $(this).data('branch_name');

    $('#viewCompanyHolidayModal .modal-title').text('Company Holidays List - ' + branch_name);
    $('#viewCompanyHolidayModal').modal('show');

    fetchHolidays(branch_id);
});

function fetchHolidays(branch_id) {
    $.ajax({
        url: `/get-company-holiday-details/${branch_id}`,
        type: 'GET',
        dataType: 'json',
        beforeSend: function () {
            $('#companyHolidayTableBody').html('<tr><td colspan="4" class="text-center">Loading holidays...</td></tr>');
        },
        success: function (response) {
            if (response.holidays && response.holidays.length > 0) {
                populateHolidaysTable(response.holidays);
            } else {
                $('#companyHolidayTableBody').html('<tr><td colspan="4" class="text-center">No holidays found.</td></tr>');
            }
        },
        error: function (xhr, status, error) {
            console.error("Error fetching holidays:", error);
            $('#companyHolidayTableBody').html('<tr><td colspan="4" class="text-center">Failed to load holidays. Please try again.</td></tr>');
        }
    });
}

function populateHolidaysTable(holidays) {
    let tableBody = $('#companyHolidayTableBody');
    tableBody.empty();

    holidays.forEach((holiday, index) => {
        let row = `<tr>
            <td>${index + 1}</td>  
            <td>${holiday.holiday_type}</td>  
            <td>${holiday.holiday_name}</td>  
            <td>${holiday.holiday_date}</td>  
        </tr>`;
        tableBody.append(row);
    });
}
</script>
