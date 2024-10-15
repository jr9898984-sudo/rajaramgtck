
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
                            <div class="new-user-info">
                                <div class="row">
                                    <div class="col-sm-12 col-lg-12"> <!-- Adjusted column size -->
                                    <ul class="nav nav-tabs w-100" id="myTab-three" role="tablist">
                                            <li class="nav-item flex-fill">
                                                <a class="nav-link active" id="profile-tab-three" data-toggle="tab" href="#profile-three" role="tab" aria-controls="profile" aria-selected="true">Profile</a>
                                            </li>
                                            <li class="nav-item flex-fill">
                                                <a class="nav-link" id="contact-tab-three" data-toggle="tab" href="#contact-three" role="tab" aria-controls="contact" aria-selected="false">Job</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent-4">
                                                <!-- Profile Tab Content -->
<!-- 
                                    <div class="tab-pane fade active show" id="home-three" role="tabpanel" aria-labelledby="home-tab-three">
                                    <p>1</p>
                                    </div> -->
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
                                    </div>

                                    <div class="row"> <!-- Parent Row for side by side cards -->
                                            <div class="col-md-6 col-sm-12"> <!-- Contact Details Card -->
                                                <div class="card">
                                                    <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                        <h4 class="card-title">Contact Details</h4>
                                                        @php
                                                            $contact_data = session('contact_data', []);
                                                        @endphp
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
                                                <a href="#" class="card-link">Edit</a>
                                            </div>
                                            <div class="card-body">
                                                <!-- Present Address -->
                                                <h5>Present Address</h5>
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>Street Address</h6>
                                                        </blockquote>
                                                        <p>{{ '123 Main St, Apt 4B' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>City</h6>
                                                        </blockquote>
                                                        <p>{{ 'New York' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>State</h6>
                                                        </blockquote>
                                                        <p>{{ 'NY' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>Postal Code</h6>
                                                        </blockquote>
                                                        <p>{{ '10001' }}</p>
                                                    </div>
                                                </div>
                                                <!-- Permanent Address -->
                                                <h5 class="mt-4">Permanent Address</h5>
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>Street Address</h6>
                                                        </blockquote>
                                                        <p>{{ '456 Elm St' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>City</h6>
                                                        </blockquote>
                                                        <p>{{ 'Los Angeles' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>State</h6>
                                                        </blockquote>
                                                        <p>{{ 'CA' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>Postal Code</h6>
                                                        </blockquote>
                                                        <p>{{ '90001' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row"> <!-- Start of row for layout -->
                                        <div class="col-md-6 col-sm-12"> <!-- Payment Information Card -->
                                            <div class="card">
                                                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                    <h4 class="card-title">Payment Information</h4>
                                                    <a href="#" class="card-link">Edit</a>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Bank Name</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->bank_name : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'ABC Bank' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Account Holder Name </h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->account_holder_name : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'John Doe' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Bank Account Number </h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->account_number : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ '123456789012' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>IFSC Code </h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->ifsc_code : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'ABC1234567' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Payment Mode</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->payment_mode : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'Bank Transfer' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- End of Payment Information Card -->

                                        <div class="col-md-6 col-sm-12"> <!-- Identity Information Card -->
                                            <div class="card">
                                                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                    <h4 class="card-title">Identity Information</h4>
                                                    <a href="#" class="card-link">Edit</a>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Aadhaar Number</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->aadhaar_number : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ '1234-5678-9012' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>PAN Number</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->pan_number : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'ABCDE1234F' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Passport Number</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->passport_number : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'P1234567' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Driving License</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->driving_license : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'DL-123456789012' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- End of Identity Information Card -->
                                        </div> <!-- End of Identity Information Card -->

                                </div><!---main---->
                                    <div class="tab-pane fade" id="contact-three" role="tabpanel" aria-labelledby="contact-tab-three">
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
        </div>
    </div>
</div>
<!-- Edit Modal -->
<div class="modal fade" id="editPersonalDetailsModal" tabindex="-1" aria-labelledby="editPersonalDetailsLabel" aria-hidden="true">
    <div class="modal-dialog">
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
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div><!-- Modal for adding/editing contact information -->
<div class="modal fade" id="editContactModal" tabindex="-1" role="dialog" aria-labelledby="editContactModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editContactModalLabel">Edit Contact Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('/store-contact-info') }}" method="post" id="detailsForm" novalidate>
                    @csrf
                    @if(session('personal_data'))
                        <input type="hidden" name="per_id" value="{{ session('personal_data.emp_per_id') }}">
                    @else
                        <input type="hidden" name="per_id" value="">
                    @endif

                    <div class="row">
                        <div class="form-group col-md-12">
                            <label class="required" for="mobile_number">Mobile Number:</label>
                            <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" minlength="10" maxlength="10" pattern="[0-9]{10}" required
                                value="{{ old('mobile_number', $contact_info->mobile_number ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid 10-digit mobile number.</div>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                            <input type="text" class="form-control @error('alternate_mobile_number') is-invalid @enderror" id="alternate_mobile_number" name="alternate_mobile_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Alternate Mobile Number"
                                value="{{ old('alternate_mobile_number', $contact_info->alternate_mobile_number ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid 10-digit alternate mobile number.</div>
                        </div>

                        <div class="form-group col-md-12">
                            <label class="required" for="official_email">Official Email ID:</label>
                            <input type="email" class="form-control @error('official_email') is-invalid @enderror" id="official_email" name="official_email" placeholder="Enter Official Email ID" required
                                value="{{ old('official_email', $contact_info->official_email ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid official email address.</div>
                        </div>

                        <div class="form-group col-md-12">
                            <label class="required" for="personal_email">Personal Email ID:</label>
                            <input type="email" class="form-control @error('personal_email') is-invalid @enderror" id="personal_email" name="personal_email" placeholder="Enter Personal Email ID" required
                                value="{{ old('personal_email', $contact_info->personal_email ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid personal email address.</div>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="work_phone_number">Work Phone Number:</label>
                            <input type="text" class="form-control @error('work_phone_number') is-invalid @enderror" id="work_phone_number" name="work_phone_number" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="Enter Work Phone Number"
                                value="{{ old('work_phone_number', $contact_info->work_phone_number ?? '') }}">
                            <div class="invalid-feedback">Please provide a valid 10-digit work phone number.</div>
                        </div>
                    </div>

                    <!-- Button Group for Contact Details -->
                    <div class="form-group text-center">

                        <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitContactBtn">Submit</button>
                        <button type="button" class="btn btn-danger mt-2 "data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<!-- JavaScript Function -->
<script>// Utility function to clear or populate form fields
function clearOrPopulateFields(fields, data = {}) {
    fields.forEach(field => {
        document.getElementById(field).value = data[field] || '';
    });
}

function setContactData(contact = {}) {
    const contactFields = ['mobile_number', 'alternate_mobile_number', 'official_email', 'personal_email', 'work_phone_number'];
    
    // Clear or populate fields
    clearOrPopulateFields(contactFields, contact);

    if (Object.keys(contact).length > 0) {
        document.getElementById('contactForm').action = "{{ url('contact') }}/" + contact.con_id;
        document.getElementById('con_id').value = contact.con_id; // Set the contact ID
        document.getElementById('editContactModalLabel').innerText = 'Edit Contact Information';
    } else {
        document.getElementById('contactForm').action = "{{ url('store-contact-info') }}"; // Default add action
        document.getElementById('con_id').value = ''; // Clear con_id for adding
        document.getElementById('editContactModalLabel').innerText = 'Add Contact Information';
    }
}

function setPersonalData(personal = {}) {
    const personalFields = ['title', 'first_name', 'middle_name', 'last_name', 'gender', 'father_name', 'mother_name', 'date_of_birth', 'place_of_birth', 'nationality', 'blood_group', 'marital_status'];
    
    // Clear or populate fields
    clearOrPopulateFields(personalFields, personal);

    if (Object.keys(personal).length > 0) {
        document.getElementById('personalForm').action = "{{ url('personal') }}/" + personal.per_id;
        document.getElementById('per_id').value = personal.per_id; // Set the personal ID
        document.getElementById('editPersonalDetailsModalLabel').innerText = 'Edit Personal Details';
    } else {
        document.getElementById('personalForm').action = "{{ url('personal') }}"; // Default add action
        document.getElementById('per_id').value = ''; // Clear per_id for adding
        document.getElementById('editPersonalDetailsModalLabel').innerText = 'Add Personal Details';
    }
}

</script>

