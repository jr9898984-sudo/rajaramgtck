    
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
    
@include('website.header_page')

    <!-- Hero Section -->
    <section class="aboutus-section py-5">
    <div class="container d-flex flex-wrap align-items-center">
        <div class="hero-content col-md-6 mb-4">
            <h1 class="fw-bold text-dark mb-3">About Us</h1>
            <p class="text-muted mb-5 w-75">Class aptent taciti sociosqu ad litora torquen conubia nostramase inceptos himenaeo. Phasellus metus nisl euismod eget lorem.</p>
            <button class="btn btn-custom px-5 rounded-pill">Let's Explore</button>
        </div>
        <div class="hero-image col-md-6 text-center">
            <img src="/assets/img/Group.png" alt="Hero Image" class="img-fluid rounded">
        </div>
    </div>
</section>

<section class="about-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- About Content -->
                <div class="about-content col-md-6 mb-4">
                    <h1 class="fw-bold">Our Journey</h1>
                    <h2 class="fw-bold">We Are The Leader In Event Management</h2>
                    <p class="text-muted">
                    GreenTick HR Solutions was established in 2017 with a vision to help companies achieve operational excellence in HR.
                    Our objective is to relieve the management team from the concerns of Financial, Regulatory and Operational exposures.</p>
                    <p class="text-muted">We offer end-to-end services in:</p>
                    <ul class="text-muted">
                        <li>Labour Compliances</li>
                        <li>Contract Staffing Operations (CSO)</li>
                        <li>Advisory Services in various areas of HR</li>
                     </ul>
                     <p class="text-muted">We also do a comprehensive health assessment of different areas of your HR processes.</p>
                </div>
                
                <!-- About Image -->
                <div class="about-image col-md-6 text-center">
                    <img src="/assets/img/MaskGroup5.png" alt="About Us" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>


    @include('website.main_services')
    @include('website.compliance_service')
    @include('website.vission_mission')
    @include('website.projects')
    @include('website.our_team')
    @include('website.Contact')
    @include('website.footer_page')
</body>
</html>