// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
  // Initialize all components
  initNavigation();
  initAnimations();
  
  // Initialize counters when they come into view
  const counterElements = document.querySelectorAll('.counter');
  
  // Setup Intersection Observer for counters
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const element = entry.target;
        const target = parseInt(element.getAttribute('data-count'));
        countUp(element, target);
        counterObserver.unobserve(element);
      }
    });
  }, { threshold: 0.5 });
  
  // Observe all counter elements
  counterElements.forEach(counter => {
    counterObserver.observe(counter);
  });
  
  // Counter animation function
  function countUp(element, target) {
    let count = 0;
    const speed = 2000 / target; // Adjust for consistent animation duration
    const increment = target / 100;
    
    const timer = setInterval(() => {
      count += increment;
      
      // Update the element with formatted number
      element.textContent = Math.floor(count).toLocaleString();
      
      if (count >= target) {
        element.textContent = target.toLocaleString();
        clearInterval(timer);
      }
    }, speed);
  }
  
  // Form submission handler (prevent default for demo)
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      alert('Form submission successful! (This is a demo)');
      form.reset();
    });
  });
});