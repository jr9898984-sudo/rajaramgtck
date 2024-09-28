<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ env('APP_NAME') }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="/assets/img/logo.ico" />

    <!-- Stylesheets -->
    <link rel="stylesheet" href="../assets/css/backend-plugin.min.css?v=1">
    <link rel="stylesheet" href="../assets/css/backende209.css?v=1.0.0">

    <style>
        /* Style for the red star */
        .required::after {
            content: "*";
            color: red;
            margin-left: 4px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Include the top view -->
        @extends('admin-top-view')
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="content-page">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title">Add Entity</h4>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="new-user-info">
                                    <form action="{{route('company-entity.store')}}" method="post">
                                        <!-- CSRF Token -->
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                        <div class="row">
                                            <!-- Company List -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="selectcountry">Company List:</label>
                                                <select class="form-control" id="selectcountry" name="company_id" required>
                                                    <option value="">Select company</option>
                                                    <option value="1">company1</option>
                                                    <option value="2">company2</option>
                                                    <option value="3">company3</option>
                                                </select>
                                            </div>

                                            <!-- Entity Name -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="entity_name">Entity Name:</label>
                                                <input type="text" class="form-control" id="entity_name" name="entity_name" placeholder="Entity Name" required>
                                            </div>

                                            <!-- Registered Office Address -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="reg_office">Registered Office Address:</label>
                                                <input type="text" class="form-control" id="reg_office" name="registered_office_address" placeholder="Registered Office Address" required>
                                            </div>

                                            <!-- Branch Name -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="branch_name">Branch Name:</label>
                                                <input type="text" class="form-control" id="branch_name" name="branch_name" placeholder="Branch Name" required>
                                            </div>

                                            <!-- Branch Code -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="branch_code">Branch Code:</label>
                                                <input type="text" class="form-control" id="branch_code" name="branch_code" placeholder="Branch Code" required>
                                            </div>

                                            <!-- Branch State -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="branch_state">Branch State:</label>
                                                <input type="text" class="form-control" id="branch_state" name="branch_state" placeholder="Branch State" required>
                                            </div>

                                            <!-- Branch Address -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="branch_address">Branch Address:</label>
                                                <input type="text" class="form-control" id="branch_address" name="branch_address" placeholder="Branch Address" required>
                                            </div>

                                            <!-- Branch Password -->
                                            <div class="form-group col-md-4">
                                                <label for="branch_password">Branch Password:</label>
                                                <input type="password" class="form-control" id="branch_password" name="branch_password" placeholder="Branch Password">
                                            </div>

                                            <!-- Number of States -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="number_of_states">Number of States:</label>
                                                <input type="number" class="form-control" id="number_of_states" name="number_of_states" placeholder="Number of States" required>
                                            </div>

                                            <!-- Number of Branch Offices -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="number_of_branch_offices">Number of Branch Offices:</label>
                                                <input type="number" class="form-control" id="number_of_branch_offices" name="number_of_branch_offices" placeholder="Number of Branch Offices" required>
                                            </div>

                                            <!-- GST Number -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="gst_number">GST Number:</label>
                                                <input type="text" class="form-control" id="gst_number" name="gst_number" placeholder="GST Number" required>
                                            </div>

                                            <!-- PF Code Number -->
                                            <div class="form-group col-md-4">
                                                <label for="pf_code_number">PF Code Number:</label>
                                                <input type="text" class="form-control" id="pf_code_number" name="pf_code_number" placeholder="PF Code Number">
                                            </div>

                                            <!-- PAN -->
                                            <div class="form-group col-md-4">
                                                <label for="pan">PAN:</label>
                                                <input type="text" class="form-control" id="pan" name="pan" placeholder="PAN">
                                            </div>

                                            <!-- LIN -->
                                            <div class="form-group col-md-4">
                                                <label for="lin_number">LIN #:</label>
                                                <input type="text" class="form-control" id="lin_number" name="lin_number" placeholder="LIN">
                                            </div>

                                            <!-- TAN -->
                                            <div class="form-group col-md-4">
                                                <label for="tan">TAN:</label>
                                                <input type="text" class="form-control" id="tan" name="tan" placeholder="TAN">
                                            </div>

                                            <!-- COI Date -->
                                            <div class="form-group col-md-4">
                                                <label for="incorporation_date">Incorporation Date:</label>
                                                <input type="date" class="form-control" id="incorporation_date" name="incorporation_date" required>
                                            </div>

                                            <!-- Commencement Date -->
                                            <div class="form-group col-md-4">
                                                <label for="commencement_date">Commencement Date:</label>
                                                <input type="date" class="form-control" id="commencement_date" name="commencement_date" required>
                                            </div>

                                            <!-- Agreement Effective Date -->
                                            <div class="form-group col-md-4">
                                                <label for="agreement_date">Agreement Effective Date:</label>
                                                <input type="date" class="form-control" id="agreement_date" name="agreement_date" required>
                                            </div>

                                            <!-- Type -->
                                            <div class="form-group col-md-4">
                                                <label for="entity_type">Type:</label>
                                                <input type="text" class="form-control" id="entity_type" name="entity_type" placeholder="Entity Type" required>
                                            </div>

                                            <!-- Category -->
                                            <div class="form-group col-md-4">
                                                <label for="entity_category">Entity Category:</label>
                                                <input type="text" class="form-control" id="entity_category" name="entity_category" placeholder="Category" required>
                                            </div>

                                            <!-- No. of Employees -->
                                            <div class="form-group col-md-4">
                                                <label for="number_of_employees">No. of Employees:</label>
                                                <input type="number" class="form-control" id="number_of_employees" name="number_of_employees" placeholder="No. of Employees" required>
                                            </div>

                                            <!-- Number of Contractors -->
                                            <div class="form-group col-md-4">
                                                <label for="number_of_contractors">Number of Contractors:</label>
                                                <input type="number" class="form-control" id="number_of_contractors" name="number_of_contractors" placeholder="Number of Contractors" required>
                                            </div>

                                            <!-- Number of Contract Employees -->
                                            <div class="form-group col-md-4">
                                                <label for="number_of_contract_employees">Number of Contract Employees:</label>
                                                <input type="number" class="form-control" id="number_of_contract_employees" name="number_of_contract_employees" placeholder="Number of Contract Employees" required>
                                            </div>

                                            <!-- Nature of Work -->
                                            <div class="form-group col-md-4">
                                                <label for="nature_of_work">Nature of Work:</label>
                                                <input type="text" class="form-control" id="nature_of_work" name="nature_of_work" placeholder="Nature of Work" required>
                                            </div>

                                            <!-- Director Name -->
                                            <div class="form-group col-md-4">
                                                <label for="director_name">Director Name:</label>
                                                <input type="text" class="form-control" id="director_name" name="director_name" placeholder="Director Name" required>
                                            </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <button class="btn btn-primary" type="submit">Submit</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Include the footer view -->
        @extends('admin-footer-view')
    </div>
</body>

</html>
