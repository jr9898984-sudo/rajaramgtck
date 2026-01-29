<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        <div class="container-fluid">
        <h1 class="mt-4">Working Days</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Working Days</li>
            </ol>
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Working Days List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="mt-4 mb-2 text-end">
                                    <div ><a class="btn btn-primary btn-block" href="{{ route('working-days.create') }}">Add Working Days</a></div>
                                </div>

                            </div>
                            <div class="table-responsive">
                                <table id="datatablesSimple" data-datatable class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Group name</th>
                                            <th scope="col">Entity name</th>
                                            <th scope="col">Branch Name</th>
                                            <th scope="col">Working Days</th>
                                            <th scope="col" class="text-center" >Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                        @foreach($branchQuery as $branch)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $branch->company_name }}</td>
                                                <td>{{ $branch->entity_name }}</td>
                                                <td>{{ $branch->branch_name }}</td>
                                                <td>{{ $branch->working_days }}</td>
                                                <td>
                                                <div>
                                                    <a class="btn btn-primary btn-sm me-2"  href="{{'working-days/'.$branch['branch_entity_id'].''}}">
                                                            <i class="ri-pencil-line"></i>Edit
                                                        </a>
                                                        <form action="{{ route('working-days.destroy', $branch->branch_entity_id) }}" method="POST" style="display:inline-block;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <input type="hidden" name="user_id" value="{{ isset($branch) ? $branch->branch_entity_id : '0'}}">
                                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                                        </form>
                                                    </div>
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

@push('scripts')
<!-- department_list: datatable now declarative -->
@endpush
