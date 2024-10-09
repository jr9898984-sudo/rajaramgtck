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
                <!-- Address Details Card -->
                <div class="card bg-secondary" id="addressDetailsCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Address Details</h4>
                    </div>

                    <div class="card-body bg-primary" id="addressDetailsForm">
                        <div class="address-info">
                            <form action="{{ url('/store-address') }}" method="post" id="detailsForm" novalidate>
                                @csrf
                                <div class="row">
                                    <!-- Current Address Section -->
                                    <div class="form-group col-md-12">
                                        <h5 class="text-white">Current Address</h5>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_city">City:</label>
                                        <input type="text" class="form-control @error('current_city') is-invalid @enderror" id="current_city" name="current_city" placeholder="Enter City"
                                        value="{{ isset($employeeData)?$employeeData->current_city:old('current_city')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_state">State:</label>
                                        <input type="text" class="form-control @error('current_state') is-invalid @enderror" id="current_state" name="current_state" placeholder="Enter State"
                                        value="{{ isset($employeeData)?$employeeData->current_state:old('current_state')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_zip_code">Zip Code:</label>
                                        <input type="text" class="form-control @error('current_zip_code') is-invalid @enderror" id="current_zip_code" name="current_zip_code" placeholder="Enter Zip Code"
                                        value="{{ isset($employeeData)?$employeeData->current_zip_code:old('current_zip_code')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_country">Country:</label>
                                        <input type="text" class="form-control @error('current_country') is-invalid @enderror" id="current_country" name="current_country" placeholder="Enter Country"
                                        value="{{ isset($employeeData)?$employeeData->current_country:old('current_country')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_address_line1">Address Line 1:</label>
                                        <textarea class="form-control @error('current_address_line1') is-invalid @enderror" id="current_address_line1" name="current_address_line1" placeholder="Enter Address Line 1"
                                        value="{{ isset($employeeData)?$employeeData->current_address_line1:old('current_address_line1')}}"></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <!-- Checkbox to Copy Current Address to Permanent Address -->
                                    <input type="checkbox" id="copyAddress" name="copyAddress">
                                    <label for="copyAddress" class="text-white">Same as Current Address</label>
                                </div>

                                <!-- Permanent Address Section -->
                                <div class="row" id="permanentAddressSection">
                                    <div class="form-group col-md-12">
                                        <h5 class="text-white">Permanent Address</h5>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_city">City:</label>
                                        <input type="text" class="form-control @error('permanent_city') is-invalid @enderror" id="permanent_city" name="permanent_city" placeholder="Enter City" 
                                        value="{{ isset($employeeData)?$employeeData->permanent_city:old('permanent_city')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_state">State:</label>
                                        <input type="text" class="form-control @error('permanent_state') is-invalid @enderror" id="permanent_state" name="permanent_state" placeholder="Enter State"
                                        value="{{ isset($employeeData)?$employeeData->permanent_state:old('permanent_state')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_zip_code">Zip Code:</label>
                                        <input type="text" class="form-control @error('permanent_zip_code') is-invalid @enderror" id="permanent_zip_code" name="permanent_zip_code" placeholder="Enter Zip Code"
                                        value="{{ isset($employeeData)?$employeeData->permanent_zip_code:old('permanent_zip_code')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_country">Country:</label>
                                        <input type="text" class="form-control @error('permanent_country') is-invalid @enderror" id="permanent_country" name="permanent_country" placeholder="Enter Country"
                                        value="{{ isset($employeeData)?$employeeData->permanent_address_line1:old('permanent_address_line1')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_address_line1">Address Line 1:</label>
                                        <textarea class="form-control @error('permanent_address_line1') is-invalid @enderror" id="permanent_address_line1" name="permanent_address_line1" placeholder="Enter Address Line 1"
                                        value="{{ isset($employeeData)?$employeeData->permanent_address_line1:old('permanent_address_line1')}}"></textarea>
                                    </div>
                                </div>

                                <!-- Button Group for Address Details -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitAddressBtn">Submit</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4" id="contactBackBtn" onclick="window.location='{{ url('/employees')}}';">cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#copyAddress').on('change', function() {
            if ($(this).is(':checked')) {
                $('#permanent_city').val($('#current_city').val());
                $('#permanent_state').val($('#current_state').val());
                $('#permanent_zip_code').val($('#current_zip_code').val());
                $('#permanent_country').val($('#current_country').val());
                $('#permanent_address_line1').val($('#current_address_line1').val());
            } else {
                $('#permanent_city, #permanent_state, #permanent_zip_code, #permanent_country, #permanent_address_line1').val('');
            }
        });
    });
</script>
