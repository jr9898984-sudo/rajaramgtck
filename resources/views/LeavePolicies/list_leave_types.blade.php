<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid px-4">
            <!-- Welcome Section -->
            <h1 class="mt-4">Leave Type</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / Leave Type</li>
            </ol>
          
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center bg-light">
                            <div class="header-title">
                                <h4 class="card-title mb-0">Leave Type List</h4>
                            </div>
                        </div>
                        <div class="card-body">

                            <div class="row mb-3">
                                <div class="col text-end">
                                    <a class="btn btn-primary" href="{{ route('leavetypes.create') }}">
                                        <i class="bi bi-plus-lg"></i> Add Leave Type
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="leave-type-list-table" data-datatable class="table table-striped table-bordered align-middle"
                                    role="grid" aria-describedby="leave-type-list-page-info">
                                   <thead>
                                        <tr>
                                            <th scope="col">S.No</th>

                                            <th scope="col">Leave Type</th>
                                            <th scope="col">is Special</th>
                                            <th scope="col" class="text-center" >Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @if(isset($leaveTypes) && $leaveTypes->isNotEmpty())
                                            @foreach($leaveTypes as $leave)
                                                <tr>
                                                    <td>{{$i++}}</td>
                                                    <td>{{ $leave->name }}</td>
                                                    <td>{{ $leave->is_special ? 'Yes' : 'No' }}</td>
                                                    <td>
                                                    <a href="{{ route('leavetypes.create', ['leavetype_id' => $leave->id]) }}" class="btn btn-warning btn-sm">Edit</a>
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteType({{ $leave->id }})">
                                                           Delete
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No leave policies available.</td>
                                            </tr>
                                        @endif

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

@push('scripts')
<script>
    // jQuery DataTable removed; table enhanced by simple-datatables auto init
    var deleteleavetypeUrl = "{{ url('/delete-leavetypes')}}";
</script>
@endpush
