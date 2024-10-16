
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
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
                                                    <h4 class="card-title">Personal Details</h4>
                                                    @if(null !== session('personal_data') && !empty(session('personal_data')))
                                                    <a href="#" class="card-link" 
                                                    data-toggle="modal" 
                                                    data-target="#editPersonalDetailsModal" 
                                                    onclick="setPersonalData({{ json_encode(session('personal_data')) }})">
                                                        Edit  
                                                    </a>
                                                    @else
                                                    <a href="#" class="card-link" 
                                                    data-toggle="modal" 
                                                    data-target="#editPersonalDetailsModal" 
                                                    onclick="setPersonalData({})"> <!-- Empty object for adding -->
                                                        Add
                                                    </a>
                                                    @endif
     
                                               </div>

                                                <div class="card-body">
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Title</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.title', 'Not set') }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>First Name*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.first_name', 'Not set') }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Middle Name</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.middle_name', 'Not set') }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Last Name*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.last_name', 'Not set') }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Gender*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.gender', 'Not set') }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Father's Name*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.father_name', 'Not set') }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Mother's Name*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.mother_name', 'Not set') }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Date of Birth*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.date_of_birth', 'Not set') }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Place of Birth</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.place_of_birth', 'Not set') }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Nationality*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.nationality', 'Not set') }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Blood Group*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.blood_group', 'Not set') }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Marital Status*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ session('personal_data.marital_status', 'Not set') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        
                                    <div class="row"> <!-- Parent Row for side by side cards -->
                                            <div class="col-md-6 col-sm-12"> <!-- Contact Details Card -->
                                                <div class="card">
                                                    <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                        <h4 class="card-title">Contact Details</h4>
                                                        @if(null !== session('contact_data') && !empty(session('contact_data')))
                                                        <a href="#" class="card-link" 
                                                            data-toggle="modal" 
                                                            data-target="#editContactModal" 
                                                            onclick="setContactData({{ json_encode(session('contact_data')) }})">
                                                                Edit  
                                                            </a>
                                                        @else
                                                            <a href="#" class="card-link" 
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
                                                        <h4 class="card-title">Address Details</h4>
                                                        @php
                                                            $address_data = session('address_data', []);
                                                        @endphp
                                                        <a href="#" class="card-link" 
                                                            data-toggle="modal" 
                                                            data-target="#editAddressModal" 
                                                            onclick="setAddressData({{ json_encode($address_data) }})">
                                                            {{ isset($address_data) && !empty($address_data) ? 'Edit' : 'Add' }}
                                                        </a>
                                                    </div>
                                                    <div class="card-body">
                                                        @if(isset($address_data) && !empty($address_data))
                                                            <!-- Present Address -->
                                                            <h5>Present Address</h5>
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>Street Address</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['present_street'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>City</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['present_city'] ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-2">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>State</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['present_state'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>Postal Code</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['present_postal_code'] ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            <!-- Permanent Address -->
                                                            <h5 class="mt-4">Permanent Address</h5>
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>Street Address</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['permanent_street'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>City</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['permanent_city'] ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-2">
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>State</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['permanent_state'] ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <blockquote class="blockquote">
                                                                        <h6>Postal Code</h6>
                                                                    </blockquote>
                                                                    <p>{{ $address_data['permanent_postal_code'] ?? 'N/A' }}</p>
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
                                                    <h4 class="card-title">Payment Information</h4>
                                                    @php
                                                        $payment_data = session('payment_data', []);
                                                    @endphp
                                                    <a href="#" class="card-link" 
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
                                                                <p>{{ $payment_data['account_number'] ?? 'N/A' }}</p>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                    <h5>IFSC Code</h5>
                                                                </blockquote>
                                                                <p>{{ $payment_data['ifsc_code'] ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-2">
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                    <h5>Payment Mode</h5>
                                                                </blockquote>
                                                                <p>{{ $payment_data['payment_mode'] ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <p>No payment information available.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div> <!-- End of Payment Information Card -->

                                            <div class="col-md-6 col-sm-12"> <!-- Identity Information Card -->
                                            <div class="card">
                                                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                    <h4 class="card-title">Identity Information</h4>
                                                    @php
                                                        $identity_data = session('identity_data', []);
                                                    @endphp
                                                    <a href="#" class="card-link" 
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
                                                                <p>{{ $identity_data['aadhaar_number'] ?? 'N/A' }}</p>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                    <h5>PAN Number</h5>
                                                                </blockquote>
                                                                <p>{{ $identity_data['pan_number'] ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-2">
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                    <h5>Passport Number</h5>
                                                                </blockquote>
                                                                <p>{{ $identity_data['passport_number'] ?? 'N/A' }}</p>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                    <h5>Driving License</h5>
                                                                </blockquote>
                                                                <p>{{ $identity_data['driving_license'] ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <p>No identity information available.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div> <!-- End of Identity Information Card -->

                                        </div> <!-- End of Identity Information Card -->
                                            
                              </div><!--section 1 end---->
                        
                             <div class="tab-pane fade  show" id="contact-three" role="tabpanel" aria-labelledby="contact-tab-three">
                                  <div class="col-md-6 col-sm-12"> <!-- Job Details Card -->
                                        <div class="card">
                                            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                <h4 class="card-title">Job Details</h4>
                                                <a href="#" class="card-link">Edit</a>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Entity / Company Name</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->company_entity_name : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Business Unit</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->business_unit : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Department</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->department : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Sub Department</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->sub_department : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Function</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->function : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Sub Function</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->sub_function : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Zone</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->zone : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Grade</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->grade : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Band</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->brand : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Designation</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->designation : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Reporting Manager Name</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->reporting_manager_name : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Work Location</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->work_location : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Statutory State</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->statutory_state : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Statutory City</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->statutory_city : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Statutory Location Code</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->statutorylocation_code : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Employee Status</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->employee_status : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Employment Type</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->employment_type : 'N/A' }}</p>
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
    </div>              


<!-- Edit Modal -->
<div class="modal fade" id="editPersonalDetailsModal" tabindex="-1" aria-labelledby="editPersonalDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="editPersonalDetailsModalLabel">Edit Personal Details</h5> <!-- Title will change dynamically -->
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="height: 650px; overflow-y: auto;"> <!-- Changed overflow to auto -->
                <form id="editPersonalDetailsForm" method="POST" action="{{ isset($personal_data) ? route('personal-detail', $personal_data->emp_per_id) : '#' }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Title -->
                        <div class="form-group col-md-6">
                            <label for="title">Title</label>
                            <select class="form-control" id="title" name="title">
                                <option value="" disabled {{ !isset($personal_data->title) ? 'selected' : '' }}>Select Title</option>
                                <option value="Mr" {{ isset($personal_data->title) && $personal_data->title == 'Mr' ? 'selected' : '' }}>Mr</option>
                                <option value="Ms" {{ isset($personal_data->title) && $personal_data->title == 'Ms' ? 'selected' : '' }}>Ms</option>
                                <option value="Mrs" {{ isset($personal_data->title) && $personal_data->title == 'Mrs' ? 'selected' : '' }}>Mrs</option>
                                <option value="Dr" {{ isset($personal_data->title) && $personal_data->title == 'Dr' ? 'selected' : '' }}>Dr</option>
                                <option value="Prof" {{ isset($personal_data->title) && $personal_data->title == 'Prof' ? 'selected' : '' }}>Prof</option>
                                <!-- Add more titles as needed -->
                            </select>
                        </div>

                        <!-- First Name -->
                        <div class="form-group col-md-6">
                            <label for="first_name">First Name*</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ isset($personal_data->first_name) ? $personal_data->first_name : '' }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Middle Name -->
                        <div class="form-group col-md-6">
                            <label for="middle_name">Middle Name</label>
                            <input type="text" class="form-control" id="middle_name" name="middle_name" value="{{ isset($personal_data->middle_name) ? $personal_data->middle_name : '' }}">
                        </div>

                        <!-- Last Name -->
                        <div class="form-group col-md-6">
                            <label for="last_name">Last Name*</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ isset($personal_data->last_name) ? $personal_data->last_name : '' }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Gender -->
                        <div class="form-group col-md-6">
                            <label for="gender">Gender*</label>
                            <select class="form-control" id="gender" name="gender" required>
                                <option value="male" {{ isset($personal_data->gender) && $personal_data->gender == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ isset($personal_data->gender) && $personal_data->gender == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ isset($personal_data->gender) && $personal_data->gender == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <!-- Father's Name -->
                        <div class="form-group col-md-6">
                            <label for="father_name">Father's Name*</label>
                            <input type="text" class="form-control" id="father_name" name="father_name" value="{{ isset($personal_data->father_name) ? $personal_data->father_name : '' }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Mother's Name -->
                        <div class="form-group col-md-6">
                            <label for="mother_name">Mother's Name*</label>
                            <input type="text" class="form-control" id="mother_name" name="mother_name" value="{{ isset($personal_data->mother_name) ? $personal_data->mother_name : '' }}" required>
                        </div>

                        <!-- Date of Birth -->
                        <div class="form-group col-md-6">
                            <label for="date_of_birth">Date of Birth*</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ isset($personal_data->date_of_birth) ? $personal_data->date_of_birth : '' }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Place of Birth -->
                        <div class="form-group col-md-6">
                            <label for="place_of_birth">Place of Birth</label>
                            <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" value="{{ isset($personal_data->place_of_birth) ? $personal_data->place_of_birth : '' }}">
                        </div>

                        <!-- Nationality -->
                        <div class="form-group col-md-6">
                            <label for="nationality">Nationality*</label>
                            <input type="text" class="form-control" id="nationality" name="nationality" value="{{ isset($personal_data->nationality) ? $personal_data->nationality : '' }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Blood Group -->
                        <div class="form-group col-md-6">
                            <label for="blood_group">Blood Group</label>
                            <input type="text" class="form-control" id="blood_group" name="blood_group" value="{{ isset($personal_data->blood_group) ? $personal_data->blood_group : '' }}">
                        </div>

                        <!-- Marital Status -->
                        <div class="form-group col-md-6">
                            <label for="marital_status">Marital Status*</label>
                            <select class="form-control" id="marital_status" name="marital_status" required>
                                <option value="single" {{ isset($personal_data->marital_status) && $personal_data->marital_status == 'single' ? 'selected' : '' }}>Single</option>
                                <option value="married" {{ isset($personal_data->marital_status) && $personal_data->marital_status == 'married' ? 'selected' : '' }}>Married</option>
                                <option value="divorced" {{ isset($personal_data->marital_status) && $personal_data->marital_status == 'divorced' ? 'selected' : '' }}>Divorced</option>
                                <option value="widowed" {{ isset($personal_data->marital_status) && $personal_data->marital_status == 'widowed' ? 'selected' : '' }}>Widowed</option>
                            </select>
                        </div>
                    </div>

                    <!-- Buttons Container -->
                    <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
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
        <form action="{{ url('/store-contact-info') }}" method="post" id="contactForm" novalidate>
            @csrf
            <input type="hidden" name="per_id" value="{{ session('personal_data') ? session('personal_data.emp_per_id') : '' }}">

            <div class="row">
        

            <div class="form-group col-md-6">
                <label class="required" for="mobile_number">Mobile Number:</label>
                <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" minlength="10" maxlength="10" pattern="[0-9]{10}" required value="{{ old('mobile_number', $contact_info->mobile_number ?? '') }}"require>
                <div class="invalid-feedback">Please provide a valid 10-digit mobile number.</div>
            </div>

            <div class="form-group col-md-6">
                <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                <input type="text" class="form-control @error('alternate_mobile_number') is-invalid @enderror" id="alternate_mobile_number" name="alternate_mobile_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Alternate Mobile Number" value="{{ old('alternate_mobile_number', $contact_info->alternate_mobile_number ?? '') }}"require>
                <div class="invalid-feedback">Please provide a valid 10-digit alternate mobile number.</div>
            </div>

            <div class="form-group col-md-6">
                <label class="required" for="official_email">Official Email ID:</label>
                <input type="email" class="form-control @error('official_email') is-invalid @enderror" id="official_email" name="official_email" placeholder="Enter Official Email ID" required value="{{ old('official_email', $contact_info->official_email ?? '') }}"require>
                <div class="invalid-feedback">Please provide a valid official email address.</div>
            </div>

            <div class="form-group col-md-6">
                <label class="required" for="personal_email">Personal Email ID:</label>
                <input type="email" class="form-control @error('personal_email') is-invalid @enderror" id="personal_email" name="personal_email" placeholder="Enter Personal Email ID" required value="{{ old('personal_email', $contact_info->personal_email ?? '') }}"require>
                <div class="invalid-feedback">Please provide a valid personal email address.</div>
            </div>

            <div class="form-group col-md-6">
                <label for="work_phone_number">Work Phone Number:</label>
                <input type="text" class="form-control @error('work_phone_number') is-invalid @enderror" id="work_phone_number" name="work_phone_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Work Phone Number" value="{{ old('work_phone_number', $contact_info->work_phone_number ?? '') }}">
                <div class="invalid-feedback">Please provide a valid 10-digit work phone number.</div>
            </div>
        </div>

        <!-- Button Group for Contact Details -->
        <div class="form-group text-center">
            <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitContactBtn">Submit</button>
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
                <h5 class="modal-title" id="editAddressModalLabel">Edit Address</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addressForm" method="POST" action=""  novalidate>
                @csrf
                <div class="modal-body">
                    <!-- Present Address -->
                    <h5>Present Address</h5>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="present_street">Street Address</label>
                            <input type="text" class="form-control" id="present_street" name="present_address[street]" placeholder="Enter Street Address" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="present_city">City</label>
                            <input type="text" class="form-control" id="present_city" name="present_address[city]" placeholder="Enter City" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="present_state">State</label>
                            <input type="text" class="form-control" id="present_state" name="present_address[state]" placeholder="Enter State" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="present_postal_code">Postal Code</label>
                            <input type="text" class="form-control" id="present_postal_code" name="present_address[postal_code]" placeholder="Enter Postal Code" required>
                        </div>
                    </div>

                    <!-- Permanent Address -->
                    <h5 class="mt-4">Permanent Address</h5>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="permanent_street">Street Address</label>
                            <input type="text" class="form-control" id="permanent_street" name="permanent_address[street]" placeholder="Enter Street Address" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="permanent_city">City</label>
                            <input type="text" class="form-control" id="permanent_city" name="permanent_address[city]" placeholder="Enter City" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="permanent_state">State</label>
                            <input type="text" class="form-control" id="permanent_state" name="permanent_address[state]" placeholder="Enter State" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="permanent_postal_code">Postal Code</label>
                            <input type="text" class="form-control" id="permanent_postal_code" name="permanent_address[postal_code]" placeholder="Enter Postal Code" required>
                        </div>
                    </div>
                </div>
                <div class="form-group text-center">
            <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitContactBtn">Submit</button>
            <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
        </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal for Editing Payment Information -->
<div class="modal fade" id="editPaymentModal" tabindex="-1" role="dialog" aria-labelledby="editPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPaymentModalLabel">Edit Payment Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="paymentForm" method="POST" action="" novalidate>
                @csrf
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="bank_name">Bank Name</label>
                            <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Enter Bank Name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="account_holder_name">Account Holder Name</label>
                            <input type="text" class="form-control" id="account_holder_name" name="account_holder_name" placeholder="Enter Account Holder Name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="account_number">Bank Account Number</label>
                            <input type="text" class="form-control" id="account_number" name="account_number" placeholder="Enter Account Number" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="ifsc_code">IFSC Code</label>
                            <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" placeholder="Enter IFSC Code" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="payment_mode">Payment Mode</label>
                            <input type="text" class="form-control" id="payment_mode" name="payment_mode" placeholder="Enter Payment Mode" required>
                        </div>
                    </div>
                </div>
                <div class="form-group text-center">
            <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitContactBtn">Submit</button>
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
                <h5 class="modal-title" id="editIdentityModalLabel">Edit Identity Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="identityForm" method="POST" action="" novalidate>
                @csrf
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="aadhaar_number">Aadhaar Number</label>
                            <input type="text" class="form-control" id="aadhaar_number" name="aadhaar_number" placeholder="Enter Aadhaar Number" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pan_number">PAN Number</label>
                            <input type="text" class="form-control" id="pan_number" name="pan_number" placeholder="Enter PAN Number" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="passport_number">Passport Number</label>
                            <input type="text" class="form-control" id="passport_number" name="passport_number" placeholder="Enter Passport Number" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="driving_license">Driving License</label>
                            <input type="text" class="form-control" id="driving_license" name="driving_license" placeholder="Enter Driving License Number" required>
                        </div>
                    </div>
                </div>
                <div class="form-group text-center">
            <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitContactBtn">Submit</button>
            <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
        </div>
            </form>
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
            alert("Please fill out all required fields correctly."); // Optional: alert the user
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

const identityForm = document.getElementById('identityForm');
handleFormSubmit(identityForm);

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
    const contactForm = document.getElementById('contactForm');

    if (Object.keys(contact).length > 0) {
        contactForm.action = `{{ url('contact') }}/${contact.con_id}`;
        modalTitle.innerText = 'Edit Contact Information';
        document.getElementById('con_id').value = contact.con_id;
    } else {
        contactForm.action = "{{ url('store-contact-info') }}";
        modalTitle.innerText = 'Add Contact Information';
        document.getElementById('con_id').value = '';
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
        'marital_status'
    ];

    clearOrPopulateFields(personalFields, personal);

    const modalTitle = document.getElementById('editPersonalModalLabel');
    const personalForm = document.getElementById('personalForm');

    if (Object.keys(personal).length > 0) {
        personalForm.action = `{{ url('personal') }}/${personal.per_id}`;
        document.getElementById('per_id').value = personal.per_id;
        modalTitle.innerText = 'Edit Personal Details';
    } else {
        personalForm.action = "{{ url('personal') }}";
        document.getElementById('per_id').value = '';
        modalTitle.innerText = 'Add Personal Details';
    }
}

// Function to set address data
function setAddressData(addressData = {}, isEditing = false) {
    // Set present address
    clearOrPopulateFields([
        'present_street',
        'present_city',
        'present_state',
        'present_postal_code',
        'permanent_street',
        'permanent_city',
        'permanent_state',
        'permanent_postal_code'
    ], {
        ...addressData.present_address,
        ...addressData.permanent_address
    });

    // Set modal title based on whether it's editing or adding
    const modalTitle = document.getElementById('editAddressModalLabel');
    modalTitle.innerText = isEditing ? 'Edit Address Details' : 'Add Address Details';
}

// Function to set payment data
function setPaymentData(paymentData = {}, isEditing = false) {
    clearOrPopulateFields([
        'bank_name',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'payment_mode'
    ], paymentData);

    // Set modal title based on whether it's editing or adding
    const modalTitle = document.getElementById('editPaymentModalLabel');
    modalTitle.innerText = isEditing ? 'Edit Payment Details' : 'Add Payment Details';
}

// Function to set identity data
function setIdentityData(identityData = {}, isEditing = false) {
    clearOrPopulateFields([
        'aadhaar_number',
        'pan_number',
        'passport_number',
        'driving_license'
    ], identityData);

    // Set modal title based on whether it's editing or adding
    const modalTitle = document.getElementById('editIdentityModalLabel');
    modalTitle.innerText = isEditing ? 'Edit Identity Details' : 'Add Identity Details';
}
</script>
