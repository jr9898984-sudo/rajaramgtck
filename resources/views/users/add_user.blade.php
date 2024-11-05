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
                                            <div class="form-group col-md-6 position-relative">
                                                <label for="name">User Name:</label>
                                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                                                    placeholder="User Name" value="{{ isset($userData) ? $userData->name : old('name') }}">
                                            </div>
                                            <div class="form-group col-md-6 position-relative">
                                                <label for="eamil">Email:</label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                                                    placeholder="Email" value="{{ isset($userData) ? $userData->email : old('email') }}">
                                            </div>
                                            <div class="form-group col-md-6 position-relative">
                                                <label for="password">Password:</label>
                                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                                                    placeholder="Password" value="{{ isset($userData) ? $userData->password : old('password') }}">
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
