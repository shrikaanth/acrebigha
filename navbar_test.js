/**
 * Navbar Toggle Test Script
 * Add this to test navbar functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('🔍 Testing Navbar Toggle Functionality...');
    
    // Check if Bootstrap is loaded
    if (typeof bootstrap !== 'undefined') {
        console.log('✅ Bootstrap JavaScript loaded');
    } else {
        console.log('❌ Bootstrap JavaScript not loaded');
    }
    
    // Find navbar elements
    const toggleButton = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    const navbar = document.querySelector('#mainNav');
    
    if (toggleButton) {
        console.log('✅ Toggle button found');
        
        // Test click functionality
        toggleButton.addEventListener('click', function() {
            console.log('🔄 Toggle button clicked');
        });
        
        // Test if collapse is working
        if (navbarCollapse) {
            console.log('✅ Navbar collapse element found');
            
            navbarCollapse.addEventListener('show.bs.collapse', function() {
                console.log('📱 Navbar menu opening');
            });
            
            navbarCollapse.addEventListener('hide.bs.collapse', function() {
                console.log('📱 Navbar menu closing');
            });
        } else {
            console.log('❌ Navbar collapse element not found');
        }
    } else {
        console.log('❌ Toggle button not found');
    }
    
    // Check viewport size
    function checkViewport() {
        const width = window.innerWidth;
        console.log(`📏 Current viewport width: ${width}px`);
        
        if (width < 992) {
            console.log('📱 Mobile view - toggle should be visible');
        } else {
            console.log('💻 Desktop view - toggle should be hidden');
        }
    }
    
    checkViewport();
    window.addEventListener('resize', checkViewport);
    
    // Test manual toggle
    window.testNavbarToggle = function() {
        if (toggleButton && navbarCollapse) {
            const isCollapsed = navbarCollapse.classList.contains('show');
            console.log(`🧪 Manual test: Menu is ${isCollapsed ? 'open' : 'closed'}`);
            
            if (isCollapsed) {
                navbarCollapse.classList.remove('show');
                console.log('🧪 Manually closed menu');
            } else {
                navbarCollapse.classList.add('show');
                console.log('🧪 Manually opened menu');
            }
        }
    };
    
    console.log('🎯 Navbar test complete. Use testNavbarToggle() to manually test.');
});
