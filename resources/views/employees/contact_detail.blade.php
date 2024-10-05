<div class="content-page">
@if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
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
                                        <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                                        <input type="text" class="form-control @error('alternate_mobile_number') is-invalid @enderror" id="alternate_mobile_number" name="alternate_mobile_number" placeholder="Enter Alternate Mobile Number">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="official_email">Official Email ID:</label>
                                        <input type="email" class="form-control @error('official_email') is-invalid @enderror" id="official_email" name="official_email" placeholder="Enter Official Email ID">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="personal_email">Personal Email ID:</label>
                                        <input type="email" class="form-control @error('personal_email') is-invalid @enderror" id="personal_email" name="personal_email" placeholder="Enter Personal Email ID">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="work_phone_number">Work Phone Number:</label>
                                        <input type="text" class="form-control @error('work_phone_number') is-invalid @enderror" id="work_phone_number" name="work_phone_number" placeholder="Enter Work Phone Number">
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
