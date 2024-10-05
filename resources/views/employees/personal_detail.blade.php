<div class="content-page">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="container-fluid">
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
                                        <input type="number" class="form-control" id="employee_id" name="employee_id" placeholder="Enter Employee ID" required>
                                    </div>

                                    <!-- First Name -->
                                    <div class="form-group col-md-4">
                                        <label for="first_name">First Name:</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Enter First Name">
                                    </div>

                                    <!-- Middle Name -->
                                    <div class="form-group col-md-4">
                                        <label for="middle_name">Middle Name:</label>
                                        <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Enter Middle Name">
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-4">
                                        <label for="last_name">Last Name:</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Enter Last Name">
                                    </div>

                                    <!-- Full Name -->
                                    <div class="form-group col-md-4">
                                        <label for="full_name">Full Name:</label>
                                        <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Enter Full Name">
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="date_of_birth">Date of Birth:</label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                                    </div>

                                    <!-- Age -->
                                    <div class="form-group col-md-4">
                                        <label for="age">Age:</label>
                                        <input type="number" class="form-control" id="age" name="age" placeholder="Enter Age">
                                    </div>

                                    <!-- Place of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="place_of_birth">Place of Birth:</label>
                                        <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" placeholder="Enter Place of Birth">
                                    </div>

                                    <!-- Father Name -->
                                    <div class="form-group col-md-4">
                                        <label for="father_name">Father Name:</label>
                                        <input type="text" class="form-control" id="father_name" name="father_name" placeholder="Enter Father's Name">
                                    </div>

                                    <!-- Mother Name -->
                                    <div class="form-group col-md-4">
                                        <label for="mother_name">Mother Name:</label>
                                        <input type="text" class="form-control" id="mother_name" name="mother_name" placeholder="Enter Mother's Name">
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-group col-md-4">
                                        <label for="marital_status">Marital Status:</label>
                                        <select class="form-control" id="marital_status" name="marital_status">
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
                                    <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/employees') }}';">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
