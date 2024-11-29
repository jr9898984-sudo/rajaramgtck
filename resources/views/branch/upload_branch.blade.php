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
                <div class="card bg-secondary">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{isset($edit) ? "Edit Entity" : "Upload Branch File"}}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                        <form action="{{ route('file.upload') }}" method="post" enctype="multipart/form-data">
                        <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="company_id">Company List:</label>
                                        <select class="form-control @error('company_id') is-invalid @enderror"
                                            id="company_id" name="company_id">
                                            <option value="">Select company</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->company_id }}" {{ isset($branchData) && $branchData->company_id == $company->company_id ? 'selected' : old('company_entity_id') }}>
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="company_entity_id">Entity List:</label>
                                        <select class="form-control @error('company_entity_id') is-invalid @enderror"
                                            id="company_entity_id" name="company_entity_id">
                                            <option value="">Select Entity</option>
                                            @if(isset($entities))
                                                @foreach($entities as $entity)
                                                    <option value="{{$entity->company_entity_id}}" {{ $entity->company_entity_id == $branchData->company_entity_id ? 'Selected' : ''}}>
                                                        {{$entity->entity_name}}</option>
                                                @endforeach
                                            @endif
                                            <!-- AJAX populated options will appear here -->

                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="form-label" for="file">Upload File:</label>
                                        <input type="file" class="@error('upload') is-invalid @enderror" id="file" name="file" accept=".csv, .xlsx, .xls">
                                    </div>

                                </div>

                                <!-- Submit Button -->
                                <button class="btn btn-primary bg-secondary" type="submit">Submit</button>
                                <button type="button" onclick="window.history.back();" class="btn btn-danger">Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
