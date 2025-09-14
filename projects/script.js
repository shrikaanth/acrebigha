// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functionality
    initializeNavigation();
    initializeForms();
    initializeAnimations();
    initializeStickyFooter();
    initializeScrollEffects();
    initializeContactButtons();
});

// Navigation
function initializeNavigation() {
    const navbar = document.querySelector('.custom-navbar');
    const navLinks = document.querySelectorAll('.nav-link');

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Smooth scrolling for navigation links
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const offsetTop = targetElement.offsetTop - 80; // Account for fixed navbar
                
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });

                // Close mobile menu if open
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                    bsCollapse.hide();
                }
            }
        });
    });

    // Active navigation link highlighting
    updateActiveNavLink();
}

function updateActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    
    window.addEventListener('scroll', throttle(() => {
        let current = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 100;
            const sectionHeight = section.offsetHeight;
            
            if (window.pageYOffset >= sectionTop && 
                window.pageYOffset < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${current}`) {
                link.classList.add('active');
            }
        });
    }, 100));
}

// Form Handling
function initializeForms() {
    // Hero Form
    const heroForm = document.getElementById('heroForm');
    if (heroForm) {
        heroForm.addEventListener('submit', handleFormSubmit);
    }

    // Mid Page Form
    const midForm = document.getElementById('midForm');
    if (midForm) {
        midForm.addEventListener('submit', handleFormSubmit);
    }

    // Contact Form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', handleFormSubmit);
    }

    // Add input validation
    addInputValidation();
}

function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validate form data
    if (validateFormData(data)) {
        // Show loading state
        showLoadingState(form);
        
        // Simulate form submission
        setTimeout(() => {
            showSuccessMessage(form);
            form.reset();
        }, 2000);
        
        // Log form data (in real implementation, send to server)
        console.log('Form submitted:', data);
        
        // Track form submission (for analytics)
        trackFormSubmission(form.id, data);
    }
}

function validateFormData(data) {
    const errors = [];
    
    // Validate name
    if (!data.fullName && !data.name) {
        errors.push('Name is required');
    }
    
    // Validate mobile number
    const mobile = data.mobile || data.phone;
    const mobilePattern = /^[6-9]\d{9}$/;
    if (!mobile) {
        errors.push('Mobile number is required');
    } else if (!mobilePattern.test(mobile)) {
        errors.push('Please enter a valid 10-digit mobile number');
    }
    
    // Validate email if present
    if (data.email) {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(data.email)) {
            errors.push('Please enter a valid email address');
        }
    }
    
    // Validate selection
    if (!data.interestedIn && !data.looking_for && !data.project_interest) {
        errors.push('Please select your preference');
    }
    
    if (errors.length > 0) {
        showErrorMessages(errors);
        return false;
    }
    
    return true;
}

function showLoadingState(form) {
    const submitBtn = form.querySelector('.cta-button, .btn[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    submitBtn.disabled = true;
    submitBtn.style.opacity = '0.7';
    
    // Store original text for restoration
    submitBtn.setAttribute('data-original-text', originalText);
}

function showSuccessMessage(form) {
    const submitBtn = form.querySelector('.cta-button, .btn[type="submit"]');
    const originalText = submitBtn.getAttribute('data-original-text');
    
    // Show success state
    submitBtn.innerHTML = '<i class="fas fa-check"></i> Sent Successfully!';
    submitBtn.style.background = 'linear-gradient(45deg, #059669, #10b981)';
    
    // Reset after 3 seconds
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
        submitBtn.style.background = '';
    }, 3000);
    
    // Show notification
    showNotification('Thank you! We will contact you shortly.', 'success');
}

function showErrorMessages(errors) {
    const errorMessage = errors.join(', ');
    showNotification(errorMessage, 'error');
}

function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
            <button class="notification-close">&times;</button>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        z-index: 10000;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        transform: translateX(400px);
        transition: transform 0.3s ease;
        max-width: 400px;
    `;
    
    notification.querySelector('.notification-content').style.cssText = `
        display: flex;
        align-items: center;
        gap: 10px;
    `;
    
    notification.querySelector('.notification-close').style.cssText = `
        background: none;
        border: none;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        margin-left: auto;
    `;
    
    // Add to DOM
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        removeNotification(notification);
    }, 5000);
    
    // Add close functionality
    notification.querySelector('.notification-close').addEventListener('click', () => {
        removeNotification(notification);
    });
}

function removeNotification(notification) {
    notification.style.transform = 'translateX(400px)';
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 300);
}

function addInputValidation() {
    // Real-time mobile number validation
    const mobileInputs = document.querySelectorAll('input[type="tel"]');
    mobileInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, ''); // Remove non-digits
            if (value.length > 10) {
                value = value.slice(0, 10);
            }
            e.target.value = value;
            
            // Visual feedback
            if (value.length === 10 && /^[6-9]/.test(value)) {
                e.target.style.borderColor = '#10b981';
            } else if (value.length > 0) {
                e.target.style.borderColor = '#ef4444';
            } else {
                e.target.style.borderColor = '#e5e7eb';
            }
        });
    });

    // Name validation
    const nameInputs = document.querySelectorAll('input[type="text"]');
    nameInputs.forEach(input => {
        if (input.name === 'name' || input.name === 'fullName') {
            input.addEventListener('input', function(e) {
                const value = e.target.value;
                // Allow only letters and spaces
                e.target.value = value.replace(/[^a-zA-Z\s]/g, '');
            });
        }
    });

    // Email validation
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function(e) {
            const value = e.target.value;
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (value && !emailPattern.test(value)) {
                e.target.style.borderColor = '#ef4444';
            } else if (value) {
                e.target.style.borderColor = '#10b981';
            } else {
                e.target.style.borderColor = '#e5e7eb';
            }
        });
    });
}

// Animation and Visual Effects
function initializeAnimations() {
    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);

    // Observe all cards and sections
    const animateElements = document.querySelectorAll(`
        .reason-card, .project-card, .amenity-card, 
        .connectivity-card, .why-choose-card, .form-card,
        .contact-item, .contact-form-container
    `);
    
    animateElements.forEach(el => {
        el.classList.add('animate-ready');
        observer.observe(el);
    });

    // Add CSS for animations
    addAnimationStyles();
}

function addAnimationStyles() {
    const style = document.createElement('style');
    style.textContent = `
        .animate-ready {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }
        
        .animate-in {
            opacity: 1;
            transform: translateY(0);
        }
        
        .animate-ready:nth-child(odd) {
            transform: translateY(30px) translateX(-20px);
        }
        
        .animate-ready:nth-child(even) {
            transform: translateY(30px) translateX(20px);
        }
    `;
    document.head.appendChild(style);
}

// Sticky Footer Management
function initializeStickyFooter() {
    const stickyFooter = document.querySelector('.sticky-footer');
    const footer = document.querySelector('.footer');
    
    // Show/hide sticky footer based on scroll position
    function toggleStickyFooter() {
        const footerRect = footer.getBoundingClientRect();
        const isFooterVisible = footerRect.top < window.innerHeight;
        
        if (isFooterVisible) {
            stickyFooter.style.transform = 'translateY(100%)';
        } else {
            stickyFooter.style.transform = 'translateY(0)';
        }
    }
    
    window.addEventListener('scroll', throttle(toggleStickyFooter, 100));
    toggleStickyFooter(); // Initial check
}

// Scroll Effects
function initializeScrollEffects() {
    // Hero parallax effect (only for hero section)
    const heroSection = document.querySelector('.hero-section');
    const heroPattern = document.querySelector('.hero-pattern');
    
    function updateHeroParallax() {
        const scrolled = window.pageYOffset;
        const heroHeight = heroSection.offsetHeight;
        
        if (scrolled < heroHeight) {
            const parallaxSpeed = scrolled * 0.3;
            if (heroPattern) {
                heroPattern.style.transform = `translateY(${parallaxSpeed}px)`;
            }
        }
    }
    
    window.addEventListener('scroll', throttle(updateHeroParallax, 16));
}

// Contact Button Functionality
function initializeContactButtons() {
    // Track clicks on contact buttons
    const callBtns = document.querySelectorAll('.call-btn, .nav-phone');
    const whatsappBtns = document.querySelectorAll('.whatsapp-btn');
    
    callBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            trackEvent('Contact', 'Phone Call', '919752705316');
        });
    });
    
    whatsappBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            trackEvent('Contact', 'WhatsApp', '919752705316');
        });
    });
}

// Utility Functions
function throttle(func, wait) {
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

// Analytics and Tracking
function trackFormSubmission(formId, data) {
    // Track form submissions for analytics
    console.log(`Form ${formId} submitted:`, data);
    
    // Example: Google Analytics event
    if (typeof gtag !== 'undefined') {
        gtag('event', 'form_submit', {
            form_id: formId,
            interested_in: data.interestedIn || data.looking_for || data.project_interest
        });
    }
}

function trackEvent(category, action, label) {
    console.log(`Event tracked: ${category} - ${action} - ${label}`);
    
    // Example: Google Analytics event
    if (typeof gtag !== 'undefined') {
        gtag('event', action, {
            event_category: category,
            event_label: label
        });
    }
}

// Smooth Scrolling for Internal Links
document.addEventListener('click', function(e) {
    if (e.target.matches('a[href^="#"]')) {
        e.preventDefault();
        
        const targetId = e.target.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        
        if (targetElement) {
            const offsetTop = targetElement.offsetTop - 80; // Account for fixed navbar
            
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    }
});

// Page Visibility API for pause/resume animations
document.addEventListener('visibilitychange', function() {
    const animations = document.querySelectorAll('.hero-pattern');
    
    if (document.hidden) {
        animations.forEach(el => {
            el.style.animationPlayState = 'paused';
        });
    } else {
        animations.forEach(el => {
            el.style.animationPlayState = 'running';
        });
    }
});

// Performance monitoring
function monitorPerformance() {
    // Monitor page load performance
    window.addEventListener('load', () => {
        const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
        console.log(`Page load time: ${loadTime}ms`);
        
        // Track slow loading times
        if (loadTime > 3000) {
            trackEvent('Performance', 'Slow Load', loadTime.toString());
        }
    });
}

// Initialize performance monitoring
monitorPerformance();

// Error handling
window.addEventListener('error', function(e) {
    console.error('JavaScript error:', e.error);
    trackEvent('Error', 'JavaScript', e.message);
});

// Accessibility improvements
function improveAccessibility() {
    // Add keyboard navigation support
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            document.body.classList.add('using-keyboard');
        }
    });
    
    document.addEventListener('mousedown', function() {
        document.body.classList.remove('using-keyboard');
    });
    
    // Add focus indicators
    const style = document.createElement('style');
    style.textContent = `
        .using-keyboard *:focus {
            outline: 2px solid #3b82f6 !important;
            outline-offset: 2px !important;
        }
        
        .nav-link.active {
            color: #1e40af;
            font-weight: 600;
        }
        
        .nav-link.active::after {
            width: 100%;
        }
    `;
    document.head.appendChild(style);
}

// Initialize accessibility improvements
improveAccessibility();

// Project card interactions
function initializeProjectCards() {
    const projectCards = document.querySelectorAll('.project-card');
    
    projectCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
}

// Initialize project card interactions
initializeProjectCards();

console.log('Premium Real Estate Website with Bootstrap loaded successfully! 🏡');