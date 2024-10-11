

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
                                 <!-- Title -->
                                    <div class="form-group col-md-4">
                                        <label for="title">Title:</label>
                                        <select class="form-control @error('title') is-invalid @enderror" id="title" name="title">
                                            <option value="">Select Title</option>
                                            <option value="Mr" {{ (isset($employeeData) && $employeeData->title == 'Mr') ? 'selected' : '' }}>Mr</option>
                                            <option value="Ms" {{ (isset($employeeData) && $employeeData->title == 'Ms') ? 'selected' : '' }}>Ms</option>
                                            <option value="Mrs" {{ (isset($employeeData) && $employeeData->title == 'Mrs') ? 'selected' : '' }}>Mrs</option>
                                            <option value="Dr" {{ (isset($employeeData) && $employeeData->title == 'Dr') ? 'selected' : '' }}>Dr</option>
                                            <option value="Prof" {{ (isset($employeeData) && $employeeData->title == 'Prof') ? 'selected' : '' }}>Prof</option>
                                        </select>
                                    </div>


                                    <!-- First Name -->
                                    <div class="form-group col-md-4">
                                        <label for="first_name">First Name:</label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" placeholder="Enter First Name"
                                        value="{{ isset($employeeData) ? $employeeData->first_name : old('first_name') }}">
                                    </div>

                                    <!-- Middle Name -->
                                    <div class="form-group col-md-4">
                                        <label for="middle_name">Middle Name:</label>
                                        <input type="text" class="form-control @error('middle_name') is-invalid @enderror" id="middle_name" name="middle_name" placeholder="Enter Middle Name"
                                        value="{{ isset($employeeData) ? $employeeData->middle_name : old('middle_name') }}">
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-4">
                                        <label for="last_name">Last Name:</label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" placeholder="Enter Last Name"
                                        value="{{ isset($employeeData) ? $employeeData->last_name : old('last_name') }}">
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="date_of_birth">Date of Birth:</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth"
                                        value="{{ isset($employeeData) ? $employeeData->date_of_birth : old('date_of_birth') }}">
                                    </div>

                                    <!-- Place of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="place_of_birth">Place of Birth:</label>
                                        <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror" id="place_of_birth" name="place_of_birth" placeholder="Enter Place of Birth"
                                        value="{{ isset($employeeData) ? $employeeData->place_of_birth : old('place_of_birth') }}">
                                    </div>
                                        <!-- Gender -->
                                        <div class="form-group col-md-4">
                                            <label for="gender">Gender:</label>
                                            <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender">
                                                <option value="">Select Gender</option>
                                                <option value="male" {{ (isset($employeeData) && $employeeData->gender == 'male') ? 'selected' : '' }}>Male</option>
                                                <option value="female" {{ (isset($employeeData) && $employeeData->gender == 'female') ? 'selected' : '' }}>Female</option>
                                                <option value="other" {{ (isset($employeeData) && $employeeData->gender == 'other') ? 'selected' : '' }}>Other</option>
                                            </select>
                                        </div>

                                            <!-- Father Name -->
                                            <div class="form-group col-md-4">
                                                <label for="father_name">Father Name:</label>
                                                <input type="text" class="form-control @error('father_name') is-invalid @enderror" id="father_name" name="father_name" placeholder="Enter Father's Name"
                                                value="{{ isset($employeeData) ? $employeeData->father_name : old('father_name') }}">
                                            </div>

                                            <!-- Mother Name -->
                                            <div class="form-group col-md-4">
                                                <label for="mother_name">Mother Name:</label>
                                                <input type="text" class="form-control @error('mother_name') is-invalid @enderror" id="mother_name" name="mother_name" placeholder="Enter Mother's Name"
                                                value="{{ isset($employeeData) ? $employeeData->mother_name : old('mother_name') }}">
                                            </div>

                                            <!-- Marital Status -->
                                            <div class="form-group col-md-4">
                                                <label for="marital_status">Marital Status:</label>
                                                <select class="form-control @error('marital_status') is-invalid @enderror" id="marital_status" name="marital_status">
                                                    <option value="">Select Status</option>
                                                    <option value="single" {{ (isset($employeeData) && $employeeData->marital_status == 'single') ? 'selected' : '' }}>Single</option>
                                                    <option value="married" {{ (isset($employeeData) && $employeeData->marital_status == 'married') ? 'selected' : '' }}>Married</option>
                                                    <option value="divorced" {{ (isset($employeeData) && $employeeData->marital_status == 'divorced') ? 'selected' : '' }}>Divorced</option>
                                                    <option value="widowed" {{ (isset($employeeData) && $employeeData->marital_status == 'widowed') ? 'selected' : '' }}>Widowed</option>
                                                </select>
                                            </div>

                                            <!-- Nationality -->
                                            <div class="form-group col-md-4">
                                                <label for="nationality">Nationality:</label>
                                                <input type="text" class="form-control @error('nationality') is-invalid @enderror" id="nationality" name="nationality" placeholder="Enter Nationality"
                                                value="{{ isset($employeeData) ? $employeeData->nationality : old('nationality') }}">
                                            </div>

                                            <!-- Blood Group -->
                                            <div class="form-group col-md-4">
                                            <label for="blood_group">Blood Group:</label>
                                                <select class="form-control @error('blood_group') is-invalid @enderror" id="blood_group" name="blood_group">
                                                    <option value="">Select Blood Group</option>
                                                            @foreach($bloodgroup as $group)
                                                                <option value="{{ $group->blood_group_name }}" 
                                                                    {{ (isset($employeeData) && $employeeData->blood_group == $group->blood_group_name) ? 'selected' : '' }}>
                                                                    {{ $group->blood_group_name }}
                                                                </option>
                                                            @endforeach
                                                    </select>

                                                </div>

                                        

                                            <!-- Physical Handicapped -->
                                            <div class="form-group col-md-4">
                                                <label for="physical_handicapped">Physical Handicapped:</label>
                                                <select class="form-control @error('physical_handicapped') is-invalid @enderror" id="physical_handicapped" name="physical_handicapped">
                                                    <option value="">Select Option</option>
                                                    <option value="yes" {{ (isset($employeeData) && $employeeData->physical_handicapped == 'yes') ? 'selected' : '' }}>Yes</option>
                                                    <option value="no" {{ (isset($employeeData) && $employeeData->physical_handicapped == 'no') ? 'selected' : '' }}>No</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Button Group for Primary Details -->
                                        <div class="form-group text-center">
                                            <button type="submit" class="btn btn-dark mt-2 mx-4" id="saveNextBtn">Submit</button>
                                            <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/employee') }}'">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        