// Initialize GSAP animations
function initAnimations() {
  // Register ScrollTrigger plugin
  gsap.registerPlugin(ScrollTrigger);
  
  // Hero section animations
  gsap.from(".hero-content", {
    duration: 1.5,
    y: 50,
    opacity: 0,
    ease: "power3.out"
  });
  
  gsap.from(".hero-badge", {
    duration: 1,
    y: 50,
    opacity: 0,
    delay: 0.8,
    ease: "back.out(1.7)"
  });
  
  // Animate elements with data-animation attribute
  const animatedElements = document.querySelectorAll('[data-animation]');
  
  animatedElements.forEach(element => {
    const animation = element.getAttribute('data-animation');
    const delay = element.getAttribute('data-delay') || 0;
    
    let animationProps = {};
    
    // Define animation properties based on animation type
    switch(animation) {
      case 'fadeIn':
        animationProps = {
          opacity: 0,
          y: 20,
          duration: 1,
          delay: parseFloat(delay),
          ease: "power2.out"
        };
        break;
      case 'fadeInLeft':
        animationProps = {
          opacity: 0,
          x: -50,
          duration: 1,
          delay: parseFloat(delay),
          ease: "power2.out"
        };
        break;
      case 'fadeInRight':
        animationProps = {
          opacity: 0,
          x: 50,
          duration: 1,
          delay: parseFloat(delay),
          ease: "power2.out"
        };
        break;
      case 'fadeInUp':
        animationProps = {
          opacity: 0,
          y: 50,
          duration: 1,
          delay: parseFloat(delay),
          ease: "power2.out"
        };
        break;
      case 'zoomIn':
        animationProps = {
          opacity: 0,
          scale: 0.5,
          duration: 1,
          delay: parseFloat(delay),
          ease: "back.out(1.7)"
        };
        break;
      default:
        animationProps = {
          opacity: 0,
          y: 20,
          duration: 1,
          delay: parseFloat(delay),
          ease: "power2.out"
        };
    }
    
    // Create scroll trigger animation
    gsap.from(element, {
      scrollTrigger: {
        trigger: element,
        start: "top 85%",
        toggleActions: "play none none none"
      },
      ...animationProps
    });
  });
  
  // Staggered animations for feature cards
  gsap.from(".feature-card", {
    scrollTrigger: {
      trigger: ".why-us-section",
      start: "top 75%"
    },
    opacity: 0,
    y: 50,
    stagger: 0.15,
    duration: 0.8,
    ease: "power3.out"
  });
  
  // Staggered animations for project cards
  gsap.from(".project-card", {
    scrollTrigger: {
      trigger: ".projects-section",
      start: "top 75%"
    },
    opacity: 0,
    y: 50,
    stagger: 0.15,
    duration: 0.8,
    ease: "power3.out"
  });
  
  // Subtle parallax effect for background elements
  gsap.to(".legacy-section", {
    scrollTrigger: {
      trigger: ".legacy-section",
      start: "top bottom",
      end: "bottom top",
      scrub: true
    },
    backgroundPosition: "50% 30%",
    ease: "none"
  });
  
  // Animate record cards on hover
  const recordCards = document.querySelectorAll('.record-card');
  recordCards.forEach(card => {
    card.addEventListener('mouseenter', () => {
      gsap.to(card, {
        y: -10,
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
  
  // Project card hover effect
  const projectCards = document.querySelectorAll('.project-card');
  projectCards.forEach(card => {
    const image = card.querySelector('.project-img');
    
    card.addEventListener('mouseenter', () => {
      gsap.to(image, {
        scale: 1.05,
        duration: 0.5,
        ease: "power2.out"
      });
    });
    
    card.addEventListener('mouseleave', () => {
      gsap.to(image, {
        scale: 1,
        duration: 0.5,
        ease: "power2.out"
      });
    });
  });
}