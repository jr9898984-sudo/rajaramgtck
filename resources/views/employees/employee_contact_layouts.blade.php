
<div class="row"> <!-- Parent Row for side by side cards -->
        <div class="col-md-6 col-sm-12"  style="margin-top: 20px ;"> <!-- Contact Details Card -->
            <div class="card">
                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">

                <strong >   <h2 >Contact Details</h2></strong>

                @if(isset($contact_data) && !empty($contact_data))
                        <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                        data-toggle="modal"
                        data-target="#editContactModal"
                        onclick="setContactData({{ json_encode($contact_data) }})">
                        Edit
                        </a>
                    @else
                        <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                        data-toggle="modal"
                        data-target="#editContactModal"
                        onclick="setContactData({})">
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


        @include('employees.contact_form_modal_pop_up')
