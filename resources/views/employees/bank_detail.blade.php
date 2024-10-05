<div class="content-page">
@if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
   

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <!-- Bank Information Card -->
                <div class="card bg-secondary mt-4" id="bankInformationCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Bank Information</h4>
                    </div>
                    <div class="card-body bg-primary" id="bankInformationForm">
                        <div class="bank-info">
                        <form action="{{ url('/store-bank-info') }}" method="post" id="detailsForm" novalidate>
                        @csrf
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <h5 class="text-white">Bank Details</h5>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="bank_name">Bank Name:</label>
                                        <input type="text" class="form-control  @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" placeholder="Enter Bank Name" >
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="account_holder_name">Account Holder Name:</label>
                                        <input type="text" class="form-control r@error('account_holder_name') is-invalid @enderro" id="account_holder_name" name="account_holder_name" placeholder="Enter Account Holder Name" >
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="bank_account_number">Bank Account Number:</label>
                                        <input type="text" class="form-control @error('bank_account_number') is-invalid @enderror" id="bank_account_number" name="bank_account_number" placeholder="Enter Bank Account Number" >
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="ifsc_code">IFSC Code:</label>
                                        <input type="text" class="form-control @error('ifsc_code') is-invalid @enderror"   id="ifsc_code" name="ifsc_code" placeholder="Enter IFSC Code" >
                                    </div>
                                </div>

                                <!-- Button Group for Bank Information -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitBankInfoBtn">Save & Next</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4" id="bankBackBtn">Back</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
