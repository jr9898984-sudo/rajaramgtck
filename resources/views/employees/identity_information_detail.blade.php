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
                <!-- Identity Information Card -->
                <div class="card bg-secondary mt-4" id="identityInformationCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Identity Information</h4>
                    </div>
                    <div class="card-body bg-primary" id="identityInformationForm">
                        <div class="identity-info">
                        <form action="{{ url('/store-identity-info') }}" method="post" id="detailsForm" novalidate>
                        @csrf
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <h5 class="text-white">Identity Details</h5>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="aadhaar_number">Aadhaar Card Number:</label>
                                        <input type="text" class="form-control   r@error('aadhaar_number') is-invalid @enderro" id="aadhaar_number" name="aadhaar_number" placeholder="Enter Aadhaar Card Number" >
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="required" for="pan_number">PAN Card Number:</label>
                                        <input type="text" class="form-control  r@error('pan_number') is-invalid @enderro" id="pan_number" name="pan_number" placeholder="Enter PAN Card Number" >
                                    </div>
                                </div>

                                <!-- Button Group for Identity Information -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitIdentityBtn">Save & Next</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4" id="identityBackBtn">Back</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
