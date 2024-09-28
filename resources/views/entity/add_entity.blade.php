<!doctype html>
<html lang="en">

<!-- Mirrored from templates.iqonic.design/cloudbox/html/backend/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 04 Apr 2024 16:50:29 GMT -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{env('APP_NAME')}}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="/assets/img/logo.ico" />

    <link rel="stylesheet" href="../assets/css/backend-plugin.min.css?v=1">
    <link rel="stylesheet" href="../assets/css/backende209.css?v=1.0.0">

</head>

<body>

    <div class="wrapper">

        @extends('admin-top-view')
        <div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title"> Add Entity</h4>
                            </div>
                        </div>



                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="" method="post">


                                    
                                    <div class="row">
                                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                                        <div class="form-group col-md-6">
                                        <label for="Company list">Company List:</label>
                                        <select class="form-control" id="selectcountry">
                                       <option>Select company</option>
                                       <option>company1</option>
                                       <option>company1</option>
                                       <option>company1</option>
                                       <option>company1</option>
                                      
                                    </select>
                                        </div>
                                        
                                        <div class="form-group col-md-6">
                                        <label for="entity_name">Entity Name:</label>
                                        <input type="text" class="form-control" id="entity_name"
                                            placeholder="Entity Name">
                                        </div>
                                    <div class="form-group col-md-6">
                                        <label for="reg_office">Registered Office Address:</label>
                                        <input type="text" class="form-control" id="reg_office"
                                            placeholder="Registered Office Address">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="branch_name">Branch Name:</label>
                                        <input type="text" class="form-control" id="branch_name"
                                            placeholder="Branch Name">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="branch_code">Branch Code:</label>
                                        <input type="text" class="form-control" id="branch_code"
                                            placeholder="Branch Code">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="branch_state">Branch State:</label>
                                        <input type="text" class="form-control" id="branch_state"
                                            placeholder="Branch State">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="branch_addr">Branch Address:</label>
                                        <input type="text" class="form-control" id="branch_addr"
                                            placeholder="Branch Address">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="branch_password">Branch Password:</label>
                                        <input type="password" class="form-control" id="branch_password"
                                            placeholder="Branch Password">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="num_states">Number of States:</label>
                                        <input type="number" class="form-control" id="num_states"
                                            placeholder="Number of States">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="num_branches">Number of Branch Offices:</label>
                                        <input type="number" class="form-control" id="num_branches"
                                            placeholder="Number of Branch Offices">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="gst_number">GST Number:</label>
                                        <input type="text" class="form-control" id="gst_number"
                                            placeholder="GST Number">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="pf_code">PF Code Number:</label>
                                        <input type="text" class="form-control" id="pf_code"
                                            placeholder="PF Code Number">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="pan">PAN:</label>
                                        <input type="text" class="form-control" id="pan" placeholder="PAN">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="lin">LIN #:</label>
                                        <input type="text" class="form-control" id="lin" placeholder="LIN">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="tan">TAN:</label>
                                        <input type="text" class="form-control" id="tan" placeholder="TAN">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="coi_date">COI Date:</label>
                                        <input type="date" class="form-control" id="coi_date">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="agreement_date">Agreement Effective Date:</label>
                                        <input type="date" class="form-control" id="agreement_date">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="type">Type:</label>
                                        <input type="text" class="form-control" id="type" placeholder="Type">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="category">Category:</label>
                                        <input type="text" class="form-control" id="category" placeholder="Category">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="num_employees">No. of Employees:</label>
                                        <input type="number" class="form-control" id="num_employees"
                                            placeholder="No. of Employees">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="num_contractors">Number of Contractors:</label>
                                        <input type="number" class="form-control" id="num_contractors"
                                            placeholder="Number of Contractors">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="num_contract_employees">Number of Contract Employees:</label>
                                        <input type="number" class="form-control" id="num_contract_employees"
                                            placeholder="Number of Contract Employees">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="nature_of_work">Nature of Work:</label>
                                        <input type="text" class="form-control" id="nature_of_work"
                                            placeholder="Nature of Work">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="director_name">Director Name:</label>
                                        <input type="text" class="form-control" id="director_name"
                                            placeholder="Director Name">
                                    </div>


                                    </div>
                                    <button class="btn btn-primary" value="Submit">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@extends('admin-footer-view')