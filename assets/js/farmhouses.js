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

  // Hero features animation
  gsap.from(".feature-item", {
    duration: 0.8,
    y: 30,
    opacity: 0,
    stagger: 0.2,
    delay: 0.6,
    ease: "power2.out"
  });

  // Farmhouse cards stagger animation
  gsap.from(".farmhouse-card", {
    scrollTrigger: {
      trigger: ".farmhouse-projects",
      start: "top 75%",
      toggleActions: "play none none reverse"
    },
    duration: 0.8,
    y: 50,
    opacity: 0,
    stagger: 0.2,
    ease: "power3.out"
  });

  // Amenities animation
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

  // Lifestyle features animation
  gsap.from(".lifestyle-features .feature-item", {
    scrollTrigger: {
      trigger: ".lifestyle-features",
      start: "top 80%",
      toggleActions: "play none none reverse"
    },
    duration: 0.6,
    x: -50,
    opacity: 0,
    stagger: 0.15,
    ease: "power2.out"
  });

  // Gallery items animation
  gsap.from(".gallery-item", {
    scrollTrigger: {
      trigger: ".gallery-grid",
      start: "top 75%",
      toggleActions: "play none none reverse"
    },
    duration: 1,
    scale: 0.9,
    opacity: 0,
    stagger: 0.2,
    ease: "power3.out"
  });

  // Farmhouse card hover animation
  const farmhouseCards = document.querySelectorAll('.farmhouse-card');
  
  farmhouseCards.forEach(card => {
    const image = card.querySelector('.farmhouse-image');
    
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

  // Amenity card hover animation
  const amenityCards = document.querySelectorAll('.amenity-card');
  
  amenityCards.forEach(card => {
    const icon = card.querySelector('.amenity-icon');
    
    card.addEventListener('mouseenter', () => {
      gsap.to(icon, {
        scale: 1.1,
        rotation: 360,
        duration: 0.4,
        ease: "power2.out"
      });
    });
    
    card.addEventListener('mouseleave', () => {
      gsap.to(icon, {
        scale: 1,
        rotation: 0,
        duration: 0.4,
        ease: "power2.out"
      });
    });
  });

  // Gallery item hover animation
  const galleryItems = document.querySelectorAll('.gallery-item');
  
  galleryItems.forEach(item => {
    item.addEventListener('mouseenter', () => {
      gsap.to(item, {
        scale: 1.05,
        duration: 0.4,
        ease: "power2.out"
      });
    });
    
    item.addEventListener('mouseleave', () => {
      gsap.to(item, {
        scale: 1,
        duration: 0.4,
        ease: "power2.out"
      });
    });
  });
});