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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Salary Componenets" : "Add Salary Componenets" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="leaveForm"  action="{{ isset($component) ? route('salary-componenets.storeOrUpdate', $component->salary_component_id) : route('salary-componenets.storeOrUpdate') }}" method="POST" novalidate>
                                @csrf
                                @if(isset($edit))
                                    <input type="hidden" name="salary_component_id" value="{{isset($component) ? $component->salary_component_id : '' }}">
                                @endif

                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="component_type">Component Type<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('component_type') is-invalid @enderror" id="component_type" name="component_type" value="{{ old('component_type', $component->component_type ?? '') }}" placeholder="Enter Component Type" required>
                                        @error('component_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                             
                                    <div class="form-group col-md-4">
                                        <label for="amount">Amount<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $component->amount ?? '') }}" placeholder="Enter amount" required>
                                        @error('amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                <a href="{{ route('payroll.index') }}" class="btn btn-danger">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
