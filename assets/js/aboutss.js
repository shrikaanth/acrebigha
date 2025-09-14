
document.addEventListener('DOMContentLoaded', function() {
  gsap.registerPlugin(ScrollTrigger);

  // Hero section animations
  const heroAnimations = () => {
    gsap.from(".hero-title", {
      duration: 1.2,
      y: 50,
      opacity: 0,
      ease: "power3.out",
      delay: 0.3
    });

    gsap.from(".hero-subtitle", {
      duration: 1.2,
      y: 30,
      opacity: 0,
      delay: 0.6,
      ease: "power3.out"
    });

    gsap.from(".stat-item", {
      duration: 0.8,
      y: 30,
      opacity: 0,
      stagger: 0.2,
      delay: 0.9,
      ease: "power2.out"
    });
  };

  // Foundation section animations
  const foundationAnimations = () => {
    gsap.from(".foundation-content", {
      scrollTrigger: {
        trigger: ".foundation-section",
        start: "top 80%",
        toggleActions: "play none none reverse"
      },
      duration: 1,
      x: -50,
      opacity: 0,
      ease: "power3.out"
    });

    gsap.from(".visual-item", {
      scrollTrigger: {
        trigger: ".foundation-visual",
        start: "top 80%",
        toggleActions: "play none none reverse"
      },
      duration: 1,
      scale: 0.9,
      opacity: 0,
      stagger: 0.2,
      ease: "power3.out"
    });
  };

  // Signature asset animations
  const assetAnimations = () => {
    gsap.from(".asset-image", {
      scrollTrigger: {
        trigger: ".signature-asset",
        start: "top 80%",
        toggleActions: "play none none reverse"
      },
      duration: 1,
      x: -50,
      opacity: 0,
      ease: "power3.out"
    });

    gsap.from(".asset-content", {
      scrollTrigger: {
        trigger: ".signature-asset",
        start: "top 80%",
        toggleActions: "play none none reverse"
      },
      duration: 1,
      x: 50,
      opacity: 0,
      ease: "power3.out"
    });
  };

  // Process timeline animations
  const processAnimations = () => {
    gsap.from(".process-step", {
      scrollTrigger: {
        trigger: ".process-timeline",
        start: "top 85%",
        toggleActions: "play none none reverse"
      },
      duration: 0.8,
      y: 50,
      opacity: 0,
      stagger: 0.2,
      ease: "power3.out"
    });
  };

  // Differentiators animations (FIXED)
  // Differentiators animations - FIXED
const differentiatorAnimations = () => {
  gsap.fromTo(".differentiator-card",
    {
      opacity: 0,
      y: 50,
    },
    {
      scrollTrigger: {
        trigger: ".differentiators-section",
        start: "top 85%", // Trigger earlier
        toggleActions: "play none none reverse",
        once: false,
        onEnter: () => console.log("✅ Differentiators animation triggered!")
      },
      duration: 0.8,
      y: 0,
      opacity: 1,
      stagger: 0.2,
      ease: "power3.out"
    });
};


  // Awards animations (FIXED)
  const awardsAnimations = () => {
    gsap.from(".award-card", {
      scrollTrigger: {
        trigger: ".awards-section",
        start: "top 85%",
        toggleActions: "play none none reverse",
        onEnter: () => console.log("Awards animation triggered!")
      },
      duration: 0.8,
      y: 50,
      opacity: 0,
      stagger: 0.1,
      ease: "power3.out"
    });
  };

  // Target section animations
  const targetAnimations = () => {
    gsap.from(".target-section .col-lg-6:first-child", {
      scrollTrigger: {
        trigger: ".target-section",
        start: "top 80%",
        toggleActions: "play none none reverse"
      },
      duration: 1,
      x: -50,
      opacity: 0,
      ease: "power3.out"
    });

    gsap.from(".target-visual", {
      scrollTrigger: {
        trigger: ".target-section",
        start: "top 80%",
        toggleActions: "play none none reverse"
      },
      duration: 1,
      x: 50,
      opacity: 0,
      ease: "power3.out"
    });
  };

  // CTA section animations
  const ctaAnimations = () => {
    gsap.from(".final-cta .col-lg-8", {
      scrollTrigger: {
        trigger: ".final-cta",
        start: "top 85%",
        toggleActions: "play none none reverse"
      },
      duration: 1,
      y: 30,
      opacity: 0,
      ease: "power3.out"
    });
  };

  // Init all
  heroAnimations();
  foundationAnimations();
  assetAnimations();
  processAnimations();
  differentiatorAnimations();
  awardsAnimations();
  targetAnimations();
  ctaAnimations();

  // Hover animations
  const initHoverAnimations = () => {
    document.querySelectorAll('.differentiator-card').forEach(card => {
      const icon = card.querySelector('.card-icon');
      card.addEventListener('mouseenter', () => {
        gsap.to(icon, { scale: 1.2, rotation: 360, duration: 0.4, ease: "power2.out" });
      });
      card.addEventListener('mouseleave', () => {
        gsap.to(icon, { scale: 1, rotation: 0, duration: 0.4, ease: "power2.out" });
      });
    });

    document.querySelectorAll('.award-card').forEach(card => {
      const icon = card.querySelector('.award-icon');
      card.addEventListener('mouseenter', () => {
        gsap.to(icon, { scale: 1.2, duration: 0.3, ease: "power2.out" });
      });
      card.addEventListener('mouseleave', () => {
        gsap.to(icon, { scale: 1, duration: 0.3, ease: "power2.out" });
      });
    });

    document.querySelectorAll('.visual-item').forEach(item => {
      item.addEventListener('mouseenter', () => {
        gsap.to(item, { scale: 1.05, duration: 0.4, ease: "power2.out" });
      });
      item.addEventListener('mouseleave', () => {
        gsap.to(item, { scale: 1, duration: 0.4, ease: "power2.out" });
      });
    });

    document.querySelectorAll('.process-step').forEach(step => {
      step.addEventListener('mouseenter', () => {
        gsap.to(step.querySelector('.step-content'), {
          y: -5,
          boxShadow: "0 20px 25px rgba(0, 0, 0, 0.1)",
          duration: 0.3
        });
      });
      step.addEventListener('mouseleave', () => {
        gsap.to(step.querySelector('.step-content'), {
          y: 0,
          boxShadow: "0 4px 12px rgba(0, 0, 0, 0.15)",
          duration: 0.3
        });
      });
    });
  };

  initHoverAnimations();

  // Parallax background
  gsap.to(".about-hero-section", {
    scrollTrigger: {
      trigger: ".about-hero-section",
      start: "top top",
      end: "bottom top",
      scrub: 1
    },
    backgroundPosition: "50% 70%",
    ease: "none"
  });

  // Counter animation
  const animateCounters = () => {
    const counters = document.querySelectorAll('.stat-value');
    counters.forEach(counter => {
      const target = counter.textContent;
      const isNumber = /^\d+/.test(target);
      if (isNumber) {
        const finalNumber = parseInt(target.replace(/\D/g, ''));
        const suffix = target.replace(/\d/g, '');
        gsap.from({ value: 0 }, {
          duration: 2,
          value: finalNumber,
          delay: 1,
          ease: "power2.out",
          onUpdate: function () {
            counter.textContent = Math.floor(this.targets()[0].value) + suffix;
          }
        });
      }
    });
  };

  animateCounters();
});
