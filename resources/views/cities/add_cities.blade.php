<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            
            <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">City</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/City</li>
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
                                <h4 class="card-title">{{ isset($edit) ? "Edit City" : "Add New City" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('cities.store') }}" method="post"> {{-- Always point to store --}}
                                @csrf
                                <input type="hidden" name="id" value="{{ isset($cityData) ? $cityData->id : '0' }}">
                                
                                <div class="row mb-md-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select id="state_id" name="state_id" class="form-control @error('state_id') is-invalid @enderror">
                                                <option value="">Select State</option>
                                                @foreach ($states as $stateData)
                                                    <option value="{{ $stateData->id }}" 
                                                        {{ (isset($cityData) && $cityData->state_id == $stateData->id) ? 'selected' : '' }}>
                                                        {{ $stateData->state_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="state_id">State Name<span class="requiredClass">*</span></label>
                                            @error('state_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('city_name') is-invalid @enderror" 
                                                id="city_name" name="city_name" placeholder="City Name"
                                                value="{{ isset($cityData) ? $cityData->city_name : old('city_name') }}">
                                                <label for="city_name">City Name<span class="requiredClass">*</span></label>
                                            @error('city_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">{{ isset($edit) ? "Update" : "Save" }}</button>
                                    <button type="button" onclick="window.history.back();" class="btn btn-danger">Cancel</button>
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