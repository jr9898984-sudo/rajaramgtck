<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Search Form -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Suspension Register</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/suspension-register-list') }}" method="get">
                                <div class="form-row">
                                    <x-company_hierarchy_dropdown
                                        label="Group Names"
                                        name="companySelect"
                                        :options="$companies"
                                        valueKey="company_id"
                                        displayKey="company_name"
                                        defaultOption="Select Group Name"
                                        colSize="4"
                                        :oldName="old('company_id')" 
                                    />
                                    <x-company_hierarchy_dropdown
                                        label="Entity Names"
                                        name="entitySelect"
                                        :options="[]" 
                                        valueKey="company_entity_id"
                                        displayKey="entity_name"
                                        defaultOption="Select Entity Name"
                                        :disabled="true"
                                        :oldName="old('company_entity_id')" 
                                    />
                                    <x-company_hierarchy_dropdown
                                        label="Branch Names"
                                        name="branchSelect"
                                        :options="[]"  
                                        valueKey="company_branch_id"
                                        displayKey="branch_name"
                                        defaultOption="Select Branch Name"
                                        :disabled="true"
                                        :oldName="old('company_branch_id')" 
                                    />
                                    <div class="form-group col-md-4">
                                        <label for="month">Select month<span class="requiredClass">*</span>:</label>
                                        <input type="month" class="form-control @error('month') is-invalid @enderror" id="month" name="month" value="{{ old('month') ?: '' }}" required>
                                        @error('month')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <div class="form-group col-md-3"><br>
                                        <button type="submit" class="btn btn-primary mt-2">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @if(isset($detailsData) && $detailsData->count() > 0)
                
                        <div class="card-header">
                            <h4 class="card-title">Suspension Register Data</h4>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered" id="user-list-table">
                                <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>Form Name</th>
                                        <th>Periodic Cycle</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; ?>
                                    @foreach($detailsData as $detail)
                                        <tr>
                                            <td>{{$i++}}</td>
                                            <td>Suspension Register Form</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->date_of_suspension)->format('M, Y') }}</td>
                                            <td>
                                            <a class="btn btn-primary btn-sm" href="{{ url('suspension-form-generate/suspensionForm/' . ($detail->branch_entity_id ? $detail->branch_entity_id : '') . '/' . $detail->month) }}">
                                                            Download
                                            </a>
                     
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                

                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->

<script>
    $(document).ready(function() {
        $('#user-list-table').DataTable({
            // Optional: You can customize the DataTable options here
            "paging": true,
            "ordering": true,
            "info": true,
            "lengthChange": true,
            "pageLength": 10,
        });
    });
</script>


