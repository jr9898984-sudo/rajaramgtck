@include('entity.pop_up_model')  <!-- Include the modal -->
<!-- Wrapper Start -->
<div class="wrapper">

        <div class="container-fluid px-4">
            <!-- Welcome Section -->
            <h1 class="mt-4">Entity </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ Entity</li>
            </ol>

            <div class="content-page">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif


            @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Entity List</h4>
                            </div>
                        </div>

                        <div class="card-body">

                        <div class="row justify-content-between">
                                    <div class="mt-4 mb-2 text-end">

                                        <a class="btn btn-primary bg-dark" href="{{ 'upload-entity' }}">
                                            Upload File
                                        </a>

                                        <a class="btn btn-primary btn-block" href="{{ '/company-entity/create?' }}@if(request()->get('company_id'))company_id={{ request()->get('company_id') }} @endif">
                                            Add Entity
                                        </a>
                                    </div>
                                </div>

                            <div class="row justify-content-between">
                                <!-- Search Form -->
                                <form action="{{ '/company-entity' }}" method="get" class="d-flex align-items-center">
                                    <div class="form-floating col-md-4 mb-3 me-3">
                                        <select id="company_id" name="company_id" class="form-control">
                                            <option value="">Select Group name</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->company_id }}"
                                                        @if(request()->get('company_id') == $company->company_id) selected @endif>
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="company_id">Group Name</label>
                                    </div>
                                    <button class="btn btn-primary" type="submit">Search</button>
                                </form>



                            </div>



                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="entityTable" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                       <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>ClientID</th>
                                            <th>Group Name</th>
                                            <th>Entity Name</th>
                                            <th>Branch Count</th>
                                            <th style="text-align: center;">Managing Person</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($entity as $index => $entities)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ strtoupper($entities['prefix']).'#'.$entities['company_entity_id'] }}</td>
                                                <td>{{ $entities['company_name'] }}</td>
                                                <td>{{ $entities['entity_name'] }}</td>
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="{{ 'branch?company_entity_id=' . $entities->company_entity_id }}">
                                                        <i class="ri-eye-line"></i> {{ $entities->branches_count }}
                                                    </a>
                                                </td>
                                                <td style="text-align: center;">

                                                @php
                                                    $personTitle = isset($entities['managing_person_title']) && $entities['managing_person_title'] ? $entities['managing_person_title'] : 'Managing Person';
                                                @endphp
                                                @if(isset($directors) && $directors->contains('company_entity_id', $entities['company_entity_id']))
                                                    <button type="button" class="btn btn-dark btn-sm" id="viewDirectorsBtn"
                                                        data-company_entity_id="{{ $entities['company_entity_id'] }}"
                                                        data-entity_name="{{ $entities['entity_name'] }}"
                                                        data-person_title="{{ $personTitle }}">
                                                        <i class="ri-eye-line"></i> View {{ $personTitle }}
                                                    </button>
                                                @else
                                                    <a class="btn btn-primary btn-sm" href="{{ url('/directors/' . $entities['company_entity_id']) }}">
                                                        <i class="ri-eye-line"></i> Add {{ $personTitle }}
                                                    </a>
                                                @endif


                                                </td>


                                                <td>
                                                    <a class="btn btn-secondary btn-sm" href="{{ route('view_entity', $entities['company_entity_id']) }}">
                                                        <i class="ri-eye-line"></i> View Entity
                                                    </a>
                                                    <a class="btn btn-primary btn-sm" href="{{ 'company-entity/' . $entities['company_entity_id'] }}">
                                                        <i class="ri-pencil-line"></i> Edit Entity
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteCompanyEntity({{ $entities['company_entity_id'] }}, '{{ $entities['entity_name'] }}', {{ $entities->branches_count }})">
                                                        <i class="ri-delete-bin-line"></i> Delete
                                                    </button>

                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Wrapper End -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>



<script src="{{ asset('assets/js/block-code.js') }}"></script>
<!-- Bootstrap JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>


<script>
function deleteCompanyEntity(company_entity_id, entity_name, branches_count) {
    if (branches_count !== 0) {
        // Alert with only a Cancel button when there are entities
        Swal.fire({
            title: 'Deletion not allowed',
            html: `The group "<span style="color: red;">${entity_name}</span>" contains <span style="color: red;">${branches_count}</span> branches so it can't be deleted.`,
            icon: 'warning',
            showCancelButton: true,
            showConfirmButton: false, // Disable the confirm button
            cancelButtonColor: '#3085d6',
            cancelButtonText: 'Okay'
        });
    } else {
        // Proceed with the normal deletion flow if no entities are present
        Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to delete the entity "<span style="color: red;">${entity_name}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                performDeletion(company_entity_id);
            }
        });
    }
}

function performDeletion(company_entity_id) {
    // AJAX request to delete the company entity
    $.ajax({
        url: '/delete-companyEntity/' + company_entity_id, // Ensure this matches the correct route
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            Swal.fire({
                title: 'Success',
                text: 'The entity has been deleted.',
                icon: 'success'
            }).then(() => {
                // Redirect after success
                window.location.reload();
            });
        },
        error: function () {
            Swal.fire({
                title: 'Error',
                text: 'An error occurred while deleting the entity.',
                icon: 'error'
            });
        }
    });
}
    // Handle "View Directors" button click

    $(document).on('click', '#viewDirectorsBtn', function () {
        var company_entity_id = $(this).data('company_entity_id');
        var entity_name = $(this).data('entity_name');
        // Try to get the managing person title from the table cell
        var personTitle = $(this).data('person_title');
        // Set the modal title dynamically based on the managing person title and entity_name
        $('#editDirectorModal .modal-title').text('Edit ' + personTitle + ' for ' + entity_name);

        // Show the modal
        $('#editDirectorModal').modal('show');

        if (company_entity_id) {
            $('#popAddDirector').attr('href', '/directors/' + company_entity_id);
        }

        // Fetch directors via AJAX
        fetchDirectors(company_entity_id);
    });

    // Function to fetch directors list
    function fetchDirectors(company_entity_id) {
        $.ajax({
            url: '/get-directors/' + company_entity_id,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                $('#directorsTableBody').html('<tr><td colspan="6" class="text-center">Loading directors...</td></tr>');
            },
            success: function (response) {
                if (response.message && response.directors && response.directors.length > 0) {
                    populateDirectorsTable(response.directors);
                } else {
                    $('#directorsTableBody').html('<tr><td colspan="6" class="text-center">No directors found.</td></tr>');
                }
            },
            error: function (xhr, status, error) {
                console.error("Error fetching directors:", error);
                $('#directorsTableBody').html('<tr><td colspan="6" class="text-center">Failed to load directors. Please try again later.</td></tr>');
            }
        });
    }

    // Function to populate directors table
    function populateDirectorsTable(directors) {
        var tableRows = '';

        directors.forEach(function (director, index) {
            var formattedJoiningDate = director.dir_date_of_joining ? formatDate(director.dir_date_of_joining) : 'N/A';
            var formattedLastWorkingDate = director.dir_last_working_date ? formatDate(director.dir_last_working_date) : 'N/A';

            tableRows += `
                <tr data-director-id="${director.director_id}">
                    <td>${index + 1}</td>
                    <td class="director-name">${director.director_names || 'N/A'}</td>
                    <td class="joining-date">${formattedJoiningDate}</td>
                    <td class="last-working-date">${formattedLastWorkingDate}</td>
                    <td>
                        <button class="btn btn-primary btn-sm editDirectorBtn">Edit</button>
                    </td>
                </tr>
            `;
        });

        $('#directorsTableBody').html(tableRows);
    }

    // Format date to a readable format
    function formatDate(dateString) {
        var date = new Date(dateString);
        var day = date.getDate().toString().padStart(2, '0'); // Add leading zero
        var month = date.toLocaleString('en-US', { month: 'short' }); // Get abbreviated month
        var year = date.getFullYear(); // Get the year

        return `${day}, ${month}, ${year}`; // Combine the values
    }

    // Handle "Edit" button click
    $(document).on('click', '.editDirectorBtn', function () {
        var $row = $(this).closest('tr');
        var directorId = $row.data('director-id');

        // Store original values in data attributes
        $row.data('original-name', $row.find('.director-name').text().trim());
        $row.data('original-joining-date', $row.find('.joining-date').text().trim());
        $row.data('original-last-working-date', $row.find('.last-working-date').text().trim());

        // Replace data cells with input fields
        enableEditMode($row);
    });

    function enableEditMode($row) {
        const getInputDate = (d) => {
            if (!d) return '';
            const [day, mon, year] = d.split(',').map(x => x.trim());
            const m = { Jan:'01', Feb:'02', Mar:'03', Apr:'04', May:'05', Jun:'06', Jul:'07', Aug:'08', Sep:'09', Oct:'10', Nov:'11', Dec:'12' }[mon];
            return `${year}-${m}-${day.padStart(2, '0')}`;
        };

        const setInputField = (selector, value) => {
            $row.find(selector).html(`<input type="date" class="form-control ${selector.substring(1)}-input" value="${getInputDate(value)}">`);
        };

        const name = $row.find('.director-name').text().trim();
        $row.find('.director-name').html(`<input type="text" class="form-control director-name-input" value="${name}">`);

        setInputField('.joining-date', $row.find('.joining-date').text().trim());
        setInputField('.last-working-date', $row.find('.last-working-date').text().trim());

        $row.find('.editDirectorBtn').replaceWith(`
            <button class="btn btn-success btn-sm saveDirectorBtn">Save</button>
            <button class="btn btn-dark btn-sm cancelEditBtn">Cancel</button>
        `);
    }

    // Handle "Cancel" button click
    $(document).on('click', '.cancelEditBtn', function () {
        var $row = $(this).closest('tr');

        // Reload original data from data attributes
        revertRowToOriginal($row);
    });

    // Revert row to original state
    function revertRowToOriginal($row) {
        var originalName = $row.data('original-name');
        var originalJoiningDate = $row.data('original-joining-date');
        var originalLastWorkingDate = $row.data('original-last-working-date');

        $row.find('.director-name').text(originalName);
        $row.find('.joining-date').text(originalJoiningDate);
        $row.find('.last-working-date').text(originalLastWorkingDate);

        // Replace Save and Cancel buttons with Edit button
        $row.find('.saveDirectorBtn').replaceWith('<button class="btn btn-primary btn-sm editDirectorBtn">Edit</button>');
        $row.find('.cancelEditBtn').remove();
    }

    // Handle "Save" button click
    $(document).on('click', '.saveDirectorBtn', function () {
        event.preventDefault();  // Prevent the default button behavior (form submission or page reload)

        var $row = $(this).closest('tr');
        var directorId = $row.data('director-id');

        var newDirectorName = $row.find('.director-name-input').val();
        var newJoiningDate = $row.find('.joining-date-input').val();
        var newLastWorkingDate = $row.find('.last-working-date-input').val();

        saveDirectorDetails($row, directorId, newDirectorName, newJoiningDate, newLastWorkingDate);
    });

    // Save director details
    function saveDirectorDetails($row, directorId, name, joiningDate, lastWorkingDate) {

    let dataToSend = {
        director_names: name, // ✅ correct key
        dir_date_of_joining: joiningDate,
        dir_last_working_date: lastWorkingDate,
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    // console.log(dataToSend); // ✅ Safe to log here before ajax starts

    $.ajax({
        url: '/update-director/' + directorId,
        type: 'POST',
        data: dataToSend,
        success: function (response) {
            if (response.success) {
                // Update the table row if needed
                updateRowWithNewValues($row, name, joiningDate, lastWorkingDate);
            } else {
                alert('Failed to save changes.');
            }
        },
        error: function (xhr, status, error) {
            console.error("Error saving director details:", xhr.responseText);
            alert("Failed to save changes. Please try again.");
        }
    });
}


    // Update row with new values and revert buttons
    function updateRowWithNewValues($row, name, joiningDate, lastWorkingDate) {
        const formatDisplayDate = (dateStr) => {
            if (!dateStr) return 'N/A';
            const date = new Date(dateStr);
            const day = date.getDate().toString().padStart(2, '0');
            const month = date.toLocaleString('en-US', { month: 'short' });
            const year = date.getFullYear();
            return `${day}, ${month}, ${year}`;
        };

        $row.find('.director-name').text(name);
        $row.find('.joining-date').text(formatDisplayDate(joiningDate));
        $row.find('.last-working-date').text(formatDisplayDate(lastWorkingDate));

        $row.find('.saveDirectorBtn').replaceWith('<button class="btn btn-primary btn-sm editDirectorBtn">Edit</button>');
        $row.find('.cancelEditBtn').remove();
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script>
    window.addEventListener('DOMContentLoaded', event => {
        const datatablesSimple = document.getElementById('entityTable');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }
    });
</script>
