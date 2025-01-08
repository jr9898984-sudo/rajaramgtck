<!-- Modal Structure -->
<div class="modal fade" id="suspensionModal" tabindex="-1" aria-labelledby="suspensionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            
            <div class="modal-header text-left">
                <div class="w-100">
                    <h5 class="modal-title" id="suspensionModalLabel">
                        <strong>Suspension Details</strong>
                    </h5>
                    <h6 class="modal-title mt-2" id="suspensionModalLabel">
                        <strong>Branch:</strong> <span id="branch_name"></span>
                    </h6>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
           </div>
            <div class="modal-body">
                <!-- Table Structure -->
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td><strong>Employee ID:</strong></td>
                            <td id="employee_id"></td>
                            <td><strong>Employee Name:</strong></td>
                        <td id="employee_name"></td>
                        </tr>
                        
                        <tr>  
                            <td><strong>Nature of Misconduct:</strong></td>
                            <td id="nature_of_misconduct"></td>
                            <td><strong>Suspension Date:</strong></td>
                            <td id="date_of_suspension"></td>
                           
                        </tr>
                        <tr>
                            <td><strong>Commencement Start Date:</strong></td>
                            <td id="commencement_start_date"></td>
                            <td><strong>Commencement End Date:</strong></td>
                            <td id="commencement_end_date"></td>
                        </tr>
                        <tr>
                            <td><strong>Amount of Subsistence Allowance Paid:</strong></td>
                            <td id="amount_of_subsistance_allowance_paid"></td>
                       
                            <td><strong>Suspension Remarks:</strong></td>
                            <td id="suspension_remarks"></td>
                        </tr>
                        <tr>
                            <td><strong>Result of Enquiry:</strong></td>
                            <td id="result_of_enquiry"></td>
                        
                            <td><strong>Percentage Subsistence Allowance:</strong></td>
                            <td id="percentage_subsistance_allowance"></td>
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
