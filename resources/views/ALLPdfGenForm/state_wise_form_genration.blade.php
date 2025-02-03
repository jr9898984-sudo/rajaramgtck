@include('payrolls.payroll_uploadFile_pop_up')

<div class="wrapper">
   
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4"> PDF Generation  </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ PDF Generation  </li>
            </ol> 

            <div class="content-page">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                
            @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title"> State Wise PDF Generation </h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">

                                    <form action="{{ url('/State-wise-form-generation-list') }}" method="POST">
                                    @csrf <!-- CSRF token for protection -->
                                        <div class="row"> 
                                       
                                        <div class="form-floating col-md-4 mb-3">
                                            <select class="form-control @error('state') is-invalid @enderror" id="state" name="state" onchange="populateCompanyDropdown()">
                                                <option value="">Select State</option>
                                                
                                            </select>
                                            <label for="state" class="ps-4">Select State<span class="requiredClass">*</span></label>
                                            @error('state')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                       
                                        <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()" >
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4">Group Name <span class="requiredClass">*</span></label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('company') is-invalid @enderror"  onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="company"  class="ps-4">Entity Name <span class="requiredClass">*</span></label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror" >
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected company -->
                                        </select>
                                        <label for="branch"  class="ps-4">Branch Name <span class="requiredClass">*</span></label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input 
                                            type="month" 
                                            class="form-control @error('month') is-invalid @enderror" 
                                            id="month" 
                                            name="month" 
                                            placeholder="Month" 
                                            required>
                                    <label for="month" class="ps-4">Month<span class="requiredClass">*</span></label>
                                        @error('month')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="form-floating col-md-4 mb-3">
                                    <button type="submit" class="btn btn-primary mt-2">Search</button>

                                    </div>       
                                     </div>
                                    </form>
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
<style>
.requiredClass {
    color: red;
    font-weight: bold;
}
</style>
@include('states.select_state_wise_company_details')
