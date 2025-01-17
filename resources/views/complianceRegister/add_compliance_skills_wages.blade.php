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
                                <h4 class="card-title">{{ isset($edit) && $edit ? "Edit Skills Wages" : "Add Skills Wages" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ isset($skills) ? route('new-skills.storeOrUpdate', $skills->new_notification_id) : route('new-skills.storeOrUpdate') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="new_notification_id" value="{{ isset($skills) ? $skills->new_notification_id : '0' }}">
                                    <div class="row">

                                            <div class="form-group col-md-4">
                                                <label class="required" for="state_id">Select State<span class="requiredClass">*</span>:</label>
                                                <select class="form-control @error('state_id') is-invalid @enderror"
                                                    id="state_id" name="state_id">
                                                    <option value="">Select State</option>
                                                    @foreach ($states as $state)
                                                        <option value="{{ $state->state_id }}"
                                                            {{ (isset($skills) && $skills->state_id == $state->state_id) || old('state_id') == $state->state_id ? 'selected' : '' }}>
                                                            {{ $state->state_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('state_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4 position-relative">
                                                <label for="notification_date">New Notification Date</label>
                                                <input type="date" class="form-control @error('notification_date') is-invalid @enderror" id="notification_date" name="notification_date"
                                                    placeholder="Company Type Name" value="{{ isset($skills) ? $skills->notification_date : old('notification_date') }}">
                                            </div>

                                            <div class="form-group col-md-4 position-relative">
                                                <label for="highly_skilled">Highly Skilled Wages:</label>
                                                <input type="text" class="form-control @error('highly_skilled') is-invalid @enderror" id="highly_skilled" name="highly_skilled"
                                                    placeholder="Highly Skilled Wages" value="{{ isset($skills) ? $skills->highly_skilled : old('highly_skilled') }}">
                                            </div>

                                            <div class="form-group col-md-4 position-relative">
                                                <label for="skilled">Skilled Wages:</label>
                                                <input type="text" class="form-control @error('skilled') is-invalid @enderror" id="skilled" name="skilled"
                                                    placeholder="Skilled Wages" value="{{ isset($skills) ? $skills->skilled : old('skilled') }}">
                                            </div>

                                            <div class="form-group col-md-4 position-relative">
                                                <label for="semi_skilled">Semi Skilled Wages:</label>
                                                <input type="text" class="form-control @error('semi_skilled') is-invalid @enderror" id="semi_skilled" name="semi_skilled"
                                                    placeholder="Semi Skilled Wages" value="{{ isset($skills) ? $skills->semi_skilled : old('semi_skilled') }}">
                                            </div>

                                            <div class="form-group col-md-4 position-relative">
                                                <label for="unskilled">UnSkilled Wages:</label>
                                                <input type="text" class="form-control @error('unskilled') is-invalid @enderror" id="unskilled" name="unskilled"
                                                    placeholder="UnSkilled Wages" value="{{ isset($skills) ? $skills->unskilled : old('unskilled') }}">
                                            </div>

                                            
                                            <div class="col-md-12 ">
                                                <button type="submit" class="btn btn-primary">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                                <button type="button" onclick="window.history.go(-1); return false;" class="btn btn-secondary">Cancel</button>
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
