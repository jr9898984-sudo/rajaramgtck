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
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">{{ isset($edit) ? "Edit Bussiness Category" : "Add New Bussiness Category" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ '/business-category' }}" method="post">
                                    @csrf
                                    <input type="hidden" name="business_category_id" value="{{ isset($businessData) ? $businessData->business_category_id : '0' }}">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group col-md-6 position-relative">
                                                <label for="category_name">Bussiness Category Name:</label>
                                                <input type="text" class="form-control @error('category_name') is-invalid @enderror" id="category_name" name="category_name"
                                                    placeholder="Bussiness Category Name" value="{{ isset($businessData) ? $businessData->category_name : old('category_name') }}">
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
