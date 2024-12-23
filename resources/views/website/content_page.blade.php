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
                <button class="btn btn-custom px-5 rounded">Let's Explore</button>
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

<!-- Compliance Section -->
<section class="services-section py-5">
    <div class="container">
        <div class="services-header text-left mb-5">
            <h1 class="fw-bold">Our Main Services</h1>
            <h2 class="fw-bold">Get Best Solutions With Us</h2>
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
                        <h6 class="fw-bold">Labour Compliance Services</h6>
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
                        <h6 class="fw-bold">Contract Staffing Operations</h6>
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
                        <h6 class="fw-bold">Risk Assessment & Mitigation</h6>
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


                        <h6 class="fw-bold">Employment Advisory Services</h6>
                        <p class="text-muted">Solution focused advisory service on Employee Relations, IR, PoSH, CoC, Policy Design, etc.</p>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Compliance Section -->
<section class="compliance-section py-5">
    <div class="container">
        <div class="services-header text-left mb-5 d-flex justify-content-between align-items-center">
        <!-- Left side: Heading -->
        <div>
            <h1 class="fw-bold">Our Compliance Services</h1>
            <h2 class="fw-bold">The Services Which We Deliver</h2>
        </div>
        <!-- Right side: Button -->
        <div>
        <button class="btn btn-custom px-4 rounded-pill">View more</button>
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
<section class="compliance-section py-5">
        <div class="container">
            <div class="row">
            
                <div class="col-md-6">
            <div class="d-flex" style="width: 60%;">
                <div class="compliance-header text-left mb-5">
                    <h1 class="fw-bold">Amazing Opportunities</h1>
                    <h2 class="fw-bold mt-3">Why Us?</h2>
                    <p class="text-muted mt-6">We're a growing Family of 392,109 people and makers from around the world</p>
                    <button class="btn btn-custom px-5 rounded-pill">Let's Explore</button>

                </div>
            </div>
        </div>


        <div class="col-md-6">
            <div class="row amazing-container">
                <div class="col-md-6 mb-4">
                <div class="image-container mb-5">
                <img src="/assets/img/Vector5.png" alt="Icon Image" class="img-fluid img-size-30">
                </div>

                <h5 class="fw-bold">Our Vision</h5>
                <p class="text-muted">Help emerging organizations to build Sustainable, Superior and Scalable HR Frameworks</p>
            </div>




                <!-- Service 2 -->
            <div class="col-md-6 mb-4">
            <div class="image-container mb-5">
                <img src="/assets/img/Vector7.png" alt="Icon Image" class="img-fluid" class="img-fluid img-size-30">
            </div>
                <h5 class="fw-bold">Our Mission</h5>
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
                    <h5 class="fw-bold">Our Focus</h5>
                    <p class="text-muted">Implement “Best in Class” mechanism to defuse all possible HR landmines and prevent Exposures..</p>
                </div>

                <!-- Service 4 -->
                <div class="col-md-6 mb-4">
                <div class="image-container mb-5">
                    <img src="/assets/img/Vector8.png" alt="Icon Image" class="img-fluid" class="img-fluid img-size-30">
                </div>
                    <h5 class="fw-bold">Our Start-up Focus</h5>
                    <p class="text-muted">Complete package for HR Essentials at an affordable cost from a range of 10 employees to 200 employees strength.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<section class="team-section py-5">
  <div class="container team-container">
    <h1 class="fw-bold">Our Top Candidates</h1>
    <h2 class="fw-bold mb-5">Meet Our Powerful Brains</h2>
    <div class="row justify-content-center">
      <!-- Card 1 -->

        <!-- Card 2 -->
        <div class="col-md-4 col-sm-4 mb-2">
      <div class="team-card border border-secondary p-3 bg-white d-flex flex-column align-items-center justify-content-center h-10 rounded">
      <img src="/assets/img/sanjay1.jpg" alt="Sanjay Nambeesan" class="img-fluid img-custom w-50 rounded">
      <h5 class="mt-3 fw-bold">Sanjay Nambeesan</h5>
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
          <h5 class="mt-3 fw-bold">Rudresha B</h5>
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
      <h5 class="mt-3 fw-bold">Narayana Murthy</h5>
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


<section class="project-section py-5">
    <div class="container">
        <!-- Header Section -->
        <div class="project-header text-left mb-5 d-flex justify-content-between align-items-center">
            <!-- Left side: Heading -->
            <div>
                <h1 class="fw-bold">Our Work</h1>
                <h2 class="fw-bold">Latest Projects</h2>
            </div>
            <!-- Right side: Button -->
            <div>
                <button class="btn btn-custom px-4 rounded-pill">View more</button>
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
                            <p>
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
                            <p>
                            New York, USA
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact-container py-5">
<div class="container">
    <div class="row g-4">
        <!-- Contact Details -->
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="contact-details">
                <h3 class="fw-bold">Get In Touch</h3>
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
                            <h1 class="fw-bold">Address:</h1>
                            <p>GTick HR Solutions Private Limited<br>
                            #259, Ground Floor, 5th Main, 16th Cross, Sector 6, HSR Layout, Bangalore - 560 102</p>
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
                            <h1 class="fw-bold">Phone:</h1>
                            <p>+91 - 9901433003</p>
                            <p>+91 - 9686825830</p>
                        </div>
                    </div>
                    <hr class="my-3"> <!-- Horizontal line with spacing -->
                </div>


                <div class="mb-2">
                    <div class="d-flex align-items-center">
                        <!-- Image container with 50% width -->
                        <div class="image-wrapper mb-2 position-relative">
                            <!-- Main image -->
                            <img src="/assets/img/Rectangle.png" alt="Email" class="base-image img-fluid rounded d-block">
                            
                            <!-- Overlay image with Bootstrap classes -->
                            <img src="/assets/img/mail.png" alt="Overlay" class="position-absolute top-50 start-50 translate-middle img-fluid rounded">
                        </div>

                        <!-- Phone information with margin on the left (ms-3) -->
                        <div class="ms-3 text-muted">
                            <h1 class="fw-bold">Email:</h1>
                            <p><a href="mailto:sanjay@greentickhr.com" class="text-muted">sanjay@greentickhr.com</a></p>
                            <p><a href="mailto:rudresha.b@greentickhr.com" class="text-muted">rudresha.b@greentickhr.com</a></p>

                        </div>
                    </div>
                </div>
                </div>
            </div>
    

        <!-- Map -->
        <div class="col-lg-4 col-md-12 col-sm-12">
            <div class="map-container mb-1">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.9183871923915!2d77.63037977411933!3d12.912966816162998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae1500289aba03%3A0xecd1a0978b0ee39f!2sGTick%20HR%20Solutions%20Pvt.%20Ltd%20(GreenTick%20HR)!5e0!3m2!1sen!2sin!4v1734952980226!5m2!1sen!2sin" width="350" height="550" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>       
             </div>
            </div>

        <!-- Form Section -->
        <div class="col-lg-4 col-md-12 col-sm-12">
            <div class="form-section">
                <h4 class="fw-bold">Send A Request</h4>
                <p class="text-muted">Required fields are marked *</p>
                <form>
                    <div class="mb-3">
                        <input type="email" class="form-control border-0 rounded-5 placeholder-custom" id="email" placeholder="Email *" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control border-0 rounded-5 placeholder-custom" id="name" placeholder="Your Name *" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control border-0 placeholder-custom" id="comment" rows="10" placeholder="Comment *" required></textarea>
                    </div>
                    <div class="mb-3 text-center">
                        <button class="btn btn-custom px-5 rounded-pill">Submit</button>
                    </div>
                </form>

                </div>  
            </div>
        </div>
    </div>
</section>

@include('website.footer_page')
</body>
</html>

