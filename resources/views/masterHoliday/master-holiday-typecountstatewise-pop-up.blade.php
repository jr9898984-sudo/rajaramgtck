<div class="modal fade" id="viewHolidayModal" tabindex="-1" role="dialog" aria-labelledby="viewHolidayModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewHolidayModalLabel">Holidays Master</h5>
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>


            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Holiday Type</th>
                            <th>State </th>
                            <th>Holiday Name</th>
                            <th>Holiday Date</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody id="holidayTableBody">
                        <!-- Data will be loaded dynamically -->
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
            <!-- Button for 'Cancel' with the same size -->
            <a class="btn btn-dark btn-sm" href="master-holidays">Cancel</a>
            </div>

        </div>
    </div>
</div>


<script>
$(document).on('click', '.viewHolidayBtn', function () {
    var state_id = $(this).data('state_id');
    var holiday_type = $(this).data('holiday-type');

    $('#viewHolidayModal .modal-title').text('Holidays Master - ' + holiday_type);
    $('#viewHolidayModal').modal('show');

    fetchHolidays(state_id, holiday_type);
});

function fetchHolidays(state_id, holiday_type) {
    console.log("Fetching holidays for:", holiday_type);

    $.ajax({
        url: '/get-holiday-details/' + state_id + '/' + holiday_type,  
        type: 'GET',
        dataType: 'json',
        beforeSend: function () {
            $('#holidayTableBody').html('<tr><td colspan="4" class="text-center">Loading holidays...</td></tr>');
        },
        success: function (response) {
            if (response.directors && response.directors.length > 0) {
                populateHolidaysTable(response.directors);
            } else {
                $('#holidayTableBody').html('<tr><td colspan="4" class="text-center">No holidays found.</td></tr>');
            }
        },
        error: function (xhr, status, error) {
            console.error("Error fetching holidays:", error);
            $('#holidayTableBody').html('<tr><td colspan="4" class="text-center">Failed to load holidays. Please try again later.</td></tr>');
        }
    });
}

function populateHolidaysTable(holidays) {
    var tableBody = $('#holidayTableBody');
    tableBody.empty();

    holidays.forEach(function (holiday, index) {
        var row = `<tr>
            <td>${index + 1}</td>  
            <td>${holiday.holiday_type}</td>  
            <td>${holiday.state_name || 'All'}</td>  
            <td>${holiday.holiday_name}</td>  
            <td>${holiday.holiday_date}</td>  
            <td> 
                <button type="button" class="btn btn-dark btn-sm EditHolidayBtn"  
                    data-holiday_id="${holiday.holiday_id}"> Edit
                </button>
            </td>
        </tr>`;
        tableBody.append(row);
    });
}

$(document).on('click', '.EditHolidayBtn', function () {
    var row = $(this).closest('tr');
    var holidayId = $(this).data('holiday_id');

    row.data('originalHolidayType', row.find('td:eq(1)').text().trim());
    row.data('originalStateName', row.find('td:eq(2)').text().trim());
    row.data('originalHolidayDate', row.find('td:eq(4)').text().trim());
    row.data('originalHolidayName', row.find('td:eq(3)').text().trim());

    var holidayType = row.find('td:eq(1)').text().trim();
    var stateName = row.find('td:eq(2)').text().trim();
    var holidayDate = row.find('td:eq(4)').text().trim();
    var holidayName = row.find('td:eq(3)').text().trim();

    var dateObj = new Date(holidayDate);
    var formattedDate = dateObj.getFullYear() + '-' + 
                        String(dateObj.getMonth() + 1).padStart(2, '0') + '-' + 
                        String(dateObj.getDate()).padStart(2, '0');

    row.find('td:eq(1)').html(`<input type="text" class="form-control holidayTypeInput" value="${holidayType}">`);
    row.find('td:eq(2)').html(`<input type="text" class="form-control stateNameInput" value="${stateName}">`);
    row.find('td:eq(3)').html(`<input type="text" class="form-control holidayNameInput" value="${holidayName}">`);
    row.find('td:eq(4)').html(`<input type="date" class="form-control holidayDateInput" value="${formattedDate}">`);

    row.find('td:eq(5)').html(`
        <button type="button" class="btn btn-success btn-sm UpdateHolidayBtn" data-holiday_id="${holidayId}" >Update</button>
        <button type="button" class="btn btn-secondary btn-sm CancelEditBtn">Cancel</button>
    `);
});

$(document).on('click', '.CancelEditBtn', function () {
    var row = $(this).closest('tr');

    row.find('td:eq(1)').text(row.data('originalHolidayType'));
    row.find('td:eq(2)').text(row.data('originalStateName'));
    row.find('td:eq(4)').text(row.data('originalHolidayDate'));
    row.find('td:eq(3)').text(row.data('originalHolidayName'));

    row.find('td:eq(5)').html(`
        <button type="button" class="btn btn-dark btn-sm EditHolidayBtn" data-holiday_id="${$(this).data('holiday_id')}">Edit</button>
    `);
});

$(document).on('click', '.UpdateHolidayBtn', function () {
    var row = $(this).closest('tr');
    var holidayId = $(this).data('holiday_id');

    var updatedHolidayType = row.find('.holidayTypeInput').val();
    var updatedHolidayDate = row.find('.holidayDateInput').val();
    var updatedStateName = row.find('.stateNameInput').val();
    var updatedHolidayName = row.find('.holidayNameInput').val();

    $.ajax({
    url: '/update-holiday/' + holidayId,
    type: 'GET',
    data: {
        holiday_type: updatedHolidayType,
        holiday_date: updatedHolidayDate,
        state_name: updatedStateName,
        _token: $('meta[name="csrf-token"]').attr('content')
    },
    success: function (response) {
        // Case-insensitive comparison using localeCompare (similar to PHP's strcasecmp)
        let isNational = updatedHolidayType.localeCompare('National', undefined, { sensitivity: 'base' }) === 0;
        let displayStateName = isNational ? 'All' : updatedStateName;

        row.find('td:eq(1)').text(updatedHolidayType);
        row.find('td:eq(2)').text(displayStateName); // Set state name
        row.find('td:eq(4)').text(formatDate(updatedHolidayDate));
        row.find('td:eq(3)').text(updatedHolidayName);

        row.find('td:eq(5)').html(`
            <button type="button" class="btn btn-dark btn-sm EditHolidayBtn" data-holiday_id="${holidayId}">Edit</button>
        `);
    },
    error: function (xhr) {
        console.error("Error updating holiday:", xhr.responseText);
        alert("Error: " + xhr.responseText);
    }
});


});

function formatDate(date) {
    let d = new Date(date);
    let day = d.getDate().toString().padStart(2, '0');
    let months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    return `${day} ${months[d.getMonth()]} ${d.getFullYear()}`;
}
</script>
