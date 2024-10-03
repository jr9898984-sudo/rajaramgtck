<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card bg-secondary">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title text-white">{{isset($edit)?"Edit Branch":"Add New Branch"}}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{'/branch'}}" method="post">
                                <!-- CSRF Token -->
                                @csrf

                                <div class="row">
                                    <!-- Company List -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="company_id">Company List:</label>
                                        <select class="form-control" id="company_id" name="company_id" required>
                                            <option value="">Select company</option>
                                            @foreach ($companies as $company)
                                            <option value="{{ $company->company_id }}" 
                                                {{ isset($branchData) && $branchData->company_entity_id == $company->company_id ? 'selected' : '' }}>
                                                {{ $company->company_name }}
                                            </option>
                                        @endforeach
                                        </select>
                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="company_entity_id">Entity Name:</label>
                                        <select class="form-control" id="company_entity_id" name="company_entity_id" required>
                                            <option value="">Select Entity</option>
                                            <!-- AJAX populated options will appear here -->
                                        </select>
                                    </div>

                                    <!-- Registered Office Address -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="reg_office">Registered Office Address:</label>
                                        <input type="text" class="form-control" id="reg_office" name="registered_office_address" placeholder="Registered Office Address"
                                        value="{{ isset($branchData)?$branchData->registered_office_address:''}}" required>
                                    </div>

                                    <!-- Branch Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_name">Branch Name:</label>
                                        <input type="text" class="form-control" id="branch_name" name="branch_name" placeholder="Branch Name" 
                                        value="{{ isset($branchData)?$branchData->branch_name:''}}"required>
                                    </div>

                                    <!-- Branch Code -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_code">Branch Code:</label>
                                        <input type="text" class="form-control" id="branch_code" name="branch_code" placeholder="Branch Code"
                                        value="{{ isset($branchData)?$branchData->branch_code:''}}" required>
                                    </div>

                                    <!-- Branch City -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_city">Branch City:</label>
                                        <input type="text" class="form-control" id="branch_city" name="branch_city" placeholder="Branch City"
                                        value="{{ isset($branchData)?$branchData->branch_city:''}}" required>
                                    </div>

                                    <!-- Branch State -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_state">Branch State:</label>
                                        <input type="text" class="form-control" id="branch_state" name="branch_state" placeholder="Branch State"
                                        value="{{ isset($branchData)?$branchData->branch_state:''}}" required>
                                    </div>

                                    <!-- Branch Address -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_address">Branch Address:</label>
                                        <input type="text" class="form-control" id="branch_address" name="branch_address" placeholder="Branch Address"
                                        value="{{ isset($branchData)?$branchData->branch_address:''}}" required>
                                    </div>

                                    <!-- Number of States -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="number_of_states">Number of States:</label>
                                        <input type="number" class="form-control" id="number_of_states" name="number_of_states" placeholder="Number of States" 
                                        value="{{ isset($branchData)?$branchData->number_of_states:''}}"
                                        required>
                                    </div>

                                    <!-- Number of Branch Offices -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="number_of_branch_offices">Number of Branch Offices:</label>
                                        <input type="number" class="form-control" id="number_of_branch_offices" name="number_of_branch_offices" 
                                        value="{{ isset($branchData)?$branchData->number_of_branch_offices:''}}"placeholder="Number of Branch Offices" required>
                                    </div>

                                    <!-- GST Number -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="gst_number">GST Number:</label>
                                        <input type="text" class="form-control" id="gst_number" name="gst_number" placeholder="GST Number"
                                        value="{{ isset($branchData)?$branchData->gst_number:''}}" required>
                                    </div>

                                    <!-- PF Code Number -->
                                    <div class="form-group col-md-4">
                                        <label for="pf_code_number">PF Code Number:</label>
                                        <input type="text" class="form-control" id="pf_code_number" name="pf_code_number" placeholder="PF Code Number"
                                        value="{{ isset($branchData)?$branchData->pf_code_number:''}}">
                                    </div>

                                    <!-- PAN -->
                                    <div class="form-group col-md-4">
                                        <label for="pan">PAN:</label>
                                        <input type="text" class="form-control" id="pan" name="pan" placeholder="PAN"
                                        value="{{ isset($branchData)?$branchData->pan:''}}">
                                    </div>

                                    <!-- LIN -->
                                    <div class="form-group col-md-4">
                                        <label for="lin_number">LIN #:</label>
                                        <input type="text" class="form-control" id="lin_number" name="lin_number" placeholder="LIN"
                                        value="{{ isset($branchData)?$branchData->lin_number:''}}">
                                    </div>

                                    <!-- TAN -->
                                    <div class="form-group col-md-4">
                                        <label for="tan">TAN:</label>
                                        <input type="text" class="form-control" id="tan" name="tan" placeholder="TAN" 
                                        value="{{ isset($branchData)?$branchData->tan:''}}">
                                    </div>

                                    <!-- Incorporation Date -->
                                    <div class="form-group col-md-4">
                                        <label for="incorporation_date">Incorporation Date:</label>
                                        <input type="date" class="form-control" id="incorporation_date" name="incorporation_date"
                                        value="{{ isset($branchData)?$branchData->incoporation_date:''}}" required>
                                    </div>

                                    <!-- Commencement Date -->
                                    <div class="form-group col-md-4">
                                        <label for="commencement_date">Commencement Date:</label>
                                        <input type="date" class="form-control" id="commencement_date" name="commencement_date" 
                                        value="{{ isset($branchData)?$branchData->commencement_date:''}}"required>
                                    </div>

                                    <!-- No. of Employees -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_employees">No. of Employees:</label>
                                        <input type="number" class="form-control" id="number_of_employees" name="number_of_employees"
                                        value="{{ isset($branchData)?$branchData->number_of_employees:''}}" placeholder="No. of Employees" required>
                                    </div>

                                    <!-- Number of Contractors -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_contractors">Number of Contractors:</label>
                                        <input type="number" class="form-control" id="number_of_contractors" name="number_of_contractors" 
                                        value="{{ isset($branchData)?$branchData->number_of_contractors:''}}"placeholder="Number of Contractors" required>
                                    </div>

                                    <!-- Number of Contract Employees -->
                                    <div class="form-group col-md-4">
                                        <label for="number_of_contract_employees">Number of Contract Employees:</label>
                                        <input type="number" class="form-control" id="number_of_contract_employees" name="number_of_contract_employees"
                                        value="{{ isset($branchData)?$branchData->number_of_contract_employees:''}}" placeholder="Number of Contract Employees" required>
                                    </div>

                                    <!-- Location Code -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="location_code">Location Code:</label>
                                        <input type="text" class="form-control" id="location_code" name="location_code"
                                        value="{{ isset($branchData)?$branchData->location_code:''}}" placeholder="Location Code" required>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button class="btn btn-secondary" type="submit">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    
});
</script>
