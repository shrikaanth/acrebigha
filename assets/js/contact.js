// Initialize GSAP
gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', function() {
  // Hero section animations
  gsap.from(".hero-title", {
    duration: 1.2,
    y: 50,
    opacity: 0,
    ease: "power3.out"
  });

  gsap.from(".hero-subtitle", {
    duration: 1.2,
    y: 30,
    opacity: 0,
    delay: 0.3,
    ease: "power3.out"
  });

  // Quick links animation
  gsap.from(".quick-link", {
    duration: 0.8,
    y: 30,
    opacity: 0,
    stagger: 0.2,
    delay: 0.6,
    ease: "power2.out"
  });

  // Office cards animation
  gsap.from(".office-card", {
    scrollTrigger: {
      trigger: ".office-details",
      start: "top 75%",
      toggleActions: "play none none reverse"
    },
    duration: 0.8,
    y: 50,
    opacity: 0,
    stagger: 0.2,
    ease: "power3.out"
  });

  // Contact form animation
  gsap.from(".contact-form-wrapper", {
    scrollTrigger: {
      trigger: ".contact-form-wrapper",
      start: "top 75%",
      toggleActions: "play none none reverse"
    },
    duration: 1,
    y: 50,
    opacity: 0,
    ease: "power3.out"
  });

  // Map animation
  gsap.from(".map-wrapper", {
    scrollTrigger: {
      trigger: ".map-section",
      start: "top 75%",
      toggleActions: "play none none reverse"
    },
    duration: 1,
    scale: 0.95,
    opacity: 0,
    ease: "power3.out"
  });

  // Form validation and submission
  const contactForm = document.getElementById('contactForm');
  
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Add loading state
      const submitButton = this.querySelector('button[type="submit"]');
      const originalText = submitButton.textContent;
      submitButton.textContent = 'Sending...';
      submitButton.disabled = true;
      
      // Simulate form submission
      setTimeout(() => {
        // Reset form
        contactForm.reset();
        
        // Show success message
        alert('Thank you for your message. We will get back to you soon!');
        
        // Reset button
        submitButton.textContent = originalText;
        submitButton.disabled = false;
      }, 1500);
    });
  }

  // Quick link hover animation
  const quickLinks = document.querySelectorAll('.quick-link');
  
  quickLinks.forEach(link => {
    link.addEventListener('mouseenter', () => {
      gsap.to(link, {
        scale: 1.05,
        duration: 0.3,
        ease: "power2.out"
      });
    });
    
    link.addEventListener('mouseleave', () => {
      gsap.to(link, {
        scale: 1,
        duration: 0.3,
        ease: "power2.out"
      });
    });
  });

  // Office card hover animation
  const officeCards = document.querySelectorAll('.office-card');
  
  officeCards.forEach(card => {
    card.addEventListener('mouseenter', () => {
      gsap.to(card, {
        y: -5,
        boxShadow: "0 20px 25px rgba(0, 0, 0, 0.1)",
        duration: 0.3
      });
    });
    
    card.addEventListener('mouseleave', () => {
      gsap.to(card, {
        y: 0,
        boxShadow: "0 4px 12px rgba(0, 0, 0, 0.15)",
        duration: 0.3
      });
    });
  });
});