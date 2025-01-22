
<div class="col-md-6 col-sm-12"  style="margin-top: 20px ;"> <!-- Address Details Card -->
            <div class="card">
                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                <strong >   <h2 >Address Details</h2></strong>

                <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                    data-toggle="modal"
                    data-target="#editAddressModal">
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
        
<!-- Add these in the <head> section or before closing </body> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
