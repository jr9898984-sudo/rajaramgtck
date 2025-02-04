<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">Users</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Users</li>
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
                                <h4 class="card-title">{{ isset($edit) ? "Edit User" : "Add New user" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ '/user' }}" method="post">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}"> 
                                    <input type="hidden" name="id" value="{{ isset($userData) ? $userData->id : '0' }}">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-floating col-md-6 position-relative mb-md-3">
                                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                                                    placeholder="User Name" value="{{ isset($userData) ? $userData->name : old('name') }}">
                                                    <label for="name">User Name<span class="requiredClass">*</span></label>
                                            </div>
                                            <div class="form-floating col-md-6 position-relative mb-md-3">
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                                                    placeholder="Email" value="{{ isset($userData) ? $userData->email : old('email') }}">
                                                    <label for="eamil">Email<span class="requiredClass">*</span></label>
                                            </div>
                                            <div class="form-floating col-md-6 position-relative mb-md-3">
                                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                                                    placeholder="Password" value="{{ isset($userData) ? $userData->password : old('password') }}">
                                                    <label for="password">Password<span class="requiredClass">*</span></label>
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