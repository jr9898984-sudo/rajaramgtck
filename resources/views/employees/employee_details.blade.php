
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
                                                <h4 class="card-title">Personal Details</h4>
                                                @if(isset($personal_data) && !empty($personal_data))
                                                <a href="#" class="card-link" 
                                                data-toggle="modal" 
                                                data-target="#editPersonalDetailsModal" 
                                                onclick="setPersonalData({{ json_encode($personal_data) }})">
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
                                                        <p class="text-muted">{{ isset($personal_data['title']) ? $personal_data['title'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>First Name*</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['first_name']) ? $personal_data['first_name'] : 'Not set' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Middle Name</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['middle_name']) ? $personal_data['middle_name'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Last Name*</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['last_name']) ? $personal_data['last_name'] : 'Not set' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Gender*</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['gender']) ? $personal_data['gender'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Father's Name*</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['father_name']) ? $personal_data['father_name'] : 'Not set' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Mother's Name*</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['mother_name']) ? $personal_data['mother_name'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Date of Birth*</h5>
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
                                                            <h5>Nationality*</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['nationality']) ? $personal_data['nationality'] : 'Not set' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Blood Group*</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['blood_group']) ? $personal_data['blood_group'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Marital Status*</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['marital_status']) ? $personal_data['marital_status'] : 'Not set' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Physical Handicapped*</h5>
                                                        </blockquote>
                                                        <p class="text-muted">{{ isset($personal_data['physical_handicapped']) ? $personal_data['physical_handicapped'] : 'Not set' }}</p>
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
                                                        @if(isset($contact_data) && !empty($contact_data))
                                                        <a href="#" class="card-link" 
                                                            data-toggle="modal" 
                                                            data-target="#editContactModal" 
                                                            onclick="setContactData({{ json_encode($contact_data) }})">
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
                                                    <h4 class="card-title">Bank Details</h4>
                                                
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
                                                                <p>{{ $payment_data['bank_account_number'] ?? 'N/A' }}</p>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <blockquote class="blockquote">
                                                                    <h5>IFSC Code</h5>
                                                                </blockquote>
                                                                <p>{{ $payment_data['ifsc_code'] ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>

                                                    @else
                                                        <p>No Bank information available.</p>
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
                    <h5 class="modal-title" id="editPersonalDetailsModalLabel">Edit Personal Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="height: 550px; overflow-y: auto;">
                    <form id="personalForm" method="POST" action="">
                        @csrf
                        <div class="row">
                                    <!-- Title -->
                                    <div class="form-group col-md-4">
                                        <label for="title">Title:</label>
                                        @php
                                            $titles = ['Mr', 'Ms', 'Mrs', 'Dr', 'Prof']; // Hardcoded array of titles
                                        @endphp
                                        <select class="form-control @error('title') is-invalid @enderror" id="title" name="title">
                                            <option value="">Select Title</option>
                                            @foreach($titles as $title_data)
                                                <option value="{{ $title_data }}" {{ old('title', $employeeData->title ?? '') == $title_data ? 'selected' : '' }}>
                                                    {{ $title_data }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <!-- First Name -->
                                    <div class="form-group col-md-4">
                                        <label for="first_name">First Name:</label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" placeholder="Enter First Name"
                                               value="{{ old('first_name', $employeeData->first_name ?? '') }}">
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Middle Name -->
                                    <div class="form-group col-md-4">
                                        <label for="middle_name">Middle Name:</label>
                                        <input type="text" class="form-control @error('middle_name') is-invalid @enderror" id="middle_name" name="middle_name" placeholder="Enter Middle Name"
                                               value="{{ old('middle_name', $employeeData->middle_name ?? '') }}">
                                        @error('middle_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-4">
                                        <label for="last_name">Last Name:</label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" placeholder="Enter Last Name"
                                               value="{{ old('last_name', $employeeData->last_name ?? '') }}">
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="date_of_birth">Date of Birth:</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth"
                                               value="{{ old('date_of_birth', $employeeData->date_of_birth ?? '') }}">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Place of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="place_of_birth">Place of Birth:</label>
                                        <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror" id="place_of_birth" name="place_of_birth" placeholder="Enter Place of Birth"
                                               value="{{ old('place_of_birth', $employeeData->place_of_birth ?? '') }}">
                                        @error('place_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-group col-md-4">
                                        <label for="gender">Gender:</label>
                                        @php
                                            $genders = ['male', 'female', 'other']; // Hardcoded array for gender
                                        @endphp
                                        <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender">
                                            <option value="">Select Gender</option>
                                            @foreach($genders as $gender)
                                                <option value="{{ $gender }}" {{ old('gender', $employeeData->gender ?? '') == $gender ? 'selected' : '' }}>
                                                    {{ ucfirst($gender) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Father Name -->
                                    <div class="form-group col-md-4">
                                        <label for="father_name">Father Name:</label>
                                        <input type="text" class="form-control @error('father_name') is-invalid @enderror" id="father_name" name="father_name" placeholder="Enter Father's Name"
                                               value="{{ old('father_name', $employeeData->father_name ?? '') }}">
                                        @error('father_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Mother Name -->
                                    <div class="form-group col-md-4">
                                        <label for="mother_name">Mother Name:</label>
                                        <input type="text" class="form-control @error('mother_name') is-invalid @enderror" id="mother_name" name="mother_name" placeholder="Enter Mother's Name"
                                               value="{{ old('mother_name', $employeeData->mother_name ?? '') }}">
                                        @error('mother_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-group col-md-4">
                                        <label for="marital_status">Marital Status:</label>
                                        @php
                                            $marital_statuses = ['single', 'married', 'divorced', 'widowed']; // Hardcoded array for marital status
                                        @endphp
                                        <select class="form-control @error('marital_status') is-invalid @enderror" id="marital_status" name="marital_status">
                                            <option value="">Select Status</option>
                                            @foreach($marital_statuses as $status)
                                                <option value="{{ $status }}" {{ old('marital_status', $employeeData->marital_status ?? '') == $status ? 'selected' : '' }}>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('marital_status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Nationality -->
                                    <div class="form-group col-md-4">
                                    <label for="nationality">Nationality:</label>
                                    <select class="form-control @error('nationality') is-invalid @enderror" id="nationality" name="nationality">
                                        <option value="">Select Nationality</option>
                                        @foreach ($nationalities as $nationality)
                                            <option value="{{ $nationality->nationality_name }}" 
                                                {{ old('nationality', $employeeData->nationality ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                                {{ $nationality->nationality_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('nationality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                    <!-- Blood Group -->
                                    <div class="form-group col-md-4">
                                        <label for="blood_group">Blood Group:</label>
                                        <select class="form-control @error('blood_group') is-invalid @enderror" id="blood_group" name="blood_group">
                                            <option value="">Select Blood Group</option>
                                            @foreach($bloodgroup as $group)
                                                <option value="{{ $group->blood_group_name }}" {{ old('blood_group', $employeeData->blood_group ?? '') == $group->blood_group_name ? 'selected' : '' }}>
                                                    {{ $group->blood_group_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('blood_group')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Physical Handicapped -->
                                    <div class="form-group col-md-4">
                                        <label for="physical_handicapped">Physical Handicapped:</label>
                                        @php
                                            $handicapped_options = ['yes', 'no']; // Hardcoded array for physical handicapped
                                        @endphp
                                        <select class="form-control @error('physical_handicapped') is-invalid @enderror" id="physical_handicapped" name="physical_handicapped">
                                            <option value="">Select Option</option>
                                            @foreach($handicapped_options as $option)
                                                <option value="{{ $option }}" {{ old('physical_handicapped', $employeeData->physical_handicapped ?? '') == $option ? 'selected' : '' }}>
                                                    {{ ucfirst($option) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('physical_handicapped')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>


                        <div class="form-group text-center">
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
                    <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="required" for="mobile_number">Mobile Number:</label>
                            <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" minlength="10" maxlength="10" pattern="[0-9]{10}" required value="{{ old('mobile_number', $contact_info->mobile_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="invalid-feedback">Please provide a valid 10-digit mobile number.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                            <input type="text" class="form-control @error('alternate_mobile_number') is-invalid @enderror" id="alternate_mobile_number" name="alternate_mobile_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Alternate Mobile Number" value="{{ old('alternate_mobile_number', $contact_info->alternate_mobile_number ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="invalid-feedback">Please provide a valid 10-digit alternate mobile number.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="official_email">Official Email ID:</label>
                            <input type="email" class="form-control @error('official_email') is-invalid @enderror" id="official_email" name="official_email" placeholder="Enter Official Email ID" required value="{{ old('official_email', $contact_info->official_email ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid official email address.</div>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="required" for="personal_email">Personal Email ID:</label>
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
                <h5 class="modal-title" id="editAddressModalLabel">Edit Address</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addressForm" method="POST" action="" novalidate>
                @csrf
                <div class="modal-body">
                    <!-- Present Address -->
                    <h5>Current Address</h5>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="current_country">Country</label>
                            <select class="form-control @error('nationality') is-invalid @enderror" id="nationality" name="nationality" required>
                                <option value="">Select Nationality</option>
                                @foreach ($nationalities as $nationality)
                                    <option value="{{ $nationality->nationality_name }}" 
                                        {{ old('nationality', $employeeData->nationality ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                        {{ $nationality->nationality_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror   
                        </div>

                        <div class="form-group col-md-6">
                            <label for="current_state">State</label>
                            <select class="form-control @error('current_address.state') is-invalid @enderror" id="current_state" name="current_address[state]" required>
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}" 
                                        {{ old('current_address.state', $employeeData->current_address['state'] ?? '') == $state->id ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('current_address.state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="current_city">City</label>
                            <select class="form-control @error('current_address.city') is-invalid @enderror" id="current_city" name="current_address[city]" required>
                                <option value="">Select City</option>
                                <!-- Cities will be populated based on selected state -->
                            </select>
                            @error('current_address.city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="current_zip_code">Postal Code</label>
                            <input type="text" class="form-control" id="current_zip_code" name="current_address[zip_code]" placeholder="Enter Postal Code" required>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="current_address_line1">Street Address</label>
                            <input type="text" class="form-control" id="current_address_line1" name="current_address[line1]" placeholder="Enter Street Address" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <!-- Checkbox to Copy Current Address to Permanent Address -->
                        <input type="checkbox" id="copyAddress" name="copyAddress">
                        <label for="copyAddress">Same as Current Address</label>
                    </div>

                    <!-- Permanent Address -->
                    <h5 class="mt-4">Permanent Address</h5>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="permanent_country">Country</label>
                            <input type="text" class="form-control" id="permanent_country" name="permanent_address[country]" placeholder="Enter Country" required>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="permanent_state">State</label>
                            <select class="form-control" id="permanent_state" name="permanent_address[state]" required>
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}">
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="permanent_city">City</label>
                            <select class="form-control" id="permanent_city" name="permanent_address[city]" required>
                                <option value="">Select City</option>
                                <!-- Cities will be populated based on selected permanent state -->
                            </select>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="permanent_zip_code">Postal Code</label>
                            <input type="text" class="form-control" id="permanent_zip_code" name="permanent_address[zip_code]" placeholder="Enter Postal Code" required>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="permanent_address_line1">Street Address</label>
                            <input type="text" class="form-control" id="permanent_address_line1" name="permanent_address[line1]" placeholder="Enter Street Address" required>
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


<!-- Modal for Editing Bank Information -->
<div class="modal fade" id="editPaymentModal" tabindex="-1" role="dialog" aria-labelledby="editPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPaymentModalLabel">Edit Bank Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="paymentForm" method="POST" action="" novalidate>
                @csrf
                <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">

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
                            <label for="bank_account_number">Bank Account Number</label>
                            <input type="text" class="form-control" id="bank_account_number" name="bank_account_number" placeholder="Enter Account Number" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="ifsc_code">IFSC Code</label>
                            <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" placeholder="Enter IFSC Code" required>
                        </div>
                       
                    </div>
                </div>
                <div class="form-group text-center">
            <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitpayemtBtn">Submit</button>
            <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
        </div>
            </form>
        </div>
    </div>
</div><!-- Modal for Editing Identity Information -->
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
                            <label for="identity_type"> Identity Type</label>
                            <select class="form-control" id="identity_type" name="identity_type" onchange="toggleDocumentUpload()" required>
                                <option value="">Select Identity Type</option>
                                <option value="aadhaar">Aadhaar</option>
                                <option value="pan">PAN</option>
                            </select>
                        </div>
                    </div>
                    <!-- Aadhaar Document Upload Section -->
                    <div class="form-row" id="aadhaar_section" style="display:none;">
                        <div class="form-group col-md-12">
                            <label for="aadhaar_file">Upload Aadhaar Document (PDF/DOC, Max: 2MB)</label>
                            <input type="file" class="form-control-file" id="aadhaar_file" name="aadhaar_file" accept=".pdf,.doc,.docx" onchange="validateFileSize(this, 2)">
                        </div>
                    </div>
                    <!-- PAN Document Upload Section -->
                    <div class="form-row" id="pan_section" style="display:none;">
                        <div class="form-group col-md-12">
                            <label for="pan_file">Upload PAN Document (PDF/DOC, Max: 2MB)</label>
                            <input type="file" class="form-control-file" id="pan_file" name="pan_file" accept=".pdf,.doc,.docx" onchange="validateFileSize(this, 2)">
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

// Function to set address data
function setAddressData(address = {}) {
    const addressFields = {
        current: {
            country: 'current_address[country]', // Assuming you want to set country with nationality
            state: 'current_address[state]',
            city: 'current_address[city]',
            zip_code: 'current_address[zip_code]',
            line1: 'current_address[line1]'
        },
        permanent: {
            country: 'permanent_address[country]',
            state: 'permanent_address[state]',
            city: 'permanent_address[city]',
            zip_code: 'permanent_address[zip_code]',
            line1: 'permanent_address[line1]'
        }
    };

    // Clear and populate current address fields
    if (address.current) {
        for (const [key, fieldName] of Object.entries(addressFields.current)) {
            const field = document.querySelector(`[name="${fieldName}"]`);
            if (field) {
                field.value = address.current[key] || ''; // Set field value
            }
        }
    }

    // Clear and populate permanent address fields
    if (address.permanent) {
        for (const [key, fieldName] of Object.entries(addressFields.permanent)) {
            const field = document.querySelector(`[name="${fieldName}"]`);
            if (field) {
                field.value = address.permanent[key] || ''; // Set field value
            }
        }
    }

    const modalTitle = document.getElementById('editAddressModalLabel');
    if (Object.keys(address).length > 0) {
        addressForm.action = `{{ url('store-address-info') }}/${address.emp_addr_id}`; // Change to your actual route
        document.getElementById('emp_addr_id').value = address.emp_addr_id; // Assuming you have this hidden input for address ID
        modalTitle.innerText = 'Edit Address Details';
    }
}

// Function to set payment data
function setPaymentData(paymentData = {}) {
    const paymentFields = [
        'bank_name',
        'account_holder_name',
        'bank_account_number',
        'ifsc_code',
    ];

    clearOrPopulateFields(paymentFields, paymentData);

    const modalTitle = document.getElementById('editPaymentModalLabel');
    const paymentForm = document.getElementById('paymentForm');
    const submitButton = document.getElementById('submitPaymentBtn'); // Ensure the ID is correct

    if (Object.keys(paymentData).length > 0) {
        paymentForm.action = `{{ url('store-bank-info') }}/${paymentData.bank_id}`;
        modalTitle.innerText = 'Edit Bank Information';
        submitButton.innerText = 'Update'; // Ensure this matches your intent
        document.getElementById('bank_id').value = paymentData.bank_id; // Assuming you have this hidden input for bank ID
    } else {
        paymentForm.action = "{{ url('store-bank-info') }}";
        modalTitle.innerText = 'Add Bank Information';
        submitButton.innerText = 'Submit';
        document.getElementById('bank_id').value = ''; // Ensure this corresponds to the bank ID
    }
}


// Copy address functionality
$("#copyAddress").change(function () {
    if ($(this).is(":checked")) {
        // Set permanent address fields with current address values
        $("#permanent_country").val($("#current_country").val());
        $("#permanent_state").val($("#current_state").val()).change(); // Trigger change to load cities
        $("#permanent_city").val($("#current_city").val());
        $("#permanent_zip_code").val($("#current_zip_code").val());
        $("#permanent_address_line1").val($("#current_address_line1").val());
    } else {
        // Clear permanent address fields if unchecked
        $("#permanent_country").val('');
        $("#permanent_state").val('').change();
        $("#permanent_city").empty().append('<option value="">Select City</option>');
        $("#permanent_zip_code").val('');
        $("#permanent_address_line1").val('');
    }
});




// Function to set identity data
function setIdentityData(identityData = {}) {



    const modalTitle = document.getElementById('editIdentityModalLabel');
    const identityForm = document.getElementById('identityForm');
    const submitButton = document.getElementById('submitIdentityBtn'); // Ensure the ID is correct

    // Set modal title and action based on whether identityData is provided
    if (Object.keys(identityData).length > 0) {
        identityForm.action = `{{ url('store-identity-info') }}/${identityData.idef_id}`; // Update action URL as needed
        modalTitle.innerText = 'Edit Identity Details';
        submitButton.innerText = 'Update'; // Set button text to 'Update'
        document.getElementById('idef_id').value = identityData.idef_id; // Hidden input for identity ID
    } else {
        identityForm.action = "{{ url('store-identity-info') }}"; // URL for adding identity info
        modalTitle.innerText = 'Add Identity Details';
        submitButton.innerText = 'Submit'; // Set button text to 'Submit'
        document.getElementById('idef_id').value = ''; // Clear hidden input
    }

    // Handle identity type if provided
    if (identityData.identity_type) {
        const identityTypeSelect = document.getElementById('identity_type'); // Ensure this ID matches your HTML
        identityTypeSelect.value = identityData.identity_type; // Set selected identity type
    }
}




function toggleDocumentUpload() {
    const identityType = document.getElementById('identity_type').value;
    
    // Hide all sections
    document.getElementById('aadhaar_section').style.display = 'none';
    document.getElementById('pan_section').style.display = 'none';

    // Show the selected section
    if (identityType === 'aadhaar') {
        document.getElementById('aadhaar_section').style.display = 'block'; // Use 'block' to make it a block element
    } else if (identityType === 'pan') {
        document.getElementById('pan_section').style.display = 'block'; // Use 'block' to make it a block element
    }
}




</script>
