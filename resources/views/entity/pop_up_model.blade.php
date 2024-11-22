

<!-- Modal for adding/editing director information -->
<div class="modal fade" id="editDirectorModal" tabindex="-1" role="dialog" aria-labelledby="editDirectorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDirectorModalLabel">Edit Directors</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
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
                            <tr>
                                <th>S.No</th>
                                <th>Director Name</th>
                                <th colspan="3">Action</th>
                                </tr>
                        </thead>
                        <tbody id="directorsTableBody">
                            <!-- Rows will be dynamically populated -->
                             
                            <tr>
                                <td colspan="3" class="text-center">No directors found.</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Modal Footer with Add and Edit/Save Buttons -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="saveButton">Add Director</button>
                        <button type="submit" class="btn btn-primary" id="editButton" style="display: none;">Update Director</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>






