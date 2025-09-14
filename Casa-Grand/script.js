// Smooth scrolling and navigation
function scrollToContact() {
    document.getElementById('contact').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

function scrollToSection(sectionId) {
    document.getElementById(sectionId).scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

// Download cost sheet functionality
function downloadCostSheet() {
    // Create a more sophisticated modal or notification
    showNotification('Cost sheet download will be available soon! Please fill the contact form for detailed pricing.', 'info');
    setTimeout(() => {
        scrollToContact();
    }, 2000);
}

// Enhanced notification system
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-icon">${type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️'}</span>
            <span class="notification-message">${message}</span>
            <button class="notification-close" onclick="this.parentElement.parentElement.remove()">×</button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Enhanced form handling with better validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(form);
            const data = {
                name: formData.get('name')?.trim(),
                phone: formData.get('phone')?.trim(),
                email: formData.get('email')?.trim(),
                bhkType: formData.get('bhkType')
            };
            
            // Enhanced validation
            const validation = validateFormData(data);
            if (!validation.isValid) {
                showNotification(validation.message, 'error');
                return;
            }
            
            // Simulate form submission with loading state
            const submitButton = form.querySelector('button[type="submit"]');
            const originalContent = submitButton.innerHTML;
            
            submitButton.innerHTML = `
                <span class="loading-spinner"></span>
                <span>Submitting...</span>
            `;
            submitButton.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                showNotification('Thank you for your inquiry! Our luxury living consultant will contact you within 24 hours.', 'success');
                form.reset();
                submitButton.innerHTML = originalContent;
                submitButton.disabled = false;
                
                // Clear any validation states
                const inputs = form.querySelectorAll('input, select');
                inputs.forEach(input => {
                    input.classList.remove('error', 'success');
                });
            }, 2000);
        });
    }
});

// Enhanced form validation
function validateFormData(data) {
    if (!data.name || data.name.length < 2) {
        return { isValid: false, message: 'Please enter a valid full name (minimum 2 characters)' };
    }
    
    if (!data.phone) {
        return { isValid: false, message: 'Please enter your phone number' };
    }
    
    // Enhanced phone validation
    const phoneRegex = /^[+]?[\d\s\-\(\)]{10,15}$/;
    if (!phoneRegex.test(data.phone)) {
        return { isValid: false, message: 'Please enter a valid phone number (10-15 digits)' };
    }
    
    if (!data.email) {
        return { isValid: false, message: 'Please enter your email address' };
    }
    
    // Enhanced email validation
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailRegex.test(data.email)) {
        return { isValid: false, message: 'Please enter a valid email address' };
    }
    
    if (!data.bhkType) {
        return { isValid: false, message: 'Please select your preferred BHK type' };
    }
    
    return { isValid: true };
}

// Enhanced intersection observer for animations
const observerOptions = {
    threshold: 0.15,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            
            // Add staggered animation for grid items
            if (entry.target.classList.contains('stagger-children')) {
                const children = entry.target.querySelectorAll('.stagger-item');
                children.forEach((child, index) => {
                    setTimeout(() => {
                        child.classList.add('visible');
                    }, index * 100);
                });
            }
        }
    });
}, observerOptions);

// Initialize animations when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Add animation classes to elements
    const animatedElements = [
        { selector: '.location-hero-card', animation: 'fade-in' },
        { selector: '.benefit-card', animation: 'slide-in-left' },
        { selector: '.spec-card', animation: 'scale-in' },
        { selector: '.amenity-card-large', animation: 'fade-in' },
        { selector: '.amenity-card', animation: 'fade-in' },
        { selector: '.quality-card', animation: 'slide-in-right' },
        { selector: '.award-card', animation: 'scale-in' },
        { selector: '.pricing-table', animation: 'fade-in' },
        { selector: '.contact-form-wrapper', animation: 'slide-in-left' },
        { selector: '.contact-info', animation: 'slide-in-right' }
    ];
    
    animatedElements.forEach(({ selector, animation }) => {
        const elements = document.querySelectorAll(selector);
        elements.forEach((element, index) => {
            element.classList.add(animation);
            element.style.transitionDelay = `${index * 0.1}s`;
            observer.observe(element);
        });
    });
    
    // Add stagger animation to grids
    const staggerGrids = document.querySelectorAll('.specifications-grid, .amenities-grid, .quality-grid, .awards-showcase');
    staggerGrids.forEach(grid => {
        grid.classList.add('stagger-children');
        const items = grid.children;
        Array.from(items).forEach(item => {
            item.classList.add('stagger-item', 'fade-in');
        });
        observer.observe(grid);
    });
});

// Enhanced navbar scroll effect
let lastScrollY = window.scrollY;
const navbar = document.querySelector('.navbar');

window.addEventListener('scroll', function() {
    const currentScrollY = window.scrollY;
    
    if (currentScrollY > 100) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.backdropFilter = 'blur(20px)';
        navbar.style.borderBottom = '1px solid rgba(0, 0, 0, 0.1)';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.backdropFilter = 'blur(20px)';
        navbar.style.borderBottom = '1px solid rgba(0, 0, 0, 0.05)';
    }
    
    // Hide/show navbar on scroll
    if (currentScrollY > lastScrollY && currentScrollY > 200) {
        navbar.style.transform = 'translateY(-100%)';
    } else {
        navbar.style.transform = 'translateY(0)';
    }
    
    lastScrollY = currentScrollY;
});

// Enhanced real-time form validation
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input, select');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateField(this);
            }
        });
        
        // Add focus effects
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
    
    function validateField(field) {
        const value = field.value.trim();
        field.classList.remove('error', 'success');
        
        if (field.hasAttribute('required') && !value) {
            field.classList.add('error');
            return false;
        }
        
        if (field.type === 'email' && value) {
            const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (!emailRegex.test(value)) {
                field.classList.add('error');
                return false;
            }
        }
        
        if (field.type === 'tel' && value) {
            const phoneRegex = /^[+]?[\d\s\-\(\)]{10,15}$/;
            if (!phoneRegex.test(value)) {
                field.classList.add('error');
                return false;
            }
        }
        
        if (field.name === 'name' && value && value.length < 2) {
            field.classList.add('error');
            return false;
        }
        
        if (value) {
            field.classList.add('success');
        }
        
        return true;
    }
});

// Parallax effect for floating elements
window.addEventListener('scroll', function() {
    const scrolled = window.pageYOffset;
    const floatingElements = document.querySelectorAll('.floating-element');
    
    floatingElements.forEach((element, index) => {
        const speed = 0.5 + (index * 0.1);
        const yPos = -(scrolled * speed);
        element.style.transform = `translateY(${yPos}px)`;
    });
});

// Enhanced button hover effects
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.btn-primary, .btn-secondary, .btn-primary-large, .btn-secondary-large, .btn-submit');
    
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px) scale(1.02)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});

// Smooth scroll polyfill for older browsers
if (!('scrollBehavior' in document.documentElement.style)) {
    const smoothScrollPolyfill = function(target) {
        const startPosition = window.pageYOffset;
        const targetPosition = target.offsetTop - 100; // Account for navbar
        const distance = targetPosition - startPosition;
        const duration = Math.min(Math.abs(distance), 1000); // Max 1 second
        let start = null;
        
        function animation(currentTime) {
            if (start === null) start = currentTime;
            const timeElapsed = currentTime - start;
            const run = easeInOutCubic(timeElapsed, startPosition, distance, duration);
            window.scrollTo(0, run);
            if (timeElapsed < duration) requestAnimationFrame(animation);
        }
        
        function easeInOutCubic(t, b, c, d) {
            t /= d/2;
            if (t < 1) return c/2*t*t*t + b;
            t -= 2;
            return c/2*(t*t*t + 2) + b;
        }
        
        requestAnimationFrame(animation);
    };
    
    // Override smooth scroll functions for older browsers
    window.scrollToContact = function() {
        const target = document.getElementById('contact');
        smoothScrollPolyfill(target);
    };
}

// Add loading animation to page
window.addEventListener('load', function() {
    document.body.classList.add('loaded');
    
    // Trigger hero animations
    const heroContent = document.querySelector('.hero-content');
    if (heroContent) {
        heroContent.style.opacity = '1';
        heroContent.style.transform = 'translateY(0)';
    }
});

// Enhanced pricing table interactions
document.addEventListener('DOMContentLoaded', function() {
    const pricingRows = document.querySelectorAll('.pricing-row');
    pricingRows.forEach((row, index) => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(8px)';
            this.style.transitionDelay = '0s';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
            this.style.transitionDelay = `${index * 0.05}s`;
        });
    });
});

// Add CSS for enhanced effects
const enhancedStyles = `
    .notification {
        position: fixed;
        top: 100px;
        right: 24px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
        border-left: 4px solid #C9A96E;
        max-width: 400px;
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
    }
    
    .notification-icon {
        font-size: 20px;
        flex-shrink: 0;
    }
    
    .notification-message {
        flex: 1;
        font-size: 14px;
        line-height: 1.4;
        color: #1a1a1a;
    }
    
    .notification-close {
        background: none;
        border: none;
        font-size: 18px;
        cursor: pointer;
        color: #666;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
    }
    
    .notification-close:hover {
        background: rgba(0, 0, 0, 0.1);
        color: #1a1a1a;
    }
    
    .notification-success {
        border-left-color: #10b981;
    }
    
    .notification-error {
        border-left-color: #ef4444;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .loading-spinner {
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .form-group.focused input,
    .form-group.focused select {
        border-color: #C9A96E;
        box-shadow: 0 0 0 4px rgba(201, 169, 110, 0.1);
    }
    
    .form-group input.error,
    .form-group select.error {
        border-color: #ef4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }
    
    .form-group input.success,
    .form-group select.success {
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }
    
    .navbar {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    body.loaded {
        overflow-x: hidden;
    }
    
    .hero-content {
        opacity: 0;
        transform: translateY(40px);
        transition: all 1.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
`;

// Inject enhanced styles
const styleSheet = document.createElement('style');
styleSheet.textContent = enhancedStyles;
document.head.appendChild(styleSheet);

// Add keyboard navigation support
document.addEventListener('keydown', function(e) {
    if (e.key === 'Tab') {
        document.body.classList.add('keyboard-navigation');
    }
});

document.addEventListener('mousedown', function() {
    document.body.classList.remove('keyboard-navigation');
});

// Performance optimization: Debounce scroll events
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

// Apply debouncing to scroll events
const debouncedScrollHandler = debounce(function() {
    // Scroll-dependent animations can be added here
}, 10);

window.addEventListener('scroll', debouncedScrollHandler);

// Add touch support for mobile interactions
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.spec-card, .amenity-card, .quality-card, .award-card');
    
    cards.forEach(card => {
        card.addEventListener('touchstart', function() {
            this.classList.add('touch-active');
        });
        
        card.addEventListener('touchend', function() {
            setTimeout(() => {
                this.classList.remove('touch-active');
            }, 150);
        });
    });
});

// Add CSS for touch interactions
const touchStyles = `
    .touch-active {
        transform: scale(0.98) !important;
        transition: transform 0.1s ease !important;
    }
    
    .keyboard-navigation *:focus {
        outline: 2px solid #C9A96E !important;
        outline-offset: 2px !important;
    }
`;

const touchStyleSheet = document.createElement('style');
touchStyleSheet.textContent = touchStyles;
document.head.appendChild(touchStyleSheet);