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
                            <td><strong>Employee ID:</strong>  <span id="employee_id"></span></td>
                            <td><strong>Employee Name:</strong>  <span id="employee_name"></span></td>
                        </tr>
                        
                        <tr>  
                            <td><strong>Nature of Misconduct:</strong>  <span id="nature_of_misconduct"></span></td>
                            <td><strong>Suspension Date:</strong>  <span id="date_of_suspension"></span></td>                           
                        </tr>
                        <tr>
                            <td><strong>Commencement Start Date:</strong>  <span id="commencement_start_date"></span></td>
                            <td><strong>Commencement End Date:</strong>  <span id="commencement_end_date"></span></td>
                        </tr>
                        <tr>
                            <td><strong>Amount of Subsistence Allowance Paid:</strong>  <span id="amount_of_subsistance_allowance_paid"></span></td>  
                            <td><strong>Percentage Subsistence Allowance:</strong>  <span id="percentage_subsistance_allowance"></span></td>                     
                        </tr>
                        <tr>
                            <td><strong>Result of Enquiry:</strong>  <span id="result_of_enquiry"></span></td>                        
                            <td><strong>Suspension Remarks:</strong>  <span id="suspension_remarks"></span></td>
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
