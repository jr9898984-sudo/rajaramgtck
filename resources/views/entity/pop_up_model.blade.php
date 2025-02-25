

<!-- Modal for adding/editing director information -->
<div class="modal fade" id="editDirectorModal" tabindex="-1" role="dialog" aria-labelledby="editDirectorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDirectorModalLabel">Edit Directors</h5>
                <button type="button" class="btn btn-dark" id="manualCloseBtn">
    <span aria-hidden="true">&times;</span>
</button>

                  
               
            </div>
            <div class="modal-body">
                <!-- Form for adding/editing director -->
                <form action="" method="POST" id="directorForm" novalidate>
                    @csrf
                    <input type="hidden" id="director_id" name="director_id">
                    <input type="hidden" id="company_entity_id" name="company_entity_id">

                    <!-- Table for displaying director details -->
                    <table class="table table-bordered">
                        <thead>
                            <tr class = "bg-secondary">
                                <th>S.No</th>
                                <th>Director Name</th>
                                <th>Working Period</th>
                                <th>Last Working Period</th>


                                <th colspan="2" style="text-align: center;">Action</th>
                                </tr>
                        </thead>
                        <tbody id="directorsTableBody">
                            <!-- Rows will be dynamically populated -->
                             
                            <tr>
                                <td colspan="3" class="text-center">No directors found.</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="modal-footer">
                        <!-- Button for 'Add Directors' with the same size -->
                        <a  id ="popAddDirector" class="btn btn-primary btn-sm" href="">
                        <i class="ri-eye-line"></i> Add Directors
                        </a>
                        
                        <!-- Button for 'Cancel' with the same size -->
                        <a id="closeModalBtn" class="btn btn-dark btn-sm" href="#">Cancel</a>
                        </div>

                </form>
            </div>
        </div>
    </div>
</div>   
<script>
    $(document).ready(function () {
        // Close modal when Cancel button is clicked
        $("#closeModalBtn").click(function (e) {
            e.preventDefault();
            $("#editDirectorModal").modal("hide"); 
        });

        // Close modal when close (×) button is clicked
        $("#manualCloseBtn").click(function () {
            $("#editDirectorModal").modal("hide");
        });
    });
</script>
