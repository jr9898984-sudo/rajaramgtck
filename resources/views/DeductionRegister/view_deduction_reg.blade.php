<!-- Modal Structure -->
<div class="modal fade" id="deductionModal" tabindex="-1" aria-labelledby="deductionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-left">
                <div class="w-100">
                    <h5 class="modal-title" id="deductionModalLabel">
                        <strong>Deduction Details</strong>
                    </h5>
                    <h6 class="modal-title mt-2" id="deductionModalLabel">
                        <strong>Branch:</strong> <span id="branch_name"></span>
                    </h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Table to display advance details -->
             <table class="table table-bordered">
                <tbody>
                    <tr>
                        <td><strong>Employee ID:</strong> <span id="employee_id"></span></td>
                        <td><strong>Employee Name:</strong> <span id="employee_name"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Wage Start Date:</strong> <span id="wage_start_date"></span></td>
                        <td><strong>Wage End Date:</strong> <span id="wage_end_date"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Wages Payable:</strong> <span id="wages_payable"></span></td>
                        <td><strong>Amount Deducted:</strong> <span id="amount_deducted"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Fault for Deduction:</strong> <span id="fault_for_which_deduction_made"></span></td>
                        <td><strong>Date of Deduction:</strong> <span id="date_of_deduction"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Employee Cause:</strong> <span id="emp_cause"></span></td>
                        <td><strong>Amount Utilized / Purpose:</strong> <span id="amount_deduction_utilized_purpose"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Date of Utilization:</strong> <span id="date_of_utilization"></span></td>
                        <td><strong>Balance with Employer:</strong> <span id="balance_employer"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Acts Approved:</strong> <span id="acts_approved"></span></td>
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
