// Optimized JavaScript for The Prestige City Website with Form Validation

// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        
        lastScrollTop = scrollTop;
    }, { passive: true });

    // Smooth scrolling for navigation links
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const offsetTop = targetElement.offsetTop - 80;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
                
                // Close mobile navbar if open
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                    navbarCollapse.classList.remove('show');
                }
            }
        });
    });

    // Gallery functionality
    const thumbImages = document.querySelectorAll('.thumb-img');
    const mainGalleryImg = document.getElementById('mainGalleryImg');
    
    thumbImages.forEach(thumb => {
        thumb.addEventListener('click', function() {
            // Remove active class from all thumbs
            thumbImages.forEach(t => t.classList.remove('active'));
            
            // Add active class to clicked thumb
            this.classList.add('active');
            
            // Change main image
            const newSrc = this.getAttribute('data-main');
            if (mainGalleryImg && newSrc) {
                mainGalleryImg.src = newSrc;
            }
        });
    });

    // Form Validation Functions
    function showError(input, message) {
        // Remove existing error
        removeError(input);
        
        // Add error class to input
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        
        // Create and insert error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'form-error';
        errorDiv.textContent = message;
        input.parentNode.appendChild(errorDiv);
    }

    function removeError(input) {
        input.classList.remove('is-invalid');
        const existingError = input.parentNode.querySelector('.form-error');
        if (existingError) {
            existingError.remove();
        }
    }

    function showSuccess(input) {
        removeError(input);
        input.classList.add('is-valid');
        input.classList.remove('is-invalid');
    }

    // Validation Rules
    function validateName(name) {
        const nameRegex = /^[a-zA-Z\s]{2,50}$/;
        if (!name.trim()) {
            return 'Name is required';
        }
        if (!nameRegex.test(name.trim())) {
            return 'Name should contain only letters and spaces (2-50 characters)';
        }
        return null;
    }

    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email.trim()) {
            return 'Email is required';
        }
        if (!emailRegex.test(email.trim())) {
            return 'Please enter a valid email address with @';
        }
        return null;
    }

    function validatePhone(phone) {
        const phoneRegex = /^[6-9]\d{9}$/;
        const cleanPhone = phone.replace(/\D/g, '');
        
        if (!phone.trim()) {
            return 'Phone number is required';
        }
        if (cleanPhone.length !== 10) {
            return 'Phone number must be exactly 10 digits';
        }
        if (!phoneRegex.test(cleanPhone)) {
            return 'Phone number must start with 6, 7, 8, or 9';
        }
        return null;
    }

    function validateSelect(value, fieldName) {
        if (!value || value === '') {
            return `${fieldName} is required`;
        }
        return null;
    }

    function validateField(field) {
        const value = field.value;
        const name = field.name;
        let error = null;

        switch (name) {
            case 'name':
                error = validateName(value);
                break;
            case 'email':
                error = validateEmail(value);
                break;
            case 'phone':
                error = validatePhone(value);
                break;
            case 'interested_in':
                error = validateSelect(value, 'Interest area');
                break;
            case 'budget':
                error = validateSelect(value, 'Budget');
                break;
        }

        if (error) {
            showError(field, error);
            return false;
        } else if (value.trim() !== '') {
            showSuccess(field);
            return true;
        } else {
            removeError(field);
            field.classList.remove('is-valid');
            return true;
        }
    }

    function validateForm(form) {
        const inputs = form.querySelectorAll('input[required], select[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });

        return isValid;
    }

    // Real-time validation
    function addRealTimeValidation(form) {
        const inputs = form.querySelectorAll('input, select');
        
        inputs.forEach(input => {
            // Validate on blur
            input.addEventListener('blur', function() {
                if (this.value.trim() !== '') {
                    validateField(this);
                }
            });

            // Clear validation on focus
            input.addEventListener('focus', function() {
                if (this.classList.contains('is-invalid')) {
                    removeError(this);
                }
            });

            // Phone number formatting and validation
            if (input.type === 'tel') {
                input.addEventListener('input', function() {
                    // Remove non-digits
                    let value = this.value.replace(/\D/g, '');
                    
                    // Limit to 10 digits
                    if (value.length > 10) {
                        value = value.substring(0, 10);
                    }
                    
                    this.value = value;
                    
                    // Validate if 10 digits
                    if (value.length === 10) {
                        validateField(this);
                    } else if (value.length > 0) {
                        showError(this, 'Phone number must be 10 digits');
                    }
                });
            }

            // Email validation on input
            if (input.type === 'email') {
                input.addEventListener('input', function() {
                    if (this.value.includes('@') && this.value.length > 5) {
                        validateField(this);
                    }
                });
            }
        });
    }

    // Form submission handling with validation
    function handleFormSubmit(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            if (!validateForm(form)) {
                // Scroll to first error
                const firstError = form.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                    firstError.focus();
                }
                return;
            }
            
            // Get form data
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            
            // Simulate form submission
            setTimeout(() => {
                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                
                // Show success message
                alert('Thank you for your inquiry! We will contact you soon.');
                
                // Reset form
                form.reset();
                
                // Remove validation classes
                const validatedFields = form.querySelectorAll('.is-valid, .is-invalid');
                validatedFields.forEach(field => {
                    field.classList.remove('is-valid', 'is-invalid');
                });
                
                // Remove error messages
                const errorMessages = form.querySelectorAll('.form-error');
                errorMessages.forEach(error => error.remove());
                
                // Log form data
                console.log('Form submitted:', data);
                
            }, 2000);
        });
    }

    // Initialize forms
    const heroForm = document.getElementById('heroForm');
    const contactForm = document.getElementById('contactForm');
    
    if (heroForm) {
        addRealTimeValidation(heroForm);
        handleFormSubmit(heroForm);
    }
    
    if (contactForm) {
        addRealTimeValidation(contactForm);
        handleFormSubmit(contactForm);
    }

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    const animateElements = document.querySelectorAll('.connectivity-item, .amenity-card, .quality-item, .office-card');
    animateElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });

    // Lazy loading for images
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    }

    // Preload critical images
    const criticalImages = [
        'https://images.pexels.com/photos/1396132/pexels-photo-1396132.jpeg?auto=compress&cs=tinysrgb&w=1200'
    ];
    
    criticalImages.forEach(src => {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.as = 'image';
        link.href = src;
        document.head.appendChild(link);
    });

    // Performance optimization: Debounce function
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

    // Optimized scroll handler
    const optimizedScrollHandler = debounce(function() {
        // Any additional scroll handling can go here
    }, 10);
    
    window.addEventListener('scroll', optimizedScrollHandler, { passive: true });

    // Mobile menu handling
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggler && navbarCollapse) {
        navbarToggler.addEventListener('click', function() {
            navbarCollapse.classList.toggle('show');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!navbarToggler.contains(e.target) && !navbarCollapse.contains(e.target)) {
                navbarCollapse.classList.remove('show');
            }
        });
    }

    // Error handling for images
    const allImages = document.querySelectorAll('img');
    allImages.forEach(img => {
        img.addEventListener('error', function() {
            this.style.display = 'none';
            console.warn('Failed to load image:', this.src);
        });
    });

    // Phone number formatting
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.placeholder = 'Enter 10-digit mobile number';
        input.maxLength = 10;
    });
});

// Global function for scroll to section (used by buttons)
function scrollToSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
        const offsetTop = section.offsetTop - 80;
        window.scrollTo({
            top: offsetTop,
            behavior: 'smooth'
        });
    }
}

// Handle page load performance
window.addEventListener('load', function() {
    // Remove any loading indicators
    document.body.classList.add('loaded');
    
    // Log performance metrics
    if ('performance' in window) {
        const perfData = performance.timing;
        const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
        console.log('Page Load Time:', pageLoadTime + 'ms');
    }
});

// Service Worker registration for better performance (optional)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
            .then(function(registration) {
                console.log('SW registered: ', registration);
            })
            .catch(function(registrationError) {
                console.log('SW registration failed: ', registrationError);
            });
    });
}

// Prevent layout shift
function preventLayoutShift() {
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        if (!img.hasAttribute('width') || !img.hasAttribute('height')) {
            img.addEventListener('load', function() {
                this.style.height = 'auto';
            });
        }
    });
}

// Initialize on load
preventLayoutShift();