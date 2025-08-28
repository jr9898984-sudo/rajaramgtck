<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">User Role</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/User Role</li>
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
                                <h4 class="card-title">User Role List</h4>
                            </div>

                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="mt-4 mb-2 text-end">
                                    <div><a class="btn btn-primary btn-block" href="{{ route('user-role.create') }}">AddUser Role</a></div>
                                </div>

                            </div>
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4" role="grid"
                                    aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">User Role Name</th>
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($userrole as $user)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $user->user_role_name }}</td>
                                                <td>
                                                    <div>
                                                        <a class="btn btn-primary btn-sm me-2"
                                                            href="{{'user-role/' . $user['user_role_id'] . ''}}">
                                                            <i class="ri-pencil-line"></i>Edit
                                                        </a>
                                                        <form action="{{ route('user-role.destroy', $user->user_role_id) }}"
                                                            method="POST" style="display:inline-block;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <input type="hidden" name="user_id"
                                                                value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                onclick="return confirm('Are you sure?')">Delete</button>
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


<script>window.addEventListener('DOMContentLoaded', event => {

        const datatablesSimple = document.getElementById('datatablesSimple');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }
    });
</script>
