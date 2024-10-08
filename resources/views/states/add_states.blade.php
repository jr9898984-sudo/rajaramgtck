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
                                <h4 class="card-title">{{ isset($edit) ? "Edit State" : "Add New State" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ isset($stateData) ? route('states.update', $stateData->id) : route('states.store') }}" method="POST">
                                    @csrf
                                    @if(isset($stateData))
                                        @method('PUT') <!-- Use PUT method for updating -->
                                        <input type="hidden" name="state_id" value="{{ $stateData->id }}">
                                    @endif

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group col-md-6 position-relative">
                                                <label for="state_name">State Name:</label>
                                                <input type="text" class="form-control @error('state_name') is-invalid @enderror" id="state_name" name="state_name"
                                                    placeholder="State Name" value="{{ isset($stateData) ? $stateData->state_name : old('state_name') }}">
                                            </div>

                                            <div class="col-md-12">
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
