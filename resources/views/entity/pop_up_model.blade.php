

<!-- Modal for adding/editing director information -->
<div class="modal fade" id="editDirectorModal" tabindex="-1" role="dialog" aria-labelledby="editDirectorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDirectorModalLabel">Edit Directors</h5>
                <button type="button" class="btn btn-dark" data-dismiss="modal">  <span aria-hidden="true">&times;</span></button>

                  
               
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
                        <button type="button" class="btn btn-dark btn-sm" data-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>   