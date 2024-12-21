<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Solutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&family=Quicksand:wght@300;400;700&display=swap" rel="stylesheet">


    <style>
        body {
            font-family: 'Nunito';
        }

        .hero-content h1 {
            font-size: 3rem;
        }

        .hero-content p {
            font-size: 1rem;
        }
    .text-custom {
        color: #63A484 !important;
    }

    .btn-custom {
        background-color: #63A484;
        color: white !important;
        border-radius: 25px;
    }

    .btn-custom:hover {
        background-color: #3b913b !important;
    }

        .btn-custom {
            background-color: #63A484;
            color: white;
        }

        .btn-custom:hover {
            background-color: #3b913b;
        }

        .about-content h1 {
            color: #63A484;
            font-size: 1rem;
        }
        .about-content p,ul{
            font-family: 'Quicksand';

        }
        .text-custom {
        color: #00A79C;
    }
    .text-orange {
        color: orange !important;
    }
    .services-header h1 {
            color: #63A484;
            font-size: 1rem;
        }
    .service-card p{
        font-size: 12px;
        font-family: 'Quicksand';

    }
    .services-header h1 {
            color: #63A484;
            font-size: 1rem;
        }
        .compliance-header h1{
            color: #63A484;
            font-size: 1rem;
        }
        .amazing-container p{
            font-size: 1rem;
        }
        .team-card p{
            color: #70798B;
        }
        .team-container h1{
            color: #63A484;
            font-size: 1rem;

        }
        .project-header h1{
            color: #63A484;
            font-size: 1rem;
        }
        .hover-shadow:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); /* Stronger shadow on hover */
}
    .contact-details{
        color: #70798B;
    }
    .custom-link {
            color: #70798B ;
        }
        .contact-container h1{
            color:black;
            font-size: 1rem;
        }
        .contact-container h3{
            color:black;
            font-size: 2rem;
        }
        /* Custom placeholder color */
    .placeholder-custom::placeholder {
        color: #70798B; /* Change to your desired color */
    }
    .compliance-section p{
        font-family: 'Quicksand';
    }
    .contact-container p{
        font-family: 'Quicksand';
    }
    .footer-container p{
        font-family: 'Quicksand';
    }
    </style>
</head>
<body>
    <!-- Navbar -->
    <header class="bg-white">
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container">
                <a class="navbar-brand" href="#">
                <img src="/assets/img/logo1.png" alt="Logo" class="img-fluid h-50">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-custom" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-custom" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-custom" href="#">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-custom px-4" href="#">Contact Us</a>
                    </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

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
    <section class="about-section py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <!-- About Content -->
                <div class="about-content col-md-6 mb-4">
                    <h1>About Us</h1>
                    <h2 class="fw text-dark">We Are The Leader In Event Management</h2>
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

<!-- Compliance Section -->
<section class="services-section py-5 bg-light">
    <div class="container">
        <div class="services-header text-left mb-5">
            <h1>Our Main Services</h1>
            <h2>Get Best Solutions With Us</h2>
        </div>
        <div class="services-container">
            <div class="row">
                <!-- Service 1 -->
                <div class="col-12 col-md-3 mb-4">
                    <div class="service-card text-left">
                        <div class="image-wrapper mb-3 position-relative">
                            <!-- Main image -->
                            <img src="/assets/img/service1.png" alt="Labour Compliance Services Icon" class="base-image img-fluid rounded d-block">
                            <img src="/assets/img/Vector.png" alt="Overlay" class="position-absolute top-50 start-40 translate-middle img-fluid rounded ms-5">
                        </div>
                        <h5 class="h5">Labour Compliance Services</h5>
                        <p class="text-muted">End-to-end compliance services on all labour laws including Payroll and Establishment Compliances.</p>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col-12 col-md-3 mb-4">
                    <div class="service-card text-left">
                        <div class="image-wrapper mb-3 position-relative">
                            <!-- Main image -->
                            <img src="/assets/img/service2.png" alt="Contract Staffing Operations" class="base-image img-fluid rounded d-block">
                            <img src="/assets/img/Vector2.png" alt="Overlay" class="position-absolute top-50 start-40 translate-middle img-fluid rounded ms-5">

                        </div>
                        <h5 class="h5">Contract Staffing Operations</h5>
                        <p class="text-muted">We take care of all Contract Staffing Operations from Vendor Due Diligence to invoice processing. Potential savings of over 5% on contractor invoice.</p>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="col-12 col-md-3 mb-4">
                    <div class="service-card text-left">
                        <div class="image-wrapper mb-3 position-relative">
                        <!-- Main image -->
                        <img src="/assets/img/service3.png" alt="Risk Assessment & Mitigation" class="base-image img-fluid rounded d-block">
                        
                        <!-- Overlapping image: centered -->
                        <img src="/assets/img/Vector3.png" alt="Overlay" class="position-absolute top-50 start-40 translate-middle img-fluid rounded ms-5">
                    </div>
                        <h5 class="h5">Risk Assessment & Mitigation</h5>
                        <p class="text-muted">We do a health assessment of your HR processes primarily focusing on financial and regulatory exposures.</p>
                    </div>
                </div>

                <!-- Service 4 -->
                <div class="col-12 col-md-3 mb-4">
                    <div class="service-card text-left">
                    <div class="image-wrapper mb-3 position-relative">
                        <!-- Main image -->
                        <img src="/assets/img/service4.png" alt="Employment Advisory Services" class="base-image img-fluid rounded d-block">
                        
                        <!-- Overlapping image: centered -->
                        <img src="/assets/img/Vector4.png" alt="Overlay" class="position-absolute top-50 start-40 translate-middle img-fluid rounded ms-5">
                    </div>


                        <h5 class="h5">Employment Advisory Services</h5>
                        <p class="text-muted">Solution focused advisory service on Employee Relations, IR, PoSH, CoC, Policy Design, etc.</p>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Compliance Section -->
<section class="compliance-section py-5 bg-light">
    <div class="container">
        <div class="services-header text-left mb-5 d-flex justify-content-between align-items-center">
        <!-- Left side: Heading -->
        <div>
            <h1>Our Compliance Services</h1>
            <h2>The Services Which We Deliver</h2>
        </div>
        <!-- Right side: Button -->
        <div>
        <button class="btn btn-custom px-5">View more</button>
        </div>
    </div>

        <div class="services-container">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <!-- Service 1 -->
                <div class="col">
                    <div class="service-card text-left position-relative">
                        <div class="image-wrapper mb-3">
                            <!-- Main image -->
                            <img src="/assets/img/MaskGroup1.png" alt="Establishment Compliances" class="base-image img-fluid rounded w-100">
                        </div>
                        <h5 class="h5 position-absolute bottom-0 start-0 text-white p-3 z-index-20">
                            Establishment Compliances
                        </h5>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col">
                    <div class="service-card text-left position-relative">
                        <div class="image-wrapper mb-3">
                            <!-- Main image -->
                            <img src="/assets/img/MaskGroup3.png" alt="Payroll Compliance" class="base-image img-fluid rounded w-100">
                        </div>
                        <h5 class="h5 position-absolute bottom-0 start-0 text-white p-3 z-index-20">
                            Payroll Compliance
                        </h5>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="col">
                    <div class="service-card text-left position-relative">
                        <div class="image-wrapper mb-3">
                            <!-- Main image -->
                            <img src="/assets/img/MaskGroup2.png" alt="Risk Assessment" class="base-image img-fluid rounded w-100">
                        </div>
                        <h5 class="h5 position-absolute bottom-0 start-0 text-white p-3 z-index-20">
                            Risk Assessment
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="compliance-section py-5 bg-light">
        <div class="container">
            <div class="row">
            
                <div class="col-md-6">
            <div class="d-flex" style="width: 60%;">
                <div class="compliance-header text-left mb-5">
                    <h1>Amazing Opportunities</h1>
                    <h2 class="fw mt-3">Why Us?</h2>
                    <p class="text-muted mt-6">We're a growing Family of 392,109 people and makers from around the world</p>
                    <button class="btn btn-custom px-5">Let's Explore</button>

                </div>
            </div>
        </div>


        <div class="col-md-6">
            <div class="row amazing-container">
                <div class=" col-md-6 mb-4">
                <div class="image-container mb-5">
                <img src="/assets/img/Vector5.png" alt="Icon Image" class="img-fluid img-size-30">
                </div>

                <h4 class="fw">Our Vision</h4>
                <p class="text-muted">Help emerging organizations to build Sustainable, Superior and Scalable HR Frameworks</p>
            </div>




                <!-- Service 2 -->
            <div class="col-md-6 mb-4">
            <div class="image-container mb-5">
                <img src="/assets/img/Vector7.png" alt="Icon Image" class="img-fluid" class="img-fluid img-size-30">
            </div>
                <h4 class="fw">Our Mission</h4>
                <p class="text-muted">Support Start-ups in managing HR Processes cost efficiently and build a strong foundation to HR during growth phase.</p>
            </div>
        </div>

            <!-- Row for the second set of service boxes (2 columns) -->
            <div class="row">
                <!-- Service 3 -->
                <div class="col-md-6 mb-4">
                <div class="image-container mb-5">
                    <img src="/assets/img/Vector6.png" alt="Icon Image" class="img-fluid" class="img-fluid img-size-30">
                </div>
                    <h4 class="fw">Our Focus</h4>
                    <p class="text-muted">Implement “Best in Class” mechanism to defuse all possible HR landmines and prevent Exposures..</p>
                </div>

                <!-- Service 4 -->
                <div class="col-md-6 mb-4">
                <div class="image-container mb-5">
                    <img src="/assets/img/Vector8.png" alt="Icon Image" class="img-fluid" class="img-fluid img-size-30">
                </div>
                    <h4 class="fw">Our Start-up Focus</h4>
                    <p class="text-muted">Complete package for HR Essentials at an affordable cost from a range of 10 employees to 200 employees strength.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<section class="team-section py-5 bg-light">
  <div class="container team-container">
    <h1>Our Top Candidates</h1>
    <h2 class="mb-4">Meet Our Powerful Brains</h2>
    <div class="row justify-content-center">
      <!-- Card 1 -->

        <!-- Card 2 -->
        <div class="col-md-4 col-sm-4 mb-2">
      <div class="team-card border border-secondary p-3 bg-white d-flex flex-column align-items-center justify-content-center h-10 rounded">
      <img src="/assets/img/sanjay1.jpg" alt="Sanjay Nambeesan" class="img-fluid img-custom w-50 rounded">
      <h5 class="mt-2">Sanjay Nambeesan</h5>
          <p>Founder & CEO</p>
          <div class="stars text-warning">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
          </div>
        </div>
      </div>


      <!-- Card 2 -->
      <div class="col-md-4 col-sm-4 mb-2">
      <div class="team-card border border-secondary p-3 bg-white d-flex flex-column align-items-center justify-content-center h-10 rounded">
      <img src="/assets/img/rudersh.jpg" alt="Rudresh" class="img-fluid img-custom w-50 rounded">
          <h5 class="mt-2">Rudresha B</h5>
          <p>Director - Compliance</p>
          <div class="stars text-warning">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4 col-sm-4 mb-2">
      <div class="team-card border border-secondary p-3 bg-white d-flex flex-column align-items-center justify-content-center h-80 rounded">
      <img src="/assets/img/murthy1.jpg" alt="Narayana Murthy" class="img-fluid img-custom w-50 rounded">
      <h5 class="mt-2">Narayana Murthy</h5>
          <p>Director Industrial Relations</p>
          <div class="stars text-warning">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="project-section py-5 bg-light">
    <div class="container">
        <!-- Header Section -->
        <div class="project-header text-left mb-5 d-flex justify-content-between align-items-center">
            <!-- Left side: Heading -->
            <div>
                <h1>Our  Work</h1>
                <h2>Latest Projects</h2>
            </div>
            <!-- Right side: Button -->
            <div>
                <button class="btn btn-custom px-5">View more</button>
            </div>
        </div>

        <!-- Services Container -->
        <div class="project-container">
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <!-- Service 1 -->
                <div class="col">
                    <div class="project-card text-left position-relative">
                        <div class="image-wrapper mb-3">
                            <!-- Main image -->
                        
                            <div class="position-relative">
                                <img src="/assets/img/AdobeStock.png" alt="Payroll Compliance" class="base-image img-fluid rounded w-80">
                                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25 rounded"></div>
                            </div>
                            </div>
                        <div class="position-absolute bottom-0 start-0 text-white p-3 z-index-20">
                            <h5 class="h5">
                                Recruitments Meet Up
                            </h5>
                            <p class="mb-0">
                                Jeddah UAE
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col">
                    <div class="project-card text-left position-relative">
                        <div class="image-wrapper mb-3">
                            <!-- Main image -->
                            <div class="position-relative">
                                <img src="/assets/img/MaskGroup4.png" alt="Payroll Compliance" class="base-image img-fluid rounded w-80">
                                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25 rounded"></div>
                            </div>
                        </div>
                        <div class="position-absolute bottom-0 start-0 text-white p-3 z-index-20">
                            <h5 class="h5">
                            Technical Expo 2020
                            </h5>
                            <p class="mb-0">
                            New York, USA
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonial-section py-5 bg-light">
    <div class="container">
        <div class="mb-4">
        <h6 class="text-success">Testimonial</h6>
        <h2 class="fw">What The People Think About Us</h2>
        </div>
        <div class="row">
        <div class="col-md-4 mb-4">
    <div class="testimonial-card shadow-sm rounded p-4 text-center bg-white d-flex flex-column align-items-start">
        <!-- Image section on the left -->
        <div class="d-flex">
        <img src="/assets/img/people1.png" alt="Person" class="img-fluid rounded-circle mb-3 w-25 h-25 object-fit-cover me-3">
        <!-- Text section on the right, stacked vertically -->
        <div class="d-flex flex-column text-start">
            <h5 class="mb-1">Agueda Scoggins</h5>
            <p class="text-muted mb-2">One Year With Us</p>
            <div class="stars text-warning">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            </div>
        </div>
        </div>
        <!-- Paragraph below the stars -->
        <p class="text-muted mt-3 text-start">
        consectetur adipiscing elit, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua.
        </p>
    </div>
    </div>

      <!-- Testimonial Card 2 -->
      <div class="col-md-4 mb-4">
    <div class="testimonial-card shadow-sm rounded p-4 text-center bg-white d-flex flex-column align-items-start">
        <!-- Image on the left -->
        <div class="d-flex">
        <img src="/assets/img/people2.png" alt="Person" class="img-fluid rounded-circle mb-3 w-25 h-25 object-fit-cover me-3">
        <!-- Content on the right -->
        <div class="d-flex flex-column text-start">
            <h5 class="mb-1">Marilou Henley</h5>
            <p class="text-muted mb-2">One Year With Us</p>
            <div class="stars text-warning">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            </div>
        </div>
        </div>
        <!-- Description below the other elements -->
        <p class="text-muted mt-3 text-start">
        consectetur adipiscing elit, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua.
        </p>
    </div>
    </div>

      <!-- Testimonial Card 3 -->
      <div class="col-md-4 mb-4">
        <div class="testimonial-card shadow-sm rounded p-4 text-center bg-white d-flex flex-column align-items-start">
            <!-- Image on the left -->
            <div class="d-flex">
            <img src="/assets/img/people3.png" alt="Person" class="img-fluid rounded-circle mb-3 w-25 h-25 object-fit-cover me-3">
            <!-- Content on the right -->
            <div class="d-flex flex-column text-start">
                <h5 class="mb-1">Pat Zook</h5>
                <p class="text-muted mb-2">One Year With Us</p>
                <div class="stars text-warning">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                </div>
            </div>
            </div>
            <!-- Description below the other elements -->
            <p class="text-muted mt-3 text-start">
            consectetur adipiscing elit, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua.
            </p>
        </div>
        </div>

    </div>
  </div>
</section>
<section class="contact-container py-5 bg-light">
<div class="container">
    <div class="row g-4">
        <!-- Contact Details -->
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="contact-details">
                <h3>Get In Touch</h3>
                <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some formed humour.</p>
                <div class="mb-3">
                    <div class="d-flex align-items-center">
                        <div class="image-wrapper mb-2 position-relative w-50">
                            <!-- Main image -->
                            <img src="/assets/img/Rectangle.png" alt="Contract Staffing Operations" class="base-image img-fluid rounded d-block">
                            
                            <!-- Overlay image with Bootstrap classes -->
                            <img src="/assets/img/placeholder.png" alt="Overlay" class="position-absolute top-50 start-50 translate-middle img-fluid rounded">
                        </div>

                        <div class="ms-3"> <!-- Added ms-3 (margin-start) to create a gap -->
                            <h1>Address:</h1>
                            <p>GTick HR Solutions Private Limited<br>
                            #259, Ground Floor, 5th Main, 16th Cross, Sector 6, HSR Layout, Bangalore - 560 102<br></p>
                            <a href="https://www.genericgtickhr.com" target="_blank" class="custom-link">www.genericgtickhr.com</a>
                        </div>
                    </div>
                    <hr class="my-3"> <!-- Horizontal line with spacing -->
                </div>


                <div class="mb-3">
                    <div class="d-flex align-items-center">
                        <!-- Image container with 50% width -->
                        <div class="image-wrapper mb-2 position-relative">
                            <!-- Main image -->
                            <img src="/assets/img/Rectangle.png" alt="Contract Staffing Operations" class="base-image img-fluid rounded d-block">
                            
                            <!-- Overlay image with Bootstrap classes -->
                            <img src="/assets/img/telephone.png" alt="Overlay" class="position-absolute top-50 start-50 translate-middle img-fluid rounded">
                        </div>

                        <!-- Phone information with margin on the left (ms-3) -->
                        <div class="ms-3">
                            <h1>Phone:</h1>
                            <p>+91 - 9901433003</p>
                            <p>+91 - 9686825830</p>
                        </div>
                    </div>
                    <hr class="my-3"> <!-- Horizontal line with spacing -->
                </div>


                    <div class="mb-3">
                        <div class="d-flex align-items-center">
                        <div class="image-wrapper mb-2 position-relative">
                            <!-- Main image -->
                            <img src="/assets/img/Rectangle.png" alt="Contract Staffing Operations" class="base-image img-fluid rounded d-block">
                            
                            <!-- Overlay image with Bootstrap classes -->
                            <img src="/assets/img/mail.png" alt="Overlay" class="position-absolute top-50 start-50 translate-middle img-fluid rounded">
                        </div>
                            <div class="ms-3">
                                <h1>Email:</h1><br>
                                <a>sanjay@greentickhr.com</a><br>
                                <a>rudresha.b@greentickhr.com</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    

        <!-- Map -->
        <div class="col-lg-4 col-md-12 col-sm-12">
            <div class="map-container mb-1">
            <img src="/assets/img/map.png" alt="Map" class="img-fluid  mb-3 w-100 h-80 object-fit-cover me-3" style="height: 550px;">
            </div>
        </div>

        <!-- Form Section -->
        <div class="col-lg-4 col-md-12 col-sm-12">
    <div class="form-section">
        <h4>Send A Request</h4>
        <p class="text-muted">Required fields are marked *</p>
        <form>
            <div class="mb-3">
                <input type="email" class="form-control border-0 rounded-5 placeholder-custom" id="email" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="text" class="form-control border-0 rounded-5 placeholder-custom" id="name" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
                <textarea class="form-control border-0 placeholder-custom" id="comment" rows="10" placeholder="Comment" required></textarea>
            </div>
            <div class="mb-3 text-center">
                <button class="btn btn-custom px-5">Submit</button>
            </div>
        </form>

        </div>  
    </div>

    </div>
</div>
</section>

<section class="foooter-container py-5  bg-light">
<div class="footer container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="footer-logo">
                <img src="/assets/img/logo1.png" alt="Logo" class="img-fluid w-25">
            </div>
            <p class="mt-3 text-muted">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some look even slightly believable.</p>
            
            <div class="footer-logos d-flex flex-wrap gap-3">
                <div class="footer-logo">
                    <img src="/assets/img/Google.png" alt="Logo 2" class="img-fluid">
                </div>
                <div class="image-wrapper mb-2 position-relative">
                        <!-- Main image -->
                        <img src="/assets/img/background.png" alt="Contract Staffing Operations" class="base-image img-fluid rounded d-block">
                        
                        <!-- Overlay image with Bootstrap classes -->
                        <img src="/assets/img/youtube.png" alt="Overlay" class="position-absolute top-50 start-50 translate-middle img-fluid rounded">
                    </div>
                    <div class="image-wrapper mb-2 position-relative">
                        <!-- Main image -->
                        <img src="/assets/img/background.png" alt="Contract Staffing Operations" class="base-image img-fluid rounded d-block">
                        
                        <!-- Overlay image with Bootstrap classes -->
                        <img src="/assets/img/Twitter.png" alt="Overlay" class="position-absolute top-50 start-50 translate-middle img-fluid rounded">
                    </div>
                    <div class="image-wrapper mb-2 position-relative">
                        <!-- Main image -->
                        <img src="/assets/img/background.png" alt="Contract Staffing Operations" class="base-image img-fluid rounded d-block">
                        
                        <!-- Overlay image with Bootstrap classes -->
                        <img src="/assets/img/facebook.png" alt="Overlay" class="position-absolute top-50 start-50 translate-middle img-fluid rounded">
                    </div>
            </div>
        </div>
        <div class="col-md-4 mb-4 footer-links">
            <h5>Quick Links</h5>
            <div class="row">
            <div class="col-6">
            <ul class="list-unstyled text-muted">
                <li><a>Home</a></li>
                <li><a>About</a></li>
                <li><a>Privacy & Policy</a></li>
            </ul>
        </div>
        <div class="col-6">
            <ul class="list-unstyled text-muted">
                <li><a>Contact</a></li>
                <li><a>Services</a></li>
                <li><a>Terms & Conditions</a></li>
            </ul>
        </div>

            </div>
        </div>
        <div class="col-md-4 mb-4 footer-newsletter">
            <h5 class="mb-3">Newsletter</h5>
            <form>
                <input type="email" class="form-control border-0 rounded-5 mb-2" placeholder="Email Address" required>
                <button type="submit" class="btn btn-custom w-100">Subscribe</button>
            </form>
        </div>
    </div>
    <div class="w-100 mt-3">
    <hr class="my-3">
    <p class="text-center text-muted mb-0">Copyright © 2024 GreenTick HR Solutions. All rights reserved.</p>
</div>
</div>

</section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

