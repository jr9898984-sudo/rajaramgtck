<!-- Modal for adding/editing contact information -->
<div class="modal fade" id="ChildLabourModal" tabindex="-1" role="dialog" aria-labelledby="ChildLabourModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
        <div class="modal-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="modal-title" id="ChildLabourModalLabel"></h5>
            </div>
            <h5 class="modal-title" id="month_year"></h5>

        </div>

            <div class="modal-body">
                <table class="table table-bordered">
                 
                    <tbody>
                        <tr>
                            <td><strong>Child Name:</strong></td>
                            <td id="child_name"></td> <!-- Displaying Child's Name -->
                            <td><strong>Father's Name:</strong></td>
                            <td id="father_name"></td> <!-- Displaying Father's Name -->
                     
                        </tr>
                   
                        <tr>
                            <td><strong>Date of Birth:</strong></td>
                            <td id="date_of_birth"></td> <!-- Displaying Date of Birth -->
                            <td><strong>Wages Paid:</strong></td>
                            <td id="wages_paid"></td> <!-- Displaying Wages Paid -->
                            
                        </tr>
                     
                        <tr>
                            <td><strong>Date of Joining:</strong></td>
                            <td id="date_of_joining"></td> <!-- Displaying Date of Joining -->
                            <td><strong>Daily Hours of Work:</strong></td>
                            <td id="daily_hours_of_work"></td> <!-- Displaying Daily Hours of Work -->
                        </tr>
                    
                        <tr>
                            <td><strong>Nature of Work:</strong></td>
                            <td id="nature_of_work"></td> <!-- Displaying Nature of Work -->
                            <td><strong>Intervals of Rest:</strong></td>
                            <td id="intervals_of_rest"></td> <!-- Displaying Intervals of Rest -->
                        </tr>
                   
                        <tr>
                        <td><strong>Permanent Address:</strong></td>
                        <td id="permanent_address"></td> <!-- Displaying Permanent Address -->
                            <td><strong>Remarks:</strong></td>
                            <td id="remarks"></td> <!-- Displaying Remarks -->
                        </tr>
                   
                    </tbody>
                </table>

                <!-- Button Group for Contact Details -->
                <div class="form-group text-center">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>
</div>


<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

