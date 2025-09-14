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

  // Hero stats animation
  gsap.from(".stat-item", {
    duration: 0.8,
    y: 30,
    opacity: 0,
    stagger: 0.2,
    delay: 0.6,
    ease: "power2.out"
  });

  // Investment cards stagger animation
  gsap.from(".investment-card", {
    scrollTrigger: {
      trigger: ".investment-opportunities",
      start: "top 75%",
      toggleActions: "play none none reverse"
    },
    duration: 0.8,
    y: 50,
    opacity: 0,
    stagger: 0.2,
    ease: "power3.out"
  });

  // Benefits animation
  gsap.from(".benefit-item", {
    scrollTrigger: {
      trigger: ".benefits-list",
      start: "top 80%",
      toggleActions: "play none none reverse"
    },
    duration: 0.6,
    x: -50,
    opacity: 0,
    stagger: 0.15,
    ease: "power2.out"
  });

  // Investment graph animation
  gsap.from(".investment-graph", {
    scrollTrigger: {
      trigger: ".investment-graph",
      start: "top 75%",
      toggleActions: "play none none reverse"
    },
    duration: 1,
    scale: 0.9,
    opacity: 0,
    ease: "power3.out"
  });

  // Process steps animation
  gsap.from(".process-step", {
    scrollTrigger: {
      trigger: ".process-timeline",
      start: "top 80%",
      toggleActions: "play none none reverse"
    },
    duration: 0.8,
    y: 30,
    opacity: 0,
    stagger: 0.2,
    ease: "power2.out"
  });

  // Investment card hover animation
  const investmentCards = document.querySelectorAll('.investment-card');
  
  investmentCards.forEach(card => {
    const image = card.querySelector('.investment-image');
    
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

  // Benefit item hover animation
  const benefitItems = document.querySelectorAll('.benefit-item');
  
  benefitItems.forEach(item => {
    const icon = item.querySelector('.benefit-icon');
    
    item.addEventListener('mouseenter', () => {
      gsap.to(icon, {
        scale: 1.1,
        rotation: 360,
        duration: 0.4,
        ease: "power2.out"
      });
    });
    
    item.addEventListener('mouseleave', () => {
      gsap.to(icon, {
        scale: 1,
        rotation: 0,
        duration: 0.4,
        ease: "power2.out"
      });
    });
  });
});