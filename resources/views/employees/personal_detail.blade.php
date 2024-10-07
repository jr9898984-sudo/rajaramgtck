<div class="content-page">
@if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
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
                <!-- Primary Details Card -->
                <div class="card bg-secondary" id="primaryDetailsCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Personal Details</h4>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{ url('/store-personal-info') }}" method="post" id="detailsForm" novalidate>
                                @csrf
                                <div class="row">
                                    <!-- Employee ID -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employee_id">Employee ID:</label>
                                        <input type="number" class="form-control @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" placeholder="Enter Employee ID"
                                        value="{{ isset($employeeData)?$employeeData->employee_id:old('employee_id')}}">
                                    </div>

                                    <!-- First Name -->
                                    <div class="form-group col-md-4">
                                        <label for="first_name">First Name:</label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" placeholder="Enter First Name"
                                        value="{{ isset($employeeData)?$employeeData->first_name:old('first_name')}}">
                                    </div>

                                    <!-- Middle Name -->
                                    <div class="form-group col-md-4">
                                        <label for="middle_name">Middle Name:</label>
                                        <input type="text" class="form-control @error('middle_name') is-invalid @enderror" id="middle_name" name="middle_name" placeholder="Enter Middle Name"
                                        value="{{ isset($employeeData)?$employeeData->middle_name:old('middle_name')}}">
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-4">
                                        <label for="last_name">Last Name:</label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" placeholder="Enter Last Name"
                                        value="{{ isset($employeeData)?$employeeData->last_name:old('last_name')}}">
                                    </div>

                                    <!-- Full Name -->
                                    <div class="form-group col-md-4">
                                        <label for="full_name">Full Name:</label>
                                        <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" placeholder="Enter Full Name"
                                        value="{{ isset($employeeData)?$employeeData->full_name:old('full_name')}}">
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="date_of_birth">Date of Birth:</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth"
                                        value="{{ isset($employeeData)?$employeeData->date_of_birth:old('date_of_birth')}}">
                                    </div>

                                    <!-- Age -->
                                    <div class="form-group col-md-4">
                                        <label for="age">Age:</label>
                                        <input type="number" class="form-control @error('age') is-invalid @enderror" id="age" name="age" placeholder="Enter Age"
                                        value="{{ isset($employeeData)?$employeeData->age:old('age')}}">
                                    </div>

                                    <!-- Place of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="place_of_birth">Place of Birth:</label>
                                        <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror" id="place_of_birth" name="place_of_birth" placeholder="Enter Place of Birth"
                                        value="{{ isset($employeeData)?$employeeData->place_of_birth:old('place_of_birth')}}">
                                    </div>

                                    <!-- Father Name -->
                                    <div class="form-group col-md-4">
                                        <label for="father_name">Father Name:</label>
                                        <input type="text" class="form-control @error('father_name') is-invalid @enderror" id="father_name" name="father_name" placeholder="Enter Father's Name"
                                        value="{{ isset($employeeData)?$employeeData->father_name:old('father_name')}}">
                                    </div>

                                    <!-- Mother Name -->
                                    <div class="form-group col-md-4">
                                        <label for="mother_name">Mother Name:</label>
                                        <input type="text" class="form-control @error('mother_name') is-invalid @enderror" id="mother_name" name="mother_name" placeholder="Enter Mother's Name"
                                        value="{{ isset($employeeData)?$employeeData->mother_name:old('mother_name')}}">
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-group col-md-4">
                                        <label for="marital_status">Marital Status:</label>
                                        <select class="form-control @error('marital_status') is-invalid @enderror" id="marital_status" name="marital_status"
                                        value="{{ isset($employeeData)?$employeeData->marital_status:old('marital_status')}}">
                                            <option value="">Select Status</option>
                                            <option value="single">Single</option>
                                            <option value="married">Married</option>
                                            <option value="divorced">Divorced</option>
                                            <option value="widowed">Widowed</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Button Group for Primary Details -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="saveNextBtn">Submit</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/employees') }}'">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
