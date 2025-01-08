<!-- Modal Structure -->
<div class="modal fade" id="advanceModal" tabindex="-1" aria-labelledby="advanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-left">
                <div class="w-100">
                    <h5 class="modal-title" id="advanceModalLabel">
                        <strong>Advance Amount Details</strong>
                    </h5>
                    <h6 class="modal-title mt-2" id="advanceModalLabel">
                        <strong>Branch:</strong> <span id="branch_name"></span>
                    </h6>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <!-- Table to display advance details -->
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td><strong>Employee ID:</strong></td>
                            <td id="employee_id"></td>
                            <td><strong>Employee Name:</strong></td>
                            <td id="employee_name"></td>
                        </tr>
                        <tr>
                            <td><strong>Month:</strong></td>
                            <td id="month"></td>
                            <td><strong>Advance Purpose:</strong></td>
                            <td id="advance_purpose"></td>
                        </tr>
                        <tr>
                            <td><strong>No. of installments:</strong></td>
                            <td id="no_of_advance_installment"></td>
                            <td><strong>Postponement Date:</strong></td>
                            <td id="postponements_advance_date"></td>
                        </tr>
                        <tr>
                            <td><strong>Postponement Granted:</strong></td>
                            <td id="postponements_granted"></td>
                            <td><strong>Date of total amount Repaid:</strong></td>
                            <td id="date_of_total_amount_repaid"></td>
                        </tr>
                        <tr>
                            <td><strong>Remarks:</strong></td>
                            <td id="remarks"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
