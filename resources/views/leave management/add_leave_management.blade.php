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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Leave  management" : "Add New Leave management" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="leaveForm"  action="{{ isset($leavemanagement) ? route('leavemanage.storeOrUpdate', $leavemanage->leave_id) : route('leavemanage.storeOrUpdate') }}" method="POST" novalidate>

                                @csrf
                                @if(isset($edit))
                                    <input type="hidden" name="leave_id" value="{{isset($leavemanagement) ? $leavemanagement->leave_id : '' }}">
                                @endif

                                <div class="row">
                                
 

                                                <!-- Employee ID -->
                                        <div class="form-group col-md-4">
                                            <label for="employee_id">Employee ID<span class="requiredClass">*</span>:</label>
                                            <input type="text" class="form-control @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" 
                                                value="{{ old('employee_id', $leavemanagement->employee_id ?? '') }}" 
                                                placeholder="Enter Employee ID" aria-required="true" required>
                                            @error('employee_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Leave Type -->
                                        <div class="form-group col-md-4">
                                            <label for="leave_type">Leave Type<span class="requiredClass">*</span>:</label>
                                            <select class="form-control @error('leave_type') is-invalid @enderror" id="leave_type" name="leave_type" required>
                                                <option value="">Select Leave Type</option>
                                                @foreach(['Annual', 'Sick', 'Casual', 'Maternity', 'Paternity', 'Bereavement', 'Privilege', 'Marriage', 'Compensatory'] as $type)
                                                    <option value="{{ $type }}" 
                                                            {{ old('leave_type', $leavemanagement->leave_type ?? '') == $type ? 'selected' : '' }}>
                                                        {{ $type }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('leave_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Start Date -->
                                        <div class="form-group col-md-4">
                                            <label for="start_date">Start Date<span class="requiredClass">*</span>:</label>
                                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" 
                                                value="{{ old('start_date', $leavemanagement->start_date ?? '') }}" aria-required="true" required>
                                            @error('start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- End Date -->
                                        <div class="form-group col-md-4">
                                            <label for="end_date">End Date<span class="requiredClass">*</span>:</label>
                                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" 
                                                value="{{ old('end_date', $leavemanagement->end_date ?? '') }}" aria-required="true" required>
                                            @error('end_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Approval Status -->
                                        <div class="form-group col-md-4">
                                            <label for="approval_status">Approval Status<span class="requiredClass">*</span>:</label>
                                            <select class="form-control @error('approval_status') is-invalid @enderror" id="approval_status" name="approval_status" required>
                                                <option value="">Select Approval Status</option>
                                                @foreach(['Pending', 'Approved', 'Rejected'] as $status)
                                                    <option value="{{ $status }}" 
                                                            {{ old('approval_status', $leavemanagement->approval_status ?? '') == $status ? 'selected' : '' }}>
                                                        {{ $status }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('approval_status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>&nbsp;&nbsp;&nbsp;&nbsp;
                                <a href="{{ route('leavemanage.index') }}" class="btn btn-danger">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
