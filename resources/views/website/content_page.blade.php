<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Solutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&family=Quicksand:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/website.css?v=1.0.1">

</head>
<body>
    <!-- Navbar -->
    @include('website.header_page')

    <!-- Hero Section -->
    <section class="hero-section py-5">
        <div class="container d-flex flex-wrap align-items-center">
            <div class="hero-content col-md-6 mb-4">
                <h1 class="fw-bold text-dark mb-3">Gets you ready for a brighter tomorrow</h1>
                <p class="text-muted mb-4">Let's Explore World best Talents who make us grow together.</p>
                <button class="btn btn-custom px-5 rounded-pill">Let's Explore</button>
                </div>
            <div class="hero-image col-md-6 text-center">
                <img src="/assets/img/Group.png" alt="Hero Image" class="img-fluid rounded">
            </div>
        </div>
    </section>


    
    <!-- About Us Section -->
    <section class="about-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- About Content -->
                <div class="about-content col-md-6 mb-4">
                    <h1 class="fw-bold">About Us</h1>
                    <h2 class="fw-bold">We Are The Leader In Event Management</h2>
                    <p class="text-muted">
                        GreenTech HR Solutions was established in 2017, with a vision to help companies achieve operational excellence in HR. Our objective is to relieve the management from the concerns of Financial, Regulatory, and Operational exposures. 
                    </p>
                    <p class="text-muted">GreenTech HR Solutions manages all these for Startups and keeps them audit-ready, at an affordable cost compared to building internal capability for managing this. This includes:</p>
                    <ul class="text-muted">
                        <li>On-boarding to Exit processes</li>
                        <li>Payroll</li>
                        <li>HR Compliances</li>
                        <li>HR Advisory</li>
                     </ul>
                     <p class="text-muted">This relieves the management from the cost burden while maintaining the HR and Compliance foundation intact</p>
                     <div class="stats d-flex  align-items-center gap-5">
                        <div class="stat text-center border-end pe-4">
                            <h3 class="fw-bold text-primary">53k</h3>
                            <p class="text-muted">Visitors</p>
                        </div>
                        <div class="stat text-center border-end pe-4">
                            <h3 class="fw-bold text-custom">10k</h3>
                            <p class="text-muted">Hirings Done</p>
                        </div>
                        <div class="stat text-center">
                        <h3 class="fw-bold text-orange">120</h3>
                        <p class="text-muted">Excellence Awards</p>
                        </div>
                    </div>

                </div>
                
                <!-- About Image -->
                <div class="about-image col-md-6 text-center">
                    <img src="/assets/img/MaskGroup.png" alt="About Us" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>
    @include('website.main_services')
    @include('website.compliance_service')
    @include('website.vission_mission')
    @include('website.our_team')
    @include('website.projects')
    @include('website.Contact')


@include('website.footer_page')
</body>
</html>

