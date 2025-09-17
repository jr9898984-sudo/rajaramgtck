<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Leave Type List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">

                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">

                                        <a class="bg-primary" href="{{ route('leavetypes.create') }}">
                                            Add Leave Type
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="table-responsive">
                                <table id="user-list-table" data-datatable class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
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
