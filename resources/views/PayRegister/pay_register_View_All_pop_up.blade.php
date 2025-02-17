<div class="modal fade" id="viewAllModal" tabindex="-1" role="dialog" aria-labelledby="viewAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewAllModalLabel">Employee Details</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    
                    <tbody id="employeeInfo">
                        <!-- Employee ID and Branch Name will be populated here -->
                    </tbody>
                </table>

                <table class="table table-bordered">
                    
                    <tbody id="detailsTable">
                        <!-- Dynamically populated -->
                    </tbody>
                </table>

                <div class="modal-footer d-flex justify-content-center">
                    <button type="button" class="btn btn-danger mt-2" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
