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
                                    $minRequired = isset($entities->minimum_required_person) && $entities->minimum_required_person ? (int)$entities->minimum_required_person : 1;
                                    $oldDirectors = old('director_names', isset($director) ? $director->director_names : []);
                                    $oldJoiningDates = old('dir_date_of_joining', isset($director) ? $director->dir_date_of_joining : []);
                                    $rowCount = max($minRequired, count($oldDirectors));
                                @endphp
                                @for ($i = 1; $i <= $rowCount; $i++)
                                    <div class="row mb-3" id="row{{ $i }}">
                                        <!-- Managing Person Name -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text" id="director_names{{ $i }}" name="director_names[{{ $i }}]" class="form-control" placeholder="Enter {{ $personTitle }} Name" value="{{ old('director_names.' . $i, $oldDirectors[$i-1] ?? '') }}" required>
                                            <label for="director_names{{ $i }}" class="form-label ps-4">{{ $personTitle }} Name <span class="requiredClass">*</span></label>
                                            @error('director_names.' . $i)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!-- Date of Joining -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="date" id="dir_date_of_joining{{ $i }}" name="dir_date_of_joining[{{ $i }}]" class="form-control" value="{{ old('dir_date_of_joining.' . $i, $oldJoiningDates[$i-1] ?? '') }}" required>
                                            <label for="dir_date_of_joining{{ $i }}" class="form-label ps-4">Date of Joining <span class="requiredClass">*</span></label>
                                            @error('dir_date_of_joining.' . $i)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        @if ($i > $minRequired)
                                        <!-- Remove Button for extra rows only -->
                                        <div class="form-floating col-md-4 mb-3 d-flex align-items-end">
                                            <button class="btn btn-danger mt-3" id="DeleteRow" type="button" data-row-id="row{{ $i }}">
                                                <i class="bi bi-trash"></i> Remove
                                            </button>
                                        </div>
                                        @endif
                                    </div>
                                @endfor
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

    function setupManagingPersonRows(options) {
        var minRequired = options.minRequired || 1;
        var maxDirectors = options.maxDirectors || 6;
        var personTitle = options.personTitle || 'Managing Person';
        var rowContainer = options.rowContainer || '#row-container';
        var addBtn = options.addBtn || '#rowAdder';

        var counter = $(rowContainer + " .row").length + 1;

        $(addBtn).off('click').on('click', function () {
            if (counter >= maxDirectors) {
                alert('You can only add up to ' + (maxDirectors-1) + ' ' + personTitle + ' Names.');
                return;
            }
            let newRow = `
                <div class="row mb-3" id="row${counter}">
                    <div class="form-floating col-md-4 mb-3">
                        <input type="text" id="director_names${counter}" name="director_names[${counter}]" class="form-control" placeholder="Enter ${personTitle} Name" required>
                        <label for="director_names${counter}" class="form-label ps-4">${personTitle} Name <span class="requiredClass">*</span></label>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-floating col-md-4 mb-3">
                        <input type="date" id="dir_date_of_joining${counter}" name="dir_date_of_joining[${counter}]" class="form-control" required>
                        <label for="dir_date_of_joining${counter}" class="form-label ps-4">Date of Joining <span class="requiredClass">*</span></label>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-floating col-md-4 mb-3 d-flex align-items-end">
                        <button class="btn btn-danger mt-3" id="DeleteRow" type="button" data-row-id="row${counter}">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                </div>
            `;
            $(rowContainer).append(newRow);
            counter++;
        });

        $(document).off('click', '#DeleteRow').on('click', '#DeleteRow', function () {
            let rowId = $(this).data("row-id");
            if ($(rowContainer + ' .row.mb-3').length > minRequired) {
                $("#" + rowId).remove();
                counter--;
            }
        });
    }

    // Call this function on page load for the directors form
    $(document).ready(function () {
        setupManagingPersonRows({
            minRequired: {{ isset($entities->minimum_required_person) && $entities->minimum_required_person ? (int)$entities->minimum_required_person : 1 }},
            maxDirectors: 6,
            personTitle: @json($personTitle),
            rowContainer: '#row-container',
            addBtn: '#rowAdder'
        });
    });

    </script>
</div>
