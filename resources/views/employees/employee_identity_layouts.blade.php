






<div class="col-md-6 col-sm-12"  style="margin-top: 20px ;"> <!-- Identity Information Card -->
    <div class="card">
        <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
            <strong><h2>Identity Information</h2></strong>
            <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
               data-toggle="modal"
               data-target="#editIdentityModal">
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
                                             style="width: 80px; height: 80px;" <!-- Adjusted size -->
                                            
                                        <h5 class="mt-2">
                                            {{ 'aadhaar_' . $identity_data['aadhaar_card_number'] }}
                                        </h5>
                                    </a>
                                @else
                                    <img src="../assets/images/layouts/page-1/file.png"
                                         style="width: 80px; height: 80px;" 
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
                                        <img src="{{ $pan_image_path ?? '../assets/images/layouts/page-7/default.png' }}"
                                             style="width: 80px; height: 80px;" <!-- Adjusted size -->
                                            
                                        <h5 class="mt-2">
                                            {{ 'pan_' . $identity_data['pan_card_number'] }}
                                        </h5>
                                    </a>
                                @else
                                    <img src="../assets/images/layouts/page-1/file.png"
                                         style="width: 80px; height: 80px;" <!-- Adjusted size -->
                                         alt="No Document Icon" />
                                    <h5 class="mt-2">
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