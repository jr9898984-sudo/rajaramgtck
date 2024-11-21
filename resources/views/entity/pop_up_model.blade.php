<!-- Modal for adding/editing director information -->
<div class="modal fade" id="editDirectorModal" tabindex="-1" role="dialog" aria-labelledby="editDirectorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDirectorModalLabel">Add Director</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Form for adding/editing director -->
                <form action="{{ route('directors.store') }}" method="POST" id="directorForm" novalidate>
                    @csrf
                    <input type="hidden" id="director_id" name="director_id">

                    <!-- Table for displaying director details -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Director Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($directors)  <!-- Check if $directors is set -->
                                @foreach($directors as $index => $director)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $director->name }}</td>
                                        <td>
                                            <!-- Edit Button - triggers the modal to edit director details -->
                                            <button class="btn btn-warning btn-sm" 
                                                data-toggle="modal" 
                                                data-target="#editDirectorModal" 
                                                onclick="setDirectorData('{{ $director->id }}', '{{ $director->name }}')">
                                                Edit
                                            </button>

                                            <!-- Delete Button - triggers the delete function -->
                                            <form action="{{ route('directors.destroy', $director->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('Are you sure you want to delete this director?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="text-center">No directors found.</td>
                                </tr>
                            @endisset
                        </tbody>
                    </table>

                    <!-- Modal Footer with Add and Edit/Save Buttons -->
                    <div class="modal-footer">
                        <!-- Close Button -->
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- Save/Update Button -->
                        <button type="submit" class="btn btn-primary" id="saveButton">Add Director</button>
                        <button type="submit" class="btn btn-primary" id="editButton" style="display: none;">Update Director</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script to populate modal with director data for editing -->
<script>
    function setDirectorData(directorId, directorName) {
        // Set the director ID and name in the modal form
        document.getElementById('director_id').value = directorId;
        document.getElementById('directorName').value = directorName;
        
        // Update the modal title and button text
        document.getElementById('editDirectorModalLabel').textContent = "Edit Director: " + directorName;
        document.getElementById('saveButton').style.display = "none";  // Hide Add button
        document.getElementById('editButton').style.display = "inline-block";  // Show Edit button
    }

    // Reset modal when closed (for adding a new director)
    $('#editDirectorModal').on('hidden.bs.modal', function () {
        document.getElementById('directorForm').reset();  // Reset the form
        document.getElementById('saveButton').style.display = "inline-block";  // Show Add button
        document.getElementById('editButton').style.display = "none";  // Hide Edit button
        document.getElementById('editDirectorModalLabel').textContent = "Add Director";  // Reset title
    });
</script>
