<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Redirecting to Contact - Acre Bigha</title>
  <script>
    // Redirect to contact page immediately
    window.location.href = 'contact.php';
  </script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/variables.css">
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/investment.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="apple-touch-icon" sizes="180x180" href="assets/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="assets/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="assets/favicon-16x16.png">
<link rel="manifest" href="assets/site.webmanifest">

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M7SVHVNF');</script>
<!-- End Google Tag Manager -->

</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M7SVHVNF"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <style>
  .investment-hero-section {
    position: relative;
    height: 100vh;
    background: url('https://images.pexels.com/photos/280221/pexels-photo-280221.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&dpr=1') no-repeat center center/cover;
  }

  .investment-hero-section > div:first-child {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 100%;
    background: rgba(0, 0, 0, 0.5); /* Your overlay */
    z-index: 1; /* Lower than content */
  }

  .container {
    position: relative;
    z-index: 2; /* Higher than overlay */
  }

  .hero-title,
  .hero-subtitle,
  .hero-stats {
    color: #fff;
  }

  .hero-stats {
    display: flex;
    gap: 2rem;
    margin-top: 1rem;
  }

  .stat-item {
    text-align: center;
  }

  .stat-value {
    font-size: 1.5rem;
    font-weight: bold;
  }

  .stat-label {
    display: block;
    font-size: 1rem;
  }
</style>

  <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand" href="https://vishwakrealty.com/">
        <span class="logo-text">VISHWAK REALTY</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav ms-auto">
           <li class="nav-item"><a class="nav-link" href="https://vishwakrealty.com/residential-commercial-projects.php">Residential & Commercial</a></li>
          <li class="nav-item"><a class="nav-link" href="https://vishwakrealty.com/investments.php">Land Investment</a></li>
          <li class="nav-item"><a class="nav-link" href="https://vishwakrealty.com/farmhouses.php">Farmhouses</a></li>
          <li class="nav-item"><a class="nav-link" href="https://vishwakrealty.com/about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link " href="https://vishwakrealty.com/contact.php">Contact</a></li>
      <li class="nav-item"><a class="nav-link cta-btn" href="contact.php">Schedule Visit</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="investment-hero-section">
    <div class=""></div>
    <div class="container h-100">
      <div class="row h-100 align-items-center">
        <div class="col-lg-8">
          <h1 class="hero-title">Strategic Land Investments</h1>
          <p class="hero-subtitle">Secure your future with premium land investments in Hyderabad's high-growth corridors.</p>
          <div class="hero-stats">
            <div class="stat-item">
              <span class="stat-value">300%</span>
              <span class="stat-label">Average ROI</span>
            </div>
            <div class="stat-item">
              <span class="stat-value">250+</span>
              <span class="stat-label">Acres Sold</span>
            </div>
            <div class="stat-item">
              <span class="stat-value">5000+</span>
              <span class="stat-label">Happy Investors</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Investment Opportunities -->
  <section class="investment-opportunities section-padding">
    <div class="container">
      <div class="section-heading text-center mb-5">
        <h2 class="section-title">Premium Investment Opportunities</h2>
        <div class="title-line mx-auto"></div>
      </div>
      
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="investment-card">
            <div class="investment-image" style="background-image: url('https://images.pexels.com/photos/280221/pexels-photo-280221.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1')">
              <div class="investment-overlay">
                <span class="investment-tag">High Growth</span>
              </div>
            </div>
            <div class="investment-details">
              <h3>West Hyderabad Corridor</h3>
              <p class="location">Near Outer Ring Road</p>
              <ul class="investment-features">
                <li>Starting from ₹1.5 Cr</li>
                <li>HMDA Approved Plots</li>
                <li>300% ROI in 3 years</li>
              </ul>
              <a href="#" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="investment-card">
            <div class="investment-image" style="background-image: url('https://images.pexels.com/photos/280229/pexels-photo-280229.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1')">
              <div class="investment-overlay">
                <span class="investment-tag">Premium</span>
              </div>
            </div>
            <div class="investment-details">
              <h3>South Hyderabad Belt</h3>
              <p class="location">Adjacent to Airport Corridor</p>
              <ul class="investment-features">
                <li>Starting from ₹2 Cr</li>
                <li>DTCP Approved</li>
                <li>250% ROI Expected</li>
              </ul>
              <a href="#" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="investment-card">
            <div class="investment-image" style="background-image: url('https://images.pexels.com/photos/280232/pexels-photo-280232.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1')">
              <div class="investment-overlay">
                <span class="investment-tag">Limited Offer</span>
              </div>
            </div>
            <div class="investment-details">
              <h3>IT Corridor Extension</h3>
              <p class="location">Near Financial District</p>
              <ul class="investment-features">
                <li>Starting from ₹3 Cr</li>
                <li>Ready for Construction</li>
                <li>Prime Location</li>
              </ul>
              <a href="#" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Invest Section -->
  <section class="why-invest section-padding bg-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="section-heading">
            <h2 class="section-title">Why Invest with Us?</h2>
            <div class="title-line"></div>
          </div>
          <div class="benefits-list">
            <div class="benefit-item">
              <div class="benefit-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
              </div>
              <div class="benefit-content">
                <h4>Legal Clarity</h4>
                <p>Clear titles with complete documentation</p>
              </div>
            </div>
            <div class="benefit-item">
              <div class="benefit-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><line x1="9" y1="9" x2="9.01" y2="9"></line><line x1="15" y1="9" x2="15.01" y2="9"></line></svg>
              </div>
              <div class="benefit-content">
                <h4>Guaranteed Returns</h4>
                <p>Minimum 200% ROI in 3 years</p>
              </div>
            </div>
            <div class="benefit-item">
              <div class="benefit-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
              </div>
              <div class="benefit-content">
                <h4>Expert Guidance</h4>
                <p>20+ years of market expertise</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="investment-graph">
            <img src="https://images.pexels.com/photos/7788009/pexels-photo-7788009.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Investment Growth Graph" class="img-fluid rounded">
            <div class="graph-overlay">
              <div class="graph-stat">
                <span class="stat-number">300%</span>
                <span class="stat-text">Average Returns</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Investment Process -->
  <section class="investment-process section-padding">
  <div class="container">
    <div class="section-heading text-center mb-5">
      <h2 class="section-title">Simple Investment Process</h2>
      <div class="title-line mx-auto"></div>
    </div>

    <div class="process-timeline">

      <!-- Step 1 -->
      <!-- Step 5 -->
      <div class="process-step">
        <div class="step-number">1</div>
        <div class="step-content">
          <h4>Land Sourcing: <span class="text-muted">Direct from the Source</span></h4>
          <ul>
            <li>On-ground relationships with farmers</li>
            <li>Years of loyalty via our solar pump network</li>
            <li>Transparent negotiations with clear terms</li>
          </ul>
        </div>
      </div>

      <!-- Step 6 -->
      <div class="process-step">
        <div class="step-number">2</div>
        <div class="step-content">
          <h4>Legal Title Clearance: <span class="text-muted">45 Years of Expertise</span></h4>
          <ul>
            <li>In-house legal team with decades of experience</li>
            <li>Title history and ownership verification</li>
            <li>RERA, DTCP, HMDA approvals (if applicable)</li>
          </ul>
        </div>
      </div>

      <!-- Step 7 -->
      <div class="process-step">
        <div class="step-number">3</div>
        <div class="step-content">
          <h4>Engineering & Land Assessment</h4>
          <ul>
            <li>Topographical & boundary surveys</li>
            <li>Soil testing and zoning checks</li>
            <li>Utility feasibility mapping</li>
          </ul>
        </div>
      </div>

      <!-- Step 8 -->
      <div class="process-step">
        <div class="step-number">4</div>
        <div class="step-content">
          <h4>Infrastructure On-Ground</h4>
          <ul>
            <li>Boundary wall and gated access</li>
            <li>Approach roads and leveled plots</li>
            <li>Ready-to-see sites before paperwork</li>
          </ul>
        </div>
      </div>

      <!-- Step 9 -->
      <div class="process-step">
        <div class="step-number">5</div>
        <div class="step-content">
          <h4>Transaction & Documentation</h4>
          <ul>
            <li>Digital & physical support</li>
            <li>Loan tie-ups with major banks</li>
            <li>Clear buyback guarantees (if applicable)</li>
          </ul>
        </div>
      </div>

      <!-- Step 10 -->
      <div class="process-step">
        <div class="step-number">6</div>
        <div class="step-content">
          <h4>Final Delivery: <span class="text-muted">Gift-Ready Property</span></h4>
          <ul>
            <li>Timely handover with legal packet</li>
            <li>Land access and developer support</li>
            <li>Help with resale, construction, leasing</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- CTA Section -->
  <section class="investment-cta section-padding bg-dark">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <h2 class="text-white mb-4">Ready to Invest in Your Future?</h2>
          <p class="text-white-50 mb-4">Schedule a consultation with our investment experts today.</p>
          <a href="contact.php" class="btn btn-primary btn-lg">Book Consultation</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-5 mb-lg-0">
          <div class="footer-logo">
            <span class="logo-text">VISHWAK REALTY</span>
          </div>
          <p class="footer-text">Land Backed by Legacy. Homes Built on Trust.</p>
          <div class="social-links">
            <a href="#" class="social-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
            </a>
            <a href="https://www.instagram.com/luxurypropertyexpo?igsh=Y2Q3eG5scXg0MW84" class="social-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
            </a>
          </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-5 mb-md-0">
          <h4 class="footer-heading">Quick Links</h4>
          <ul class="footer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="investments.php">Investments</a></li>
            <li><a href="contact.php">Contact</a></li>
          </ul>
        </div>
        <div class="col-lg-2 col-md-4 mb-5 mb-md-0">
          <h4 class="footer-heading">Projects</h4>
          <ul class="footer-links">
            <li><a href="https://vishwakrealty.com/residential-commercial-projects.php">Residential</a></li>
            <li><a href="https://vishwakrealty.com/residential-commercial-projects.php">Commercial</a></li>
            <li><a href="https://vishwakrealty.com/farmhouses.php">Farmhouses</a></li>
            <li><a href="https://vishwakrealty.com/projects/index.php">Projects</a></li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4">
          <h4 class="footer-heading">Newsletter</h4>
          <p class="footer-text">Subscribe for latest updates and offers.</p>
          <form class="footer-form">
            <div class="input-group">
              <input type="email" class="form-control" placeholder="Your Email">
              <button class="btn btn-primary" type="submit">Subscribe</button>
            </div>
          </form>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="row">
          <div class="col-md-6">
            <p class="copyright">© 2025 Vishwak Realty. All rights reserved.</p>
          </div>
          <div class="col-md-6 text-md-end">
            <div class="footer-bottom-links">
              <a href="https://vishwakrealty.com/privacy-policy.php">Privacy Policy</a>
              <span class="separator">|</span>
              <a href="#">Terms of Service</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
  
  <!-- Floating Icons -->
<style>
.floating-icons {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.floating-icons a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 55px;
  height: 55px;
  border-radius: 50%;
  background-color: #25d366; /* WhatsApp Green - default */
  color: white;
  text-decoration: none;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
  transition: transform 0.3s ease;
}

.floating-icons a.call-icon {
  background: linear-gradient(135deg, #007bff, #0056b3) !important;
}

.floating-icons a.whatsapp-icon {
  background: linear-gradient(135deg, #25d366, #128c7e) !important;
  box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3) !important;
}

.floating-icons a.whatsapp-icon:hover {
  background: linear-gradient(135deg, #128c7e, #25d366) !important;
  box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4) !important;
}

.floating-icons a:hover {
  transform: scale(1.1);
}

.floating-icons i {
  font-size: 24px;
}
</style>

<!-- Icons from FontAwesome (add in <head> if not already included) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<div class="floating-icons">
  <a href="tel:+917799311111" class="call-icon" title="Call Us">
    <i class="fas fa-phone"></i>
  </a>
  <a href="https://wa.me/917799311111" target="_blank" class="whatsapp-icon" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>
</div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/animations.js"></script>
  <script src="assets/js/navigation.js"></script>

</body>
</html>