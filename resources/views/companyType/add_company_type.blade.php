<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Add New Company Type</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Add New Company Type</li>
            </ol>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">{{ isset($edit) ? "Edit Company Type" : "Add New Company Type" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ '/company-types' }}" method="post">
                                    @csrf
                                    <input type="hidden" name="company_type_id" value="{{ isset($ComapnyTypeData) ? $ComapnyTypeData->company_type_id : '0' }}">
                                    <div class="row">
                                        <div class="col-md-12 ">
                                            <div class="form-floating col-md-6 position-relative mb-md-3">
                                                <input type="text" class="form-control @error('company_type_name') is-invalid @enderror" id="company_type_name" name="company_type_name"
                                                    placeholder="Company Type Name" value="{{ isset($ComapnyTypeData) ? $ComapnyTypeData->company_type_name : old('company_type_name') }}">
                                                    <label for="company_type_name">Company Type Name:</label>
                                            </div>

                                            
                                            <div class="col-md-12 ">
                                                <button type="submit" class="btn btn-primary">{{ isset($edit) ? "Update" : "Save" }}</button>
                                                <button type="button" onclick="window.history.go(-1); return false;" class="btn btn-secondary">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
