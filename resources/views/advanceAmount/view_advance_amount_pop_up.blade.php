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
                            <td><strong>Employee ID:</strong>  <span id="employee_id"> </span></td>
                            <td><strong>Employee Name:</strong>  <span id="employee_name"></span></td>
                        </tr>
                        <tr>
                            <td><strong>Month:</strong>  <span id="month"></span></td>
                            <td><strong>Advance Purpose:</strong>  <span id="advance_purpose"></span></td>
                        </tr>
                        <tr>
                            <td><strong>No. of installments:</strong>  <span id="no_of_advance_installment"></span></td>
                            <td><strong>Postponement Date:</strong> <span id="postponements_advance_date"></span></td>
                        </tr>
                        <tr>
                            <td><strong>Postponement Granted:</strong>  <span id="postponements_granted"></span></td>
                            <td><strong>Date of total amount Repaid:</strong>  <span id="date_of_total_amount_repaid"></span></td>
                        </tr>
                        <tr>
                            <td><strong>Remarks:</strong> <span id="remarks"></span></td>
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
