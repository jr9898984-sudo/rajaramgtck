<div class="content-page">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="row">
            <div class="col-sm-12">
                <div class="card bg-secondary">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title"> View Entity</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{ '/company-entity' }}" method="post">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <div class="row">
                                    <!-- Company List -->
                                    
                        

                                    <div class="row">
                <!-- Company List -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="company_id">Company List:</label>
                    <input type="text"
                        class="form-control" id="company_id"
                        value="{{ isset($companyData) ? $companyData->company_name : 'N/A' }}"
                        readonly>
                </div>

                <!-- Entity Name -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="entity_name">Entity Name:</label>
                    <input type="text"
                        class="form-control"
                        id="entity_name" value="{{ isset($companyData) ? $companyData->entity_name : 'N/A' }}"
                        readonly>
                </div>

                <!-- Director Name -->
                <div class="form-group col-md-4 position-relative">
                    <label for="director_name">Director Name:</label>
                    <input type="text"
                        class="form-control"
                        id="director_name" value="{{ isset($companyData) ? $companyData->director_name : 'N/A' }}"
                        readonly>
                </div>

                <!-- Entity Type -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="entity_type_id">Entity Type:</label>
                    <input type="text"
                        class="form-control"
                        id="entity_type_id" value="{{ isset($companyData) ? $companyData->company_type_name : 'N/A' }}"
                        readonly>
                </div>

                <!-- State -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="entity_state_id">State:</label>
                    <input type="text"
                        class="form-control"
                        id="entity_state_id" value="{{ isset($companyData) ? $companyData->state_name : 'N/A' }}"
                        readonly>
                </div>

                <!-- City -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="entity_city_id">City:</label>
                    <input type="text"
                        class="form-control"
                        id="entity_city_id" value="{{ isset($companyData) ? $companyData->city_name : 'N/A' }}"
                        readonly>
                </div>

                <!-- GST Number -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="gst_number">GST Number:</label>
                    <input type="text"
                        class="form-control"
                        id="gst_number" value="{{ isset($companyData) ? $companyData->gst_number : 'N/A' }}"
                        readonly>
                </div>

                <!-- PF Code Number -->
                <div class="form-group col-md-4 position-relative">
                    <label for="pf_code_number">PF Code Number:</label>
                    <input type="text"
                        class="form-control"
                        id="pf_code_number" value="{{ isset($companyData) ? $companyData->pf_code_number : 'N/A' }}"
                        readonly>
                </div>

                <!-- PAN -->
                <div class="form-group col-md-4 position-relative">
                    <label for="pan">PAN:</label>
                    <input type="text"
                        class="form-control"
                        id="pan" value="{{ isset($companyData) ? $companyData->pan : 'N/A' }}"
                        readonly>
                </div>

                <!-- LIN -->
                <div class="form-group col-md-4 position-relative">
                    <label for="lin_number">LIN #:</label>
                    <input type="text"
                        class="form-control"
                        id="lin_number" value="{{ isset($companyData) ? $companyData->lin_number : 'N/A' }}"
                        readonly>
                </div>

                <!-- TAN -->
                <div class="form-group col-md-4 position-relative">
                    <label for="tan">TAN:</label>
                    <input type="text"
                        class="form-control"
                        id="tan" value="{{ isset($companyData) ? $companyData->tan : 'N/A' }}"
                        readonly>
                </div>

                <!-- Incorporation Date -->
                <div class="form-group col-md-4 position-relative">
                    <label for="incorporation_date">Incorporation Date:</label>
                    <input type="date"
                        class="form-control"
                        id="incorporation_date" value="{{ isset($companyData) ? $companyData->incorporation_date : 'N/A' }}"
                        readonly>
                </div>

                <!-- Commencement Date -->
                <div class="form-group col-md-4 position-relative">
                    <label for="commencement_date">Commencement Date:</label>
                    <input type="date"
                        class="form-control"
                        id="commencement_date" value="{{ isset($companyData) ? $companyData->commencement_date : 'N/A' }}"
                        readonly>
                </div>

                <!-- Entity Registered Address -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="entity_reg_office_address">Entity Registered Address:</label>
                    <textarea class="form-control" id="entity_reg_office_address"
                        rows="2" readonly>{{ isset($companyData) ? $companyData->entity_reg_office_address : 'N/A' }}</textarea>
                </div>

            </div>
                                   
                                    <!-- Director Name -->

                                </div>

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