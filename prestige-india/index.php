<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to Contact - Acre Bigha</title>
    <script>
        // Redirect to contact page immediately
        window.location.href = '../contact.php';
    </script>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" as="style">
    <link rel="preload" href="https://images.pexels.com/photos/1396132/pexels-photo-1396132.jpeg?auto=compress&cs=tinysrgb&w=1200" as="image">
    
    <!-- Critical CSS inline -->
    <style>
        /* Critical CSS for above-the-fold content */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; line-height: 1.6; overflow-x: hidden; }
        .hero-section { min-height: 100vh; position: relative; }
        .luxury-nav { position: fixed; top: 0; width: 100%; z-index: 1000; }
    </style>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">
    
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
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top luxury-nav" id="navbar">
        <div class="container">
            <a class="navbar-brand" href="#home">
          <img src="The-Prestige-City-Hyderabad-Logo-New.png" width="200px" height="70px">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#location">Location</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#amenities">Amenities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricing">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link cta-nav" href="#contact-form">Schedule Visit</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="hero-background">
            <img src="the-prestige-city-bangalore.webp" 
                 alt="Luxury residential complex" 
                 class="hero-image" 
                 loading="eager">
            <div class="hero-overlay"></div>
        </div>
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-lg-7">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            <span class="city-tagline">🏙️ A City Within the City</span>
                            <span class="main-title">More than a home —</span>
                            <span class="subtitle">It's a self-sustaining world</span>
                            <span class="highlight">Built for luxury, nature, and future-proof living.</span>
                        </h1>
                        <p class="hero-description">Welcome to The Prestige City, Rajendra Nagar.</p>
                        <div class="hero-features">
                            <div class="feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span>2, 3 & 4 BHK Apartments & Luxury Villas</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-rupee-sign"></i>
                                <span>Starting from ₹1.1 Cr</span>
                            </div>
                        </div>
                        <div class="hero-cta">
                            <button class="btn cta-btn" onclick="scrollToSection('contact-form')">
                                <i class="fas fa-phone"></i> Schedule Visit
                            </button>
                            <button class="btn cta-btn-secondary" data-bs-toggle="modal" data-bs-target="#pricingModal">
                                <i class="fas fa-download"></i> Get Brochure & Price Sheet
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-form-card">
                        <h3>Get Exclusive Details</h3>
                     <form class="contact-form" method="POST" action="process_form.php" id="contactforms">
                            <input type="hidden" name="form_type" value="prestige_india">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <select class="form-control" name="interested_in" required>
                                        <option value="" disabled selected>Interested In</option>
                                        <option value="investment">Land Investment Opportunities</option>
                                        <option value="luxury">Luxury Apartments</option>
                                        <option value="villas">Exclusive Villas</option>
                                        <option value="commercial">Commercial Spaces</option>
                                        <option value="weekend">Weekend Homes</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <select class="form-control" name="budget" required>
                                        <option value="" disabled selected>Select A Budget Option</option>
                                        <option value="10 Lakh - 1 Cr">10 Lakh - 1 Cr</option>
                                        <option value="1 Cr - 10 Cr">1 Cr - 10 Cr</option>
                                        <option value="10 Cr - 1000 Cr">10 Cr - 1000 Cr</option>
                                        <option value="1000 Cr+">1000 Cr+</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" rows="3" name="message" placeholder="Your Message"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                        </form>
                        <div class="trust-indicators">
                            <p><i class="fas fa-shield-alt"></i> Your privacy is protected</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section class="location-section section-gap" id="location">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">📍 Strategic Living with a Scenic View</h2>
                    <p class="section-subtitle">A home surrounded by Mulagund Lake, over 2000 acres of forest reserve, and prime urban connectivity.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="location-content">
                        <h3>Prime Connectivity</h3>
                        <div class="connectivity-list">
                            <div class="connectivity-item">
                                <div class="connectivity-icon">
                                    <i class="fas fa-plane"></i>
                                </div>
                                <div class="connectivity-details">
                                    <h4>15 mins to Airport</h4>
                                    <p>Rajendra Nagar - Quick access to international travel</p>
                                </div>
                            </div>
                            <div class="connectivity-item">
                                <div class="connectivity-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="connectivity-details">
                                    <h4>30 mins to IT Hubs</h4>
                                    <p>Gachibowli & Banjara Hills - Major business districts</p>
                                </div>
                            </div>
                            <div class="connectivity-item">
                                <div class="connectivity-icon">
                                    <i class="fas fa-road"></i>
                                </div>
                                <div class="connectivity-details">
                                    <h4>Express Connectivity</h4>
                                    <p>10 mins to ORR | 5 mins to PVNR Expressway</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="location-image">
                        <img src="https://vishwakrealty.com/assets/map.jpeg" 
                             alt="Location connectivity map" 
                             class="img-fluid rounded"
                             loading="lazy">
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-12">
                    <div class="nearby-amenities">
                        <h3>Everything Within Reach</h3>
                        <div class="row">
                            <div class="col-md-3 mb-4">
                                <div class="amenity-category">
                                    <i class="fas fa-graduation-cap"></i>
                                    <h4>Education</h4>
                                    <ul>
                                        <li>Solitaire (5 mins)</li>
                                        <li>EDIFY (10 mins)</li>
                                        <li>DPS Aero City (15 mins)</li>
                                        <li>Greenwich Academy (20 mins)</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="amenity-category">
                                    <i class="fas fa-hospital"></i>
                                    <h4>Healthcare</h4>
                                    <ul>
                                        <li>KIMS (10 mins)</li>
                                        <li>LV Prasad Eye (15 mins)</li>
                                        <li>Apollo (20 mins)</li>
                                        <li>Trident (25 mins)</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="amenity-category">
                                    <i class="fas fa-shopping-bag"></i>
                                    <h4>Shopping</h4>
                                    <ul>
                                        <li>Mantra Mall</li>
                                        <li>Forum Mall</li>
                                        <li>Shopping Centers</li>
                                        <li>Local Markets</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="amenity-category">
                                    <i class="fas fa-leaf"></i>
                                    <h4>Nature</h4>
                                    <ul>
                                        <li>Mulagund Lake</li>
                                        <li>2000+ Acres Forest</li>
                                        <li>Green Corridors</li>
                                        <li>Nature Trails</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Living Spaces Section -->
    <section class="living-spaces-section section-gap" id="spaces">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">🛋️ Living Spaces That Speak to You</h2>
                    <p class="section-subtitle">Designed by architect Hafeez Contractor, every layout breathes space, sunlight, and silence.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="architect-info">
                        <div class="architect-badge">
                            <i class="fas fa-award"></i>
                            <span>Designed by Hafeez Contractor</span>
                        </div>
                        <h3>Premium Living Redefined</h3>
                        <div class="space-features">
                            <div class="feature-grid">
                                <div class="feature-item">
                                    <i class="fas fa-home"></i>
                                    <div>
                                        <h4>1, 2, 3 & 4 BHK Units</h4>
                                        <p>Villas & Apartments</p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-expand-arrows-alt"></i>
                                    <div>
                                        <h4>1179 to 3431 sqft</h4>
                                        <p>Spacious apartment sizes</p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-sun"></i>
                                    <div>
                                        <h4>Natural Light & Ventilation</h4>
                                        <p>Large windows, high ventilation</p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-building"></i>
                                    <div>
                                        <h4>4000+ Apartments</h4>
                                        <p>119 villas in Hyderabad's largest township</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="spaces-gallery">
                        <div class="gallery-main">
                            <img src="https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg?auto=compress&cs=tinysrgb&w=800" 
                                 alt="Luxury living room" 
                                 class="img-fluid rounded main-gallery-img"
                                 id="mainGalleryImg"
                                 loading="lazy">
                        </div>
                        <div class="gallery-thumbs">
                            <img src="https://images.pexels.com/photos/1329711/pexels-photo-1329711.jpeg?auto=compress&cs=tinysrgb&w=200" 
                                 alt="Bedroom" 
                                 class="img-fluid rounded thumb-img active" 
                                 data-main="https://images.pexels.com/photos/1329711/pexels-photo-1329711.jpeg?auto=compress&cs=tinysrgb&w=800"
                                 loading="lazy">
                            <img src="https://images.pexels.com/photos/2029731/pexels-photo-2029731.jpeg?auto=compress&cs=tinysrgb&w=200" 
                                 alt="Kitchen" 
                                 class="img-fluid rounded thumb-img" 
                                 data-main="https://images.pexels.com/photos/2029731/pexels-photo-2029731.jpeg?auto=compress&cs=tinysrgb&w=800"
                                 loading="lazy">
                            <img src="https://images.pexels.com/photos/1571453/pexels-photo-1571453.jpeg?auto=compress&cs=tinysrgb&w=200" 
                                 alt="Balcony" 
                                 class="img-fluid rounded thumb-img" 
                                 data-main="https://images.pexels.com/photos/1571453/pexels-photo-1571453.jpeg?auto=compress&cs=tinysrgb&w=800"
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <style>
        #middlesection{
            margin-bottom: 50px;
        }
    </style>
<section id="middlesection">
    <center>
              <div class="col-lg-6">
                    <div class="contact-form-wrapper">
                        <div class="section-heading">
                            <h2 class="section-title">Schedule a Visit Today!</h2>
                            <div class="title-line"></div>
                        </div>
                       <form class="contact-form" method="POST" action="process_form.php" id="contactforms">
                            <input type="hidden" name="form_type" value="prestige_india">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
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
                                        <option value="investment">Land Investment Opportunities</option>
                                        <option value="luxury">Luxury Apartments</option>
                                        <option value="villas">Exclusive Villas</option>
                                        <option value="commercial">Commercial Spaces</option>
                                        <option value="weekend">Weekend Homes</option>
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
                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                        </form>
                    </div>
                </div>
                </center>
</section>
    <!-- Amenities Section -->
    <section class="amenities-section section-gap" id="amenities">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">🎯 Amenities That Define a Lifestyle</h2>
                    <p class="section-subtitle">You're not just moving into a house. You're upgrading your way of life.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="amenity-card">
                        <div class="amenity-icon">
                            <i class="fas fa-swimming-pool"></i>
                        </div>
                        <h4>Premium Pools</h4>
                        <p>Olympic-size Pool, Kids' Pool, Jacuzzi for ultimate relaxation</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="amenity-card">
                        <div class="amenity-icon">
                            <i class="fas fa-spa"></i>
                        </div>
                        <h4>Wellness & Spa</h4>
                        <p>Lakeside Promenade, Meditation Zones, Full-service Spa</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="amenity-card">
                        <div class="amenity-icon">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <h4>Fitness & Sports</h4>
                        <p>Premium Gym, Badminton & Squash Courts, Gaming Room</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="amenity-card">
                        <div class="amenity-icon">
                            <i class="fas fa-glass-cheers"></i>
                        </div>
                        <h4>Social Spaces</h4>
                        <p>2 Premium Clubhouses: Club Glitter & Club Zing, Banquet Hall</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="amenity-card">
                        <div class="amenity-icon">
                            <i class="fas fa-coffee"></i>
                        </div>
                        <h4>Convenience</h4>
                        <p>Café, Convenience Store, Pharmacy, Clinic for daily needs</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="amenity-card">
                        <div class="amenity-icon">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <h4>Entertainment</h4>
                        <p>Indoor Games, Recreation Areas, Community Events</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quality & Trust Section -->
    <section class="quality-section section-gap" id="quality">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">🛠️ Built to Perform – Now and Always</h2>
                    <p class="section-subtitle">When you choose Prestige, you choose precision and peace of mind.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="quality-features">
                        <h3>Premium Construction Standards</h3>
                        <div class="quality-list">
                            <div class="quality-item">
                                <i class="fas fa-certificate"></i>
                                <span>RCC Shear Wall Structure | CRISIL DA1+ Rated</span>
                            </div>
                            <div class="quality-item">
                                <i class="fas fa-gem"></i>
                                <span>Vitrified & Ceramic Tiling, Premium Fixtures</span>
                            </div>
                            <div class="quality-item">
                                <i class="fas fa-plug"></i>
                                <span>Modular Switches, TV/Data/AC Points in all rooms</span>
                            </div>
                            <div class="quality-item">
                                <i class="fas fa-solar-panel"></i>
                                <span>Solar heating for top floors, RO provision in kitchen</span>
                            </div>
                            <div class="quality-item">
                                <i class="fas fa-water"></i>
                                <span>Geysers, Exhaust Fans, Concealed Wiring</span>
                            </div>
                            <div class="quality-item">
                                <i class="fas fa-bolt"></i>
                                <span>100% Backup for Common Areas | Optional DG Backup</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="trust-credentials">
                        <h3>🏆 India's Leading Luxury Developer Since 1986</h3>
                        <p>More than 50,000 families trust Prestige across India's major cities.</p>
                        
                        <div class="credentials-grid">
                            <div class="credential-item">
                                <div class="credential-number">288+</div>
                                <div class="credential-text">Completed Projects</div>
                            </div>
                            <div class="credential-item">
                                <div class="credential-number">172M+</div>
                                <div class="credential-text">Sqft Delivered</div>
                            </div>
                            <div class="credential-item">
                                <div class="credential-number">56</div>
                                <div class="credential-text">Ongoing Projects</div>
                            </div>
                            <div class="credential-item">
                                <div class="credential-number">728+</div>
                                <div class="credential-text">Acre Land Bank</div>
                            </div>
                        </div>
                        
                        <div class="brand-partners">
                            <h4>Trusted Partner Of</h4>
                            <div class="partners">
                                <span class="partner-badge">JW Marriott</span>
                                <span class="partner-badge">Hilton</span>
                                <span class="partner-badge">Sheraton</span>
                                <span class="partner-badge">Conrad</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section section-gap" id="pricing">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">📊 Transparent, Customizable Pricing</h2>
                    <p class="section-subtitle">Get the exact cost, floor plan, and unit availability — no hidden charges.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="pricing-card">
                        <div class="pricing-header">
                            <h3>💰 Apartments Starting at ₹1.1 Cr</h3>
                            <p>📐 Unit Sizes from 1179 to 3431 sqft</p>
                        </div>
                        <div class="pricing-features">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="pricing-feature">
                                        <i class="fas fa-chart-line"></i>
                                        <span>Pre-launch & Early Bird Offers Available</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="pricing-feature">
                                        <i class="fas fa-handshake"></i>
                                        <span>Loan & payment plan assistance on request</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-cta">
                            <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#pricingModal">
                                Get Detailed Price List
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section section-gap" id="contact-form">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="contact-info">
                        <div class="section-heading">
                            <h2 class="section-title">We're here to serve your vision.</h2>
                            <div class="title-line"></div>
                        </div>
                        <div class="office-details">
                            <div class="office-card">
                                <h3>💼 For Land Investors</h3>
                                <p>✔️ 20+ Years of Market Expertise</p>
                                <p>✔️ 450+ Acres Sold in Strategic Zones</p>
                                <p>✔️ Transparent Titles & High ROI Opportunities</p>
                            </div>

                            <div class="office-card">
                                <h3>🌿 For Farmhouse Seekers</h3>
                                <p>✔️ Scenic, Fertile & Accessible Plots</p>
                                <p>✔️ Gated Communities with Green Amenities</p>
                                <p>✔️ Perfect for Wellness, Leisure & Retreats</p>
                            </div>

                            <div class="office-card">
                                <h3>🏙️ For Luxury Apartment Buyers</h3>
                                <p>✔️ Premium Projects with Top Builders (Prestige, Casagrand, more)</p>
                                <p>✔️ Exclusive Launch Offers & Site Visit Privileges</p>
                                <p>✔️ Zero-Brokerage, End-to-End Support</p>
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
                       <form class="contact-form" method="POST" action="process_form.php" id="contactforms">
                            <input type="hidden" name="form_type" value="prestige_india">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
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
                                        <option value="investment">Land Investment Opportunities</option>
                                        <option value="luxury">Luxury Apartments</option>
                                        <option value="villas">Exclusive Villas</option>
                                        <option value="commercial">Commercial Spaces</option>
                                        <option value="weekend">Weekend Homes</option>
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
                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="luxury-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="footer-brand">
                        <h3><i class="fas fa-building"></i> The Prestige City</h3>
                        <p>Rajendra Nagar's most prestigious address</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-links">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="#location">Location</a></li>
                            <li><a href="#amenities">Amenities</a></li>
                            <li><a href="#pricing">Pricing</a></li>
                            <li><a href="#contact-form">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-contact">
                        <h4>Contact Info</h4>
                        <p><i class="fas fa-phone"></i> +91 7799311111</p>
                        <p><i class="fas fa-envelope"></i> vishwakrealty.a@gmail.com</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p>&copy; 2024 The Prestige City. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <p>🔒 Your Privacy. Our Promise. We don't share or sell your information.</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Pricing Modal -->
    <div class="modal fade" id="pricingModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detailed Pricing Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="pricing-table">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Configuration</th>
                                    <th>Area (sqft)</th>
                                    <th>Starting Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2 BHK</td>
                                    <td>1179 - 1350</td>
                                    <td>₹1.1 Cr onwards</td>
                                    <td><span class="badge bg-success">Available</span></td>
                                </tr>
                                <tr>
                                    <td>3 BHK</td>
                                    <td>1650 - 2100</td>
                                    <td>₹1.27 Cr onwards</td>
                                    <td><span class="badge bg-success">Available</span></td>
                                </tr>
                                <tr>
                                    <td>4 BHK</td>
                                    <td>2500 - 3431</td>
                                    <td>₹2.8 Cr onwards</td>
                                    <td><span class="badge bg-warning">Limited</span></td>
                                </tr>
                                <tr>
                                    <td>Luxury Villa</td>
                                    <td>3000+</td>
                                    <td>₹4.5 Cr onwards</td>
                                    <td><span class="badge bg-warning">Premium</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="pricing-note">
                        <p><strong>Note:</strong> Prices are subject to change. Early bird discounts available. Contact us for the latest pricing and payment plans.</p>
                    </div>
                    <div class="text-center mt-4">
                        <button class="btn btn-primary" onclick="scrollToSection('contact-form')" data-bs-dismiss="modal">Schedule Visit for Best Prices</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Icons -->
    <div class="floating-icons">
        <a href="tel:+917799311111" class="call-icon" title="Call Us">
            <i class="fas fa-phone"></i>
        </a>
        <a href="https://wa.me/917799311111" target="_blank" class="whatsapp-icon" title="Chat on WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        // Optimized JavaScript for The Prestige City Website with Form Validation

// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        
        lastScrollTop = scrollTop;
    }, { passive: true });

    // Smooth scrolling for navigation links
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const offsetTop = targetElement.offsetTop - 80;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
                
                // Close mobile navbar if open
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                    navbarCollapse.classList.remove('show');
                }
            }
        });
    });

    // Gallery functionality
    const thumbImages = document.querySelectorAll('.thumb-img');
    const mainGalleryImg = document.getElementById('mainGalleryImg');
    
    thumbImages.forEach(thumb => {
        thumb.addEventListener('click', function() {
            // Remove active class from all thumbs
            thumbImages.forEach(t => t.classList.remove('active'));
            
            // Add active class to clicked thumb
            this.classList.add('active');
            
            // Change main image
            const newSrc = this.getAttribute('data-main');
            if (mainGalleryImg && newSrc) {
                mainGalleryImg.src = newSrc;
            }
        });
    });

    // Form Validation Functions
    function showError(input, message) {
        // Remove existing error
        removeError(input);
        
        // Add error class to input
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        
        // Create and insert error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'form-error';
        errorDiv.textContent = message;
        input.parentNode.appendChild(errorDiv);
    }

    function removeError(input) {
        input.classList.remove('is-invalid');
        const existingError = input.parentNode.querySelector('.form-error');
        if (existingError) {
            existingError.remove();
        }
    }

    function showSuccess(input) {
        removeError(input);
        input.classList.add('is-valid');
        input.classList.remove('is-invalid');
    }

    // Validation Rules
    function validateName(name) {
        const nameRegex = /^[a-zA-Z\s]{2,50}$/;
        if (!name.trim()) {
            return 'Name is required';
        }
        if (!nameRegex.test(name.trim())) {
            return 'Name should contain only letters and spaces (2-50 characters)';
        }
        return null;
    }

    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email.trim()) {
            return 'Email is required';
        }
        if (!emailRegex.test(email.trim())) {
            return 'Please enter a valid email address with @';
        }
        return null;
    }

    function validatePhone(phone) {
        const phoneRegex = /^[6-9]\d{9}$/;
        const cleanPhone = phone.replace(/\D/g, '');
        
        if (!phone.trim()) {
            return 'Phone number is required';
        }
        if (cleanPhone.length !== 10) {
            return 'Phone number must be exactly 10 digits';
        }
        if (!phoneRegex.test(cleanPhone)) {
            return 'Phone number must start with 6, 7, 8, or 9';
        }
        return null;
    }

    function validateSelect(value, fieldName) {
        if (!value || value === '') {
            return `${fieldName} is required`;
        }
        return null;
    }

    function validateField(field) {
        const value = field.value;
        const name = field.name;
        let error = null;

        switch (name) {
            case 'name':
                error = validateName(value);
                break;
            case 'email':
                error = validateEmail(value);
                break;
            case 'phone':
                error = validatePhone(value);
                break;
            case 'interested_in':
                error = validateSelect(value, 'Interest area');
                break;
            case 'budget':
                error = validateSelect(value, 'Budget');
                break;
        }

        if (error) {
            showError(field, error);
            return false;
        } else if (value.trim() !== '') {
            showSuccess(field);
            return true;
        } else {
            removeError(field);
            field.classList.remove('is-valid');
            return true;
        }
    }

    function validateForm(form) {
        const inputs = form.querySelectorAll('input[required], select[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });

        return isValid;
    }

    // Real-time validation
    function addRealTimeValidation(form) {
        const inputs = form.querySelectorAll('input, select');
        
        inputs.forEach(input => {
            // Validate on blur
            input.addEventListener('blur', function() {
                if (this.value.trim() !== '') {
                    validateField(this);
                }
            });

            // Clear validation on focus
            input.addEventListener('focus', function() {
                if (this.classList.contains('is-invalid')) {
                    removeError(this);
                }
            });

            // Phone number formatting and validation
            if (input.type === 'tel') {
                input.addEventListener('input', function() {
                    // Remove non-digits
                    let value = this.value.replace(/\D/g, '');
                    
                    // Limit to 10 digits
                    if (value.length > 10) {
                        value = value.substring(0, 10);
                    }
                    
                    this.value = value;
                    
                    // Validate if 10 digits
                    if (value.length === 10) {
                        validateField(this);
                    } else if (value.length > 0) {
                        showError(this, 'Phone number must be 10 digits');
                    }
                });
            }

            // Email validation on input
            if (input.type === 'email') {
                input.addEventListener('input', function() {
                    if (this.value.includes('@') && this.value.length > 5) {
                        validateField(this);
                    }
                });
            }
        });
    }

    // Form submission handling with validation
    function handleFormSubmit(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            if (!validateForm(form)) {
                // Scroll to first error
                const firstError = form.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                    firstError.focus();
                }
                return;
            }
            
            // Get form data
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            
            // Simulate form submission
            setTimeout(() => {
                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                
                // Show success message
                alert('Thank you for your inquiry! We will contact you soon.');
                
                // Reset form
                form.reset();
                
                // Remove validation classes
                const validatedFields = form.querySelectorAll('.is-valid, .is-invalid');
                validatedFields.forEach(field => {
                    field.classList.remove('is-valid', 'is-invalid');
                });
                
                // Remove error messages
                const errorMessages = form.querySelectorAll('.form-error');
                errorMessages.forEach(error => error.remove());
                
                // Log form data
                console.log('Form submitted:', data);
                
            }, 2000);
        });
    }

    // Initialize forms
    const heroForm = document.getElementById('heroForm');
    const contactForm = document.getElementById('contactForm');
    
    if (heroForm) {
        addRealTimeValidation(heroForm);
        handleFormSubmit(heroForm);
    }
    
    if (contactForm) {
        addRealTimeValidation(contactForm);
        handleFormSubmit(contactForm);
    }

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    const animateElements = document.querySelectorAll('.connectivity-item, .amenity-card, .quality-item, .office-card');
    animateElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });

    // Lazy loading for images
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    }

    // Preload critical images
    const criticalImages = [
        'https://images.pexels.com/photos/1396132/pexels-photo-1396132.jpeg?auto=compress&cs=tinysrgb&w=1200'
    ];
    
    criticalImages.forEach(src => {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.as = 'image';
        link.href = src;
        document.head.appendChild(link);
    });

    // Performance optimization: Debounce function
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Optimized scroll handler
    const optimizedScrollHandler = debounce(function() {
        // Any additional scroll handling can go here
    }, 10);
    
    window.addEventListener('scroll', optimizedScrollHandler, { passive: true });

    // Mobile menu handling
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggler && navbarCollapse) {
        navbarToggler.addEventListener('click', function() {
            navbarCollapse.classList.toggle('show');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!navbarToggler.contains(e.target) && !navbarCollapse.contains(e.target)) {
                navbarCollapse.classList.remove('show');
            }
        });
    }

    // Error handling for images
    const allImages = document.querySelectorAll('img');
    allImages.forEach(img => {
        img.addEventListener('error', function() {
            this.style.display = 'none';
            console.warn('Failed to load image:', this.src);
        });
    });

    // Phone number formatting
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.placeholder = 'Enter 10-digit mobile number';
        input.maxLength = 10;
    });
});

// Global function for scroll to section (used by buttons)
function scrollToSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
        const offsetTop = section.offsetTop - 80;
        window.scrollTo({
            top: offsetTop,
            behavior: 'smooth'
        });
    }
}

// Handle page load performance
window.addEventListener('load', function() {
    // Remove any loading indicators
    document.body.classList.add('loaded');
    
    // Log performance metrics
    if ('performance' in window) {
        const perfData = performance.timing;
        const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
        console.log('Page Load Time:', pageLoadTime + 'ms');
    }
});

// Service Worker registration for better performance (optional)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
            .then(function(registration) {
                console.log('SW registered: ', registration);
            })
            .catch(function(registrationError) {
                console.log('SW registration failed: ', registrationError);
            });
    });
}

// Prevent layout shift
function preventLayoutShift() {
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        if (!img.hasAttribute('width') || !img.hasAttribute('height')) {
            img.addEventListener('load', function() {
                this.style.height = 'auto';
            });
        }
    });
}

// Initialize on load
preventLayoutShift();
    </script>
</body>
</html>