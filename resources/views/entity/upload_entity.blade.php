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
                            <h4 class="card-title">{{isset($edit) ? "Edit Entity" : "Upload Entity File"}}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{''}}" method="get">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="company_id">Company List:</label>
                                        <select class="form-control  @error('company_id') is-invalid @enderror" name="company_id" id="company_id"
                                        value="{{ isset($companyData) ? $companyData->company_id : old('company_id')}}">
                                            <option value="">Select company</option>
                                            @foreach ($companies as $company)
                                          <option value="{{ $company->company_id }}"
                                          {{ isset($companyData) && $companyData->company_id == $company->company_id ? 'selected' :old('company_id') }}>
                                          {{ $company->company_name }}
                                          </option>
                                          @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="form-label" for="file">Upload File:</label>
                                        <input type="file" class="@error('upload') is-invalid @enderror" id="file" name="file" accept=".xls,.xlsx">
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
