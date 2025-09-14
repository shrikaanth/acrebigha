// Navigation functionality
document.addEventListener('DOMContentLoaded', function() {
  const navbar = document.getElementById('mainNav');
  const navLinks = document.querySelectorAll('.nav-link');
  const navbarToggler = document.querySelector('.navbar-toggler');
  const navbarCollapse = document.querySelector('.navbar-collapse');
  
  // Handle navbar background change on scroll (for enhanced shadow and padding)
  function handleScroll() {
    if (window.scrollY > 50) {
      navbar.classList.add('navbar-scrolled');
    } else {
      navbar.classList.remove('navbar-scrolled');
    }
  }

  window.addEventListener('scroll', handleScroll);
  
  // Initial check for scroll position
  handleScroll();
  
  // Handle mobile menu
  if (navbarToggler && navbarCollapse) {
    navbarToggler.addEventListener('click', () => {
      const isExpanded = navbarCollapse.classList.contains('show');
      
      if (!isExpanded) {
        navbar.classList.add('navbar-scrolled');
      } else if (window.scrollY <= 50) {
        navbar.classList.remove('navbar-scrolled');
      }
    });
  }

  // Smooth scroll for navigation links
  navLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      
      if (href.startsWith('#') && href !== '#') {
        e.preventDefault();
        const targetId = href;
        const targetElement = document.querySelector(targetId);
        
        if (targetElement) {
          // Close mobile menu if open
          if (navbarCollapse && navbarCollapse.classList.contains('show')) {
            navbarToggler.click();
          }
          
          const navHeight = navbar.offsetHeight;
          const targetPosition = targetElement.offsetTop - navHeight;
          
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      }
    });
  });

  // Active link highlighting
  function updateActiveLink() {
    const scrollPosition = window.scrollY;
    
    document.querySelectorAll('section[id]').forEach(section => {
      const sectionTop = section.offsetTop - navbar.offsetHeight - 100;
      const sectionBottom = sectionTop + section.offsetHeight;
      const sectionId = section.getAttribute('id');
      
      if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
        navLinks.forEach(link => {
          link.classList.remove('active');
          if (link.getAttribute('href') === `#${sectionId}`) {
            link.classList.add('active');
          }
        });
      }
    });
  }

  window.addEventListener('scroll', updateActiveLink);
  updateActiveLink();
});