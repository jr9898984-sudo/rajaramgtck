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
                        <div class="storeContactInfo">
                        <form action="{{ url('/store-contact-info') }}" method="post" id="detailsForm" novalidate>
                        @csrf
                        @if(session('personal_data'))
                                <input type="hidden" name="per_id" value="{{ session('personal_data.emp_per_id') }}">
                            @else
                                <input type="hidden" name="per_id" value="">
                            @endif
                           <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="required" for="mobile_number">Mobile Number:</label>
                                        <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" minlength="10" maxlength="10" pattern="[0-9]{10}"
                                            value="{{ old('mobile_number', $contact_info->mobile_number ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                                        <input type="text" class="form-control @error('alternate_mobile_number') is-invalid @enderror" id="alternate_mobile_number" name="alternate_mobile_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Alternate Mobile Number"
                                            value="{{ old('alternate_mobile_number', $contact_info->alternate_mobile_number ?? '') }}">
                                        <small style="display: none;">Enter a 10-digit mobile number.</small>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="official_email">Official Email ID:</label>
                                        <input type="email" class="form-control @error('official_email') is-invalid @enderror" id="official_email" name="official_email" placeholder="Enter Official Email ID"
                                            value="{{ old('official_email', $contact_info->official_email ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="personal_email">Personal Email ID:</label>
                                        <input type="email" class="form-control @error('personal_email') is-invalid @enderror" id="personal_email" name="personal_email" placeholder="Enter Personal Email ID"
                                            value="{{ old('personal_email', $contact_info->personal_email ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="work_phone_number">Work Phone Number:</label>
                                        <input type="text" class="form-control @error('work_phone_number') is-invalid @enderror" id="work_phone_number" name="work_phone_number" minlength="10" maxlength="10" placeholder="Enter Work Phone Number"
                                            value="{{ old('work_phone_number', $contact_info->work_phone_number ?? '') }}">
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
