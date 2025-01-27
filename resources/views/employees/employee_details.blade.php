@foreach ($modalFiles as $modalFile)
    @include($modalFile)
@endforeach

<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Employee Details </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Employee Details  </li>
            </ol>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <!-- Success Message -->
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>   
                        @endif    

                        <!-- Error Message -->
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">Employee Details</h4>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            <ul class="nav nav-tabs w-100" id="myTab-three" role="tablist">
                                <li class="nav-item flex-fill">
                                    <a class="nav-link active" id="profile-tab-three" data-toggle="tab" href="#profile-three" role="tab" aria-controls="profile" aria-selected="true">Profile</a>
                                </li>
                                <li class="nav-item flex-fill">
                                    <a class="nav-link" id="contact-tab-three" data-toggle="tab" href="#contact-three" role="tab" aria-controls="contact" aria-selected="false">Job</a>
                                </li>
                            </ul>

                       
                            <!-- Include the form for employee details -->
                            @include('employees.employee_all_form_cards')
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

