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
                <div class="card bg-secondary">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Tax Benefits" : "Add New Tax Benefits" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="taxForm"  action="{{ isset($taxbenefits) ? route('taxbenefits.storeOrUpdate', $taxbenefits->tax_id) : route('taxbenefits.storeOrUpdate') }}" method="POST" novalidate>

                                @csrf
                                @if(isset($edit))
                                    <input type="hidden" name="tax_id" value="{{isset($taxbenefits) ? $taxbenefits->tax_id : '' }}">
                                @endif

                                <div class="row">
                                
 

                                                <!-- Employee ID -->
                                                <x-company_hierarchy_dropdown 
                                                    label="Group Names" 
                                                    name="companySelect" 
                                                    :options="$companies" 
                                                    valueKey="company_id" 
                                                    displayKey="company_name" 
                                                    defaultOption="Select Group Name" 
                                                    colSize="4" 
                                                    :oldName="old('company_id', $taxbenefits->company_id ?? '')" 
                                                    :preselect="old('company_id', $_GET['companySelect'] ?? $taxbenefits->company_id ?? '')" 
                                                />

                                                <x-company_hierarchy_dropdown 
                                                    label="Entity Names" 
                                                    name="entitySelect" 
                                                    :options="[]" 
                                                    valueKey="company_entity_id" 
                                                    displayKey="entity_name" 
                                                    defaultOption="Select Entity Name" 
                                                    :disabled="true" 
                                                    :oldName="old('company_entity_id', $taxbenefits->company_entity_id ?? '')" 
                                                    :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $taxbenefits->company_entity_id ?? '')" 
                                                />

                                                <x-company_hierarchy_dropdown 
                                                    label="Branch Names" 
                                                    name="branchSelect" 
                                                    :options="[]" 
                                                    valueKey="company_branch_id" 
                                                    displayKey="branch_name" 
                                                    defaultOption="Select Branch Name" 
                                                    :disabled="true" 
                                                    :oldName="old('company_branch_id', $taxbenefits->company_branch_id ?? '')" 
                                                    :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $taxbenefits->company_branch_id ?? '')" 
                                                />

                                                    
                                       

                                                                          <!-- Tax Name -->
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="tax_name" >Tax Name</label>
                                                    <input type="text" class="form-control" id="tax_name" name="tax_name"
                                                        value="{{ old('tax_name', isset($taxbenefits) ? $taxbenefits->tax_name : '') }}"
                                                        placeholder="Enter Tax Name" required>
                                                    @error('tax_name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Rate -->
                                            <!-- <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="rate">Rate</label>
                                                    <select class="form-control" id="rate" name="rate" required>
                                                        <option value="" disabled selected>Select rate</option>
                                                        <option value="5" {{ old('rate', isset($taxbenefits) && $taxbenefits->rate == '5' ? 'selected' : '') }}>5%</option>
                                                        <option value="10" {{ old('rate', isset($taxbenefits) && $taxbenefits->rate == '10' ? 'selected' : '') }}>10%</option>
                                                        <option value="15" {{ old('rate', isset($taxbenefits) && $taxbenefits->rate == '15' ? 'selected' : '') }}>15%</option>
                                                        <option value="20" {{ old('rate', isset($taxbenefits) && $taxbenefits->rate == '20' ? 'selected' : '') }}>20%</option>
                                                        <option value="25" {{ old('rate', isset($taxbenefits) && $taxbenefits->rate == '25' ? 'selected' : '') }}>25%</option>
                                                    </select>
                                                    @error('rate')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div> -->
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="rate_type">Rate Type</label>
                                                    <select class="form-control" id="rate_type" name="rate_type" required>
                                                        <option value="" disabled selected>Select type of rate</option>
                                                        <option value="percentage" {{ old('rate_type', isset($taxbenefits) && $taxbenefits->rate_type == 'percentage' ? 'selected' : '') }}>Percentage</option>
                                                        <option value="fixed_amount" {{ old('rate_type', isset($taxbenefits) && $taxbenefits->rate_type == 'fixed_amount' ? 'selected' : '') }}>Fixed Amount</option>
                                                        <option value="flat_rate" {{ old('rate_type', isset($taxbenefits) && $taxbenefits->rate_type == 'flat_rate' ? 'selected' : '') }}>Flat Rate</option>
                                                    </select>
                                                    @error('rate_type')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="rate">Rate</label>
                                                    <input type="number" class="form-control" id="rate" name="rate" required placeholder="Enter rate" step="0.01" min="0">
                                                    @error('rate')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <script>
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    var rateTypeField = document.getElementById('rate_type');
                                                    var rateField = document.getElementById('rate');
                                                    
                                                    // Function to update the rate field based on the rate_type selection
                                                    function updateRateField() {
                                                        var rateTypeValue = rateTypeField.value;
                                                        
                                                        // Reset the rate field placeholder and validation
                                                        rateField.value = ''; // Clear the rate field value
                                                        
                                                        if (rateTypeValue === 'percentage') {
                                                            rateField.setAttribute('placeholder', 'Enter percentage');
                                                            rateField.setAttribute('min', '0');
                                                            rateField.setAttribute('step', '0.01');
                                                            rateField.setAttribute('max', '100'); // Limit percentage to 100%
                                                        } else if (rateTypeValue === 'fixed_amount' || rateTypeValue === 'flat_rate') {
                                                            rateField.setAttribute('placeholder', 'Enter amount');
                                                            rateField.setAttribute('min', '0');
                                                            rateField.setAttribute('step', '0.01');
                                                            rateField.removeAttribute('max'); // Remove the max attribute for monetary input
                                                        }
                                                    }

                                                    // Event listener to update the rate field when rate_type changes
                                                    rateTypeField.addEventListener('change', updateRateField);

                                                    // Initial call to update the rate field on page load
                                                    updateRateField();
                                                });
</script>





                                       

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>&nbsp;&nbsp;&nbsp;&nbsp;
                                <a href="{{ route('taxbenefits.index') }}" class="btn btn-danger">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
