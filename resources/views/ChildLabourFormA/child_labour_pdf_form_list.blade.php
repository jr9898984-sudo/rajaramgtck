<!-- Wrapper Start -->
@include('ChildLabourFormA.child_labour_modal_pop_up')

<div class="wrapper">
   
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4"> PDF Generation  </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ PDF Generation  </li>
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
                                <h4 class="card-title">Child Labour Pdf List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                       

                            <form action="{{ url('/child-labour-pdf-list') }}" method="GET">
                               
                              
                                <div class="row">
                                <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity"  class="ps-4">Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch"  class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                         
                                <div class="form-group mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    {!! request()->has('branchSelectFilter') ? '<a href="/child-labour-pdf-list" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                </div>
                            </form>

                            <div class="table-responsive">
                            <table id="childLabourPdf" class="table table-striped table-bordered mt-4">
                            <thead>
                                    <tr>
                                        <th>SI No.</th>
                                        <th>State Name</th>
                                        <th>Branch Code</th>
                                        <th>Branch Name</th>
                                        <th>Form Name</th>
                                        <th>Month & Year</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    @php
                                        $groupedByYear = $ChildLabour->groupBy(function($item) {
                                            return \Carbon\Carbon::parse($item->month_year)->format('Y'); // Extract the year
                                        });
                                    @endphp

                                    <tbody>
                                        @foreach($groupedByYear as $year => $records)
                                           

                                            @php 
                                                $processedStates = [];
                                            @endphp 

                                            @foreach($records as $index => $ChildLabourdetails)
                                                @php 
                                                    $stateId = (int) $ChildLabourdetails->state_id; 
                                                @endphp

                                                @if(!in_array($stateId, $processedStates))
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $ChildLabourdetails->state_name ?? 'N/A' }}</td>
                                                        <td>{{ $ChildLabourdetails->branch_prefix ?? 'N/A' }}</td>
                                                        <td>{{ $ChildLabourdetails->branch_name ?? 'N/A' }}</td>

                                                        {{-- Display Form Names --}}
                                                        <td>
                                                            @if(isset($stateswiseprefix[$stateId])) 
                                                                @foreach($stateswiseprefix[$stateId] as $form)
                                                                    {{ $form['form_name'] ?? 'N/A' }}<br>
                                                                @endforeach
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>

                                                        {{-- Format Month and Year --}}
                                                        <td>{{ \Carbon\Carbon::parse($ChildLabourdetails->month_year)->format('M, Y') ?? 'N/A' }}</td>

                                                        <td>
                                                            @if(isset($stateswiseprefix[$stateId])) 
                                                                @foreach($stateswiseprefix[$stateId] as $form)
                                                                    @if($form['form_prefix'] === 'KACL')
                                                                        <a class="btn btn-primary btn-sm" href="{{ url('child-labour/KACL/' . $ChildLabourdetails->branch_entity_id . '/' . $ChildLabourdetails->month_year .'/' . $form['state_id']) }}">
                                                                            Download 
                                                                        </a>
                                                                    @endif

                                                                    @if($form['form_prefix'] === 'TNCL')
                                                                        <a class="btn btn-primary btn-sm" href="{{ url('child-labour/TNCL/' . $ChildLabourdetails->branch_entity_id . '/' . $ChildLabourdetails->month_year .'/' . $form['state_id']) }}">
                                                                            Download 
                                                                        </a>
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                    </tr>

                                                    @php 
                                                        $processedStates[] = $stateId;
                                                    @endphp
                                                @endif
                                            @endforeach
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

<!-- Modal for Child Labour Details -->
<div class="modal fade" id="ChildLabourModal" tabindex="-1" role="dialog" aria-labelledby="ChildLabourModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ChildLabourModalLabel">Child Labour Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-striped">
                    <tbody>
                        <tr>
                            <th>Child Name</th>
                            <td id="child_name"></td>
                        </tr>
                        <tr>
                            <th>Father's Name</th>
                            <td id="father_name"></td>
                        </tr>
                        <tr>
                            <th>Employer Name & Address</th>
                            <td id="employer_name_address"></td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td id="date_of_birth"></td>
                        </tr>
                        <tr>
                            <th>Permanent Address</th>
                            <td id="permanent_address"></td>
                        </tr>
                        <tr>
                            <th>Date of Joining</th>
                            <td id="date_of_joining"></td>
                        </tr>
                        <tr>
                            <th>Daily Hours of Work</th>
                            <td id="daily_hours_of_work"></td>
                        </tr>
                        <tr>
                            <th>Nature of Work</th>
                            <td id="nature_of_work"></td>
                        </tr>
                        <tr>
                            <th>Intervals of Rest</th>
                            <td id="intervals_of_rest"></td>
                        </tr>
                        <tr>
                            <th>Wages Paid</th>
                            <td id="wages_paid"></td>
                        </tr>
                        <tr>
                            <th>Remarks</th>
                            <td id="remarks"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

<!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($childLabour) ? $childLabour->company_id : ''));
let selectedEntityId = @json(old('entity', isset($childLabour) ? $childLabour->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($childLabour) ? $childLabour->branch_entity_id : ''));


</script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
<!-- Bootstrap JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    var deleteChildLabourUrl = "{{ url('/child-labour') }}";

    $(document).ready(function() {
        $('#user-list-table').DataTable({
            "paging": true,
            "ordering": true,
            "info": true,
            "lengthChange": true,
            "pageLength": 10,
        });
    });
    function deleteChildLabour(id, child_name, branch_name) {
    Swal.fire({
        title: 'Are you sure?',
        html: `Do you really want to deactivate the Child Labour for "<span style="color: red;">${child_name}</span>" in this branch: <strong>${branch_name}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `${deleteChildLabourUrl}/${id}`,
                type: 'GET',
                success: function(response) {
                    Swal.fire('Deleted!', `The child labour "<span style="color: red;">${child_name}</span>" Deactivated has been successfully.`, 'success').then(() => {
                        // Redirect to the desired URL after success
                        window.location.href = '/child-labour'; // Replace with your desired URL
                    });

                },
                error: function() {
                    Swal.fire('Error!', 'There was a problem deactivating the record.', 'error');
                }
            });
        }
    });
}


    $(document).on('click', '#ViewChildLabour', function () {
        var child_labour_id = $(this).data('child_labour_id');

        $.ajax({
            url: '/get-childLabour-details/' + child_labour_id,
            method: 'GET',
            success: function (response) {
                var formattedDateofBirth = new Date(response.date_of_birth).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
            var formattedDateofJoing = new Date(response.date_of_joining).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
            var formattedselectMonth = new Date(response.month_year).toLocaleDateString('en-GB', {
                month: 'short',
                year: 'numeric'
            });
            formattedselectMonth = formattedselectMonth.replace(' ', ' ,');

                $('#ChildLabourModalLabel').text(response.branch_name);
                $('#child_name').text(response.child_name);
                $('#month_year').text(formattedselectMonth);
                $('#father_name').text(response.father_name);
                $('#date_of_birth').text(formattedDateofBirth);
                $('#permanent_address').text(response.permanent_address);
                $('#date_of_joining').text(formattedDateofJoing);
                $('#daily_hours_of_work').text(response.daily_hours_of_work);
                $('#nature_of_work').text(response.nature_of_work);
                $('#intervals_of_rest').text(response.intervals_of_rest);
                $('#wages_paid').text(response.wages_paid);
                $('#remarks').text(response.remarks);
                $('#ChildLabourModal').modal('show');
            },
            error: function () {
                alert('Error loading child labour details');
            }
        });
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>



<!-- Bootstrap JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>
        window.addEventListener('DOMContentLoaded', event => {
    const datatablesSimple = document.getElementById('childLabourPdf'); // Correct ID
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});

</script>