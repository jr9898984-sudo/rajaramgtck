<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">States</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/States</li>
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
                                <h4 class="card-title">{{ isset($edit) ? "Edit State" : "Add New State" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('states.store') }}" method="post"> {{-- Always point to store --}}
                                @csrf
                                <input type="hidden" name="id" value="{{ isset($stateData) ? $stateData->id : '0' }}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select id="zone_id" name="zone_id" class="form-control @error('zone_id') is-invalid @enderror">
                                                <option value="">Select Zone</option>
                                                @foreach ($zones as $zoneData)
                                                    <option value="{{ $zoneData->id }}" 
                                                        {{ (isset($stateData) && $stateData->zone_id == $zoneData->id) ? 'selected' : '' }}>
                                                        {{ $zoneData->zone_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="zone_id">Zone Name<span class="requiredClass">*</span></label>
                                            @error('zone_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-md-3">
                                            <input type="text" class="form-control @error('state_name') is-invalid @enderror" 
                                                id="state_name" name="state_name" placeholder="State Name"
                                                value="{{ isset($stateData) ? $stateData->state_name : old('state_name') }}">
                                                <label for="state_name">State Name<span class="requiredClass">*</span></label>
                                            @error('state_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">{{ isset($edit) ? "Update" : "Save" }}</button>
                                    <button type="button" onclick="window.history.back();" class="btn btn-secondary">Cancel</button>
                                </div>
                            </form>
                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div> <!-- col-sm-12 -->
            </div> <!-- row -->
        </div> <!-- container-fluid -->
    </div> <!-- content-page -->
</div> <!-- wrapper -->

<style>
.requiredClass{
    color: red;
}
</style>