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
                            <h4 class="card-title"> View Branches</h4>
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
                        value="{{ isset($branchData) ? $branchData->company_name : 'N/A' }}"
                        readonly>
                </div>

                <!-- Entity Name -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="entity_name">Entity Name:</label>
                    <input type="text"
                        class="form-control"
                        id="entity_name" value="{{ isset($branchData) ? $branchData->entity_name : 'N/A' }}"
                        readonly>
                </div>
                <div class="form-group col-md-4 position-relative">
                    <label for="location_code">Location Code:</label>
                    <input type="text"
                        class="form-control"
                        id="location_code" value="{{ isset($branchData) ? $branchData->location_code : 'N/A' }}"
                        readonly>
                </div>

                <!-- Director Name -->
                <div class="form-group col-md-4 position-relative">
                    <label for="branch_name">Branch Name:</label>
                    <input type="text"
                        class="form-control"
                        id="branch_name" value="{{ isset($branchData) ? $branchData->branch_name : 'N/A' }}"
                        readonly>
                </div>
                <!-- <div class="form-group col-md-4 position-relative">
                    <label for="branch_code">Branch Code:</label>
                    <input type="text"
                        class="form-control"
                        id="branch_code" value="{{ isset($branchData) ? $branchData->branch_code : 'N/A' }}"
                        readonly>
                </div> -->

              
               

                <!-- State -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="branch_state_id"> Branch State:</label>
                    <input type="text"
                        class="form-control"
                        id="branch_state_id" value="{{ isset($branchData) ? $branchData->state_name : 'N/A' }}"
                        readonly>
                </div>

                <!-- City -->
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="branch_city_id"> Branch City:</label>
                    <input type="text"
                        class="form-control"
                        id="branch_city_id" value="{{ isset($branchData) ? $branchData->city_name : 'N/A' }}"
                        readonly>
                </div>
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="branch_address"> Branch Address:</label>
                    <input type="text"
                        class="form-control"
                        id="branch_address" value="{{ isset($branchData) ? $branchData->branch_address : 'N/A' }}"
                        readonly>
                </div>
                <div class="form-group col-md-4 position-relative">
                    <label class="required" for="branch_category_id"> Branch Category:</label>
                    <input type="text"
                        class="form-control"
                        id="branch_category_id" value="{{ isset($branchData) ? $branchData->service_type_name : 'N/A' }}"
                        readonly>
                </div>



                <!-- Commencement Date -->
                <div class="form-group col-md-4 position-relative">
                    <label for="commencement_date">Commencement Date:</label>
                    <input type="date"
                        class="form-control"
                        id="commencement_date" value="{{ isset($branchData) ? $branchData->commencement_date : 'N/A' }}"
                        readonly>
                </div>

                

                </div>
                </div>

<!-- Submit Button --> <div class="form-group text-center">
                                    
<button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/branch') }}'">Back</button>
                                </div>
                              

</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>