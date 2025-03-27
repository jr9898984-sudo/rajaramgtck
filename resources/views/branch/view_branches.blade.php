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
                                View Branch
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
                                        value="{{ isset($branchData) ? $branchData->company_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="company_id">Company List:</label>

                                </div>

                                <!-- Entity Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="entity_name" value="{{ isset($branchData) ? $branchData->entity_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="entity_name">Entity Name:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="location_code" value="{{ isset($branchData) ? $branchData->location_code : 'N/A' }}"
                                        readonly>
                                        <label for="location_code" class="ps-4">Location Code:</label>

                                </div>

                                <!-- Director Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_name" value="{{ isset($branchData) ? $branchData->branch_name : 'N/A' }}"
                                        readonly>
                                        <label for="branch_name" class="ps-4">Branch Name:</label>

                                </div>
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_prefix" value="{{ isset($branchData) ? $branchData->branch_prefix : 'N/A' }}"
                                        readonly>
                                        <label for="branch_prefix" class="ps-4">Branch Short Name:</label>

                                </div>
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_manager" value="{{ isset($branchData) ? $branchData->branch_manager : 'N/A' }}"
                                        readonly>
                                        <label for="branch_manager" class="ps-4">Name of Branch Manager :</label>

                                </div>
                        
                            
                            

                                <!-- State -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_state_id" value="{{ isset($branchData) ? $branchData->state_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_state_id"> Branch State:</label>

                                </div>

                                <!-- City -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_city_id" value="{{ isset($branchData) ? $branchData->city_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_city_id"> Branch City:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_address" value="{{ isset($branchData) ? $branchData->branch_address : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_address"> Branch Address:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="branch_category_id" value="{{ isset($branchData) ? $branchData->service_type_name : 'N/A' }}"
                                        readonly>
                                        <label class="required ps-4" for="branch_category_id"> Branch Category:</label>

                                </div>



                                <!-- Commencement Date -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="date"
                                        class="form-control"
                                        id="commencement_date" value="{{ isset($branchData) ? $branchData->commencement_date : 'N/A' }}"
                                        readonly>
                                        <label for="commencement_date" class="ps-4">Commencement Date:</label>

                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="emp_name" value="{{ isset($branchData) ? $branchData->emp_name : 'N/A' }}"
                                        readonly>
                                        <label for="emp_name" class="ps-4">Name of the Employer:</label>

                                </div>

                                
                                                

                                <!-- Mobile Number (mobile_number) -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="mobile_number" value="{{ isset($branchData) ? $branchData->mobile_number : 'N/A' }}"
                                        readonly>
                                        <label for="mobile_number" class="ps-4">Mobile Number:</label>

                                </div>

                                <!-- Employee Email (emp_mail) -->
                                <div class="form-floating col-md-4 mb-3">
                                <input type="email" class="form-control" id="	Emp_mail"  value="{{ $branchData->	Emp_mail ?? 'N/A' }}" readonly>
                                <label for="Emp_mail" class="ps-4">Employer Email:</label>
                
                            </div>

                            <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control"
                                        id="registration_date" value="{{ isset($branchData) ? $branchData->registration_date : 'N/A' }}"
                                        readonly>
                                        <label for="registration_date" class="ps-4">Registration Date:</label>

                                </div>
                                @php
                                    $fields = [
                                        'branchseInfo' => ['label' => 'S&E Registration Number', 'field' => 'reg_no', 'file_label' => 'S&E FILE'],
                                        'branchlwfInfo' => ['label' => 'LWF Number', 'field' => 'lwf_number', 'file_label' => 'LWF FILE'],
                                        'branchptfInfo' => ['label' => 'PT Number', 'field' => 'pt_number', 'file_label' => 'PT FILE']
                                    ];
                                @endphp

                                @foreach ($fields as $key => $field)
                                    @foreach ($latestFiles as $fileKey => $fileData)
                                        @if (strpos($fileKey, $key) === 0) {{-- Matches any file key that starts with $key --}}
                                            <div class="form-floating col-md-4 mb-3">
                                                <input type="text" class="form-control" id="{{ $field['field'] }}"
                                                    value="{{ isset($branchData) && $branchData->{$field['field']} ? $branchData->{$field['field']} : 'N/A' }}" readonly>
                                                <label for="{{ $field['field'] }}" class="ps-4">{{ $field['label'] }}:</label>

                                                <div class="text-center mt-2">
                                                    @php
                                                        $fileUrl = $fileData['url'] ?? null;
                                                        $imagePath = $fileData['imageurlpath'] ?? null;
                                                        $fileName = $fileUrl ? $field['file_label'] : 'No ' . $field['file_label'];
                                                    @endphp
                                                    @if ($fileUrl)
                                                        <a href="javascript:void(0);" onclick="openSecureFile('{{ $fileUrl }}')">
                                                            @if ($imagePath)
                                                                <img src="{{ asset($imagePath) }}" class="img-fluid" 
                                                                    alt="{{ $field['file_label'] }}" 
                                                                    style="width: 100px; height: auto;">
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
                </div>
                <div class="form-group text-center">
                                                            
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

<script>
   function openSecureFile(filePath) {
    fetch(`/api/get-private-file-url?filePath=${encodeURIComponent(filePath)}`)
        .then(response => response.json())
        .then(data => {
            if (data.url) {
                window.open(data.url, '_blank');  // ✅ Opens in new tab
            } else {
                alert('Failed to open file.');
            }
        })
        .catch(error => console.error('Fetch error:', error));
}

</script>