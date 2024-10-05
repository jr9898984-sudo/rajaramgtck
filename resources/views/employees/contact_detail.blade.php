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
                <!-- Contact Details Card -->
                <div class="card bg-secondary mt-4" id="contactDetailsCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Contact Details</h4>
                    </div>

                    <div class="card-body bg-primary" id="contactDetailsForm">
                        <div class="contact-info">
                            <form action="{{ url('/store-contact-info') }}" method="post" id="detailsForm" novalidate>
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="required" for="mobile_number">Mobile Number:</label>
                                        <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" min="10" max="10" pattern="[0-9]{10}"
                                        value="{{ isset($employeeData)?$employeeData->mobile_number:old('mobile_number')}}">
                                        
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                                        <input type="text" class="form-control @error('alternate_mobile_number') is-invalid @enderror" id="alternate_mobile_number" name="alternate_mobile_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Alternate Mobile Number" 
                                        value="{{ isset($employeeData)?$employeeData->alternate_mobile_number:old('alternate_mobile_number')}}">
                                        <small style="display: none;">Enter a 10-digit mobile number.</small>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="official_email_id">Official Email ID:</label>
                                        <input type="email" class="form-control @error('official_email_id') is-invalid @enderror" id="official_email_id" name="official_email_id" placeholder="Enter Official Email ID"
                                        value="{{ isset($employeeData)?$branchData->personal_email_id:old('official_email_id')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="personal_email_id">Personal Email ID:</label>
                                        <input type="email" class="form-control @error('personal_email_id') is-invalid @enderror" id="personal_email_id" name="personal_email_id" placeholder="Enter Personal Email ID"
                                        value="{{ isset($employeeData)?$employeeData->personal_email_id:old('personal_email_id')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="work_phone_number">Work Phone Number:</label>
                                        <input type="text" class="form-control @error('work_phone_number') is-invalid @enderror" id="work_phone_number" name="work_phone_number" minlength="10" maxlength="10" placeholder="Enter Work Phone Number" 
                                        value="{{ isset($employeeData)?$employeeData->work_phone_number:old('work_phone_number')}}">
                                    </div>
                                </div>

                                <!-- Button Group for Contact Details -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitContactBtn">Submit</button>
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
<script>
$('form').on('submit', function(event) {
        var submitButton = $('button[type="submit"]');
        if (submitButton.prop('disabled')) {
            // Prevent form submission if the submit button is disabled
            event.preventDefault();
            alert('Please provide a number.');
        }
    });
     </script>
