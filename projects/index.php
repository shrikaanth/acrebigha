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
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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
    <nav class="navbar navbar-expand-lg navbar-light fixed-top custom-navbar">
        <div class="container">
            <a class="navbar-brand" href="#hero">
                <i class="fas fa-building"></i>
                <span>Premium Homes</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#amenities">Amenities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#connectivity">Location</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                
                <div class="navbar-contact">
                    <a href="tel:9381945017" class="btn btn-primary nav-phone">
                        <i class="fas fa-phone"></i>
                        9381945017
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-pattern"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-7">
                    <div class="hero-content">
                        <h4 class="hero-title">
                            🏡 2, 3 & 4 BHK Apartments in Hyderabad's Leading Townships
                        </h4>
                        <p class="hero-subtitle">
                            Prestige City – Rajendra Nagar | Casagrand GS Infinity – Attapur | Godrej Hyderabad (Upcoming)
                        </p>
                        <div class="usp-badge">
                            <i class="fas fa-star"></i>
                            No Broker Markup – Direct Developer Access
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-5">
                    <div class="hero-form-container">
                        <div class="form-card">
                            <h3>📝 Get Brochure, Prices & Book Your Visit Now</h3>
                            <form id="heroForm" class="contact-form">
                                <div class="mb-3">
                                    <input type="text" class="form-control" id="fullName" name="fullName" placeholder="Full Name" required>
                                </div>
                                <div class="mb-3">
                                    <input type="tel" class="form-control" id="mobile" name="mobile" placeholder="Mobile Number" required>
                                </div>
                                <div class="mb-3">
                                    <select class="form-select" id="interestedIn" name="interestedIn" required>
                                        <option value="">Interested In</option>
                                        <option value="2bhk">2 BHK – Upcoming</option>
                                        <option value="3bhk">3 BHK</option>
                                        <option value="4bhk">4 BHK</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success w-100 cta-button">
                                    <i class="fas fa-paper-plane"></i>
                                    Send Me Brochure + Book My Visit
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Reasons Section -->
    <section id="top-reasons" class="section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">🔥 Top Reasons to Register Now</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 col-md-6">
                    <div class="reason-card h-100">
                        <div class="reason-icon">✅</div>
                        <h4>RERA-Approved & Verified Projects</h4>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="reason-card h-100">
                        <div class="reason-icon">✅</div>
                        <h4>2 BHK – Sold Out (Upcoming in one of the most trusted real estate brands in Hyderabad)</h4>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="reason-card h-100">
                        <div class="reason-icon">✅</div>
                        <h4>3 BHK & 4 BHK Premium Apartments from ₹1.65 Cr*</h4>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="reason-card h-100">
                        <div class="reason-icon">✅</div>
                        <h4>30+ World-Class Amenities</h4>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="reason-card h-100">
                        <div class="reason-icon">✅</div>
                        <h4>MIVAN Construction – Leakproof, Long-Lasting</h4>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="reason-card h-100">
                        <div class="reason-icon">✅</div>
                        <h4>Gated Community, Green Views, and Seamless Connectivity</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Highlights Section -->
    <section id="projects" class="section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">🏢 Project Highlights</h2>
            </div>
            <div class="row g-4">
                <!-- Prestige City -->
                <div class="col-lg-4 col-md-6">
                    <div class="project-card h-100">
                        <div class="project-header">
                            <h3>🔹 Prestige City – Rajendra Nagar</h3>
                            <div class="project-stats">
                                <span class="badge bg-light text-dark me-2">4647 Apartments</span>
                                <span class="badge bg-light text-dark">64 Acres Township</span>
                            </div>
                        </div>
                        <div class="project-content">
                            <div class="project-feature mb-3">
                                <strong>Designed by Hafeez Contractor</strong>
                            </div>
                            <div class="sizes-section mb-3">
                                <h5>Sizes:</h5>
                                <ul class="list-unstyled sizes-list">
                                    <li>3 BHK Smart: 1631–1687 sq.ft</li>
                                    <li>3 BHK Prima: 1898–2245 sq.ft</li>
                                    <li>3 BHK Plus: 2433 sq.ft</li>
                                    <li>4 BHK: 3348–3431 sq.ft</li>
                                </ul>
                            </div>
                            <div class="project-highlights">
                                <div class="highlight mb-2">Massive Club Zing & Club Glitter</div>
                                <div class="highlight mb-2">Overlooks Mulagund Lake and 2000+ acres of forest</div>
                                <div class="highlight">Proximity to Airport, Financial District, ORR</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Casagrand GS Infinity -->
                <div class="col-lg-4 col-md-6">
                    <div class="project-card h-100">
                        <div class="project-header">
                            <h3>🔹 Casagrand GS Infinity – Attapur</h3>
                            <div class="project-stats">
                                <span class="badge bg-light text-dark me-2">35-Floor Glass Façade Towers</span>
                                <span class="badge bg-light text-dark">Manhattan Design</span>
                            </div>
                        </div>
                        <div class="project-content">
                            <div class="sizes-section mb-3">
                                <h5>Configurations:</h5>
                                <ul class="list-unstyled sizes-list">
                                    <li>3 BHK – 2375 sq.ft</li>
                                    <li>4 BHK – 2949 sq.ft</li>
                                    <li>4 BHK Floor Villas – 3897 sq.ft</li>
                                </ul>
                            </div>
                            <div class="project-highlights">
                                <div class="highlight mb-2">41,000 Sq.ft Clubhouse</div>
                                <div class="highlight mb-2">Rooftop Infinity Pool, Sky Cinema, 100+ Amenities</div>
                                <div class="highlight mb-2">275 Ft Entrance Arch | Golkonda Fort View Homes</div>
                                <div class="highlight">Just 30 Mins from Gachibowli & Jubilee Hills</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Godrej Hyderabad -->
                <div class="col-lg-4 col-md-6">
                    <div class="project-card upcoming h-100">
                        <div class="project-header">
                            <h3>🔹 2 BHK Apartments (Godrej Hyderabad – Upcoming)</h3>
                            <span class="badge bg-warning status-badge">Coming Soon</span>
                        </div>
                        <div class="project-content">
                            <div class="project-feature sold-out mb-3">
                                <strong>Status: Sold Out in Other Projects</strong>
                            </div>
                            <div class="project-highlights">
                                <div class="highlight mb-2">Upcoming launch by India's No. 1 Trusted Real Estate Brand</div>
                                <div class="highlight">Register now for pre-launch access, pricing & plans</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Amenities Section -->
    <section id="amenities" class="section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">🏗️ What's Inside These Townships</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="amenity-card h-100 text-center">
                        <div class="amenity-icon mx-auto mb-3">
                            <i class="fas fa-building"></i>
                        </div>
                        <h4>MIVAN Construction</h4>
                        <p>Durable & Crack-Free Walls</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="amenity-card h-100 text-center">
                        <div class="amenity-icon mx-auto mb-3">
                            <i class="fas fa-swimming-pool"></i>
                        </div>
                        <h4>Premium Amenities</h4>
                        <p>Sky Pool, Gym, Spa, Co-working Pods</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="amenity-card h-100 text-center">
                        <div class="amenity-icon mx-auto mb-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Social Spaces</h4>
                        <p>Clubhouses, Banquet Halls, Gaming Rooms</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="amenity-card h-100 text-center">
                        <div class="amenity-icon mx-auto mb-3">
                            <i class="fas fa-home"></i>
                        </div>
                        <h4>Smart Features</h4>
                        <p>Smart Home Access, Security with CCTV</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="amenity-card h-100 text-center">
                        <div class="amenity-icon mx-auto mb-3">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Security & Comfort</h4>
                        <p>Gated Entry, High-Speed Lifts, Power Backup</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Connectivity Section -->
    <section id="connectivity" class="section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">📍 Connectivity & Infrastructure</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="connectivity-card h-100 text-center">
                        <div class="connectivity-icon mx-auto mb-3">
                            <i class="fas fa-plane"></i>
                        </div>
                        <h4>15 Mins</h4>
                        <p>Rajiv Gandhi International Airport</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="connectivity-card h-100 text-center">
                        <div class="connectivity-icon mx-auto mb-3">
                            <i class="fas fa-building"></i>
                        </div>
                        <h4>30–35 Mins</h4>
                        <p>Gachibowli, Jubilee Hills, Financial District</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="connectivity-card h-100 text-center">
                        <div class="connectivity-icon mx-auto mb-3">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Within 20 Mins</h4>
                        <p>DPS, Solitaire, EDIFY Schools</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="connectivity-card h-100 text-center">
                        <div class="connectivity-icon mx-auto mb-3">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <h4>Nearby</h4>
                        <p>KIMS, Apollo, LV Prasad, Shadan</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="connectivity-card h-100 text-center">
                        <div class="connectivity-icon mx-auto mb-3">
                            <i class="fas fa-road"></i>
                        </div>
                        <h4>Connected</h4>
                        <p>ORR, PVNR Expressway & Metro Corridors</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mid Page Form -->
    <section id="mid-form" class="section py-5 form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-4">
                        <h2 class="text-white">📝 Still Exploring? Let's Help You Shortlist</h2>
                    </div>
                    <div class="form-container">
                        <form id="midForm" class="contact-form">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="name" placeholder="Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="tel" class="form-control" name="mobile" placeholder="Mobile" required>
                                </div>
                                <div class="col-12">
                                    <select class="form-select" name="looking_for" required>
                                        <option value="">What You're Looking For</option>
                                        <option value="2bhk">2 BHK</option>
                                        <option value="3bhk">3 BHK</option>
                                        <option value="4bhk">4 BHK</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success w-100 cta-button">
                                        <i class="fas fa-paper-plane"></i>
                                        Send Me All Details
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section id="why-choose" class="section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">🛡️ Why Choose Us</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="why-choose-card h-100 text-center">
                        <div class="why-choose-number">450+</div>
                        <h4>Acres Sold by Our Team</h4>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-choose-card h-100 text-center">
                        <div class="why-choose-number">20+</div>
                        <h4>Years in Hyderabad Real Estate</h4>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-choose-card h-100 text-center">
                        <div class="why-choose-icon mx-auto mb-3">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4>Inventory from India's Most Respected Developers</h4>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-choose-card h-100 text-center">
                        <div class="why-choose-icon mx-auto mb-3">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4>Transparent Deals | Zero Brokerage | Priority Access</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">📞 Get In Touch</h2>
                <p class="lead">Ready to find your dream home? Contact us today!</p>
            </div>
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="contact-info">
                        <div class="contact-item mb-4">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon me-3">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Call Us</h4>
                                    <p class="mb-0">+91 9381945017</p>
                                </div>
                            </div>
                        </div>
                        <div class="contact-item mb-4">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon me-3">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>WhatsApp</h4>
                                    <p class="mb-0">Chat with us instantly</p>
                                </div>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon me-3">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Visit Us</h4>
                                    <p class="mb-0">Hyderabad, Telangana</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-form-container">
                        <form id="contactForm" class="contact-form">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required>
                                </div>
                                <div class="col-12">
                                    <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                                </div>
                                <div class="col-12">
                                    <select class="form-select" name="project_interest" required>
                                        <option value="">Select Project Interest</option>
                                        <option value="prestige-city">Prestige City - Rajendra Nagar</option>
                                        <option value="casagrand-infinity">Casagrand GS Infinity - Attapur</option>
                                        <option value="godrej-upcoming">Godrej Hyderabad - Upcoming</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control" name="message" placeholder="Your Message" rows="4"></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 cta-button">
                                        <i class="fas fa-paper-plane"></i>
                                        Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="footer-section">
                        <div class="footer-logo mb-3">
                            <i class="fas fa-building"></i>
                            <span>Premium Homes</span>
                        </div>
                        <p>Your trusted partner in finding premium apartments in Hyderabad's leading townships. Experience luxury living with world-class amenities and unmatched connectivity.</p>
                        <div class="social-links">
                            <a href="#" class="social-link me-2"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="social-link me-2"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-section">
                        <h4>Quick Links</h4>
                        <ul class="list-unstyled footer-links">
                            <li><a href="#hero">Home</a></li>
                            <li><a href="#projects">Projects</a></li>
                            <li><a href="#amenities">Amenities</a></li>
                            <li><a href="#connectivity">Location</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-section">
                        <h4>Projects</h4>
                        <ul class="list-unstyled footer-links">
                            <li><a href="#projects">Prestige City</a></li>
                            <li><a href="#projects">Casagrand GS Infinity</a></li>
                            <li><a href="#projects">Godrej Hyderabad</a></li>
                            <li><a href="#amenities">Amenities</a></li>
                            <li><a href="#connectivity">Connectivity</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="footer-section">
                        <h4>Contact Info</h4>
                        <div class="footer-contact">
                            <div class="footer-contact-item mb-2">
                                <i class="fas fa-phone me-2"></i>
                                <span>+91 9381945017</span>
                            </div>
                            <div class="footer-contact-item mb-2">
                                <i class="fas fa-envelope me-2"></i>
                                <span>info@premiumhomes.com</span>
                            </div>
                            <div class="footer-contact-item">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <span>Hyderabad, Telangana</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024 Premium Homes. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="footer-bottom-links">
                        <a href="#" class="me-3">Privacy Policy</a>
                        <a href="#" class="me-3">Terms of Service</a>
                        <a href="#">RERA</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Sticky Footer -->
    <div class="sticky-footer">
        <div class="container">
            <div class="row g-2">
                <div class="col-6">
                    <a href="tel:9381945017" class="btn btn-primary w-100 call-btn">
                        <i class="fas fa-phone"></i>
                        <span>Call Now<br>📞 9381945017</span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="https://wa.me/919381945017" class="btn btn-success w-100 whatsapp-btn" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp<br>💬 Chat Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="script.js"></script>
</body>
</html>