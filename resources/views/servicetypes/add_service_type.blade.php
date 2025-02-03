<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">Service Type</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Service Type</li>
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
                                <h4 class="card-title">{{ isset($edit) ? "Edit Service Type" : "Add New Service Type" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ '/service-types' }}" method="post">
                                    @csrf
                                    <input type="hidden" name="service_type_id" value="{{ isset($serviceData) ? $serviceData->service_type_id : '0' }}">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-floating col-md-6 position-relative mb-md-3">
                                                <input type="text" class="form-control @error('service_type_name') is-invalid @enderror" id="service_type_name" name="service_type_name"
                                                    placeholder="Service Type Name" value="{{ isset($serviceData) ? $serviceData->service_type_name : old('service_type_name') }}">
                                                    <label for="service_type_name">Service Type Name<span class="requiredClass">*</span></label>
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