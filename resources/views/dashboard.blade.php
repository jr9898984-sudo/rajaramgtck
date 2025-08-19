
<div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->
            <h1 class="mt-4">Dashboard</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
            <div class="row">

            <div class="col-lg-8">
                <div class="card card-block card-stretch card-height iq-welcome" style="background: url('../assets/images/layouts/mydrive/background.png') no-repeat scroll right center; background-color: #ffffff; background-size: contain;">
                    <div class="card-body property2-content">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="col-lg-6 col-sm-6 p-0">
                                <h3 class="mb-3">Welcome GreenTick HR Solutions</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Dashboard Counts Section -->
            <div class="col-12 mt-4">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card shadow h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="me-3" style="font-size:2rem;color:#007bff;">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $companyCount ?? 0 }}</div>
                                    <div class="text-muted">Total Companies</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="me-3" style="font-size:2rem;color:#28a745;">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $entityCount ?? 0 }}</div>
                                    <div class="text-muted">Total Entities</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="me-3" style="font-size:2rem;color:#ffc107;">
                                    <i class="fas fa-code-branch"></i>
                                </div>
                                <div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $branchCount ?? 0 }}</div>
                                    <div class="text-muted">Total Branches</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Welcome Section -->
        </div>
    </div>
</div>



<!-- End Content Page -->
