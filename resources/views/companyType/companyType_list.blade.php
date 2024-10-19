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
                                <h4 class="card-title">Company Type List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form class="mr-3 position-relative">
                                            <div class="form-group mb-0">
                                                <input type="search" class="form-control" id="exampleInputSearch"
                                                    placeholder="Search" aria-controls="user-list-table">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ route('company-types.create') }}">
                                            Add New CompanyType
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                        <th scope="col">S.No</th>
                                            <th scope="col">Company Type Name</th>
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                        @foreach($types as $type)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $type->company_type_name }}</td>
                                                <td>
                                                    <div class="d-flex justify-content-around"> 
                                                    <a class="btn btn-primary btn-sm"  href="{{'company-types/'.$type['company_type_id'].''}}">
                                                            <i class="ri-pencil-line"></i>Edit Company Type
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
