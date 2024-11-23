<div class="content-page">
    <div class="container-fluid">
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Dynamic error container -->
        <div id="errorContainer"></div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card bg-secondary">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ isset($edit) ? 'Edit Directors' : 'Add Directors' }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                        <form id="directorForm" action="{{ url('/storedirectors/' . (isset($entities) ? $entities->company_entity_id : '')) }}" method="post">
                        @csrf
                        <input type="hidden" name="company_entity_id" value="{{ isset($entities) ? $entities->company_entity_id : '' }}">
                        <input type="hidden" name="director_id" value="{{ isset($director) ? $director->director_id : '' }}">

                        <div class="row mb-3">
                            <!-- Director responsible for Compliance (in one row) -->
                            <div class="col-md-4">
                                <label for="compliance_lead">Director responsible for Compliance<span class="requiredClass">*</span>:</label>
                                <input type="text" class="form-control @error('compliance_lead') is-invalid @enderror" id="compliance_lead" name="compliance_lead" placeholder="Enter Director responsible for Compliance"
                                    value="{{ old('compliance_lead', isset($director) ? $director->compliance_lead : '') }}">
                                    @error('compliance_lead')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                            </div>
                        </div>

                            <div id="row-container">
                                @php
                                    $oldDirectors = old('director_names', isset($director) ? $director->director_names : []);
                                    $oldJoiningDates = old('dir_date_of_joining', isset($director) ? $director->dir_date_of_joining : []);
                                @endphp

                                @if (!empty($oldDirectors))
                                    @foreach ($oldDirectors as $index => $value)
                                    <div class="row mb-3" id="row{{ $index }}">
                                        <!-- Director Name -->
                                        <div class="col-md-4">
                                            <label for="director_names{{ $index }}" class="form-label">Director Name<span class="requiredClass">*</span></label>
                                            <input type="text" class="form-control @error('director_names.' . $index) is-invalid @enderror" id="director_names{{ $index }}" name="director_names[{{ $index }}]" class="form-control" placeholder="Enter Director Name" value="{{ $value }}">
                                            @error('director_names.' . $index)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Date of Joining -->
                                        <div class="col-md-4">
                                            <label for="dir_date_of_joining{{ $index }}" class="form-label">Date of Joining<span class="requiredClass">*</span></label>
                                            <input type="date" class="form-control @error('dir_date_of_joining.' . $index) is-invalid @enderror" id="dir_date_of_joining{{ $index }}" name="dir_date_of_joining[{{ $index }}]" class="form-control" value="{{ $oldJoiningDates[$index] ?? '' }}">
                                            @error('dir_date_of_joining.' . $index)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Remove Button -->
                                        <div class="col-md-3 d-flex align-items-center">
                                            <button class="btn btn-danger mt-3" id="DeleteRow" type="button" data-row-id="row{{ $index }}">
                                                <i class="bi bi-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                @else 
                                    <!-- Initial Row (for the first Director) -->
                                    <div class="row mb-3" id="row1">
                                        <!-- Director Name -->
                                        <div class="col-md-4">
                                            <label for="director_names1" class="form-label">Director Name<span class="requiredClass">*</span></label>
                                            <input type="text" id="director_names1" name="director_names[1]" class="form-control" placeholder="Enter Director Name" value="{{ old('director_names.1') }}">
                                            @error('director_names.*')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Date of Joining -->
                                        <div class="col-md-4">
                                            <label for="dir_date_of_joining1" class="form-label">Date of Joining<span class="requiredClass">*</span></label>
                                            <input type="date" id="dir_date_of_joining1" name="dir_date_of_joining[1]" class="form-control" value="{{ old('dir_date_of_joining.1') }}">
                                            @error('dir_date_of_joining.*')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Remove Button -->
                                        <div class="col-md-3 d-flex align-items-end">
                                            <button class="btn btn-danger mt-3" id="DeleteRow" type="button" data-row-id="row1">
                                                <i class="bi bi-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Button to Add More Directors -->
                            <button id="rowAdder" type="button" class="btn btn-dark mt-3">
                                <span class="bi bi-plus-square-dotted"></span> ADD
                            </button>


                            <div class="form-group col-md-12 text-center ">
                                <button class="btn btn-primary bg-secondary" type="submit">Submit</button>
                                    <a href="/company-entity"> <button type="button" class="btn btn-danger">Cancel</button></a>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // $(document).ready(function () {
        //     // Counter for unique IDs
        //     let counter = 2;
        //     const maxDirectors = 6; // Maximum limit for Director Name fields

        //     // Add new row
        //     $("#rowAdder").click(function () {
        //         if (counter >= maxDirectors) {
        //             alert('You can only add up to 5 Director Names.');
        //             return; // Prevent further rows from being added
        //         }

        //         let newRow = `
        //             <div class="col-md-4 mb-3">
        //                 <label for="director_names${counter}" class="form-label">Director Name ${counter}</label>
        //                 <div class="input-group">
        //                     <input type="text" id="director_names${counter}" name="director_names[${counter}]" class="form-control m-input" placeholder="Enter Director Name ${counter}" value="{{ old('director_names.${counter}', isset($director) ? $director->director_names[${counter}] : '') }}">
        //                     <div class="input-group-append">
        //                         <button class="btn btn-danger" id="DeleteRow" type="button">
        //                             <i class="bi bi-trash"></i> Delete
        //                         </button>
        //                     </div>
        //                 </div>
        //             </div>
        //         `;

        //         // Append the new row to the container
        //         $('#row-container').append(newRow);

        //         // Increment counter
        //         counter++;
        //     });

        //     // Delete row functionality
        //     $("body").on("click", "#DeleteRow", function () {
        //         $(this).closest('.col-md-4').remove();
        //         // Adjust counter after row deletion
        //         counter--;
        //     });
        // });
        $(document).ready(function () {
    let counter = $(".row-container .row").length+2; // Initialize counter from existing rows
    const maxDirectors = 6; // Maximum number of directors

    $("#rowAdder").click(function () {
        if (counter >= maxDirectors) {
            alert('You can only add up to 5 Director Names.');
            return;
        }

        let newRow = `
            <div class="row mb-3" id="row${counter}">
                <div class="col-md-4">
                    <label for="director_names${counter}" class="form-label">Director Name<span class="requiredClass">*</span></label>
                    <input type="text" id="director_names${counter}" name="director_names[${counter}]" class="form-control" placeholder="Enter Director Name">
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label for="dir_date_of_joining${counter}" class="form-label">Date of Joining<span class="requiredClass">*</span></label>
                    <input type="date" id="dir_date_of_joining${counter}" name="dir_date_of_joining[${counter}]" class="form-control">
                   <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-3 d-flex align-items-center">
                    <button class="btn btn-danger mt-3" id="DeleteRow" type="button" data-row-id="row${counter}">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
            </div>
        `;

        $('#row-container').append(newRow);
        counter++;
    });

    $("body").on("click", "#DeleteRow", function () {
        let rowId = $(this).data("row-id");
        $("#" + rowId).remove();
        counter--;
    });
});

    </script>
</div>