<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        <div class="container-fluid">
        <h1 class="mt-4">Company Type</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Company Type</li>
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
                                <h4 class="card-title">Company Type List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                            <div class="mt-4 mb-2 text-end">
                                    <div ><a class="btn btn-primary btn-block" href="{{ route('company-types.create') }}">Add New Company Type</a></div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                        <th scope="col">S.No</th>
                                            <th scope="col">Company Type Name</th>
                                            <th scope="col">Managing Person Title</th>
                                            <th scope="col">Minimum Required Person</th>
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                        @foreach($types as $type)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $type->company_type_name }}</td>
                                                <td>{{ $type->managing_person_title ?? '-' }}</td>
                                                <td>{{ $type->minimum_required_person ?? '-' }}</td>
                                                <td>
                                                    <div>
                                                    <a class="btn btn-primary btn-sm me-2"  href="{{'company-types/'.$type['company_type_id'].''}}">
                                                            <i class="ri-pencil-line"></i>Edit
                                                        </a>
                                                        <form action="{{ route('company-types.destroy', $type->company_type_id) }}" method="POST" style="display:inline-block;">
                                                            @csrf
                                                            @method('DELETE')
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

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {

    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
