<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Solutions</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        header img {
            height: 200px;
            width: 200px;
            padding-left: 100px;
        }
        nav a {
            margin-left: 20px;
            margin-right: 50px;
            text-decoration: none;
            color: #70798B;
            font-weight: 500;
            font-family: Quicksand;
        }
        .hero-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-left: 50px;
            background-color: #ffffff;
        }
        .hero-content {
            max-width: 40%;
        }
        .contact-button {
            background-color: #63A484;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            display: inline-block;
        }
        .contact-button:hover {
            background-color: #3b913b;
        }
        .hero-content h1 {
            font-size: 4.3rem;
            color: #333;
            padding-left: 100px;
            margin-bottom: 30px;
            font-family: Nunito;
        }
        .hero-content p {
            color: #70798B;
            font-size: 1.1rem;
            line-height: 1.5;
            padding-left: 100px;
            margin-bottom: 30px;
        }
        .hero-content button {
            background-color: #63A484;
            color: #fff;
            margin-left: 100px;
            padding: 10px 40px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
        }
        .hero-image {
            max-width: 100%;
            position: relative;
        }
        .hero-image img {
            width: 86%;
            border-radius: 10px;
        }
        .about-section {
            padding: 50px 100px;
            background-color: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }


        .about-content {
            max-width: 30%;
            padding-left: 60px;
        }
        .about-content h2 {
            font-size: 3rem; /* Increased font size */
            color: #333;
            margin-bottom: 20px;
            font-family: Nunito;
        }
        .about-content p {
            color: #70798B; /* Updated text color */
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 20px;
            font-family:Quicksand;

        }
        .stats {
            display: flex;
            gap: 50px;
        }
        .stat {
            text-align: center;
        }
        .stat h3 {
            font-size: 2rem;
            color: #3AA8DF;
            margin: 0;
        }
        .stat1 h3 {
            font-size: 2rem;
            color: #FBAF42;
            margin: 0;
        }
        .stat2 h3 {
            font-size: 2rem;
            color: #00A79C;
            margin: 0;
        }
        .stat p {
            color: #70798B;
            margin: 0;
        }
        .stat1 p {
            color: #70798B;
            margin: 0;
        }
        .stat2 p {
            color: #70798B;
            margin: 0;
        }
        .about-image img {
            width: 100%;
            border-radius: 10px;
        }
        .about-content h1{
            color: #63A484;
            font-size: 1.5rem;
        }
        .about-content li {
            color: #70798B;        /* Text color */
            line-height: 1.8;      /* Adjust the line spacing (1.8 is an example, change it as needed) */
            font-family: Nunito;
        }

        .stats {
            display: flex;
            gap: 50px;
            align-items: center;
        }

        .stat,
        .stat2 {
            text-align: center;
            position: relative; /* Needed for pseudo-elements to position relative to this element */
        }
        .stat::after,
        .stat2::after {
            content: "";
            position: absolute;
            right: -25px; /* Adjust spacing between items */
            top: 0;
            height: 100%;
            width: 1px; /* Thickness of the line */
            background-color: #70798B; /* Line color */
        }

        .stat:last-child::after,
        .stat2:last-child::after {
            display: none; /* No line after the last stat */
        }
        .services-container {
            padding-left: 100px;
            padding-right: 95px;
        }
        .compliance-container{
            padding-left: 50px;
            padding-right: 20px;
        }
        .services-container p{
            color: #70798B;
        }
        .services-section{
            background-color: #f9f9f9;
            padding: 0px;
        }

        .service-item {
            padding: 20px;
            background-color: #f9f9f9;  /* Optional, for styling the items */
            border-radius: 8px;  /* Optional, adds rounded corners */
            padding-left: 100px;
            
        }

        .service-item img {
            width: 50px;  /* Adjust the size of the images */
            margin-bottom: 10px;
        }

        .service-item h3 {
            font-size: 1em;
            margin-bottom: 10px;
        }
        .service-item p {
            color: #70798B;
            font-size: 16px;
            text-align: left;
            font-family: Quicksand;
        }

        .services-header h1{
            border-top: 0; /* Remove top padding */
            margin-top: 0; /* Remove top margin */
            color: #63A484;
            padding-left: 100px;
            font-weight: 500;
            font-size: 1.2rem;
        }
        .services-header h2{
            border-top: 0; /* Remove top padding */
            margin-top: 0; /* Remove top margin */
            padding-left: 100px;
            font-family: Quicksand;
            font-size: 2rem;
        }
        .image-wrapper {
            position: relative; /* Enables absolute positioning for child elements */
            display: inline-block; /* Keeps the wrapper's size constrained to the images */
            width: 50px; /* Set the width of the image wrapper (adjust as needed) */
            height: 50px; /* Set the height of the image wrapper (adjust as needed) */
        }

        .base-image {
            width: 150%; /* Ensures the base image fills the wrapper */
            height: auto; /* Maintains aspect ratio */
        }

        .overlay-image {
            position: absolute; /* Positions the second image relative to the wrapper */
            top: 50%; /* Center vertically */
            left: 50%; /* Center horizontally */
            transform: translate(-50%, -50%); /* Adjusts the position to align the center */
            width: 1px; /* Set the size of the overlay image */
            height: auto; /* Maintains aspect ratio */
        }
        .about-content{
            margin-bottom: 100px;
        }
        .services-section{
            padding-left: 50px;
        }
        .compliance-section {
            color: #63A484;
        padding: 100px;
        background-color: #f9f9f9;
        text-align: center;
    }
    .compliance-section a,h5{
        margin-left: 50px;
        margin-right: 30px;
    }
    .compliance-section p{
        margin-left: 50px;
        color: black;
        text-align: left;
        font-size: 2.5rem;
    }
    .compliance-header h5 {
        text-align: left;
        color: #63A484;
        font-size: 1.2rem;
        margin-bottom: 10px;
        padding-left: 60px;
    }
    .compliance-header h2 {
        text-align: left;
        padding-left: 60px;
        font-size: 2rem;
        color: #333;
        margin-bottom: 20px;
    }
    .view-more-btn-wrapper {
    display: flex;
    justify-content: flex-end; /* Aligns content to the right */

    
}
.container {
        padding: 10px;
        width: 100%;
    }

.view-more-btn {
    background-color: #63A484;
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    display: inline-block;
    margin-top: 10px;
}

    .view-more-btn:hover {
        background-color: #3b913b;
    }
    .compliance-grid {
        padding-left: 60px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 30px;
    }
    
   
   
    .compliance-card {
      position: relative;
      margin-bottom: 20px; /* Add spacing between cards */
    }
    .compliance-card img {
      width: 100%;
      height: auto;
      border-radius: 10px; /* Optional: Rounded corners for images */
    }
    .compliance-title {
      position: absolute;
      bottom: 10px;
      left: 50%;
      transform: translateX(-50%);
      color: #fff;
      padding: 5px 15px;
      border-radius: 5px;
      font-size: 22px;
      font-weight: normal;
    }
    
    </style>
</head>
<body>
    <header>
        <img src="/assets/img/logo.svg" class="img-fluid rounded-normal light-logo" alt="logo">
        <nav>
            <a href="#">Home</a>
            <a href="#">About Us</a>
            <a href="#">Services</a>
            <a href="#" class="contact-button">Contact Us</a>
        </nav>
    </header>
    <section class="hero-section">
        <div class="hero-content">
            <h1>Gets you ready for a brighter tomorrow</h1>
            <p>Let's Explore World best Talents who make us grow together.</p>
            <button>Let's Explore</button>
        </div>
        <div class="hero-image">
            <img src="/assets/img/Group.png" alt="hero image">
        </div>
    </section>
    <section class="about-section">
        <div class="about-content">
            <h1>About Us</h1>
            <h2>We Are The Leader In Event Management</h2>
            <p>GreenTech HR Solutions was established in 2017, with a vision to help companies achieve operational excellence in HR. Our objective is to relieve the management from the concerns of Financial, Regulatory, and Operational exposures. One of our unique offerings is for Startups to manage their Operational HR at an optimized cost.</p>
            <p>GreenTech HR Solutions manages all these for Startups and keeps them audit-ready, at an affordable cost compared to building internal capability for managing this. This includes:</p>
            <ul>
                <li>On-boarding to Exit processes</li>
                <li>Payroll</li>
                <li>HR Compliances</li>
                <li>HR Advisory</li>
            </ul>
            <p>This relieves the management from the cost burden while maintaining the HR and Compliance foundation intact</p>

            <div class="stats">
                <div class="stat">
                    <h3>53k</h3>
                    <p>Visitors</p>
                </div>
                <div class="stat2">
                    <h3>10k</h3>
                    <p>Hirings Done</p>
                </div>
                <div class="stat1">
                    <h3>120</h3>
                    <p>Excellence Awards</p>
                </div>
            </div>
        </div>
        <div class="about-image">
            <img src="/assets/img/MaskGroup.png" alt="About us image">
        </div>
    </section>
    <section class="services-section">
        <div class="services-header text-left mb-5">
            <h1>Our Main Services</h1>
            <h2>Get Best Solutions With Us</h2>
        </div>
        <div class="services-container">
        <div class="row">
            <!-- Service 1 -->
            <div class="col-12 col-md-3">
                <div class="service-card text-left">
                    <div class="image-wrapper mb-3">
                        <img src="/assets/img/service1.png" alt="Labour Compliance Services Icon" class="base-image img-fluid">
                    </div>
                    <h4>Labour Compliance Services</h4>
                    <p>End-to-end compliance services on all labour laws including Payroll and Establishment Compliances.</p>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-12 col-md-3">
                <div class="service-card text-left">
                    <div class="image-wrapper mb-3">
                        <img src="/assets/img/service2.png" alt="Contract Staffing Operations" class="base-image img-fluid">
                    </div>
                    <h4>Contract Staffing Operations</h4>
                    <p>We take care of all Contract Staffing Operations from Vendor Due Diligence to invoice processing. Potential savings of over 5% on contractor invoice.</p>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-12 col-md-3">
                <div class="service-card text-left">
                    <div class="image-wrapper mb-3">
                        <img src="/assets/img/service3.png" alt="Risk Assessment & Mitigation" class="base-image img-fluid">
                    </div>
                    <h4>Risk Assessment & Mitigation</h4>
                    <p>We do a health assessment of your HR processes primarily focusing on financial and regulatory exposures.</p>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="col-12 col-md-3">
                <div class="service-card text-left">
                    <div class="image-wrapper mb-3">
                        <img src="/assets/img/service4.png" alt="Employment Advisory Services" class="base-image img-fluid">
                    </div>
                    <h4>Employment Advisory Services</h4>
                    <p>Solution focused advisory service on Employee Relations, IR, PoSH, CoC, Policy Design, etc.</p>
                </div>
            </div>
        </div>
        </div>
</section>

<section class="compliance-section py-5 bg-light">
        <!-- Header with title and button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5>Our Compliance Services</h5>
            <a href="#" class="view-more-btn">View More</a>
        </div>
        <div>
            <p>The Services Which We Deliver</p>
        </div>
    <div class="compliance-container">
    <div class="row">
      <div class="col">
        <div class="compliance-card">
          <img src="/assets/img/MaskGroup1.png" alt="Establishment Compliances" class="img-fluid">
          <div class="compliance-title">Establishment Compliances</div>
        </div>
      </div>
      <div class="col">
        <div class="compliance-card">
          <img src="/assets/img/MaskGroup2.png" alt="Payroll Compliance" class="img-fluid">
          <div class="compliance-title">Payroll Compliance</div>
        </div>
      </div>
      <div class="col">
        <div class="compliance-card">
          <img src="/assets/img/MaskGroup3.png" alt="Risk Assessment" class="img-fluid">
          <div class="compliance-title">Risk Assessment</div>
        </div>
      </div>
    </div>
  </div>

</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
