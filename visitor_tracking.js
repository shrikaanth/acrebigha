/**
 * GDPR-Compliant Client-side Visitor Tracking for Vishwak Realty
 * Ethical tracking with user consent and privacy protection
 */

(function() {
    'use strict';
    
    // Configuration
    const TRACKING_ENDPOINT = 'track.php';
    const TRACKING_DELAY = 1000; // 1 second delay to avoid blocking page load
    
    // Check if user has consented to tracking
    function hasConsent() {
        const consent = getCookie('visitor_tracking_consent');
        return consent === 'accepted' || consent === 'custom';
    }
    
    // Get cookie value
    function getCookie(name) {
        const value = "; " + document.cookie;
        const parts = value.split("; " + name + "=");
        if (parts.length === 2) return parts.pop().split(";").shift();
        return null;
    }
    
    // Don't track if no consent
    if (!hasConsent()) {
        console.log('Visitor tracking disabled - no user consent');
        return;
    }
    
    // Get page information
    function getPageInfo() {
        return {
            title: document.title || 'Vishwak Realty',
            url: window.location.href,
            referrer: document.referrer || '',
            timestamp: new Date().toISOString(),
            screen_resolution: screen.width + 'x' + screen.height,
            viewport_size: window.innerWidth + 'x' + window.innerHeight,
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
            language: navigator.language || navigator.userLanguage
        };
    }
    
    // Get browser information
    function getBrowserInfo() {
        const ua = navigator.userAgent;
        return {
            user_agent: ua,
            platform: navigator.platform,
            cookie_enabled: navigator.cookieEnabled,
            online_status: navigator.onLine,
            java_enabled: navigator.javaEnabled ? navigator.javaEnabled() : false
        };
    }
    
    // Track page interactions
    function trackInteractions() {
        let interaction_count = 0;
        let scroll_depth = 0;
        let time_on_page = 0;
        
        // Track clicks
        document.addEventListener('click', function(e) {
            interaction_count++;
            
            // Track specific elements
            if (e.target.tagName === 'A') {
                trackEvent('link_click', {
                    href: e.target.href,
                    text: e.target.textContent.trim()
                });
            } else if (e.target.classList.contains('btn') || e.target.classList.contains('button')) {
                trackEvent('button_click', {
                    text: e.target.textContent.trim(),
                    class: e.target.className
                });
            }
        });
        
        // Track scroll depth
        let max_scroll = 0;
        window.addEventListener('scroll', function() {
            const scroll_percent = Math.round((window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100);
            if (scroll_percent > max_scroll) {
                max_scroll = scroll_percent;
                scroll_depth = max_scroll;
            }
        });
        
        // Track time on page
        const start_time = Date.now();
        window.addEventListener('beforeunload', function() {
            time_on_page = Math.round((Date.now() - start_time) / 1000);
            
            // Send final tracking data
            trackEvent('page_exit', {
                time_on_page: time_on_page,
                scroll_depth: scroll_depth,
                interaction_count: interaction_count
            });
        });
    }
    
    // Send tracking data to server
    function trackEvent(event_type, event_data) {
        const tracking_data = {
            event_type: event_type,
            event_data: event_data,
            page_info: getPageInfo(),
            browser_info: getBrowserInfo(),
            timestamp: new Date().toISOString()
        };
        
        // Send via fetch (modern browsers)
        if (window.fetch) {
            fetch(TRACKING_ENDPOINT, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(tracking_data)
            }).catch(function(error) {
                console.log('Tracking error:', error);
            });
        } else {
            // Fallback for older browsers
            const xhr = new XMLHttpRequest();
            xhr.open('POST', TRACKING_ENDPOINT, true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.send(JSON.stringify(tracking_data));
        }
    }
    
    // Track form submissions
    function trackFormSubmissions() {
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.tagName === 'FORM') {
                const form_data = {
                    form_id: form.id || 'unnamed_form',
                    form_action: form.action || '',
                    form_method: form.method || 'GET',
                    field_count: form.elements.length
                };
                
                // Get form field names (without values for privacy)
                const field_names = [];
                for (let i = 0; i < form.elements.length; i++) {
                    const field = form.elements[i];
                    if (field.name && field.type !== 'password') {
                        field_names.push(field.name);
                    }
                }
                form_data.field_names = field_names;
                
                trackEvent('form_submission', form_data);
            }
        });
    }
    
    // Track contact form submissions specifically
    function trackContactForms() {
        // Track contact form interactions
        const contact_forms = document.querySelectorAll('form[action*="form-handler"], form[action*="process_form"], form[action*="submit_contact"]');
        
        contact_forms.forEach(function(form) {
            form.addEventListener('submit', function() {
                trackEvent('contact_form_submission', {
                    form_type: form.querySelector('input[name="form_type"]')?.value || 'contact',
                    page_url: window.location.href
                });
            });
        });
    }
    
    // Initialize tracking
    function initTracking() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                startTracking();
            });
        } else {
            startTracking();
        }
    }
    
    function startTracking() {
        // Initial page view tracking
        setTimeout(function() {
            trackEvent('page_view', {
                page_load_time: performance.timing ? 
                    performance.timing.loadEventEnd - performance.timing.navigationStart : 0
            });
        }, TRACKING_DELAY);
        
        // Start interaction tracking
        trackInteractions();
        trackFormSubmissions();
        trackContactForms();
        
        // Track page visibility changes
        if (typeof document.hidden !== 'undefined') {
            document.addEventListener('visibilitychange', function() {
                trackEvent('visibility_change', {
                    hidden: document.hidden,
                    visibility_state: document.visibilityState
                });
            });
        }
    }
    
    // Start tracking
    initTracking();
    
    // Expose tracking function globally for manual tracking
    window.trackVisitorEvent = trackEvent;
    
})();
