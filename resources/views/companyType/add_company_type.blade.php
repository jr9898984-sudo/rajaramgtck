<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="container-fluid px-4">
            <!-- Welcome Section -->
            <h1 class="mt-4">Company Type</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Company Type</li>
            </ol>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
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
                                            <div class="form-floating col-md-6 mb-md-3">
                                                <input type="text" class="form-control @error('company_type_name') is-invalid @enderror" id="company_type_name" name="company_type_name"
                                                    placeholder="Company Type Name" value="{{ isset($ComapnyTypeData) ? $ComapnyTypeData->company_type_name : old('company_type_name') }}">
                                                    <label for="company_type_name">Company Type Name<span class="requiredClass">*</span></label>
                                            </div>

                                            <div class="form-floating col-md-6 mb-md-3">
                                                <input type="text" class="form-control @error('managing_person_title') is-invalid @enderror" id="managing_person_title" name="managing_person_title"
                                                    placeholder="Managing Person Title" value="{{ isset($ComapnyTypeData) ? $ComapnyTypeData->managing_person_title : old('managing_person_title') }}">
                                                <label for="managing_person_title">Managing Person Title</label>
                                            </div>

                                            <div class="form-floating col-md-6 mb-md-3">
                                                <input type="number" min="0" class="form-control @error('minimum_required_person') is-invalid @enderror" id="minimum_required_person" name="minimum_required_person"
                                                    placeholder="Minimum Required Person" value="{{ isset($ComapnyTypeData) ? $ComapnyTypeData->minimum_required_person : old('minimum_required_person') }}">
                                                <label for="minimum_required_person">Minimum Required Person</label>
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

<style>
.requiredClass{
    color: red;
}
</style>
