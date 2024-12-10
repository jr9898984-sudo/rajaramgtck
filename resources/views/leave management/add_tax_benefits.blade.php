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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit  Tax Benefits" : "Add New Tax Benefits" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="leaveForm"  action="{{ isset($taxbenefits) ? route('taxbenefits.storeOrUpdate', $taxbenefits->leave_id) : route('taxbenefits.storeOrUpdate') }}" method="POST" novalidate>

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
                                                        :oldName="old('company_id', isset($companyData) ? $companyData->company_id : '')"  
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
                                            <div class="col-md-4">
                                            <div class="form-group">
                                            <label for="rate">Rate</label>
                                            <input type="number" class="form-control" id="rate" name="rate"
                                             value="{{ old('rate', isset($taxbenefits) ? $taxbenefits->rate : '') }}"
                                             placeholder="Enter rate (e.g., percentage or fixed amount)" required step="0.01">
                                             @error('rate')
                                            <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>



                                       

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
