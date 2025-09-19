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
                            <h4 class="card-title text-white">
                                {{ isset($edit) && $edit ? "Edit Leave Type" : "Add New Leave Type" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="leavetypeForm"
                                action="{{ isset($leavetypes) ? route('leavetypes.storeOrUpdate', $leavetypes->id) : route('leavetypes.storeOrUpdate') }}"
                                method="POST" novalidate>
                                @csrf
                                @if(isset($edit))
                                    <input type="hidden" name="leavetype_id"
                                        value="{{isset($leavetypes) ? $leavetypes->id : '' }}">
                                @endif

                                <div class="row">
                                    <!-- Group Names Dropdown -->



                                    <!-- Leave Type -->
                                    <div class="col-md-4 mb-3">
                                        <label class="required" for="leave_type_names">Leave Type<span
                                                class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('leave_type_names') is-invalid @enderror"
                                            id="leave_type_names" name="leave_type_names"
                                            value="{{ old('leave_type_names', isset($leavetypes) ? $leavetypes->leave_type_names : '') }}"
                                            placeholder="Enter Leave Type" required>
                                        @error('leave_type_names')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="required" for="leave_type_code">Is Special<span
                                                class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('leave_type_code') is-invalid @enderror"
                                            id="leave_type_code" name="leave_type_code" required>
                                            <option value="1" {{ old('leave_type_code', isset($leavetypes) ? $leavetypes->leave_type_code : '') == 1 ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ old('leave_type_code', isset($leavetypes) ? $leavetypes->leave_type_code : '') == 0 ? 'selected' : '' }}>No</option>
                                        </select>
                                        @error('leave_type_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror



                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                    <button class="btn btn-dark"
                                        type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>&nbsp;&nbsp;&nbsp;&nbsp;
                                    <a href="{{ route('leavetypes.index') }}" class="btn btn-danger">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
