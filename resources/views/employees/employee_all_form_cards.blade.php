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

                        <div class="row"> <!-- Start of row for layout -->
                                <div class="col-md-6 col-sm-12"> <!-- Payment Information Card -->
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
                                            </div>
                                            <div class="row mt-2">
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
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-sm-6">
                                                    <blockquote class="blockquote">
                                                        <h5>CGPA</h5>
                                                    </blockquote>
                                                    <p>{{ $education_data['cgpa'] ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        @else
                                            <p>No education information available.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                                <div class="col-md-6 col-sm-12"> <!-- Identity Information Card -->
                                    <div class="card">
                                         <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">

                                                <strong>
                                                    <h2>Previous Experience</h2>
                                                </strong>

                                                @if (isset($exp_data) && !empty($exp_data))
                                                    <a href="#"
                                                        class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                        data-toggle="modal" data-target="#editexperienceModal"
                                                        onclick="setexpData({{ json_encode($exp_data) }})">
                                                        Edit
                                                    </a>
                                                @else
                                                    <a href="#"
                                                        class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                                                        data-toggle="modal" data-target="#editexperienceModal"
                                                        onclick="setexpData({})">
                                                        <!-- Pass an empty object to open the modal for adding -->
                                                        Add
                                                    </a>
                                                @endif
                                                </div>
                                            <div class="card-body">
                                                @if (isset($exp_data) && !empty($exp_data))
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Company Name</h5>
                                                            </blockquote>
                                                            <p>{{ $exp_data['company_name'] ?? 'N/A' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Job Title</h5>
                                                            </blockquote>
                                                            <p>{{ $exp_data['job_title'] ?? 'N/A' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Date of Joining</h5>
                                                            </blockquote>
                                                            <p>{{ $exp_data['date_of_joining'] ?? 'N/A' }}</p>
                                                        </div>

                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Date of Relieving</h5>
                                                            </blockquote>
                                                            <p>{{ $exp_data['date_of_relieving'] ?? 'N/A' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Pincode</h5>
                                                            </blockquote>
                                                            <p>{{ $exp_data['pincode'] ?? 'N/A' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>State</h5>
                                                            </blockquote>
                                                            <p>{{ $exp_data['state_id'] ?? 'N/A' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>City</h5>
                                                            </blockquote>
                                                            <p>{{ $exp_data['city_id'] ?? 'N/A' }}</p>
                                                        </div>

                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Experience Document Uploaded
                                                                    {!! isset($exp_data['company_name']) && !empty($exp_data['company_name'])
                                                                        ? '<i class="las la-check text-success" style="font-size: 30px;"></i>'
                                                                        : '<i class="las la-times text-danger" style="font-size: 30px;"></i>' !!}
                                                                </h5>
                                                            </blockquote>

                                                            <div class="card-body image-thumb">
                                                                <div class="mb-4 text-center p-3 rounded iq-thumb">
                                                                    @if(isset($exp_data['company_name']) && !empty($exp_data['company_name']))
                                                                        <a href="{{ route('downloadExpFile', ['companyName' => $exp_data['company_name']]) }}" target="_blank">
                                                                            <img src="{{ $exp_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Experience Document" />
                                                                            <h5 class="mt-2">
                                                                                {{ 'exp_' . $exp_data['company_name'] }}
                                                                            </h5>
                                                                        </a>
                                                                    @else
                                                                        <img src="../assets/images/layouts/page-1/file.png" class="img-fluid" alt="No Document Icon" />
                                                                        <h5 class="mt-2">
                                                                            NOT SET
                                                                        </h5>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>



                                                    </div>
                                                @else
                                                    <p>No Experience details available.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div> <!-- End of previous exp  Card -->


                                    </div> <!-- End of ROW  -->






                                    </div> <!-- FIRST MAIN DIV CARD -->





                            <div class="tab-pane fade show" id="contact-three" role="tabpanel" aria-labelledby="contact-tab-three">
                                <div class="col-md-12 col-sm-12">
                                    <!-- Job Details Card -->
                                    <div class="card">
                                        <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                            <h2 class="font-weight-bold mb-0">Job Details</h2>
                                            <a href="#" 
                                            class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block" 
                                            data-toggle="modal" 
                                            data-target="#editJobModal" 
                                            onclick="setJobData({{ json_encode($job_data) }})">
                                            {{ isset($job_data) && !empty($job_data) ? 'Edit' : 'Add' }}
                                            </a>
                                        </div>
                                        <div class="card-body">
                                            @if(isset($job_data) && !empty($job_data))
                                                <!-- Job Basic Details -->
                                                <div class="row">
                                                    <div class="col-sm-4">
                                                        <h5>Employee ID</h5>
                                                        <p>{{ $job_data->employee_id ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Group Name</h5>
                                                        <p>{{ $job_data->company_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Entity Name</h5>
                                                        <p>{{ $job_data->entity_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Branch Name</h5>
                                                        <p>{{ $job_data->branch_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Employment Type</h5>
                                                        <p>{{ isset($job_data->employment_type) ? ucfirst(str_replace('_', ' ', $job_data->employment_type)) : 'Not Set' }}</p>
                                                        </div>
                                                    <div class="col-sm-4">
                                                        <blockquote class="blockquote">
                                                            <h5>Group Date of Joining</h5>
                                                        </blockquote>
                                                        <p>{{ isset($job_data->group_date_of_joining) ? \Carbon\Carbon::parse($job_data->group_date_of_joining)->format('d M Y') : 'Not Set' }}</p>
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <blockquote class="blockquote">
                                                            <h5>Entity Date of Joining</h5>
                                                        </blockquote>
                                                        <p>{{ isset($job_data->entity_date_of_joining) ? \Carbon\Carbon::parse($job_data->entity_date_of_joining)->format('d M Y') : 'Not Set' }}</p>
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <blockquote class="blockquote">
                                                            <h5>Position Start Date</h5>
                                                        </blockquote>
                                                        <p>{{ isset($job_data->position_start_date) ? \Carbon\Carbon::parse($job_data->position_start_date)->format('d M Y') : 'Not Set' }}</p>
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <blockquote class="blockquote">
                                                            <h5>Position End Date</h5>
                                                        </blockquote>
                                                        <p>{{ isset($job_data->position_end_date) ? \Carbon\Carbon::parse($job_data->position_end_date)->format('d M Y') : 'Not Set' }}</p>
                                                    </div>
                                                </div>

                                                <!-- Additional Job Details -->
                                                <div class="row mt-3">
                                                    <div class="col-sm-4">
                                                        <h5>Designation</h5>
                                                        <p>{{ $job_data->designation_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Working Location Code</h5>
                                                        <p>{{ $job_data->working_location_code ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Working Location Name</h5>
                                                        <p>{{ $job_data->working_location_name ?? 'Not Set' }}</p>
                                                    </div>
                                                </div>

                                                <!-- Working Location Details -->
                                                <div class="row mt-3">
                                                    <div class="col-sm-4">
                                                        <h5>Working Zone</h5>
                                                        <p>{{ $job_data->working_zone_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Working State</h5>
                                                        <p>{{ $job_data->working_state_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Working City</h5>
                                                        <p>{{ $job_data->working_city_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Department</h5>
                                                        <p>{{ $job_data->department_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Grade</h5>
                                                        <p>{{ $job_data->grade ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Band</h5>
                                                        <p>{{ $job_data->band ?? 'Not Set' }}</p>
                                                    </div>
                                                </div>

                                                <!-- Statutory Location Details -->
                                                <div class="row mt-3">
                                                    <div class="col-sm-4">
                                                        <h5>Business Unit</h5>
                                                        <p>{{ $job_data->business_unit ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Statutory State</h5>
                                                        <p>{{ $job_data->statutory_state_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Statutory City</h5>
                                                        <p>{{ $job_data->statutory_city_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Statutory Zone</h5>
                                                        <p>{{ $job_data->statutory_zone_name ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Statutory Location Code</h5>
                                                        <p>{{ $job_data->statutory_location_code ?? 'Not Set' }}</p>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <h5>Statutory Location Name</h5>
                                                        <p>{{ $job_data->statutory_location_name ?? 'Not Set' }}</p>
                                                    </div>
                                                </div>

                                              
                                            @else
                                                <p>No Job information available.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                    </div>

                </div>
