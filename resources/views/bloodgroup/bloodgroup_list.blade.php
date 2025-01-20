<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="container-fluid">
        <h1 class="mt-4">Blood Group</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Blood Group</li>
            </ol>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Blood Group List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                            <div class="mt-4 mb-2 text-end">
                                    <div ><a class="btn btn-primary btn-block" href="{{ route('bloodgroup.create') }}">Add New BloodGroup</a></div>
                                </div>
                                
                            </div>
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                        <th scope="col">S.No</th>
                                            <th scope="col">Blood Group Name</th>
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                        @foreach($bloodgroup as $group)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $group->blood_group_name}}</td>
                                                <td>
                                                    <div class="d-flex justify-content-around"> 
                                                    <a class="btn btn-primary btn-sm"  href="{{'bloodgroup/'.$group['id'].''}}">
                                                            <i class="ri-pencil-line"></i>Edit Blood Group
                                                        </a>
                                                        <form action="{{ route('bloodgroup.destroy', $group->id) }}" method="POST" style="display:inline-block;">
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