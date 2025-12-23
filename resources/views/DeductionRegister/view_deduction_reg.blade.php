<!-- Modal Structure -->
<div class="modal fade" id="deductionModal" tabindex="-1" aria-labelledby="deductionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-left">
                <div class="w-100">
                    <h5 class="modal-title" id="deductionModalLabel">
                        <strong>Deduction & Bonus Details</strong>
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

                        <!-- Bonus & Tax Fields -->
                        <tr>
                            <td><strong>Bonus Exgratia Amount:</strong> <span id="bonus_exgratia_amount"></span></td>
                            <td><strong>Other Bonus Paid:</strong> <span id="other_bonus_paid"></span></td>
                        </tr>
                        <tr>
                            <td><strong>Total Bonus Paid:</strong> <span id="total_bonus_paid"></span></td>
                            <td><strong>Bonus Paid Date:</strong> <span id="bonus_paid_date"></span></td>
                        </tr>
                        <tr>
                            <td><strong>Bonus Advance Amount:</strong> <span id="bonus_advance_amount"></span></td>
                            <td><strong>Bonus Advance Date:</strong> <span id="bonus_advance_date"></span></td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Income Tax Deducted:</strong> <span id="income_tax_deducted"></span></td>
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
