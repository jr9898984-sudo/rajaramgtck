<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
      
            <!-- Card Container -->
            <div class="row justify-content-center">
                <div class="col-sm-12">
                    <div class="card shadow-lg border-0 rounded-lg mt-5">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">
                                View Entity
                            </h4>
                        </div>


                        <div class="card-body ">
                            <div class="new-user-info">
                                <form action="{{ '/company-entity' }}" method="post">
                                    <!-- CSRF Token -->
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                    <div class="row">
                                        <!-- Company List -->
                                        
                            

                              <div class="row">
                                    <!-- Company List -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control" id="company_id"
                                            value="{{ isset($companyData) ? $companyData->company_name : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="company_id">Group Name:</label>

                                    </div>

                                    <!-- Entity Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="entity_name" value="{{ isset($companyData) ? $companyData->entity_name : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="entity_name">Entity Name:</label>

                                    </div>


                                    <!-- Entity Type -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="entity_type_id" value="{{ isset($companyData) ? $companyData->company_type_name : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="entity_type_id">Entity Type:</label>

                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="pincode" value="{{ isset($companyData) ? $companyData->pincode : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="pincode">Pincode:</label>

                                    </div>

                                    <!-- State -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="entity_state_id" value="{{ isset($companyData) ? $companyData->state_name : 'N/A' }}"
                                            readonly>
                                            <label class="required ps-4" for="entity_state_id">State:</label>

                                    </div>

                                    <!-- City -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="entity_city_id" value="{{ isset($companyData) ? $companyData->city_name : 'N/A' }}"
                                            readonly>
                                        <label class="required ps-4" for="entity_city_id">City:</label>

                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="lin_number" value="{{ isset($companyData) ? $companyData->lin_number : 'N/A' }}"
                                            readonly>
                                            <label for="lin_number" class="ps-4">LIN #:</label>

                                    </div>

                                    <!-- TAN -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="tan" value="{{ isset($companyData) ? $companyData->tan : 'N/A' }}"
                                            readonly>
                                            <label for="tan" class="ps-4">TAN:</label>

                                    </div>
                                
                                    <!-- Commencement Date -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date"
                                            class="form-control"
                                            id="commencement_date" value="{{ isset($companyData) ? $companyData->commencement_date : 'N/A' }}"
                                            readonly>
                                            <label for="commencement_date" class="ps-4">Operations Start date:</label>

                                    </div>
                            
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control"
                                            id="nature_of_work"
                                            name="nature_of_work"
                                            placeholder="Nature of Work"
                                            value="{{ isset($companyData) ? $companyData->nature_of_work : old('nature_of_work') }}"
                                            readonly>
                                            <label for="nature_of_work" class="ps-4">Nature of Work:</label>

                                        @error('nature_of_work')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <!-- Entity Registered Address -->
                                <div class="form-floating col-md-4 mb-3">
                                        <textarea class="form-control" id="entity_reg_office_address"
                                            rows="1" readonly>{{ isset($companyData) ? $companyData->entity_reg_office_address : 'N/A' }}</textarea>

                                            <label class="required ps-4" for="entity_reg_office_address">Entity Registered Address:</label>

                                    </div>
                                </div>

                                <div class="row">
                                    @php
                                        $entityFields = [
                                            'entityesicInfo' => ['label' => 'ESIC Number', 'field' => 'esic_number', 'file_label' => 'ESIC FILE'],
                                            'entitygstInfo' => ['label' => 'GST Number', 'field' => 'gst_number', 'file_label' => 'GST FILE'],
                                            'entityincorporationInfo' => ['label' => 'Incorporation Number', 'field' => 'incorporation_date', 'file_label' => 'Incorporation FILE', 'is_date' => true],
                                            'entitypanInfo' => ['label' => 'PAN Number', 'field' => 'pan', 'file_label' => 'PAN FILE'],
                                            'entitypfInfo' => ['label' => 'PF Number', 'field' => 'pf_code_number', 'file_label' => 'PF FILE']
                                        ];
                                    @endphp

                                    @foreach ($entityFields as $key => $field)
                                        @foreach ($latestFiles as $fileKey => $fileData)
                                            @if (strpos($fileKey, $key) === 0)
                                                <div class="form-floating col-md-4 mb-3">
                                                    @php
                                                        $fieldValue = isset($companyData) && $companyData->{$field['field']} ? $companyData->{$field['field']} : 'N/A';

                                                        // If it's a date field, format it
                                                        if (!empty($field['is_date']) && $fieldValue !== 'N/A') {
                                                            $fieldValue = \Carbon\Carbon::parse($fieldValue)->format('Y-m-d');
                                                        }
                                                    @endphp

                                                    <input type="{{ !empty($field['is_date']) ? 'date' : 'text' }}" class="form-control"
                                                        id="{{ $field['field'] }}" value="{{ $fieldValue }}" readonly>
                                                    <label for="{{ $field['field'] }}" class="ps-4">{{ $field['label'] }}:</label>

                                                    <div class="text-center mt-2">
                                                        @php
                                                            $fileUrl = $fileData['url'] ?? null;
                                                            $imagePath = $fileData['imageurlpath'] ?? null;
                                                            $fileName = $fileUrl ? $field['file_label'] : 'No ' . $field['file_label'];
                                                        @endphp

                                                        @if ($fileUrl)
                                                            <a href="{{ $fileUrl }}" target="_blank">
                                                                @if ($imagePath)
                                                                    <img src="{{ asset($imagePath) }}" class="img-fluid" alt="{{ $field['file_label'] }}" style="width: 100px; height: auto;">
                                                                @endif
                                                            </a>
                                                        @endif

                                                        <h6 class="mt-2">{{ $fileName }}</h6>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </div>


                            </div>
                            <br>

                                <!-- Submit Button -->
                                <div class="form-group text-center">
                                    
                                    <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/company-entity') }}'">Back</button>
                                </div>
                              
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>