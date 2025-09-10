
<div class="col-md-6 col-sm-12"  style="margin-top: 20px ;"> <!-- Identity Information Card -->
    <div class="card">
        <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
            <strong><h2>Identity Information</h2></strong>
            <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
               data-bs-toggle="modal"
               data-bs-target="#editIdentityModal">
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
                @php
                $documents = [
                    'aadhaar' => [
                        'label' => 'Aadhaar Card Document Uploaded',
                        'specialFields' => [
                            'aadhaar' => [
                                'label' => 'Aadhaar Number',
                                'field' => 'aadhaar_card_number',
                                'file_label' => 'AADHAAR FILE',
                            ],
                        ],
                    ],
                    'pan' => [
                        'label' => 'PAN Card Document Uploaded',
                        'specialFields' => [
                            'pan' => [
                                'label' => 'Pan Number',
                                'field' => 'pan_card_number',
                                'file_label' => 'PAN FILE',
                            ],
                        ],
                    ],
                ];
                $defaultImage = asset('assets/images/layouts/page-7/nofiles.png');
            @endphp

            <div class="row mt-2">
                @foreach ($documents as $docKey => $doc)
                    <div class="col-sm-6">
                        <blockquote class="blockquote">
                            <h5>
                                {{ $doc['label'] }}
                            </h5>
                        </blockquote>
                        <div class="card-body image-thumb">
                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                @foreach ($doc['specialFields'] as $fileKey => $field)
                                    @php
                                        $fieldValue = isset($identity_data) && !empty($identity_data->{$field['field']}) ? $identity_data->{$field['field']} : '';
                                        $fileData = $latestPanFiles[$fileKey] ?? null;
                                        $fileUrl = $fileData['url'] ?? null;
                                        $imagePath = $fileData['imageurlpath'] ?? null;
                                        $fileName = $fileUrl ? $field['file_label'] : 'No ' . $field['file_label'];
                                    @endphp
                                    @if ($fileUrl)
                                        <div onclick="getS3FileUrl('{{ $fileUrl }}')">
                                            @if ($imagePath)
                                                <img src="{{ $imagePath }}" class="img-fluid" alt="{{ $field['file_label'] }}" style="width: 50px; height: 50px; padding-left: 5px;">
                                                <h6>{{ $field['file_label'] }}</h6>
                                            @endif
                                        </div>
                                    @else
                                        <img src="{{ $defaultImage }}" class="img-fluid" alt="No Document" style="width: 80px; height: 70px;"/>
                                        <h6>No Document</h6>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @else
                <p>No identity information available.</p>
            @endif
        </div>
    </div>
</div> <!-- End of Identity Information Card -->
                                </div>
