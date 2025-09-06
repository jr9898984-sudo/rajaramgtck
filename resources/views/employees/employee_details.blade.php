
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
                            <ul class="nav nav-tabs w-100" id="employeeTabs" role="tablist">
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link active" id="profile-tab-three" data-bs-toggle="tab" data-bs-target="#profile-three" type="button" role="tab" aria-controls="profile-three" aria-selected="true">Profile</button>
                                </li>
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link" id="contact-tab-three" data-bs-toggle="tab" data-bs-target="#contact-three" type="button" role="tab" aria-controls="contact-three" aria-selected="false">Job</button>
                                </li>
                            </ul>


                            <!-- Include the form for employee details -->
                            @include('employees.employee_all_form_cards')
                        </div>
            </div>
        </div>
    </div>
</div>

@foreach ($modalFiles as $modalFile)
    @include($modalFile)
@endforeach
