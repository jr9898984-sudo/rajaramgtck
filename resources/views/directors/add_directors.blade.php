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

                        <div id="row-container" class="row">
                            <!-- Initial Row -->
                            <div class="form-group col-md-4">
                                <label for="compliance_lead">Director responsible for Compliance<span class="requiredClass">*</span>:</label>
                                <input type="text" class="form-control @error('compliance_lead') is-invalid @enderror" id="compliance_lead" name="compliance_lead" placeholder="Enter Director responsible for Compliance"
                                    value="{{ old('compliance_lead', isset($director) ? $director->compliance_lead : '') }}">
                            </div>

                            @php $oldDirectors = old('director_names', isset($director) ? $director->director_names : []); @endphp
                            @if (!empty($oldDirectors))
                                @foreach ($oldDirectors as $index => $value)
                                <div class="col-md-4 mb-3">
                                    <label for="director_names{{ $index }}" class="form-label">Director Name {{ $index }}</label>
                                    <div class="input-group">
                                        <input type="text" id="director_names{{ $index }}" name="director_names[{{ $index }}]" class="form-control m-input" placeholder="Enter Director Name {{ $index }}"
                                        value="{{ $value }}">
                                        <div class="input-group-append">
                                            <button class="btn btn-danger" id="DeleteRow" type="button">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <!-- Render initial row -->
                                <div class="col-md-4 mb-3">
                                    <label for="director_names1" class="form-label">Director Name 1</label>
                                    <div class="input-group">
                                        <input type="text" id="director_names1" name="director_names[1]" class="form-control m-input" placeholder="Enter Director Name 1"
                                        value="{{ old('director_names.1') }}">
                                        <div class="input-group-append">
                                            <button class="btn btn-danger" id="DeleteRow" type="button">
                                                <i class="bi bi-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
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
    let counter = $("#row-container .col-md-4").length ; // Initialize counter from the existing rows
    const maxDirectors = 6;

    $("#rowAdder").click(function () {
        if (counter >= maxDirectors) {
            alert('You can only add up to 5 Director Names.');
            return;
        }

        let newRow = `
            <div class="col-md-4 mb-3">
                <label for="director_names${counter}" class="form-label">Director Name ${counter}</label>
                <div class="input-group">
                    <input type="text" id="director_names${counter}" name="director_names[${counter}]" class="form-control m-input" placeholder="Enter Director Name ${counter}" value="">
                    <div class="input-group-append">
                        <button class="btn btn-danger" id="DeleteRow" type="button">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        `;

        $('#row-container').append(newRow);
        counter++;
    });

    $("body").on("click", "#DeleteRow", function () {
        $(this).closest('.col-md-4').remove();
        counter--;
    });
});
    </script>
</div>