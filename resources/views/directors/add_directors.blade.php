<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Card Container -->
            <div class="row justify-content-center">
                <div class="col-sm-12">
                    <div class="card shadow-lg border-0 rounded-lg mt-5">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">
                                @php
                                    $personTitle = isset($entities->managing_person_title) && $entities->managing_person_title ? $entities->managing_person_title : 'Managing Person';
                                    $companyName = isset($entities->entity_name) ? $entities->entity_name : '';
                                @endphp
                                @if($companyName)
                                    {{ isset($edit) ? 'Edit ' . $personTitle : 'Add ' . $personTitle }} for {{ $companyName }}
                                @else
                                    {{ isset($edit) ? 'Edit ' . $personTitle : 'Add ' . $personTitle }}
                                @endif
                            </h4>
                        </div>
                    <div class="card-body ">
                        <div class="new-user-info">
                        <form id="directorForm" action="{{ url('/storedirectors/' . (isset($entities) ? $entities->company_entity_id : '')) }}" method="post">
                        @csrf
                        <input type="hidden" name="company_entity_id" value="{{ isset($entities) ? $entities->company_entity_id : '' }}">
                        <input type="hidden" name="director_id" value="{{ isset($director) ? $director->director_id : '' }}">

                        <div class="row mb-3">
                            <!-- Director responsible for Compliance (in one row) -->
                            <div class="form-floating col-md-4 mb-3">
                                <input type="text" class="form-control @error('compliance_lead') is-invalid @enderror" id="compliance_lead" name="compliance_lead" placeholder="Enter {{ $personTitle }} responsible for Compliance"
                                    value="{{ old('compliance_lead', isset($director) ? $director->compliance_lead : '') }}">
                                    <label for="compliance_lead" class="ps-4">{{ $personTitle }} responsible for Compliance  <span class="requiredClass">*</span></label>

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
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" class="form-control @error('director_names.' . $index) is-invalid @enderror" id="director_names{{ $index }}" name="director_names[{{ $index }}]" class="form-control" placeholder="Enter {{ $personTitle }} Name" value="{{ $value }}">

                                            <label  class="ps-4" for="director_names{{ $index }}" class="form-label" >{{ $personTitle }} Name <span class="requiredClass">*</span></label>

                                            @error('director_names.' . $index)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Date of Joining -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="date" class="form-control @error('dir_date_of_joining.' . $index) is-invalid @enderror"
                                                id="dir_date_of_joining{{ $index }}" name="dir_date_of_joining[{{ $index }}]"
                                                value="{{ $oldJoiningDates[$index] ?? '' }}">

                                            <label for="dir_date_of_joining{{ $index }}" class="ps-3" style="padding-left: 10px !important;">Date of Joining <span class="requiredClass">*</span></label>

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
                                        <!-- Managing Person Name -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" id="director_names1" name="director_names[1]" class="form-control" placeholder="Enter {{ $personTitle }} Name" value="{{ old('director_names.1') }}">
                                            <label for="director_names1" class="form-label ps-4">{{ $personTitle }} Name</label>

                                            @error('director_names.*')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Date of Joining -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="date" id="dir_date_of_joining1" name="dir_date_of_joining[1]" class="form-control" value="{{ old('dir_date_of_joining.1') }}">

                                            <label for="dir_date_of_joining1" class="form-label ps-4">Date of Joining</label>

                                            @error('dir_date_of_joining.*')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Remove Button -->
                                        <div class="form-floating col-md-4 mb-3 d-flex align-items-end">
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
    <style>
.requiredClass {
    color: red;
    font-weight: bold;
}
</style>
    <script>

    $(document).ready(function () {
    let counter = $(".row-container .row").length+2; // Initialize counter from existing rows
    const maxDirectors = 6; // Maximum number of directors
    var personTitle = @json($personTitle);

    $("#rowAdder").click(function () {
        if (counter >= maxDirectors) {
            alert('You can only add up to 5 ' + personTitle + ' Names.');
            return;
        }

        let newRow = `
            <div class="row mb-3" id="row${counter}">
                <div class="form-floating col-md-4 mb-3">
                    <input type="text" id="director_names${counter}" name="director_names[${counter}]" class="form-control" placeholder="Enter ${personTitle} Name">

                    <label for="director_names${counter}" class="form-label ps-4">${personTitle} Name</label>

                    <div class="invalid-feedback"></div>
                </div>

                <div class="form-floating col-md-4 mb-3">
                    <input type="date" id="dir_date_of_joining${counter}" name="dir_date_of_joining[${counter}]" class="form-control">
                     <label for="dir_date_of_joining${counter}" class="form-label ps-4">Date of Joining</label>

                   <div class="invalid-feedback"></div>
                </div>

                <div class="form-floating col-md-4 mb-3 d-flex align-items-center">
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
