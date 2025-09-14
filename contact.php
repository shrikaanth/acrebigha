<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Acre Bigha</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/variables.css">
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/contacts.css">
  <link rel="stylesheet" href="assets/css/hero.css">
  <link rel="stylesheet" href="assets/css/sections.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico">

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
    

  <?php include 'navbar.php'; ?>

  <!-- Hero Section -->
  <header class="contact-hero-section">
    <div class="overlay"></div>
    <div class="container h-100">
      <div class="row h-100 align-items-center">
        <div class="col-lg-8">
          <h1 class="hero-title">Dreaming of your next home or farmhouse?</h1>
          <p class="hero-subtitle">With 4200+ homes delivered & 30+ years of legacy<br>
Let's make your dream happen — on your terms.</p>
          <div class="contact-quick-links">
            <a href="tel:+917799311111" class="quick-link">
              <span class="quick-link-icon">📞</span>
              <span class="quick-link-text">+91 7799311111</span>
            </a>
            <a href="mailto:hello@acrebigha.com" class="quick-link">
              <span class="quick-link-icon">✉️</span>
              <span class="quick-link-text">hello@acrebigha.com</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Contact Section -->
  <section class="contact-section section-padding">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="contact-info">
            <div class="section-heading">
              <h2 class="section-title">We're here to serve your vision.</h2>
              <div class="title-line"></div>
            </div>
            
            <div class="service-categories">
              <div class="service-card">
                <div class="service-icon">🏡</div>
                <h3>For Home Plot Buyers</h3>
                <ul class="service-features">
                  <li>✔️ RERA-Approved Plots in Peaceful & Secure Colonies</li>
                  <li>✔️ Loan Assistance from HDFC, ICICI, SBI & More</li>
                  <li>✔️ Clear Possession Terms with Buyback Guarantee for Peace of Mind</li>
                </ul>
              </div>

              <div class="service-card">
                <div class="service-icon">🌳</div>
                <h3>For Farmhouse Plot Seekers</h3>
                <ul class="service-features">
                  <li>✔️ Scenic, Green Zones near Mhow, Kanadia & Sanwer</li>
                  <li>✔️ Road, Water, and Power Infrastructure Already Laid</li>
                  <li>✔️ Ideal for Weekend Retreats, Wellness Homes & Family Getaways</li>
                </ul>
              </div>

              <div class="service-card">
                <div class="service-icon">📈</div>
                <h3>For Growth-Oriented Buyers</h3>
                <ul class="service-features">
                  <li>✔️ Select Plots with 3X ROI Potential & 20% YoY Appreciation</li>
                  <li>✔️ End-to-End Documentation with Zero Middlemen</li>
                  <li>✔️ Trusted by 4200+ Families Over 30+ Years in Central India</li>
                </ul>
              </div>

              <div class="security-message">
                <div class="security-icon">🛡️</div>
                <h3>We don't sell uncertainty.</h3>
                <p>We help you build land-backed security<br>
                Security that generations can rely on.</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-lg-6">
          <div class="contact-form-wrapper">
            <div class="section-heading">
              <h2 class="section-title">Schedule a Visit Today!</h2>
              <div class="title-line"></div>
            </div>
            <form class="contact-form" method="POST" action="form-handler.php">
              <input type="hidden" name="form_type" value="contact">
              <div class="row">
                <div class="col-md-6 mb-4">
                  <input type="text" class="form-control" name="name" id="name" placeholder="Your Name" required>
                </div>
                <div class="col-md-6 mb-4">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-4">
                  <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required>
                </div>
                <div class="col-md-6 mb-4">
                  <select class="form-control" name="interested_in" required>
                    <option value="" disabled selected>Interested In</option>
                    <option value="home-plots">Home Plots</option>
                    <option value="farmhouse-plots">Farmhouse Plots</option>
                    <option value="investment">Land Investment</option>
                    <option value="weekend-homes">Weekend Homes</option>
                  </select>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 mb-4">
                  <select class="form-control" name="budget" required>
                    <option value="" disabled selected>Select A Budget Option</option>
                    <option value="10 Lakh - 1 Cr">10 Lakh - 1 Cr</option>
                    <option value="1 Cr - 10 Cr">1 Cr - 10 Cr</option>
                    <option value="10 Cr - 1000 Cr">10 Cr - 1000 Cr</option>
                    <option value="1000 Cr+">1000 Cr+</option>
                  </select>
                </div>
              </div>
              <div class="mb-4">
                <textarea class="form-control" rows="4" name="message" placeholder="Your Message"></textarea>
              </div>
              <button type="submit" class="btn btn-primary">Submit</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Map Section -->
  <section class="map-section">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="map-wrapper">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.573662622091!2d78.3732868!3d17.4322361!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb9337ce3e89d9%3A0x438443f40a052c05!2sVISHWAK%20REALTY!5e0!3m2!1sen!2sin!4v1749502231495!5m2!1sen!2sin" 
              width="100%" 
              height="450" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="contact-cta section-padding bg-dark">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <h2 class="text-white mb-4">Schedule a Site Visit</h2>
          <p class="text-white-50 mb-4" style="font-size:20px">Experience our properties firsthand.<br> Book a guided tour with our experts.</p>
        </div>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <script src="assets/js/navigation.js"></script>
  <script src="js/contact.js"></script>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/animations.js"></script>

</body>
</html>