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
                   
                    <div class="card shadow-lg border-0 rounded-lg mt-5">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">
                                {{ isset($skills) ? 'Edit Compliance Skills  ' : 'Add Compliance Skills '}}
                            </h4>
                        </div>
                       
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ isset($skills) ? route('new-skills.storeOrUpdate', $skills->new_notification_id) : route('new-skills.storeOrUpdate') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="new_notification_id" value="{{ isset($skills) ? $skills->new_notification_id : '0' }}">
                                    <div class="row">
                                        <!-- Select State -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <select class="form-control @error('state_id') is-invalid @enderror" id="state_id" name="state_id">
                                                <option value="">Select State</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ $state->state_id }}"
                                                        {{ (isset($skills) && $skills->state_id == $state->state_id) || old('state_id') == $state->state_id ? 'selected' : '' }}>
                                                        {{ $state->state_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="state_id" class="ps-4">Select State<span class="requiredClass">*</span></label>
                                            @error('state_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- New Notification Date -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="date" class="form-control @error('notification_date') is-invalid @enderror" id="notification_date"
                                                name="notification_date" value="{{ isset($skills) ? $skills->notification_date : old('notification_date') }}">
                                            <label for="notification_date" class="ps-4">New Notification Date <span class="requiredClass">*</span></label>
                                            @error('notification_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Highly Skilled Wages -->
                                        <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('highly_skilled') is-invalid @enderror" id="highly_skilled" name="highly_skilled" value="{{ old('highly_skilled', $skills->highly_skilled ?? '') }}" placeholder="Highly Skiled" required>
                                        <label for="highly_skilled" class="ps-4">Highly skilled Wages<span class="requiredClass">*</span></label>
                                        @error('highly_skilled')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                     

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('skilled') is-invalid @enderror" id="skilled" name="skilled" value="{{ old('skilled', $skills->skilled ?? '') }}" placeholder=" Skilled" required>
                                        <label for="skilled" class="ps-4"> Skilled Wages<span class="requiredClass">*</span></label>
                                        @error('skilled')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('semi_skilled') is-invalid @enderror" id="semi_skilled" name="semi_skilled" value="{{ old('semi_skilled', $skills->semi_skilled ?? '') }}" placeholder=" Semi Skiled" required>
                                        <label for="semi_skilled" class="ps-4">Semi Skilled Wages<span class="requiredClass">*</span></label>
                                        @error('semi_skilled')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('unskilled') is-invalid @enderror" id="unskilled" name="unskilled" value="{{ old('unskilled', $skills->unskilled ?? '') }}" placeholder="  UnSkiled" required>
                                        <label for="semi_skilled" class="ps-4">Unskilled Wages<span class="requiredClass">*</span></label>
                                        @error('semi_skilled')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-12 d-flex justify-content-center gap-3">
                                        <button type="submit" class="btn btn-primary">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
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
<style>
.requiredClass {
    color: red;
    font-weight: bold;
}
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
