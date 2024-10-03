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
                            <h4 class="card-title">{{isset($edit) ? "Edit Entity" : "Add Entity"}}</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="new-user-info">
                            <form action="{{'/company-entity'}}" method="post">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="selectcountry">Company List:</label>
                                        <select class="form-control" name="company_id" required
                                            value="{{ isset($companyData) ? $companyData->company_id : '0'}}">
                                            <option value="">Select company</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->company_id}}">{{$company->company_name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_name">Entity Name:</label>
                                        <input type="text" class="form-control" id="entity_name" name="entity_name"
                                            placeholder="Entity Name" required
                                            value="{{ isset($companyData) ? $companyData->entity_name : ''}}">
                                    </div>

                                    <!-- Registered Office Address -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="reg_office">Registered Office Address:</label>
                                        <input type="text" class="form-control" id="reg_office"
                                            name="registered_office_address" placeholder="registered Office Address"
                                            required
                                            value="{{ isset($companyData) ? $companyData->registered_office_address : ''}}">
                                    </div>

                                    <!-- Branch Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_name">Branch Name:</label>
                                        <input type="text" class="form-control" id="branch_name" name="branch_name"
                                            placeholder="branch Name" required
                                            value="{{ isset($companyData) ? $companyData->branch_name : ''}}">
                                    </div>

                                    <!-- Branch Code -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_code">Branch Code:</label>
                                        <input type="text" class="form-control" id="branch_code" name="branch_code"
                                            placeholder="branch Code" required
                                            value="{{ isset($companyData) ? $companyData->branch_Code : ''}}">
                                    </div>

                                    <!-- Branch State -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_state">Branch State:</label>
                                        <input type="text" class="form-control" id="branch_state" name="branch_state"
                                            placeholder="branch State" required
                                            value="{{ isset($companyData) ? $companyData->branch_state : ''}}">
                                    </div>

                                    <!-- Branch Address -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_address">Branch Address:</label>
                                        <input type="text" class="form-control" id="branch_address"
                                            name="branch_address" placeholder="branch Address" required
                                            value="{{ isset($companyData) ? $companyData->branch_address : ''}}">
                                    </div>

                                    <!-- Branch Password -->
                                    <div class="form-group col-md-4">
                                        <label for="branch_password">Branch Password:</label>
                                        <input type="password" class="form-control" id="branch_password"
                                            name="branch_password" placeholder="branch Password"
                                            value="{{ isset($companyData) ? $companyData->branch_password : ''}}">
                                    </div>

                                    <!-- Number of States -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="number_of_states">Number of States:</label>
                                        <input type="number" class="form-control" id="number_of_states"
                                            name="number_of_states" placeholder="Number of States" required
                                            value="{{ isset($companyData) ? $companyData->number_of_states : ''}}">
                                    </div>

                                    <!-- Number of Branch Offices -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="number_of_branch_offices">Number of Branch
                                            Offices:</label>
                                        <input type="number" class="form-control" id="number_of_branch_offices"
                                            name="number_of_branch_offices" placeholder="Number of Branch Offices"
                                            required
                                            value="{{ isset($companyData) ? $companyData->number_of_branch_offices : ''}}">
                                    </div>

                                    <!-- GST Number -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="gst_number">GST Number:</label>
                                        <input type="text" class="form-control" id="gst_number" name="gst_number"
                                            placeholder="GST Number" required
                                            value="{{ isset($companyData) ? $companyData->gst_number : ''}}">
                                    </div>

                                    <!-- PF Code Number -->
                                    <div class="form-group col-md-4">
                                        <label for="pf_code_number">PF Code Number:</label>
                                        <input type="text" class="form-control" id="pf_code_number"
                                            name="pf_code_number" placeholder="PF Code Number"
                                            value="{{ isset($companyData) ? $companyData->pf_code_number : ''}}">
                                    </div>

                                    <!-- PAN -->
                                    <div class="form-group col-md-4">
                                        <label for="pan">PAN:</label>
                                        <input type="text" class="form-control" id="pan" name="pan" placeholder="PAN"
                                            value="{{ isset($companyData) ? $companyData->pan : ''}}">
                                    </div>

                                    <!-- LIN -->
                                    <div class="form-group col-md-4">
                                        <label for="lin_number">LIN #:</label>
                                        <input type="text" class="form-control" id="lin_number" name="lin_number"
                                            placeholder="LIN"
                                            value="{{ isset($companyData) ? $companyData->lin_number : ''}}">

                                    </div>

                                    <!-- TAN -->
                                    <div class="form-group col-md-4">
                                        <label for="tan">TAN:</label>
                                        <input type="text" class="form-control" id="tan" name="tan" placeholder="TAN"
                                            value="{{ isset($companyData) ? $companyData->tan : ''}}">
                                    </div>

                                    <!-- COI Date -->
                                    <div class="form-group col-md-4">
                                        <label for="incorporation_date">Incorporation Date:</label>
                                        <input type="date" class="form-control" id="incorporation_date"
                                            name="incorporation_date" required
                                            value="{{ isset($companyData) ? $companyData->incorporation_date : ''}}">
                                    </div>

                                    <!-- Commencement Date -->
                                    <div class="form-group col-md-4">
                                        <label for="commencement_date">Commencement Date:</label>
                                        <input type="date" class="form-control" id="commencement_date"
                                            name="commencement_date" required
                                            value="{{ isset($companyData) ? $companyData->commencement_date : ''}}">
                                    </div>

                                    <!-- Agreement Effective Date -->
                                    <div class="form-group col-md-4">
                                        <label for="agreement_date">Agreement Effective Date:</label>
                                        <input type="date" class="form-control" id="agreement_date"
                                            name="agreement_date" required
                                            value="{{ isset($companyData) ? $companyData->entity_name : ''}}">
                                    </div>

                                    <!-- Type -->
                                    <div class="form-group col-md-4">
                                        <label for="entity_type">Type:</label>
                                        <input type="text" class="form-control" id="entity_type" name="entity_type"
                                            placeholder="Entity Type" required
                                            value="{{ isset($companyData) ? $companyData->entity_type : ''}}">
                                    </div>

                                    <!-- Category -->
                                    <div class="form-group col-md-4">
                                        <label for="entity_category">Entity Category:</label>
                                        <input type="text" class="form-control" id="entity_category"
                                            name="entity_category" placeholder="Category" required
                                            value="{{ isset($companyData) ? $companyData->entity_category : ''}}">
                                    </div>

                                    <!-- No. of Employees -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_employees">No. of Employees:</label>
                                        <input type="number" class="form-control" id="number_of_employees"
                                            name="number_of_employees" placeholder="No. of Employees" required
                                            value="{{ isset($companyData) ? $companyData->number_of_employees : ''}}">
                                    </div>

                                    <!-- Number of Contractors -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_contractors">Number of Contractors:</label>
                                        <input type="number" class="form-control" id="number_of_contractors"
                                            name="number_of_contractors" placeholder="Number of Contractors" required
                                            value="{{ isset($companyData) ? $companyData->number_of_contractors : ''}}">
                                    </div>

                                    <!-- Number of Contract Employees -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_contract_employees">Number of Contract Employees:</label>
                                        <input type="number" class="form-control" id="number_of_contract_employees"
                                            name="number_of_contract_employees"
                                            placeholder="Number of Contract Employees" required
                                            value="{{ isset($companyData) ? $companyData->number_of_contract_employees : ''}}">
                                    </div>

                                    <!-- Nature of Work -->
                                    <div class="form-group col-md-4">
                                        <label for="nature_of_work">Nature of Work:</label>
                                        <input type="text" class="form-control" id="nature_of_work"
                                            name="nature_of_work" placeholder="Nature of Work" required
                                            value="{{ isset($companyData) ? $companyData->nature_of_work : ''}}">
                                    </div>

                                    <!-- Director Name -->
                                    <div class="form-group col-md-4">
                                        <label for="director_name">Director Name:</label>
                                        <input type="text" class="form-control" id="director_name" name="director_name"
                                            placeholder="Director Name" required
                                            value="{{ isset($companyData) ? $companyData->director_name : ''}}">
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
