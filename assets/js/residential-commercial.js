// Initialize GSAP
gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', function() {
  // Hero section animation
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

  // Project cards stagger animation
  gsap.from(".project-card", {
    scrollTrigger: {
      trigger: ".projects-grid",
      start: "top 75%",
      toggleActions: "play none none reverse"
    },
    duration: 0.8,
    y: 50,
    opacity: 0,
    stagger: 0.2,
    ease: "power3.out"
  });

  // Amenity cards animation
  gsap.from(".amenity-card", {
    scrollTrigger: {
      trigger: ".amenities-section",
      start: "top 75%",
      toggleActions: "play none none reverse"
    },
    duration: 0.6,
    y: 30,
    opacity: 0,
    stagger: 0.15,
    ease: "power2.out"
  });

  // Category titles animation
  gsap.from(".category-title", {
    scrollTrigger: {
      trigger: ".category-title",
      start: "top 85%",
      toggleActions: "play none none reverse"
    },
    duration: 0.8,
    x: -50,
    opacity: 0,
    ease: "power3.out"
  });

  // Project card hover animation
  const projectCards = document.querySelectorAll('.project-card');
  
  projectCards.forEach(card => {
    const image = card.querySelector('.project-image');
    
    card.addEventListener('mouseenter', () => {
      gsap.to(image, {
        scale: 1.1,
        duration: 0.4,
        ease: "power2.out"
      });
    });
    
    card.addEventListener('mouseleave', () => {
      gsap.to(image, {
        scale: 1,
        duration: 0.4,
        ease: "power2.out"
      });
    });
  });

  // CTA section parallax effect
  gsap.to(".cta-section", {
    scrollTrigger: {
      trigger: ".cta-section",
      start: "top bottom",
      end: "bottom top",
      scrub: 1
    },
    backgroundPosition: "50% 70%",
    ease: "none"
  });
});