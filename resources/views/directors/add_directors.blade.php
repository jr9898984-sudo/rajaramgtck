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
                            <div id="row-container" class="row">
                                <!-- Initial Row -->
                                <div class="form-group col-md-4">
                                    <label for="director_responsible_for_compliances">Director responsible for Compliance<span class="requiredClass">*</span>:</label>
                                    <input type="text" class="form-control @error('director_responsible_for_compliances') is-invalid @enderror" id="director_responsible_for_compliances" name="director_responsible_for_compliances" placeholder="Enter Director responsible for Compliance"
                                        value="{{ isset($companyData) ? $companyData->director_responsible_for_compliances : old('director_responsible_for_compliances') }}">

                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="director_name0" class="form-label">Director Name 1</label>
                                    <div class="input-group">
                                        <input type="text" id="director_name1" name="director_name[1]" class="form-control m-input" placeholder="Enter Director Name 1">
                                        <div class="input-group-append">
                                            <button class="btn btn-danger" id="DeleteRow" type="button">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button id="rowAdder" type="button" class="btn btn-dark mt-3">
                                <span class="bi bi-plus-square-dotted"></span> ADD
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function () {
            // Counter for unique IDs
            let counter = 2;
            const maxDirectors = 6; // Maximum limit for Director Name fields

            // Add new row
            $("#rowAdder").click(function () {
                if (counter >= maxDirectors) {
                    alert('You can only add up to 5 Director Names.');
                    return; // Prevent further rows from being added
                }

                let newRow = `
                    <div class="col-md-4 mb-3">
                        <label for="director_name${counter}" class="form-label">Director Name ${counter}</label>
                        <div class="input-group">
                            <input type="text" id="director_name${counter}" name="director_name[${counter}]" class="form-control m-input" placeholder="Enter Director Name ${counter}">
                            <div class="input-group-append">
                                <button class="btn btn-danger" id="DeleteRow" type="button">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                // Append the new row to the container
                $('#row-container').append(newRow);

                // Increment counter
                counter++;
            });

            // Delete row functionality
            $("body").on("click", "#DeleteRow", function () {
                $(this).closest('.col-md-4').remove();
                // Adjust counter after row deletion
                counter--;
            });
        });
    </script>
</div>