<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">User Role</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/User Role</li>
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
                                <h4 class="card-title">{{ isset($edit) ? "Edit User Role" : "Add New User Role" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ '/user-role' }}" method="post">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                                    <input type="hidden" name="user_role_id" value="{{ isset($roleData) ? $roleData->user_role_id : '0' }}">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-floating col-md-6 position-relative  mb-md-3">
                                                <input type="text" class="form-control @error('user_role_name') is-invalid @enderror" id="user_role_name" name="user_role_name"
                                                    placeholder="User Role Name" value="{{ isset($roleData) ? $roleData->user_role_name : old('user_role_name') }}">
                                                    <label for="user_role_name">User Role Name<span class="requiredClass">*</span></label>
                                            </div>

                                            <div class="col-md-12 ">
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

<style>
.requiredClass{
    color: red;
}
</style>