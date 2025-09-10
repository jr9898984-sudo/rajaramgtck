<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
        <h1 class="mt-4">Cities</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Cities</li>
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
                                <h4 class="card-title">Cities List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">

                                <div class="mt-4 mb-2 text-end">
                                    <div ><a class="btn btn-primary btn-block" href="{{ route('cities.create') }}">Add New City</a></div>
                                </div>

                            </div>
                            <div class="table-responsive">
                                <table id="datatablesSimple" data-datatable class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">State</th> <!-- Updated header -->
                                            <th scope="col">City Name</th> <!-- City Name header -->
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cities as $city) <!-- Loop through cities -->
                                            <tr>
                                                <td>{{ $city->state->state_name }}</td> <!-- State Name -->
                                                <td>{{ $city->city_name }}</td> <!-- City Name -->
                                                <td>
                                                    <div>
                                                    <a class="btn btn-primary btn-sm me-2" href="{{ route('cities.show', $city->id) }}">
                                                                <i class="ri-pencil-line"></i>Edit
                                                            </a>
                                                        <form action="{{ route('cities.destroy', $city->id) }}" method="POST" style="display:inline-block;">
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

@push('scripts')
<!-- cities_list: datatable now declarative -->
@endpush
