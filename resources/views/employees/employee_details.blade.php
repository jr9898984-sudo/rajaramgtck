
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">Employee Details</h4>
                        </div>

                        <div class="card-body">
                            <ul class="nav nav-tabs w-100" id="myTab-three" role="tablist">
                                <li class="nav-item flex-fill">
                                    <a class="nav-link active" id="profile-tab-three" data-toggle="tab" href="#profile-three" role="tab" aria-controls="profile" aria-selected="true">Profile</a>
                                </li>
                                <li class="nav-item flex-fill">
                                    <a class="nav-link" id="contact-tab-three" data-toggle="tab" href="#contact-three" role="tab" aria-controls="contact" aria-selected="false">Job</a>
                                </li>
                            </ul>
                               <div class="tab-content" id="myTabContent-4">

                                    <div class="tab-pane fade active show" id="profile-three" role="tabpanel" aria-labelledby="profile-tab-three">
                                    <div class="col-md-16 col-sm-12"> <!-- Personal Details Card -->
                                        <div class="card">
                                            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                      
                                            <strong >   <h2 >Personal Details</h2></strong>

                                                @if(isset($personal_data) && !empty($personal_data))
                                                <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                data-toggle="modal"
                                                data-target="#editPersonalDetailsModal"
                                                onclick="setPersonalData({{ json_encode($personal_data) }})">
                                                    Edit
                                                </a>
                                                @else
                                                <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                data-toggle="modal"
                                                data-target="#editPersonalDetailsModal"
                                                onclick="setPersonalData({})"> <!-- Empty object for adding -->
                                                    Add
                                                </a>
                                                @endif
                                            </div>

                                            <div class="card-body ">
                                             <div class="row mt-2">
                                                <div class="col-sm-6">
                                                    <blockquote class="blockquote">
                                                        <h5>Full Name</h5>
                                                    </blockquote>
                                                    <p class="text-muted">
                                                        {{
                                                            implode(' ', array_filter([
                                                                isset($personal_data['title']) ? $personal_data['title'] : null,
                                                                isset($personal_data['first_name']) ? $personal_data['first_name'] : null,
                                                                isset($personal_data['middle_name']) ? $personal_data['middle_name'] : null,
                                                                isset($personal_data['last_name']) ? $personal_data['last_name'] : null
                                                            ])) ?: 'Not set'
                                                        }}
                                                    </p>
                                                </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Father's Name</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['father_name']) ? $personal_data['father_name'] : 'Not set' }}</p>
                                                    </div>
                                               
                                                
                                                   

                                                    
                                                </div>
                                                
                                                <div class="row mt-2">
                                                    
                                                    
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Mother's Name</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['mother_name']) ? $personal_data['mother_name'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Date of Birth</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['date_of_birth']) ? $personal_data['date_of_birth'] : 'Not set' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Place of Birth</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['place_of_birth']) ? $personal_data['place_of_birth'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Religion</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['religion']) ? $personal_data['religion'] : 'Not set' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Nationality</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['nationality']) ? $personal_data['nationality'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Blood Group</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['blood_group']) ? $personal_data['blood_group'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Marital Status</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['marital_status']) ? ucfirst($personal_data['marital_status']) : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Physical Handicapped</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['physical_handicapped']) ? ucfirst($personal_data['physical_handicapped']) : 'Not set' }}</p>
                                                    </div>
                                                </div>
                                                @if(isset($personal_data['emp_per_id']) && (isset($handicapped_img_path) && !empty($handicapped_img_path)) || (old('handicapped_img_path') && !empty(old('handicapped_img_path'))))
                                                    <div class="form-group col-md-6" style="height: 200px; bottom: 20px; padding-left: 6px; right: 70px;">
                                                        <div class="card-body image-thumb">
                                                            <label class="mb-4 text-center" for="ifsc_code" style="margin-left: 60px;">
                                                                Physical Handicapped Document Uploaded
                                                                <i class="las la-check text-success" style="font-size: 50px;"></i>
                                                            </label>
                                                            <div class="mb-4 text-center p-3 rounded iq-thumb" style="padding-left: 6px; right: 70px; margin-bottom: 4px; bottom: 30px;">
                                                                <a href="{{ $handicapped_img_path ? route('downloadHandicappedFile', ['emp_per_id' => $personal_data['emp_per_id']]) : '#' }}" target="_blank">
                                                                    <img src="{{ $handicapped_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Handicapped Image" />
                                                                    <h6>{{ 'handicapped_' . ($personal_data['first_name'] ?? 'N/A') }}</h6>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif


                                            </div>
                                        </div>
                                    </div>


                                     <div class="row"> <!-- Parent Row for side by side cards -->
                                            <div class="col-md-6 col-sm-12"> <!-- Contact Details Card -->
                                                <div class="card">
                                                    <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                     
                                                    <strong >   <h2 >Contact Details</h2></strong>

                                                        @if(isset($contact_data) && !empty($contact_data))
                                                        <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                            data-toggle="modal"
                                                            data-target="#editContactModal"
                                                            onclick="setContactData({{ json_encode($contact_data) }})">
                                                            Edit
                                                        </a>
                                                        @else
                                                            <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                            data-toggle="modal"
                                                            data-target="#editContactModal"
                                                            onclick="setContactData({})"> <!-- Pass an empty object to open the modal for adding -->
                                                                Add
                                                            </a>
                                                        @endif
                                                    </div>
                                                    <div class="card-body">
                                                        @if(isset($contact_data) && !empty($contact_data))
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Mobile Number</h5>
                                                                    </blockquote>
                                                                    <p>{{ $contact_data['mobile_number'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Alternate Mobile Number</h5>
                                                                    </blockquote>
                                                                    <p>{{ $contact_data['alternate_mobile_number'] ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-2">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Official Email ID</h5>
                                                                    </blockquote>
                                                                    <p>{{ $contact_data['official_email'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Personal Email ID</h5>
                                                                    </blockquote>
                                                                    <p>{{ $contact_data['personal_email'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Work Phone Number</h5>
                                                                    </blockquote>
                                                                    <p>{{ $contact_data['work_phone_number'] ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <p>No contact details available.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-md-6 col-sm-12"> <!-- Address Details Card -->
                                                <div class="card">
                                                    <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                    <strong >   <h2 >Address Details</h2></strong>
  
                                                        <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                            data-toggle="modal"
                                                            data-target="#editAddressModal"
                                                            onclick="setAddressData({{ json_encode($address_data) }})">
                                                            {{ isset($address_data) && !empty($address_data) ? 'Edit' : 'Add' }}
                                                        </a>
                                                    </div>
                                                    <div class="card-body">
                                                        @if(isset($address_data) && !empty($address_data))
                                                            <!-- Present Address -->
                                                            <h5>Current Address</h5>
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>Street Address</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['current_address_line1'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>State</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['state_name'] ?? 'N/A' }}</p>
                                                                </div>

                                                            </div>
                                                            <div class="row mt-2">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>City</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['city_name'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>Postal Code</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['current_zip_code'] ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            <!-- Permanent Address -->
                                                            <h5 class="mt-4">Permanent Address</h5>
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>Street Address</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['permanent_address_line1'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>State</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['permanent_state'] ?? 'N/A' }}</p>
                                                                </div>

                                                            </div>
                                                            <div class="row mt-2">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>City</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['permanent_city'] ?? 'N/A' }}</p> <!-- Corrected key -->
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>Postal Code</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['permanent_zip_code'] ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <p>No address details available.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div> <!-- End of Address Details Card -->
                                            </div> <!-- End of Address Details Card -->


                                        <div class="row"> <!-- Start of row for layout -->
                                            <div class="col-md-6 col-sm-12"> <!-- Payment Information Card -->
                                            <div class="card">
                                                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                    <strong >   <h2 >Bank Details</h2></strong>

                                                    <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                        data-toggle="modal"
                                                        data-target="#editPaymentModal"
                                                        onclick="setPaymentData({{ json_encode($payment_data) }})">
                                                        {{ isset($payment_data) && !empty($payment_data) ? 'Edit' : 'Add' }}
                                                    </a>
                                                </div>
                                                <div class="card-body">
                                                    @if(isset($payment_data) && !empty($payment_data))
                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                   
                                                                <h5>Bank Name</h5>
                                                                </blockquote>
                                                                <p>{{ $payment_data['bank_name'] ?? 'N/A' }}</p>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                    <h5>Account Holder Name</h5>
                                                                </blockquote>
                                                                <p>{{ $payment_data['account_holder_name'] ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-2">
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                    <h5>Bank Account Number</h5>
                                                                </blockquote>
                                                                <p>{{ $payment_data['bank_account_number'] ?? 'N/A' }}</p>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                    <h5>IFSC Code</h5>
                                                                </blockquote>
                                                                <p>{{ $payment_data['ifsc_code'] ?? 'N/A' }}</p>
                                                            </div>


                                                        </div>


                                                        <div class="row mt-2">
                                                            <div class="col-sm-12">
                                                                <blockquote class="blockquote">
                                                                    <h5>
                                                                        Bank Document Uploaded      {{ isset($payment_data) && !empty($payment_data) ? 'Edit' : 'Add' }}                                                                        <i class="las la-check  text-success" style="font-size: 30px;"></i>
                                                                    </h5>
                                                                </blockquote>

                                                                <div class="card-body image-thumb">
                                                                    <div class="mb-4 text-center p-3 rounded iq-thumb"style="padding-left: 6px;right: 200px;margin-bottom: 4px;bottom: 30px;"  >
                                                                        <a href="{{ route('downloadBankFile', ['bank_account_number' => $payment_data['bank_account_number']]) }}" target= '_blank'>
                                                                        <img src="{{ $bank_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Bank Image" />
                                                                        <h6>
                                                                                {{ 'bank_' . ($payment_data['bank_account_number'] ?? 'N/A') }}
                                                                            </h6>
                                                                        </a>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>




                                                    @else
                                                        <p>No Bank information available.</p>
                                                    @endif
                                                </div>
                                            </div>
                                            </div>

                                              <div class="col-md-6 col-sm-12"> <!-- Identity Information Card -->
                                        <div class="card">
                                            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                            <strong >   <h2 >Identity Information</h2></strong>

                                                <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                data-toggle="modal"
                                                data-target="#editIdentityModal"
                                                onclick="setIdentityData({{ json_encode($identity_data) }})">
                                                    {{ isset($identity_data) && !empty($identity_data) ? 'Edit' : 'Add' }}
                                                </a>
                                            </div>
                                            <div class="card-body">
                                                @if(isset($identity_data) && !empty($identity_data))
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Aadhaar Number</h5>
                                                            </blockquote>
                                                            <p>{{ $identity_data['aadhaar_card_number'] ?? 'N/A' }}</p>
                                                        </div>


                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>PAN Number</h5>
                                                            </blockquote>
                                                            <p>{{ $identity_data['pan_card_number'] ?? 'Not Set' }}</p>
                                                        </div>
                                                    </div>



                                                    <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Aadhaar Card Document Uploaded
                                                                {!! isset($identity_data['aadhaar_card_number']) && !empty($identity_data['aadhaar_card_number'])
                                                                    ? '<i class="las la-check text-success" style="font-size: 30px;"></i>'
                                                                    : '<i class="las la-times text-danger" style="font-size: 30px;"></i>' !!}
                                                            </h5>
                                                        </blockquote>

                                                        <div class="card-body image-thumb">
                                                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                                                @if(isset($identity_data['aadhaar_card_number']) && !empty($identity_data['aadhaar_card_number']))



                                                                <a href="{{ route('downloadAadhaarFile', ['aadhaar_card_number' => $identity_data['aadhaar_card_number']]) }}" target="_blank">
                                                                    <img src="{{$aadhaar_image_path ?? '../assets/images/layouts/page-7/default.png' }}"
                                                                        class="img-fluid"
                                                                        alt="Aadhaar Image" />
                                                                    <h5 class="mt-2">
                                                                        {{ 'aadhaar_' . $identity_data['aadhaar_card_number'] }}
                                                                    </h5>
                                                                </a>

                                                                @else
                                                                    <img src="../assets/images/layouts/page-1/file.png"
                                                                        class="img-fluid"
                                                                        alt="No Document Icon" />
                                                                    <h5 class="mt-2">
                                                                        NOT SET
                                                                    </h5>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>PAN Card Document Uploaded
                                                                {!! isset($identity_data['pan_card_number']) && !empty($identity_data['pan_card_number'])
                                                                    ? '<i class="las la-check text-success" style="font-size: 30px;"></i>'
                                                                    : '<i class="las la-times text-danger" style="font-size: 30px;"></i>' !!}
                                                            </h5>
                                                        </blockquote>

                                                        <div class="card-body image-thumb">
                                                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                                                @if(isset($identity_data['pan_card_number']) && !empty($identity_data['pan_card_number']))
                                                                    <a href="{{ route('downloadPanCardFile', ['pan_card_number' => $identity_data['pan_card_number']]) }}" target="_blank">



                                                                        <img src="{{ $pan_image_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="PAN Image" />

                                                                        <h5 class="mt-2">
                                                                            {{ 'pan_' . $identity_data['pan_card_number'] }}
                                                                        </h5>
                                                                    </a>
                                                                @else
                                                                    <img src="../assets/images/layouts/page-1/file.png"
                                                                        class="img-fluid"
                                                                        alt="No Document Icon" />
                                                                    <h5 class="mt-2 ">
                                                                        NOT SET
                                                                    </h5>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                @else
                                                    <p>No identity information available.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div> <!-- End of Identity Information Card -->

                        </div>
                                        <div class="row"> <!-- Parent Row for side by side cards -->
                                            <div class="col-md-6 col-sm-12"> <!-- Contact Details Card -->
                                                <div class="card">
                                                    <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                     
                                                    <strong >   <h2 >Education Details</h2></strong>

                                                        @if(isset($education_data) && !empty($education_data))
                                                        <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                            data-toggle="modal"
                                                            data-target="#editEducationModal"
                                                            onclick="setEducationData({{ json_encode($education_data) }})">
                                                            Edit
                                                        </a>
                                                        @else
                                                            <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                            data-toggle="modal"
                                                            data-target="#editEducationModal"
                                                            onclick="setEducationData({})"> <!-- Pass an empty object to open the modal for adding -->
                                                                Add
                                                            </a>
                                                        @endif
                                                    </div>
                                                    <div class="card-body">
                                                        @if(isset($education_data) && !empty($education_data))
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Degree</h5>
                                                                    </blockquote>
                                                                    <p>{{ $education_data['degree_name'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>College</h5>
                                                                    </blockquote>
                                                                    <p>{{ $education_data['college_name'] ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-2">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Branch</h5>
                                                                    </blockquote>
                                                                    <p>{{ $education_data['branch_name'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Degree Joining Date</h5>
                                                                    </blockquote>
                                                                    <p>{{ $education_data['degree_joining_date'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Degree Ending Date</h5>
                                                                    </blockquote>
                                                                    <p>{{ $education_data['degree_ending_date'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>Degree Status</h5>
                                                                    </blockquote>
                                                                    <p>{{ $education_data['degree_status'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h5>CGPA</h5>
                                                                    </blockquote>
                                                                    <p>{{ $education_data['cgpa'] ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <p>No Education details available.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            </div>

                        
                    </div> <!-- End of Identity Information Card -->
                                                                    <!-- Section 1 End -->
                                        <!-- Section 1 End -->
                                        <div class="tab-pane fade show" id="contact-three" role="tabpanel" aria-labelledby="contact-tab-three">
                                    <div class="col-md-12 col-sm-12">
                                        <!-- Job Details Card -->
                                        <div class="card">
                                            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                <strong><h2>Job Details</h2></strong>
                                                <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block" data-toggle="modal" data-target="#editJobModal" onclick="setJobData({{ json_encode($job_data) }})">
                                                    {{ (isset($job_data) && !empty($job_data)) ? 'Edit' : 'Add' }}
                                                </a>
                                            </div>
                                            <div class="card-body">
                                                @if(isset($job_data) && !empty($job_data))
                                                    <div class="row">
                                                        <!-- Existing Fields in Row of Three -->
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Employee ID</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->employee_id ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Group Name</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->company_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Entity Name</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->entity_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Branch Name</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->branch_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Years of Experience</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->years_of_experience ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Group Date of Joining</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->group_date_of_joining ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>International Worker</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->international_worker ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Educational Qualification</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->education_qualification ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Entity Date of Joining</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->entity_date_of_joining ?? 'Not Set' }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Additional Fields in Row of Three -->
                                                    <div class="row mt-2">
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Designation</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->designation ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Working Location Code</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->working_location_code ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Working Location Name</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->working_location_name ?? 'Not Set' }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Working Location Details -->
                                                    <div class="row mt-2">
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Working Zone</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->working_zone_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Working State</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->working_state_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Working City</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->working_city_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Department</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->department ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Grade</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->grade ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Band</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->band ?? 'Not Set' }}</p>
                                                        </div>
                                                        
                                                    </div>

                                                    <!-- Statutory Location Details -->
                                                    <div class="row mt-2">
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Business Unit</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->business_unit ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Statutory State</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->statutory_state_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Statutory City</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->statutory_city_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Statutory Zone</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->statutory_zone_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Statutory Location Code</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->statutory_location_code ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Statutory Location Name</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->statutory_location_name ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>PF Type</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->pf_type ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>PF Number</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->pf_number ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>UAN Number</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->uan_number ?? 'Not Set' }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Additional Employment Details -->
                                                    <div class="row mt-2">
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>UAN Linked</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->uan_linked ? 'Yes' : 'No' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>ESIC Number</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->esic_number ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Date of Resignation</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->date_of_resignation ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Date of Last Working Day</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->date_of_last_working_day ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Reason for Resignation</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->reason_for_resignation ?? 'Not Set' }}</p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <blockquote class="blockquote">
                                                                <h5>Pension Fund</h5>
                                                            </blockquote>
                                                            <p>{{ $job_data->pension_fund ?? 'Not Set' }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Resignation Details -->
                                                    <div class="row mt-2">
                                                        
                                                    </div>

                                                    <!-- Pension Fund Details -->
                                       
                                                @else
                                                    <p>No Job information available.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>





                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


        <!-- Edit Modal -->
    <div class="modal fade" id="editPersonalDetailsModal" tabindex="-1" aria-labelledby="editPersonalDetailsLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPersonalDetailsModalLabel">Edit Personal Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="height: 550px; overflow-y: auto;">
                    <form id="personalForm" method="POST" action=""  enctype="multipart/form-data" >
                        @csrf
                        <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                        <div class="row">
                                    <!-- Title -->
                                    <div class="form-group col-md-3">
                                        <label for="title">Title<span class="requiredClass">*</span>:</label>
                                        @php
                                            $titles = ['Mr.', 'Ms.', 'Mrs.', 'Dr.', 'Prof.']; // Hardcoded array of titles
                                        @endphp
                                        <select class="form-control @error('title') is-invalid @enderror" id="title" name="title">
                                            <option value="">Select Title</option>
                                            @foreach($titles as $title_data)
                                                <option value="{{ $title_data }}" {{ old('title', $personal_data->title ?? '') == $title_data ? 'selected' : '' }}>
                                                    {{ $title_data }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <!-- First Name -->
                                    <div class="form-group col-md-3">
                                        <label for="first_name">First Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" placeholder="Enter First Name"
                                               value="{{ old('first_name', $personal_data->first_name ?? '') }}">
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Middle Name -->
                                    <div class="form-group col-md-3">
                                        <label for="middle_name">Middle Name:</label>
                                        <input type="text" class="form-control @error('middle_name') is-invalid @enderror" id="middle_name" name="middle_name" placeholder="Enter Middle Name"
                                              >
                                        @error('middle_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-3">
                                        <label for="last_name">Last Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" placeholder="Enter Last Name"
                                               value="{{ old('last_name', $personal_data->last_name ?? '') }}">
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-3">
                                        <label for="date_of_birth">Date of Birth<span class="requiredClass">*</span>:</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth"
                                               value="{{ old('date_of_birth', $personal_data->date_of_birth ?? '') }}">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Place of Birth -->
                                    <div class="form-group col-md-3">
                                        <label for="place_of_birth">Place of Birth:</label>
                                        <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror" id="place_of_birth" name="place_of_birth" placeholder="Enter Place of Birth"
                                               value="{{ old('place_of_birth', $personal_data->place_of_birth ?? '') }}">
                                        @error('place_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-group col-md-3">
                                        <label for="gender">Gender<span class="requiredClass">*</span>:</label>
                                        @php
                                            $genders = ['male', 'female', 'other']; // Hardcoded array for gender
                                        @endphp
                                        <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender">
                                            <option value="">Select Gender</option>
                                            @foreach($genders as $gender)
                                                <option value="{{ $gender }}" {{ old('gender', $personal_data->gender ?? '') == $gender ? 'selected' : '' }}>
                                                    {{ ucfirst($gender) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Father Name -->
                                    <div class="form-group col-md-3">
                                        <label for="father_name">Father Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('father_name') is-invalid @enderror" id="father_name" name="father_name" placeholder="Enter Father's Name"
                                               value="{{ old('father_name', $personal_data->father_name ?? '') }}">
                                        @error('father_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Mother Name -->
                                    <div class="form-group col-md-3">
                                        <label for="mother_name">Mother Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('mother_name') is-invalid @enderror" id="mother_name" name="mother_name" placeholder="Enter Mother's Name"
                                               value="{{ old('mother_name', $personal_data->mother_name ?? '') }}">
                                        @error('mother_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-group col-md-3">
                                        <label for="marital_status">Marital Status:</label>
                                        @php
                                            $marital_statuses = ['single', 'married', 'divorced', 'widowed']; // Hardcoded array for marital status
                                        @endphp
                                        <select class="form-control @error('marital_status') is-invalid @enderror" id="marital_status" name="marital_status">
                                            <option value="">Select Status</option>
                                            @foreach($marital_statuses as $status)
                                                <option value="{{ $status }}" {{ old('marital_status', $personal_data->marital_status ?? '') == $status ? 'selected' : '' }}>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('marital_status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                   
                                    <div class="form-group col-md-3">
                                        <label for="religion">Religion<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('religion') is-invalid @enderror" id="religion" name="religion">
                                            <option value="">Select Religion</option>
                                            @foreach ($religions as $religion)
                                                <option value="{{ $religion->name }}" 
                                                    {{ old('religion', $personal_data->religion ?? '') == $religion->name ? 'selected' : '' }}>
                                                    {{ $religion->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('religion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Nationality -->
                                    <div class="form-group col-md-3">
                                    <label for="nationality">Nationality<span class="requiredClass">*</span>:</label>
                                    <select class="form-control @error('nationality') is-invalid @enderror" id="nationality" name="nationality">
                                        <option value="">Select Nationality</option>
                                        @foreach ($nationalities as $nationality)
                                            <option value="{{ $nationality->nationality_name }}"
                                                {{ old('nationality', $personal_data->nationality ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                                {{ $nationality->nationality_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('nationality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                    <!-- Blood Group -->
                                    <div class="form-group col-md-3">
                                        <label for="blood_group">Blood Group:</label>
                                        <select class="form-control @error('blood_group') is-invalid @enderror" id="blood_group" name="blood_group">
                                            <option value="">Select Blood Group</option>
                                            @foreach($bloodgroup as $group)
                                                <option value="{{ $group->blood_group_name }}" {{ old('blood_group', $personal_data->blood_group ?? '') == $group->blood_group_name ? 'selected' : '' }}>
                                                    {{ $group->blood_group_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('blood_group')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <div class="form-group col-md-3">
                                        <label for="physical_handicapped">Physical Handicapped<span class="requiredClass">*</span>:</label>
                                        @php
                                            $handicapped_options = ['yes', 'no']; // Hardcoded array for physical handicapped
                                        @endphp
                                        <select class="form-control @error('physical_handicapped') is-invalid @enderror" id="physical_handicapped" name="physical_handicapped" onchange="toggleHandicappedFileGroup()">
                                            <option value="">Select Option</option>
                                            @foreach($handicapped_options as $option)
                                                <option value="{{ $option }}" {{ old('physical_handicapped', $personal_data->physical_handicapped ?? '') == $option ? 'selected' : '' }}>
                                                    {{ ucfirst($option) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('physical_handicapped')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
 
                                    <div class="form-group col-md-6" id="handicapped_file_group">
                                            <label for="handicapped_file">Upload Document (PDF/DOC/Images, Max: 2MB)</label>
                                            <input type="file" class="form-control-file" id="handicapped_file" name="handicapped_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"  >
                                    </div>
                                        @if(isset($personal_data['emp_per_id']) && (isset($handicapped_img_path) && !empty($handicapped_img_path)) || (old('handicapped_img_path') && !empty(old('handicapped_img_path'))))
                                                    <div class="form-group col-md-6"  id="handicapped_file_group" style="height: 200px; bottom: 20px; padding-left: 6px; right: 70px;">
                                                        <div class="card-body image-thumb">
                                                            <label class="mb-4 text-center" for="ifsc_code" style="margin-left: 60px;">
                                                                Physical Handicapped Document Uploaded
                                                                <i class="las la-check text-success" style="font-size: 50px;"></i>
                                                            </label>
                                                            <div class="mb-4 text-center p-3 rounded iq-thumb" style="padding-left: 6px; right: 70px; margin-bottom: 4px; bottom: 30px;">
                                                                <a href="{{ $handicapped_img_path ? route('downloadHandicappedFile', ['emp_per_id' => $personal_data['emp_per_id']]) : '#' }}" target="_blank">
                                                                    <img src="{{ $handicapped_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Handicapped Image" />
                                                                    <h6>{{ 'handicapped_' . ($personal_data['first_name'] ?? 'N/A') }}</h6>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                    </div>

                                </div>


                        <div class="form-group text-center modal-footer">
                                <button type="submit" class="btn btn-dark mt-2 mx-4" id="updatepersonalBtn">Update</button>
                            <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



<!-- Modal for adding/editing contact information -->
<div class="modal fade" id="editContactModal" tabindex="-1" role="dialog" aria-labelledby="editContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- Added 'modal-lg' here -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editContactModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="contactForm" novalidate>
                    @csrf
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                    <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="required" for="mobile_number">Mobile Number<span class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" minlength="10" maxlength="10" pattern="[0-9]{10}" required value="{{ old('mobile_number', $contact_info->mobile_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="invalid-feedback">Please provide a valid 10-digit mobile number.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                            <input type="text" class="form-control @error('alternate_mobile_number') is-invalid @enderror" id="alternate_mobile_number" name="alternate_mobile_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Alternate Mobile Number" value="{{ old('alternate_mobile_number', $contact_info->alternate_mobile_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="invalid-feedback">Please provide a valid 10-digit alternate mobile number.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="official_email">Official Email ID<span class="requiredClass">*</span>:</label>
                            <input type="email" class="form-control @error('official_email') is-invalid @enderror" id="official_email" name="official_email" placeholder="Enter Official Email ID" required value="{{ old('official_email', $contact_info->official_email ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid official email address.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="personal_email">Personal Email ID<span class="requiredClass">*</span>:</label>
                            <input type="email" class="form-control @error('personal_email') is-invalid @enderror" id="personal_email" name="personal_email" placeholder="Enter Personal Email ID" required value="{{ old('personal_email', $contact_info->personal_email ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid personal email address.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="work_phone_number">Work Phone Number:</label>
                            <input type="tel" class="form-control @error('work_phone_number') is-invalid @enderror" id="work_phone_number" name="work_phone_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Work Phone Number" required value="{{ old('work_phone_number', $contact_info->work_phone_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">

                            <div class="invalid-feedback">Please provide a valid 10-digit work phone number.</div>
                        </div>

                    </div>

                    <!-- Button Group for Contact Details -->
                    <div class="form-group text-center">
                            <button type="submit" class="btn btn-dark mt-2 mx-4" id="updateContactBtn"></button>
                        <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Adding/Editing Address -->
<div class="modal fade" id="editAddressModal" tabindex="-1" role="dialog" aria-labelledby="editAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title modal-lg" id="editAddressModalLabel">{{ isset($address_data['address_id']) ? 'Edit Address' : 'Add Address' }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addressForm" method="POST" action="{{ isset($address_data['address_id']) ? route('storeAddress', $address_data['address_id']) : route('storeAddress') }}" novalidate>
                @csrf
                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">

                <div class="modal-body">
                    <!-- Present Address -->
                    <h5>Current Address</h5>
                    <div class="form-row">

                        <!-- Country -->
                        <div class="form-group col-md-6">
                            <label for="current_country">Country<span class="requiredClass">*</span></label>
                            <select class="form-control @error('current_address.country') is-invalid @enderror" id="current_country" name="current_country" required>
                                <option value="">Select Country</option>
                                @foreach ($nationalities as $nationality)
                                    <option value="{{ $nationality->nationality_name }}"
                                        {{ old('current_address.country', $address_data->current_country ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                        {{ $nationality->nationality_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('current_address.country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- State -->
                        <div class="form-group col-md-6">
                            <label for="current_state">State<span class="requiredClass">*</span></label>
                            <select class="form-control @error('current_address.state') is-invalid @enderror" id="current_state" name="current_state" required>
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}"
                                        {{ old('current_address.state', $address_data->current_state ?? '') == $state->id ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('current_address.state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- City -->
                        <div class="form-group col-md-6">
                            <label for="current_city">City<span class="requiredClass">*</span></label>
                            <select class="form-control @error('current_city') is-invalid @enderror" id="current_city" name="current_city" required>
                                <option value="">Select City</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}"
                                        {{ old('current_city', $address_data->current_city ?? '') == $city->id ? 'selected' : '' }}>
                                        {{ $city->city_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('current_city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <!-- Postal Code -->
                        <div class="form-group col-md-6">
                            <label for="current_zip_code">Postal Code<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control @error('current_address.zip_code') is-invalid @enderror" id="current_zip_code" name="current_zip_code" placeholder="Enter Postal Code" maxlength="6" minlength="6" pattern="[0-9]{6}" value="{{ old('current_address.zip_code', $address_data->current_zip_code?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                            @error('current_address.zip_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Street Address -->
                        <div class="form-group col-md-6">
                            <label for="current_address_line1">Street Address<span class="requiredClass">*</span></label>
                            <textarea type="text" class="form-control @error('current_address.line1') is-invalid @enderror" id="current_address_line1" name="current_address_line1" placeholder="Enter Street Address" required>{{ old('current_address.line1', $address_data->current_address_line1 ?? '') }}
                            </textarea>
                            @error('current_address.line1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <!-- Checkbox for Same Address -->
                    <div class="form-group">
                        <input type="checkbox" id="copyAddress" name="copyAddress">
                        <label for="copyAddress">Same as Current Address</label>
                    </div>

                    <!-- Permanent Address -->
                    <h5 class="mt-4">Permanent Address</h5>
                    <div class="form-row">

                        <!-- Country -->
                        <div class="form-group col-md-6">
                            <label for="permanent_country">Country<span class="requiredClass">*</span></label>
                            <select class="form-control @error('permanent_address.country') is-invalid @enderror" id="permanent_country" name="permanent_country" required>
                                <option value="">Select Country</option>
                                @foreach ($nationalities as $nationality)
                                    <option value="{{ $nationality->nationality_name }}"
                                        {{ old('permanent_country', $address_data->permanent_country ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                        {{ $nationality->nationality_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanent_address.country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- State -->
                        <div class="form-group col-md-6">
                            <label for="permanent_state">State<span class="requiredClass">*</span></label>
                            <select class="form-control @error('permanent_address.state') is-invalid @enderror" id="permanent_state" name="permanent_state" required>
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}"
                                        {{ old('permanent_address.state', $address_data->permanent_state ?? '') == $state->state_name ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanent_address.state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- City -->
                        <div class="form-group col-md-6">
                            <label for="permanent_city">City<span class="requiredClass">*</span></label>
                            <select class="form-control @error('permanent_address.city') is-invalid @enderror" id="permanent_city" name="permanent_city" required>
                                <option value="">Select City</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}"
                                        {{ old('permanent_address.city', $address_data->permanent_city ?? '') == $city->city_name ? 'selected' : '' }}>
                                        {{ $city->city_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanent_address.city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Postal Code -->
                        <div class="form-group col-md-6">
                            <label for="permanent_zip_code">Postal Code<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control @error('permanent_address.zip_code') is-invalid @enderror" id="permanent_zip_code" name="permanent_zip_code" placeholder="Enter Postal Code" maxlength="6" minlength="6" pattern="[0-9]{6}" value="{{ old('permanent_address.zip_code', $address_data->permanent_zip_code ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                            @error('permanent_address.zip_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Street Address -->
                        <div class="form-group col-md-6">
                            <label for="permanent_address_line1">Street Address<span class="requiredClass">*</span></label>
                            <textarea type="text" class="form-control @error('permanent_address.line1') is-invalid @enderror" id="permanent_address_line1" name="permanent_address_line1" placeholder="Enter Street Address" rows="2" required>{{ old('permanent_address.line1', $address_data->permanent_address_line1 ?? '') }}
                            </textarea>
                            @error('permanent_address.line1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="form-group text-center">
                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitBtn">{{ isset($address_data['address_id']) ? 'Update Address' : 'Add Address' }}</button>
                    <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Modal for Editing Bank Information -->
<div class="modal fade" id="editPaymentModal" tabindex="-1" role="dialog" aria-labelledby="editPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPaymentModalLabel">
                    {{ isset($payment_data['bank_id']) ? 'Edit Bank Information' : 'Add Bank Information' }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="paymentForm" method="POST" action="{{ isset($payment_data['bank_id']) ? route('storeBankInfo', $payment_data['bank_id']) : route('storeBankInfo') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">

                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="bank_name">Bank Name<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Enter Bank Name" value="{{ isset($payment_data['bank_name']) ? $payment_data['bank_name'] : '' }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="account_holder_name">A/C Holder Name<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control" id="account_holder_name" name="account_holder_name" placeholder="Enter Account Holder Name" value="{{ isset($payment_data['account_holder_name']) ? $payment_data['account_holder_name'] : '' }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="bank_account_number">Bank A/C Number<span class="requiredClass">*</span></label>
                            <input type="tel" class="form-control" id="bank_account_number" name="bank_account_number" placeholder="Enter Account Number" maxlength="18" minlength="9"  value="{{ isset($payment_data['bank_account_number']) ? $payment_data['bank_account_number'] : '' }}" required>
                            <div class="invalid-feedback">Please provide 9 to 18 digits Account Number.</div>
                            <div id="accountError" class="text-dark" style="display: none;">Invalid Account number format. Account Number should be min 9 to max 18 digits.</div>
                        </div>


                        <div class="form-group col-md-6">
                            <label for="ifsc_code_input">IFSC Code<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control" id="ifsc_code_input" name="ifsc_code"
                                placeholder="Enter IFSC Code" maxlength="11"
                                value="{{ isset($payment_data['ifsc_code']) ? $payment_data['ifsc_code'] : '' }}" pattern="[A-Z]{4}0[0-9]{6}"
                                required>
                            <div class="invalid-feedback">Invalid PAN format. correct format: ABCD01234567</div>
                            <div id="ifscError" class="text-dark" style="display: none;">Invalid PAN format. correct format: ABCD01234567</div>
                            <div id="IFSCError" class="text-dark" style="display: none;">
                                Invalid IFSC. Format: 4 letters, '0', 6 digits.
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="bank_file">Upload Bank Document (PDF/DOC/Images, Max: 2MB)<span style="color: red;">*</span></label>
                            <input type="file" class="form-control-file" id="bank_file" name="bank_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"  >
                        </div>

                        @if(isset($payment_data['bank_id']))
                        <div class="form-group col-md-6" style="height: 200px;bottom: 20px;">


                            <div class="card-body image-thumb">
                                <label class="mb-4 text-center" for="ifsc_code" style="margin-left: 60px;">Bank Document Uploaded  <i class="las la-check  text-success" style="font-size: 50px;"></i></label>

                                <div class="mb-4 text-center p-3 rounded iq-thumb">
                                    <a href="{{ route('downloadBankFile', ['bank_account_number' => $payment_data['bank_account_number']]) }}" target = "_blank">

                                    <img src="{{ $bank_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Bank Image" />

                                        <h6>
                                            {{ 'bank_' . ($payment_data['bank_account_number'] ?? 'N/A') }}
                                        </h6>
                                    </a>
                                </div>
                            </div>
                            </div>

                        @endif
                    </div>
                </div>

                <div class="form-group text-center">
                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitPaymentBtn">
                        {{ isset($payment_data['bank_id']) ? 'Update' : 'Submit' }}
                    </button>
                    <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>








   <!-- Modal for Editing Identity Information -->
   <div class="modal fade" id="editIdentityModal" tabindex="-1" role="dialog" aria-labelledby="editIdentityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editIdentityModalLabel">
                        {{ isset($identity_data['idef_id']) ? 'Edit Identity Information' : 'Add Identity Information' }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="identityForm" method="POST" action="{{ isset($identity_data['idef_id']) ? route('storeIdentityInfo', $identity_data['idef_id']) : route('storeIdentityInfo') }}" enctype="multipart/form-data" novalidate onsubmit="handleFormSubmission(event)">
                        @csrf
                        <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">
                        <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">

                        <div class="modal-body">
                            <div class="form-row">
                              

                                    <!-- Aadhaar Section -->
                                    
                                        <div class="form-group col-md-12">
                                            <label for="aadhaar_card_number">Aadhaar Number<span class="requiredClass">*</span></label>
                                            <input type="text" class="form-control @error('aadhaar_card_number') is-invalid @enderror" id="aadhaar_card_number" name="aadhaar_card_number" placeholder="Enter Aadhaar Card Number"
                                                value="{{ isset($identity_data) ? $identity_data->aadhaar_card_number : old('aadhaar_card_number') }}" minlength="14" maxlength="14">
                                                <div class="invalid-feedback">Please provide 12 digits aadhar Number.</div>
                                        </div>
                                                                       
                                        <div class="form-group col-md-12">
                                            <label for="aadhaar_edit_file">Upload Aadhaar Document (PDF/DOC/Images, Max: 2MB)<span class="requiredClass">*</span></label>
                                            <input type="file" class="form-control-file" id="aadhaar_edit_file" name="aadhaar_edit_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        </div>
                                    
                                    <!-- PAN Section -->
                                    
                                        <div class="form-group col-md-12">
                                            <label for="pan_card_number">PAN Number<span class="requiredClass">*</span></label>
                                            <input type="text" class="form-control @error('pan_card_number') is-invalid @enderror" id="pan_card_number" name="pan_card_number" placeholder="Enter PAN Card Number"
                                                minlength="10" maxlength="10" value="{{ isset($identity_data) ? $identity_data->pan_card_number : old('pan_card_number') }}" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}">
                                                <div class="invalid-feedback">Please provide pan Number this formate ABCDE1234F.</div>
                                        </div>
                                  

                                    
                                        <div class="form-group col-md-12">
                                            <label for="pan_edit_file">Upload PAN Document (PDF/DOC/Images, Max: 2MB)<span class="requiredClass">*</span></label>
                                            <input type="file" class="form-control-file" id="pan_edit_file" name="pan_edit_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        </div>
                             

                                    <!-- Display Aadhaar Document Icon if it exists -->
                                    <div class="form-group col-md-6">
                                        <div class="card-body image-thumb">
                                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                                @if(isset($identity_data['aadhaar_card_number']) && !empty($identity_data['aadhaar_card_number']))
                                                    <a href="{{ route('downloadAadhaarFile', ['aadhaar_card_number' => $identity_data['aadhaar_card_number']]) }}" target="_blank">
                                                    <img src="{{ $aadhaar_image_path  ?? '../assets/images/layouts/page-7/default.png' }}"/>
                                                    <h5 class="mt-2">{{ 'aadhaar_' . $identity_data['aadhaar_card_number'] }}</h5>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Display PAN Document Icon if it exists -->
                                    <div class="form-group col-md-6">
                                        <div class="card-body image-thumb">
                                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                                @if(isset($identity_data['pan_card_number']) && !empty($identity_data['pan_card_number']))
                                                    <a href="{{ route('downloadPanCardFile', ['pan_card_number' => $identity_data['pan_card_number']]) }}" target="_blank">
                                                    <img src="{{ $pan_image_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="PAN Image" />
                                                        <h5 class="mt-2">{{ 'pan_' . $identity_data['pan_card_number'] }}</h5>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                               

                              
                            </div>                         
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitPaymentBtn">
                                    {{ isset($identity_data['idef_id']) ? 'Update' : 'Submit' }}
                                </button>
                            <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>

            </div>
        </div>
    </div>

<!-- Modal for adding/editing contact information -->
<div class="modal fade" id="editEducationModal" tabindex="-1" role="dialog" aria-labelledby="editEducationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- Added 'modal-lg' here -->
        <div class="modal-content">
            <div class="modal-header">

                <h5 class="modal-title" id="editEducationModalLabel">
                {{ isset($education_data['education_id']) ? 'Edit Education Information' : 'Add Education Information' }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ isset($education_data['education_id']) ? route('storeEducationInfo', $education_data['education_id']) : route('storeEducationInfo') }}" method="post" id="EducationForm" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                    <input type="hidden" name="employee_personal_id" value="{{ $personal_data['emp_per_id'] ?? '' }}">

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="required" for="degree_name">Degree<span class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('degree_name') is-invalid @enderror" id="degree_name" name="degree_name" placeholder="Enter Degree"  required value="{{ isset($education_data['degree_name']) ? $education_data['degree_name'] : '' }}">
                            <div class="invalid-feedback">This field is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="college_name">College:</label>
                            <input type="text" class="form-control @error('college_name') is-invalid @enderror" id="college_name" name="college_name" placeholder="Enter College Name" value="{{ isset($education_data['college_name']) ? $education_data['college_name'] : '' }}">
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="branch_name">Branch<span class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('branch_name') is-invalid @enderror" id="branch_name" name="branch_name" placeholder="Enter branch" required value="{{ isset($education_data['branch_name']) ? $education_data['branch_name'] : '' }}">
                            <div class="invalid-feedback">This field is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="degree_joining_date">Degree Joining date<span class="requiredClass">*</span>:</label>
                            <input type="date" class="form-control @error('degree_joining_date') is-invalid @enderror" id="degree_joining_date" name="degree_joining_date" placeholder="" required value="{{ isset($education_data['degree_joining_date']) ? $education_data['degree_joining_date'] : '' }}">
                            <div class="invalid-feedback">This field is required.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="degree_status">Degree Status<span class="requiredClass">*</span>:</label>
                            <select class="form-control @error('degree_status') is-invalid @enderror" id="degree_status" name="degree_status" required>
                                <option value="">Select Status</option>
                                <option value="completed" {{ old('degree_status', isset($education_data ) && $education_data->degree_ending_date ? 'selected' : '') }}>Completed</option>
                                <option value="pursuing" {{ old('degree_status', isset($education_data) &&  $education_data->degree_ending_date == null) ? 'selected' : '' }}>Pursuing</option>
                            </select>
                            <div class="invalid-feedback">This field is required.</div>
                        </div>

                        <div class="form-group col-md-6" id="degree_ending_date_field" style="{{ old('degree_status', $education_data->degree_status ?? '') == 'completed' ? '' : 'display:none;' }}">
                            <label for="degree_ending_date">Degree Ending Date:</label>
                            <input type="date" class="form-control" id="degree_ending_date" name="degree_ending_date" value="{{ isset($education_data['degree_ending_date']) ? $education_data['degree_ending_date'] : '' }}">
                            <div class="invalid-feedback">Please provide a valid date.</div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="cgpa">CGPA:</label>
                            <input type="text" class="form-control @error('cgpa') is-invalid @enderror" id="cgpa" name="cgpa" placeholder="Enter CGPA" value="{{ isset($education_data['cgpa']) ? $education_data['cgpa'] : '' }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="education_file">Upload certificates (PDF/DOC/Images, Max: 2MB)</label>
                            <input type="file" class="form-control-file" id="education_file" name="education_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>
                        @if(isset($personal_data['emp_per_id']) && (isset($education_img_path) && !empty($education_img_path)) || (old('education_img_path') && !empty(old('education_img_path'))))
                            <div class="form-group col-md-6"  id="handicapped_file_group" style="height: 200px; bottom: 20px; padding-left: 6px; right: 70px;">
                                <div class="card-body image-thumb">
                                    <label class="mb-4 text-center" for="ifsc_code" style="margin-left: 60px;">
                                        Education Document Uploaded
                                        <i class="las la-check text-success" style="font-size: 50px;"></i>
                                    </label>
                                    <div class="mb-4 text-center p-3 rounded iq-thumb" style="padding-left: 6px; right: 70px; margin-bottom: 4px; bottom: 30px;">
                                        <a href="{{ $education_img_path ? route('downloadEducationFile', ['degree_name' => $education_data['degree_name']]) : '#' }}" target="_blank">
                                            <img src="{{ $education_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Education Image" />
                                            <h6>{{ 'education_' . ($education_data['degree_name'] ?? 'N/A') }}</h6>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Button Group for Contact Details -->
                    <div class="form-group text-center">
                            <button type="submit" class="btn btn-dark mt-2 mx-4" id="updateEducationtBtn">
                            {{ isset($education_data['education_id']) ? 'Update' : 'Submit' }}
                            </button>
                        <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
 


<div class="modal fade bd-example-modal-xl show" id="editJobModal" tabindex="-1" role="dialog" aria-labelledby="editJobModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editJobModalLabel">{{ isset($job_data['job_id']) ? 'Edit Job Details' : 'Add Job Details' }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
             </div>
             <div class="modal-body">
                    <form id="jobForm" method="POST" action="{{ isset($job_data['job_id']) ? route('storeJobInfo', $job_data['job_id']) : route('storeJobInfo') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                    <!-- Hidden field for employee personal details -->
                    <input type="hidden" name="emp_personal_details_id" value="{{ $personal_data['emp_per_id'] ?? '' }}"required>

                        <div class="row">
                          

                            <!-- Company List -->
                            <div class="form-group col-md-3">
                                <label for="company_id">Group Name <span class="requiredClass">*</span>:</label>
                                <select class="form-control @error('company_id') is-invalid @enderror" id="company_id" name="company_id" required>
                                    <option value="">Select Group Name</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ old('company_id', $company->company_id) }}" {{ (isset($job_data) && $job_data->company_id == $company->company_id) ? 'selected' : '' }}>
                                            {{ $company->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('company_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Entity Name -->
                            <div class="form-group col-md-3">
                                <label for="company_entity_id">Entity Name<span class="requiredClass">*</span>:</label>
                                <select class="form-control @error('company_entity_id') is-invalid @enderror" id="company_entity_id" name="company_entity_id" data-pre-selected="{{ $job_data->company_entity_id ?? '' }}" required disabled>
                                    <option value="">Select entity</option>
                                    @if(isset($entities))
                                        @foreach($entities as $entity)
                                            <option value="{{ old('company_entity_id', $entity->company_entity_id) }}" {{ (isset($job_data) && $job_data->company_entity_id == $entity->company_entity_id) ? 'selected' : '' }}>
                                                {{ $entity->entity_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('company_entity_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Branch Name -->
                            <div class="form-group col-md-3">
                                <label for="company_branch_id">Branch Name<span class="requiredClass">*</span>:</label>
                                <select class="form-control @error('company_branch_id') is-invalid @enderror" id="company_branch_id" name="company_branch_id" data-pre-selected="{{ $job_data->company_branch_id ?? '' }}" required disabled>
                                    <option value="">Select branch</option>
                                    @if(isset($branches))
                                        @foreach($branches as $branch)
                                            <option value="{{ old('company_branch_id', $branch->company_branch_id) }}" {{ (isset($job_data) && $job_data->company_branch_id == $branch->company_branch_id) ? 'selected' : '' }}>
                                                {{ $branch->branch_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('company_branch_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group col-md-3">
                                    <label for="employee_id">Employee ID<span class="requiredClass">*</span>:</label>
                                    <input type="text" class="form-control @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" value="{{ old('employee_id', $job_data->employee_id ?? '') }}"  placeholder="Enter Employee ID"  required>
                                    @error('employee_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Business Unit -->
                                <div class="form-group col-md-3">
                                    <label for="business_unit">Business Unit:</label>
                                    <input type="text" class="form-control @error('business_unit') is-invalid @enderror" id="business_unit" name="business_unit" value="{{ old('business_unit', $job_data->business_unit ?? '') }}" placeholder="Business Unit">
                                    @error('business_unit')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-3">
                                    <label for="department">Department<span class="requiredClass">*</span>:</label>
                                    <select class="form-control @error('department') is-invalid @enderror" id="department" name="department" required>
                                        <option value="">Select Department</option>
                                        @foreach($department as $dept)
                                            <option value="{{ $dept->department_id }}" 
                                            
                                                {{ old('department', $job_data->department ?? '') == $dept->department_id ? 'selected' : '' }}>
                                                {{ $dept->department_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('department')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                    
                                    <div class="form-group col-md-3">
                                        <label for="designation">Designation<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('designation') is-invalid @enderror" id="designation" name="designation" required>
                                            <option value="">Select Designation</option>
                                            @foreach($designations as $designation)
                                                <option value="{{ $designation->designation_id }}" 
                                                    
                                                    {{ old('designation', $job_data->designation ?? '') == $designation->designation_id ? 'selected' : '' }}>
                                                    {{ $designation->designation_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('designation')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    

                                        <!-- Grade -->
                                        <div class="form-group col-md-3">
                                            <label for="grade">Grade<span class="requiredClass">*</span>:</label>
                                            <input type="text" class="form-control @error('grade') is-invalid @enderror" id="grade" name="grade" value="{{ old('grade', $job_data->grade ?? '') }}" placeholder="Grade" required>
                                            @error('grade')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Band -->
                                        <div class="form-group col-md-3">
                                            <label for="band">Band<span class="requiredClass">*</span>:</label>
                                            <input type="text" class="form-control @error('band') is-invalid @enderror" id="band" name="band" value="{{ old('band', $job_data->band ?? '') }}" placeholder="Band" required>
                                            @error('band')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>


                                        <!-- Reporting Manager Name -->
                                        <div class="form-group col-md-3">
                                        <label for="reporting_manager_name">Reporting Manager Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('reporting_manager_name') is-invalid @enderror" id="reporting_manager_name" name="reporting_manager_name" value="{{ old('reporting_manager_name', $job_data->reporting_manager_name ?? '') }}" placeholder="Reporting Manager Name" required>
                                        @error('reporting_manager_name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Employment Type -->
                                            <div class="form-group col-md-3">
                                                <label for="employment_type">Employment Type:</label>
                                                <select class="form-control @error('employment_type') is-invalid @enderror" id="employment_type" name="employment_type">
                                                    <option value="">Select Employment Type</option>
                                                    <option value="full_time" {{ (old('employment_type', $job_data->employment_type ?? '') == 'full_time') ? 'selected' : '' }}>Full Time</option>
                                                    <option value="contract" {{ (old('employment_type', $job_data->employment_type ?? '') == 'contract') ? 'selected' : '' }}>Contract</option>
                                                    <option value="part_time" {{ (old('employment_type', $job_data->employment_type ?? '') == 'part_time') ? 'selected' : '' }}>Part Time</option>
                                                    <option value="internship" {{ (old('employment_type', $job_data->employment_type ?? '') == 'internship') ? 'selected' : '' }}>Internship</option>
                                                </select>
                                                @error('employment_type')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-3" id="entity_date_of_joining_field" style="display: none;">
                                                <label for="entity_date_of_joining">Entity Date of Joining:</label>
                                                <input type="date" class="form-control @error('entity_date_of_joining') is-invalid @enderror" id="entity_date_of_joining" name="entity_date_of_joining" value="{{ old('entity_date_of_joining', $job_data->entity_date_of_joining ?? '') }}" onchange="syncGroupDate()">
                                                @error('entity_date_of_joining')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-3" id="group_date_of_joining_field" style="display: none;">
                                                <label for="group_date_of_joining">Group Date of Joining:</label>
                                                <input type="date" class="form-control @error('group_date_of_joining') is-invalid @enderror" id="group_date_of_joining" name="group_date_of_joining" value="{{ old('group_date_of_joining', $job_data->group_date_of_joining ?? '') }}">
                                                @error('group_date_of_joining')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            <!-- Start Date and End Date (Visible for Contract, Part Time, Internship) -->
                                            <div class="form-group col-md-3" id="start_date_field" style="display: none;">
                                                <label for="start_date">Start Date:</label>
                                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', $job_data->start_date ?? '') }}">
                                                @error('start_date')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-3" id="end_date_field" style="display: none;">
                                                <label for="end_date">End Date:</label>
                                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date', $job_data->end_date ?? '') }}">
                                                @error('end_date')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            



                                        <!-- Education Qualification -->
                                            <div class="form-group col-md-3">
                                                <label for="education_qualification">Education Qualification<span style="color: red;">*</span>:</label>
                                                <select class="form-control @error('education_qualification') is-invalid @enderror" id="education_qualification" name="education_qualification" required>
                                                    <option value="">Select</option>
                                                    <option value="10th" {{ (old('education_qualification', $job_data->education_qualification ?? '') == '10th') ? 'selected' : '' }}>10th Std</option>
                                                    <option value="12th" {{ (old('education_qualification', $job_data->education_qualification ?? '') == '12th') ? 'selected' : '' }}>12th Std</option>
                                                    <option value="graduate" {{ (old('education_qualification', $job_data->education_qualification ?? '') == 'graduate') ? 'selected' : '' }}>Graduate</option>
                                                    <option value="masters" {{ (old('education_qualification', $job_data->education_qualification ?? '') == 'masters') ? 'selected' : '' }}>Masters</option>
                                                </select>
                                                @error('education_qualification')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Do you have experience? -->
                                        <div class="form-group col-md-3">
                                            <label for="experience">Do you have experience?</label>
                                            <select class="form-control @error('experience') is-invalid @enderror" id="experience" name="experience">
                                                <option value="">Select</option>
                                                <option value="yes" {{ old('experience', isset($job_data ) && $job_data->years_of_experience ? 'selected' : '') }}>Yes</option>
                                                <option value="no" {{ old('experience', isset($job_data) &&  $job_data->years_of_experience == null) ? 'selected' : '' }}>No</option>
                                                
                                            </select>
                                            @error('experience')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Number of Years of Experience -->
                                        <div class="form-group col-md-3" id="years_of_experience_container" style="display: none;">
                                            <label for="years_of_experience">Number of Years of Experience:</label>
                                            <input type="number" class="form-control @error('years_of_experience') is-invalid @enderror" id="years_of_experience" name="years_of_experience" value="{{ old('years_of_experience', $job_data->years_of_experience ?? '') }}" placeholder="Years of Experience" min="0" >
                                            @error('years_of_experience')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                            <!-- International Worker -->
                                            <div class="form-group col-md-3">
                                                <label for="international_worker">International Worker:</label>
                                                <select class="form-control @error('international_worker') is-invalid @enderror" id="international_worker" name="international_worker">
                                                    <option value="">Select</option>
                                                    <option value="yes" {{ (old('international_worker', $job_data->international_worker ?? '') == 'yes') ? 'selected' : '' }}>Yes</option>
                                                    <option value="no" {{ (old('international_worker', $job_data->international_worker ?? '') == 'no') ? 'selected' : '' }}>No</option>
                                                </select>
                                                @error('international_worker')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Passport Upload Field -->
                                            <div class="form-group col-md-3" id="passport_upload_field" style="display: none;">
                                                <label for="passport_doc_path">Upload Passport Document (PDF/DOC/Images, Max: 2MB)<span class="requiredClass">*</span></label>
                                                <input type="file" class="form-control-file @error('passport_doc_path') is-invalid @enderror" id="passport_doc_path" name="passport_doc_path" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                @error('passport_doc_path')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        

                                
                                        <div class="form-group col-md-3">
                                            <label for="working_location_code">Working Location Code<span class="requiredClass">*</span>:</label>
                                            <input type="text" 
                                                class="form-control @error('working_location_code') is-invalid @enderror"
                                                id="working_location_code" 
                                                name="working_location_code"
                                                placeholder="Enter Work Location Code" value="{{ old('working_location_code', $job_data->working_location_code ?? '') }}" required>
                                            @error('working_location_code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>



                                            <!-- Working Location Name -->
                                            <div class="form-group col-md-3">
                                                <label for="working_location_name">Working Location Name<span class="requiredClass">*</span>:</label>
                                                <input type="text" class="form-control @error('working_location_name') is-invalid @enderror" id="working_location_name" name="working_location_name" value="{{ old('working_location_name', $job_data->working_location_name ?? '') }}" placeholder="Working Location Name" required>
                                                @error('working_location_name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Working State Dropdown -->
                                                <div class="form-group col-md-3">
                                                    <label for="working_state">Working State<span class="requiredClass">*</span>:</label>
                                                    <select class="form-control @error('working_state') is-invalid @enderror" id="working_state" name="working_state"  data-pre-selected="{{ $job_data->working_state ?? '' }}" required>
                                                        <option value="">Select State</option>
                                                        @foreach ($states as $state)
                                                            <option value="{{ $state->id }}" {{ old('working_state', $job_data->working_state ?? '') == $state->id ? 'selected' : '' }}>
                                                                {{ $state->state_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('working_state')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <!-- Working City Dropdown -->
                                                <div class="form-group col-md-3">
                                                    <label for="working_city">Working City<span class="requiredClass">*</span>:</label>
                                                    <select class="form-control @error('working_city') is-invalid @enderror" id="working_city" data-pre-selected="{{ $job_data->working_city ?? '' }}" name="working_city" disabled required>
                                                        <option value="">Select City</option>
                                                    </select>
                                                
                                                    @error('working_city')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <!-- Working Zone Dropdown -->
                                                <div class="form-group col-md-3">
                                                    <label for="working_zone">Working Zone<span class="requiredClass">*</span>:</label>
                                                    <select class="form-control @error('working_zone') is-invalid @enderror" id="working_zone" data-pre-selected="{{ $job_data->working_zone ?? '' }}" name="working_zone" required disabled>
                                                        <option value="">Select Zone</option>
                                                    </select>
                                                    @error('working_zone')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>


                                                <div class="form-group col-md-3">
                                                    <label for="statutory_location_code">Statutory Location Code<span class="requiredClass">*</span>:</label>
                                                    <input type="text" 
                                                        class="form-control @error('statutory_location_code') is-invalid @enderror"
                                                        id="statutory_location_code" 
                                                        name="statutory_location_code"
                                                        placeholder="Enter Statutory Location Code"

                                                        value="{{ old('statutory_location_code', $job_data->statutory_location_code ?? '') }}" required>
                                                    @error('statutory_location_code')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>



                                                <!-- Statutory Location Name -->
                                                <div class="form-group col-md-3">
                                                    <label for="statutory_location_name">Statutory Location Name<span class="requiredClass">*</span>:</label>
                                                    <input type="text" class="form-control @error('statutory_location_name') is-invalid @enderror" id="statutory_location_name" name="statutory_location_name" value="{{ old('statutory_location_name', $job_data->statutory_location_name ?? '') }}" placeholder="Statutory Location Name" required>
                                                    @error('statutory_location_name')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                  <!-- Statutory State Dropdown -->
                                                    <div class="form-group col-md-3">
                                                        <label for="statutory_state">Statutory State<span class="requiredClass">*</span>:</label>
                                                        <select class="form-control @error('statutory_state') is-invalid @enderror" 
                                                                id="statutory_state" 
                                                                name="statutory_state" 
                                                                data-pre-selected="{{ old('statutory_state', $job_data->statutory_state ?? '') }}" 
                                                                required>
                                                            <option value="">Select State</option>
                                                            @foreach ($states as $state)
                                                                <option value="{{ $state->id }}" 
                                                                        {{ old('statutory_state', $job_data->statutory_state ?? '') == $state->id ? 'selected' : '' }}>
                                                                    {{ $state->state_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('statutory_state')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Statutory City Dropdown -->
                                                    <div class="form-group col-md-3">
                                                        <label for="statutory_city">Statutory City<span class="requiredClass">*</span>:</label>
                                                        <select class="form-control @error('statutory_city') is-invalid @enderror" 
                                                                id="statutory_city" 
                                                                name="statutory_city" 
                                                                data-pre-selected="{{ old('statutory_city', $job_data->statutory_city ?? '') }}" 
                                                                required 
                                                                disabled>
                                                            <option value="">Select City</option>
                                                        </select>
                                                        @error('statutory_city')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Statutory Zone Dropdown -->
                                                    <div class="form-group col-md-3">
                                                        <label for="statutory_zone">Statutory Zone<span class="requiredClass">*</span>:</label>
                                                        <select class="form-control @error('statutory_zone') is-invalid @enderror" 
                                                                id="statutory_zone" 
                                                                name="statutory_zone" 
                                                                data-pre-selected="{{ old('statutory_zone', $job_data->statutory_zone ?? '') }}" 
                                                                required 
                                                                disabled>
                                                            <option value="">Select Zone</option>
                                                        </select>
                                                        @error('statutory_zone')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>


                                        <!-- PF Membership Details -->
                                            <div class="form-group col-md-3">
                                                <label for="pf_member">Are you a member of PF?<span class="requiredClass">*</span></label>
                                                <select class="form-control @error('pf_member') is-invalid @enderror" id="pf_member" name="pf_member" required>
                                                    <option value="">Select</option>
                                                    <option value="yes" {{ old('pf_member', isset($job_data ) && $job_data->uan_number ? 'selected' : '') }}>Yes</option>
                                                    <option value="no" {{ old('pf_member', isset($job_data) &&  $job_data->uan_number == null) ? 'selected' : '' }}>No</option>
                                                    
                                                </select>
                                                @error('pf_member')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- PF Details (Visible when PF Member is "Yes") -->
                                            <div class="form-group col-md-3" id="pf_details" style="{{ old('pf_member', $job_data->pf_member ?? '') == 'yes' ? '' : 'display:none;' }}">
                                                <label for="pf_type">PF Type:</label>
                                                <select class="form-control @error('pf_type') is-invalid @enderror" id="pf_type" name="pf_type">
                                                    <option value="">Select</option>
                                                    <option value="PFR" {{ old('pf_type', $job_data->pf_type ?? '') == 'PFR' ? 'selected' : '' }}>PFR</option>
                                                    <option value="PFUN" {{ old('pf_type', $job_data->pf_type ?? '') == 'PFUN' ? 'selected' : '' }}>PFUN</option>
                                                    <option value="PFBR" {{ old('pf_type', $job_data->pf_type ?? '') == 'PFBR' ? 'selected' : '' }}>PFBR</option>
                                                </select>
                                                @error('pf_type')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-3" id="pf_details_pf_number" style="{{ old('pf_member', $job_data->pf_member ?? '') == 'yes' ? '' : 'display:none;' }}">
                                                <label for="pf_number">Current PF Number:</label>
                                                <input type="text" class="form-control @error('pf_number') is-invalid @enderror" id="pf_number" name="pf_number" value="{{ old('pf_number', $job_data->pf_number ?? '') }}" placeholder="Current PF Number">
                                                @error('pf_number')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            

                                            <!-- UAN Linked (displayed only if Pension Fund member is "Yes") -->
                                            <div class="form-group col-md-3" id="uan_linked_field"  style="{{ old('pf_member', $job_data->pf_member ?? '') == 'yes' ? '' : 'display:none;' }}">
                                                <label for="uan_linked">UAN Linked<span class="requiredClass">*</span>:</label>
                                                <select class="form-control @error('uan_linked') is-invalid @enderror" id="uan_linked" name="uan_linked"  required>
                                                    <option value="">Select</option>
                                                    <option value="1" {{ old('uan_linked', $job_data->uan_linked ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                                    <option value="0" {{ old('uan_linked', $job_data->uan_linked ?? '') == '0' ? 'selected' : '' }}>No</option>
                                                </select>
                                                @error('uan_linked')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            
                                            <div class="form-group col-md-3" id="pf_details_uan" style="{{ old('pf_member', $job_data->pf_member ?? '') == 'yes' ? '' : 'display:none;' }}">
                                                <label for="uan_number">UAN Number:</label>
                                                <input type="text" class="form-control @error('uan_number') is-invalid @enderror" id="uan_number" name="uan_number" value="{{ old('uan_number', $job_data->uan_number ?? '') }}"  placeholder="XXXXXXXXXXXX"
                                                maxlength="12" minlength="12"
                                                pattern="[0-9]{12}"
                                                title="The UAN number must be exactly 12 digits."
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').toUpperCase();">
                                                @error('uan_number')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- ESIC Membership Details -->
                                                <!-- ESIC Membership Details -->
                                                <div class="form-group col-md-3">
                                                <label for="select_esic_member">Are you a member of ESIC?<span class="requiredClass">*</span></label>
                                                <select class="form-control @error('select_esic_member') is-invalid @enderror" id="select_esic_member" name="select_esic_member" required>
                                                    <option value="">Select</option>
                                                    <option value="yes" {{ old('select_esic_member', isset($job_data ) && $job_data->esic_number ? 'selected' : '') }}>Yes</option>
                                                    <option value="no" {{ old('select_esic_member', isset($job_data) &&  $job_data->esic_number == null) ? 'selected' : '' }}>No</option>
                                                </select>
                                                @error('select_esic_member')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            <!-- <div class="form-group col-md-3" id="esic_details" style="{{ old('select_esic_member', $job_data->select_esic_member ?? '') == 'yes' ? '' : 'display:none;' }}">
                                                <label for="esic_number">ESIC Number:</label>
                                                <input type="text" class="form-control @error('esic_number') is-invalid @enderror" id="esic_number" name="esic_number" value="{{ old('esic_number', $job_data->esic_number ?? '') }}" placeholder="ESIC Number">
                                                @error('esic_number')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div> -->
                                            <div class="form-group col-md-3" id="esic_details" style="{{ old('select_esic_member', $job_data->select_esic_member ?? '') == 'yes' ? '' : 'display:none;' }}">
                                                <label for="esic_number">ESIC Number:</label>
                                                <input type="text" class="form-control @error('esic_number') is-invalid @enderror" id="esic_number" name="esic_number"
                                                    value="{{ old('esic_number', $job_data->esic_number ?? '') }}" placeholder="GGXXXXXXXXXXXXXXX"
                                                    maxlength="17" minlength="17" 
                                                    pattern="[A-Z]{2}[0-9]{15}" 
                                                    title="The ESIC number must be exactly 17 characters, with uppercase letters and digits only."
                                                    oninput="this.value = convertFirstTwoToUpper(this.value);">
                                                @error('esic_number')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                                    <div class="form-group col-md-3">
                                                        <label for="employee_status">Employee Status<span class="requiredClass">*</span>:</label>
                                                        <select class="form-control @error('employee_status') is-invalid @enderror" id="employee_status" name="employee_status" required>
                                                            <option value="">Select Employment Status</option>
                                                            <option value="1" {{ (old('employee_status', $job_data->employee_status ?? '') == '1') ? 'selected' : '' }}>Active</option>
                                                            <option value="0" {{ (old('employee_status', $job_data->employee_status ?? '') == '0') ? 'selected' : '' }}>Inactive</option>
                                                        </select>
                                                        @error('employee_status')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                                <!-- Reason for Last Working Day -->
                                                            <div class="form-group col-md-3" id="reason_for_resignation_field" style="display: none;">
                                                                <label for="reason_for_resignation">Reason for Last Working Day:</label>
                                                                <select 
                                                                    class="form-control @error('reason_for_resignation') is-invalid @enderror" 
                                                                    id="reason_for_resignation" 
                                                                    name="reason_for_resignation"
                                                                    data-pre-selected="{{ old('reason_for_resignation', $job_data->reason_for_resignation ?? '') }}">
                                                                    <option value="">Select Reason</option>
                                                                    <option value="Resignation" {{ old('reason_for_resignation', $job_data->reason_for_resignation ?? '') == 'Resignation' ? 'selected' : '' }}>Resignation</option>
                                                                    <option value="Absconding" {{ old('reason_for_resignation', $job_data->reason_for_resignation ?? '') == 'Absconding' ? 'selected' : '' }}>Absconding</option>
                                                                    <option value="Immediate Termination" {{ old('reason_for_resignation', $job_data->reason_for_resignation ?? '') == 'Immediate Termination' ? 'selected' : '' }}>Termination</option>
                                                                    <option value="Personal" {{ old('reason_for_resignation', $job_data->reason_for_resignation ?? '') == 'Personal' ? 'selected' : '' }}>Personal</option>
                                                                    <option value="Death" {{ old('reason_for_resignation', $job_data->reason_for_resignation ?? '') == 'Death' ? 'selected' : '' }}>Death</option>
                                                                </select>
                                                                @error('reason_for_resignation')
                                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                                @enderror
                                                            </div>


                                                        <!-- Resignation Date -->
                                                        <div class="form-group col-md-3" id="resignation_date_field" style="display: none;">
                                                            <label >Date of Resignation:</label>
                                                            <input type="date" class="form-control @error('date_of_resignation') is-invalid @enderror" id="date_of_resignation" name="date_of_resignation" value="{{ old('date_of_resignation', $job_data->date_of_resignation ?? '') }}">
                                                            @error('date_of_resignation')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                        </div>

                                                        <!-- Last Working Day -->
                                                        <div class="form-group col-md-3" id="last_working_day_field" style="display: none;">
                                                            <label >Date of Last Working Day:</label>
                                                            <input type="date" class="form-control @error('date_of_last_working_day') is-invalid @enderror" id="date_of_last_working_day" name="date_of_last_working_day" value="{{ old('date_of_last_working_day', $job_data->date_of_last_working_day ?? '') }}">
                                                            @error('last_working_day')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                        </div>


                                                                                        <!-- Member of Pension Fund -->
                                                <div class="form-group col-md-3">
                                                    <label for="pension_fund">Are you a member of Pension Fund?<span class="requiredClass">*</span></label>
                                                    <select class="form-control @error('pension_fund') is-invalid @enderror" id="pension_fund" name="pension_fund" required>
                                                        <option value="">Select</option>
                                                        <option value="yes" {{ old('pension_fund', $job_data->pension_fund ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                                                        <option value="no" {{ old('pension_fund', $job_data->pension_fund ?? '') == 'no' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                    @error('pension_fund')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>



                                                </div>


                                                <!-- New Row: Education Details Title and Education Qualification -->



                                                <!-- Submit Button -->
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">{{ isset($job_data['job_id']) ? 'Update Job' : 'Add Job' }}</button>
                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>






<script>
// Utility function to clear or populate form fields
function clearOrPopulateFields(fields, data = {}) {
    fields.forEach(field => {
        document.getElementById(field).value = data[field] || '';
    });
}

// Function to handle form submission and validation
function handleFormSubmit(form) {
    form.addEventListener('submit', function(event) {
        // Check for validity before submission
        if (!form.checkValidity()) {
            event.preventDefault(); // Prevent form submission
            event.stopPropagation(); // Stop further event propagation
            // Optional: alert the user
            // alert("Please fill out all required fields correctly.");
        }
        form.classList.add('was-validated'); // Add validation class
    });
}

// Initialize forms
const contactForm = document.getElementById('contactForm');
handleFormSubmit(contactForm);

const addressForm = document.getElementById('addressForm');
handleFormSubmit(addressForm);

const paymentForm = document.getElementById('paymentForm');
handleFormSubmit(paymentForm);

// const allIdentityForm = document.getElementById('allIdentityForm');
// handleFormSubmit(allIdentityForm);

const identityForm = document.getElementById('identityForm');
handleFormSubmit(identityForm);
const jobForm = document.getElementById('jobForm');
handleFormSubmit(jobForm);
const educationForm = document.getElementById('EducationForm');
handleFormSubmit(educationForm);
// Function to set contact data
function setContactData(contact = {}) {
    const contactFields = [
        'mobile_number',
        'alternate_mobile_number',
        'official_email',
        'personal_email',
        'work_phone_number'
    ];

    clearOrPopulateFields(contactFields, contact);

    const modalTitle = document.getElementById('editContactModalLabel');
    const submitButton = document.getElementById('updateContactBtn');

    if (Object.keys(contact).length > 0) {
        contactForm.action = `{{ url('store-contact-info') }}/${contact.con_id}`;
        modalTitle.innerText = 'Edit Contact Information';
        submitButton.innerText = 'Update';
        document.getElementById('con_id').value = contact.con_id;
    } else {
        contactForm.action = "{{ url('store-contact-info') }}";
        modalTitle.innerText = 'Add Contact Information';
        submitButton.innerText = 'Submit';
        document.getElementById('con_id').value = '';
    }
}

function setEducationData(education = {}) {
    const educationFields = [
        'employee_personal_id',
        'degree_name',
        'college_name',
        'branch_name',
        'degree_joining_date',
        'degree_ending_date',
        'degree_status',
        'cgpa',
    ];

    clearOrPopulateFields(educationFields, education);

    const modalTitle = document.getElementById('editEducationModalLabel');
    const submitButton = document.getElementById('updateEducationtBtn');

    if (Object.keys(education).length > 0) {
        educationForm.action = `{{ url('store-education-info') }}/${education.education_id}`;
        modalTitle.innerText = 'Edit Education Information';
        submitButton.innerText = 'Update';
        document.getElementById('education_id').value = education.education_id;
    } else {
        educationForm.action = "{{ url('store-education-info') }}";
        modalTitle.innerText = 'Add Education Information';
        submitButton.innerText = 'Submit';
        document.getElementById('education_id').value = '';
    }
}




// Function to set personal data
function setPersonalData(personal = {}) {
    const personalFields = [
        'title',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'father_name',
        'mother_name',
        'date_of_birth',
        'place_of_birth',
        'nationality',
        'blood_group',
        'marital_status',
        'physical_handicapped'
    ];

    clearOrPopulateFields(personalFields, personal);

    const modalTitle = document.getElementById('editPersonalModalLabel');
    const personalForm = document.getElementById('personalForm');

    if (Object.keys(personal).length > 0) {
        personalForm.action = `{{ url('store-personal-info') }}/${personal.emp_per_id}`;
        document.getElementById('emp_per_id').value = personal.emp_per_id;
        modalTitle.innerText = 'Edit Personal Details';
    }
}



// Function to toggle document upload sections based on identity type
function toggleDocumentUpload() {
    const identityType = document.getElementById('identity_type').value;

    // Hide all sections
    const sections = ['aadhaar_card_number', 'aadhaar_section', 'pan_section', 'pan_card_number'];
    sections.forEach(section => {
        document.getElementById(section).style.display = 'none';
    });

    // Reset required attributes for inputs and files
    const aadhaarInput = document.getElementById('aadhaar_card_number_input');
    const aadhaarFile = document.getElementById('aadhaar_file');
    const panInput = document.getElementById('pan_card_number_input');
    const panFile = document.getElementById('pan_file');



    aadhaarInput.required = false;
    aadhaarFile.required = false;
    panInput.required = false;
    panFile.required = false;


    // Show the selected section and set required fields
    // if (identityType === 'aadhaar') {
    //     document.getElementById('aadhaar_section').style.display = 'block';
    //     document.getElementById('aadhaar_card_number').style.display = 'block';
    //     aadhaarInput.required = true;
    //     aadhaarFile.required = true;
    // } else if (identityType === 'pan') {
    //     document.getElementById('pan_section').style.display = 'block';
    //     document.getElementById('pan_card_number').style.display = 'block';
    //     panInput.required = true;
    //     panFile.required = true;
    // }
}
document.addEventListener('DOMContentLoaded', function() {
    toggleALLDocumentUpload(); // Call on page load
});

// function hideIdentityTypeDropdown() {
//     document.getElementById('identity_type').style.display = 'none';
// }




// Call toggleDocumentUpload on page load to set the initial state
document.addEventListener('DOMContentLoaded', function() {
    toggleDocumentUpload(); // Call on page load
});


// // Function to handle form submission
// function handleFormSubmission(e) {
//     const aadhaarFile = document.getElementById('aadhaar_edit_file');
//     const panFile = document.getElementById('pan_edit_file');
//     const identityType = document.getElementById('identity_type').value; // Get the currently selected identity type

//     const aadhaarFileCount = aadhaarFile.files.length; // Aadhaar file check
//     const panFileCount = panFile.files.length; // PAN file check


//     // Check for Aadhaar file when Aadhaar is selected
//     if (identityType === 'aadhaar' && aadhaarFileCount === 0) {
//         e.preventDefault(); // Stop form submission
//         alert('Please upload the Aadhaar card document before submitting the form.');
//         return;
//     }

//     // Check for PAN file when PAN is selected
//     if (identityType === 'pan' && panFileCount === 0) {
//         e.preventDefault(); // Stop form submission
//         alert('Please upload the PAN card document before submitting the form.');
//         return;
//     }

// }

// Attach the submit event to the form and log to confirm
document.getElementById('identityForm').addEventListener('submit', function(e) {
    console.log("Event listener triggered for form submission");
    handleFormSubmission(e);
});






    // Form submission validation for both payment and identity forms
    // document.getElementById('paymentForm').addEventListener('submit', function (e) {
    //     var bankFile = document.getElementById('bank_file').files.length;
    //     var isEditMode = {{ isset($payment_data['bank_id']) ? 'true' : 'false' }};

    //     // If not in edit mode and no bank file is uploaded
    //     if (!isEditMode && bankFile === 0) {
    //         e.preventDefault(); // Stop form submission
    //         alert('Please upload a bank document before submitting the form.');
    //     }
    // });
    document.getElementById('paymentForm').addEventListener('submit', function (e) {
    var bankFile = document.getElementById('bank_file').files.length;
    var bankNumber = document.getElementById('bank_account_number'); // Bank number input field
    var originalBankNumber = "{{ $payment_data['bank_account_number'] ?? '' }}"; // Original bank number from database
    var isEditMode = {{ isset($payment_data['bank_id']) ? 'true' : 'false' }};

    // Check if in edit mode and bank number has changed
    if (isEditMode && bankNumber.value !== originalBankNumber && bankFile === 0) {
        e.preventDefault(); // Stop form submission
        alert('Please upload a bank document because the bank number was changed.');
        return;
    }

    // If not in edit mode and no bank file is uploaded
    if (!isEditMode && bankFile === 0) {
        e.preventDefault(); // Stop form submission
        alert('Please upload a bank document before submitting the form.');
    }
});






    function validateInput(inputElement, errorElement, regex) {
    var inputValue = inputElement.value;

    // Validate the input based on the given regex
    if (regex.test(inputValue)) {
        errorElement.style.display = "none"; // Hide error message
        inputElement.classList.remove('is-invalid'); // Remove invalid class
        inputElement.classList.add('is-valid'); // Add valid class
    } else {
        errorElement.style.display = "block"; // Show error message
        inputElement.classList.remove('is-valid'); // Remove valid class
        inputElement.classList.add('is-invalid'); // Add invalid class
    }
}
    $(document).ready(function() {
    // Mask for Aadhaar number (12 digits)
        $('#aadhaar_card_number').mask('9999 9999 9999', {
            placeholder: "XXXX XXXX XXXX"
        });
        $('#aadhaar_edit_number_input').mask('9999 9999 9999', {
            placeholder: "XXXX XXXX XXXX"
        });

    $('#pan_card_number').mask('AAAAA9999A', {
        translation: {
            'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
            '9': { pattern: /[0-9]/ }  // Only digits
        },
    placeholder: "AAAAA9999A"
    });
    $('#pan_card_number').on('input', function() {
    this.value = this.value.toUpperCase();
    });
    // $('#pf_number').mask('AA9999999A', {
    //     translation: {
    //         'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
    //         '9': { pattern: /[0-9]/ }      // Only digits
    //     },
    //     placeholder: "AA9999999A"  // Placeholder to match format
    // });

    // // Ensure that the value is always uppercase
    // $('#pf_number').on('input', function() {
    //     this.value = this.value.toUpperCase();
    // });
    $('#esic_number').mask('AA999999999999999', {
        translation: {
            'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
            '9': { pattern: /[0-9]/ }  // Only digits
        },
    placeholder: "AA999999999999999"
    });
    $('#esic_number').on('input', function() {
    this.value = this.value.toUpperCase();
    });




    $('#pan_edit_card_number_input').mask('AAAAA9999A', {
        translation: {
            'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
            '9': { pattern: /[0-9]/ }  // Only digits
        },
    placeholder: "AAAAA9999A"
    });
    $('#pan_edit_card_number_input').on('input', function() {
    this.value = this.value.toUpperCase();
    });


     // Mask for Bank Account Number (assuming 10-18 digits)
    $('#bank_account_number').mask('000000000000000000', {
        placeholder: "________________"
    });

    $('#ifsc_code_input').mask('AAAA0999999', {
        translation: {
            'A': { pattern: /[A-Za-z]/ },    // Allows only uppercase letters
            '0': { pattern: /0/, fallback: '0' },  // Fixed character '0'
            '9': { pattern: /[0-9]/ }
        },
        placeholder: "XXXX0XXXXXX"  // Placeholder to guide user input
    });
    $('#ifsc_code_input').on('input', function() {
    this.value = this.value.toUpperCase();
    });

    $('#official_email').mask("A", {
                translation: {
                    "A": { pattern: /[\w@\-.+]/, recursive: true }
                },
                placeholder: "example@domain.com"
            });
    $('#personal_email').mask("A", {
        translation: {
            "A": { pattern: /[\w@\-.+]/, recursive: true }
    },
        placeholder: "example@domain.com"
    });
    });

//     $('#employee_id').mask('AAAAA99999', {
//     translation: {
//         'A': { pattern: /[A-Za-z]/ }, // Only uppercase letters
//         '9': { pattern: /[0-9]/ }     // Only digits
//     },
//     placeholder: "AAAAA99999"
// });
// $('#employee_id').on('input', function() {
//     this.value = this.value.toUpperCase();
//     });
</script>





<script>
document.addEventListener('DOMContentLoaded', function () {
    const allIdentityForm = document.getElementById('identityForm');
    const aadhaarFile = document.getElementById('aadhaar_edit_file');
    const aadhaarNumberInput = document.getElementById('aadhaar_card_number');
    const panFile = document.getElementById('pan_edit_file');
    const panNumberInput = document.getElementById('pan_card_number');

    // Original Aadhaar and PAN numbers for comparison
    const originalAadhaarNumber = aadhaarNumberInput.value;
    const originalPanNumber = panNumberInput.value;

    // Initial required settings
    aadhaarFile.required = false;
    aadhaarNumberInput.required = false;
    panFile.required = false;
    panNumberInput.required = false;

    allIdentityForm.addEventListener('submit', function (e) {
        let valid = true;

        // Check if Aadhaar number has changed and no Aadhaar document is uploaded
        if (aadhaarNumberInput.value !== originalAadhaarNumber && aadhaarFile.files.length === 0) {
            e.preventDefault();
            aadhaarFile.required = true;
            aadhaarNumberInput.required = true;
            valid = false;

            showAlert('Please upload the Aadhaar document.');
        } else {
            // Reset required fields if the document is uploaded or number is valid
            aadhaarFile.required = false;
            aadhaarNumberInput.required = false;
        }

        // Check if PAN number has changed and no PAN document is uploaded
        if (panNumberInput.value !== originalPanNumber && panFile.files.length === 0) {
            e.preventDefault();
            panNumberInput.required = true;
            panFile.required = true;
            valid = false;

            showAlert('Please upload the PAN document.');
        } else {
            // Reset required fields if the document is uploaded or number is valid
            panFile.required = false;
            panNumberInput.required = false;
        }

        // Additional visual feedback for required fields (if desired)
        if (!valid) {
            if (aadhaarFile.required) {
                aadhaarFile.classList.add('is-invalid'); // Bootstrap class example for styling
            }
            if (panFile.required) {
                panFile.classList.add('is-invalid'); // Bootstrap class example for styling
            }
        }
    });
});

// Function to show custom alert modals instead of standard alert
function showAlert(message) {
    alert(message); // Replace this with your custom modal logic if desired
}


function toggleHandicappedFileGroup() {
        var handicappedSelect = document.getElementById('physical_handicapped');
        var fileGroup = document.getElementById('handicapped_file_group');
        
        // Show the file upload group if 'yes' is selected
        if (handicappedSelect.value === 'yes') {
            fileGroup.style.display = 'block';
        } else {
            fileGroup.style.display = 'none';
        }
    }

    // Initialize the state based on the selected value
    document.addEventListener('DOMContentLoaded', function() {
        toggleHandicappedFileGroup();
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const experienceSelect = document.getElementById('experience');
        const yearsOfExperienceContainer = document.getElementById('years_of_experience_container');
        const yearsOfExperienceField = document.getElementById('years_of_experience'); // Assume this is the ID of the input field
        
        // Show/Hide the "Years of Experience" field based on the selected option
        experienceSelect.addEventListener('change', function() {
            if (experienceSelect.value === 'yes') {
                yearsOfExperienceContainer.style.display = 'block';
                yearsOfExperienceField.setAttribute('required', 'required');
            } else {
                yearsOfExperienceContainer.style.display = 'none';
                yearsOfExperienceField.removeAttribute('required');
            }
        });

        // Initial check for the pre-selected value
        if (experienceSelect.value === 'yes') {
            yearsOfExperienceContainer.style.display = 'block';
            yearsOfExperienceField.setAttribute('required', 'required');
        }
    });

    // JavaScript to Toggle Fields Based on Selection
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle PF details
        const pfMember = document.getElementById('pf_member');
        const pfDetails = document.getElementById('pf_details');
        const pfUanField = document.getElementById('pf_details_uan'); // Assuming this is UAN input
        const pfNumberField = document.getElementById('pf_details_pf_number'); // Assuming this is PF number input
        const uan_linked_field = document.getElementById('uan_linked_field'); // Assuming this is PF number input

        uan_linked_field


        pfMember.addEventListener('change', function() {
            if (pfMember.value === 'yes') {
                pfDetails.style.display = '';
                pfUanField.style.display = '';
                pfNumberField.style.display = '';
                uan_linked_field.style.display = '';

                uan_linked_field.setAttribute('required', 'required');
                pfUanField.setAttribute('required', 'required');
                pfNumberField.setAttribute('required', 'required');
            } else {
                pfDetails.style.display = 'none';
                pfUanField.style.display = 'none';
                pfNumberField.style.display = 'none';
                uan_linked_field.style.display = 'none';

                uan_linked_field.removeAttribute('required', 'required');
                pfUanField.removeAttribute('required');
                pfNumberField.removeAttribute('required');
            }   
        });

          // Toggle ESIC details visibility and required attribute
    const esicMember = document.getElementById('select_esic_member');
    const esicDetails = document.getElementById('esic_details');
    const esicNumberField = document.getElementById('esic_number'); // ESIC number input

    esicMember.addEventListener('change', function() {
        // Show or hide the ESIC details based on the selected value
        if (esicMember.value === 'yes') {
            esicDetails.style.display = ''; // Show the ESIC number field
            esicNumberField.setAttribute('required', 'required'); // Make the ESIC number input required
        } else {
            esicDetails.style.display = 'none'; // Hide the ESIC number field
            esicNumberField.removeAttribute('required'); // Remove the required attribute
        }
    });

    // Optionally, initialize the form state based on the current selection
    if (esicMember.value === 'yes') {
        esicDetails.style.display = ''; // Show the ESIC number field
        esicNumberField.setAttribute('required', 'required'); // Ensure it's required
    } else {
        esicDetails.style.display = 'none'; // Hide the ESIC number field
        esicNumberField.removeAttribute('required'); // Ensure it's not required
    }
    });




</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to handle PF member selection
        const pfMemberSelect = document.getElementById('pf_member');
        const pfDetails = document.getElementById('pf_details');
        const pfDetailsUan = document.getElementById('pf_details_uan');
        const pfDetailsPfNumber = document.getElementById('pf_details_pf_number');

        // Function to handle ESIC member selection
        const esicSelect = document.getElementById('select_esic_member');
        const esicDetails = document.getElementById('esic_details');

        // Function to toggle the display of PF fields based on selection
        function togglePfDetails() {
            const isPfMember = pfMemberSelect.value === 'yes';
            pfDetails.style.display = isPfMember ? '' : 'none';
            pfDetailsUan.style.display = isPfMember ? '' : 'none';
            pfDetailsPfNumber.style.display = isPfMember ? '' : 'none';
        }

        // Function to toggle the display of ESIC fields based on selection
        function toggleEsicDetails() {
            const isEsicMember = esicSelect.value === 'yes';
            esicDetails.style.display = isEsicMember ? '' : 'none';
        }

        // Initial toggle based on current values
        togglePfDetails();
        toggleEsicDetails();

        // Add event listeners for dynamic updating
        pfMemberSelect.addEventListener('change', togglePfDetails);
        esicSelect.addEventListener('change', toggleEsicDetails);
    });

    $(document).ready(function () {
    $('#degree_status').change(function () {
        if ($(this).val() === 'completed') {
            $('#degree_ending_date_field').show();
            $('#degree_ending_date').attr('required', 'required');
        } else {
            $('#degree_ending_date_field').hide();
            $('#degree_ending_date').removeAttr('required');
        }
    });
});

</script>
