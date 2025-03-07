<div class="modal fade" id="viewHolidayModal" tabindex="-1" role="dialog" aria-labelledby="viewHolidayModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewHolidayModalLabel">Holidays Master</h5>
                <button type="button" class="btn btn-dark" id="manualCloseBtn" onclick="history.back();">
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
            <a class="btn btn-dark btn-sm" href="javascript:history.back();">Cancel</a>
            </div>

        </div>
    </div>
</div>
