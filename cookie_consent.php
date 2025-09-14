<?php
/**
 * GDPR-Compliant Cookie Consent System
 * Ethical visitor tracking with user consent
 */

// Include database configuration
require_once 'config.php';

// Cookie consent functions
function hasUserConsented() {
    return isset($_COOKIE['visitor_tracking_consent']) && 
           ($_COOKIE['visitor_tracking_consent'] === 'accepted' || $_COOKIE['visitor_tracking_consent'] === 'custom');
}

function setConsentCookie($consent = 'accepted', $days = 365) {
    $expire = time() + ($days * 24 * 60 * 60);
    // Set cookies with proper path and domain
    setcookie('visitor_tracking_consent', $consent, $expire, '/', '', false, false);
    setcookie('consent_date', date('Y-m-d H:i:s'), $expire, '/', '', false, false);
    setcookie('consent_set', 'true', $expire, '/', '', false, false);
}

function getConsentStatus() {
    if (!hasUserConsented()) {
        return 'pending';
    }
    
    $consent_date = $_COOKIE['consent_date'] ?? '';
    return [
        'status' => 'accepted',
        'date' => $consent_date,
        'expires' => date('Y-m-d H:i:s', strtotime($consent_date . ' +1 year'))
    ];
}

// Handle consent form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['consent_action'])) {
    $action = $_POST['consent_action'];
    
    if ($action === 'accept') {
        setConsentCookie('accepted');
        echo json_encode(['success' => true, 'message' => 'Consent accepted']);
    } elseif ($action === 'decline') {
        setConsentCookie('declined', 30); // Remember decline for 30 days
        echo json_encode(['success' => true, 'message' => 'Consent declined']);
    } elseif ($action === 'withdraw') {
        setConsentCookie('withdrawn', 1);
        echo json_encode(['success' => true, 'message' => 'Consent withdrawn']);
    }
    exit;
}

// Get current consent status
$consent_status = getConsentStatus();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Consent - Vishwak Realty</title>
    <style>
        .cookie-banner {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: white;
            padding: 20px;
            z-index: 10000;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.3);
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .cookie-banner.show {
            transform: translateY(0);
        }
        
        .cookie-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .cookie-text {
            flex: 1;
            min-width: 300px;
        }
        
        .cookie-text h3 {
            margin: 0 0 10px 0;
            color: #fff;
            font-size: 18px;
        }
        
        .cookie-text p {
            margin: 0;
            color: #ccc;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .cookie-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .cookie-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .cookie-btn-accept {
            background: #28a745;
            color: white;
        }
        
        .cookie-btn-accept:hover {
            background: #218838;
        }
        
        .cookie-btn-decline {
            background: #6c757d;
            color: white;
        }
        
        .cookie-btn-decline:hover {
            background: #5a6268;
        }
        
        .cookie-btn-settings {
            background: transparent;
            color: #007bff;
            border: 1px solid #007bff;
        }
        
        .cookie-btn-settings:hover {
            background: #007bff;
            color: white;
        }
        
        .cookie-settings {
            display: none;
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            color: #333;
        }
        
        .cookie-settings.show {
            display: block;
        }
        
        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .setting-item:last-child {
            border-bottom: none;
        }
        
        .setting-info h4 {
            margin: 0 0 5px 0;
            color: #333;
        }
        
        .setting-info p {
            margin: 0;
            color: #666;
            font-size: 12px;
        }
        
        .toggle-switch {
            position: relative;
            width: 50px;
            height: 24px;
            background: #ccc;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .toggle-switch.active {
            background: #28a745;
        }
        
        .toggle-switch::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            top: 2px;
            left: 2px;
            transition: transform 0.3s;
        }
        
        .toggle-switch.active::after {
            transform: translateX(26px);
        }
        
        .privacy-link {
            color: #007bff;
            text-decoration: none;
        }
        
        .privacy-link:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .cookie-content {
                flex-direction: column;
                text-align: center;
            }
            
            .cookie-buttons {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div id="cookieBanner" class="cookie-banner">
        <div class="cookie-content">
            <div class="cookie-text">
                <h3>🍪 We Value Your Privacy</h3>
                <p>
                    We use cookies to improve your experience on our website, analyze site traffic, and personalize content. 
                    By clicking "Accept All", you consent to our use of cookies. You can manage your preferences or learn more in our 
                    <a href="privacy-policy.php" class="privacy-link">Privacy Policy</a>.
                </p>
            </div>
            <div class="cookie-buttons">
                <button class="cookie-btn cookie-btn-settings" onclick="showSettings()">⚙️ Manage</button>
                <button class="cookie-btn cookie-btn-decline" onclick="declineConsent()">Decline</button>
                <button class="cookie-btn cookie-btn-accept" onclick="acceptConsent()">Accept All</button>
            </div>
        </div>
        
        <div id="cookieSettings" class="cookie-settings">
            <h3>Cookie Preferences</h3>
            <div class="setting-item">
                <div class="setting-info">
                    <h4>Essential Cookies</h4>
                    <p>Required for basic website functionality</p>
                </div>
                <div class="toggle-switch active" data-cookie="essential">
                    <input type="checkbox" checked disabled style="display: none;">
                </div>
            </div>
            <div class="setting-item">
                <div class="setting-info">
                    <h4>Analytics Cookies</h4>
                    <p>Help us understand how visitors interact with our website</p>
                </div>
                <div class="toggle-switch" data-cookie="analytics" onclick="toggleSetting(this)">
                    <input type="checkbox" style="display: none;">
                </div>
            </div>
            <div class="setting-item">
                <div class="setting-info">
                    <h4>Marketing Cookies</h4>
                    <p>Used to deliver relevant advertisements</p>
                </div>
                <div class="toggle-switch" data-cookie="marketing" onclick="toggleSetting(this)">
                    <input type="checkbox" style="display: none;">
                </div>
            </div>
            <div style="margin-top: 20px; text-align: right;">
                <button class="cookie-btn cookie-btn-decline" onclick="saveSettings()">Save Preferences</button>
                <button class="cookie-btn cookie-btn-accept" onclick="acceptAllSettings()">Accept All</button>
            </div>
        </div>
    </div>

    <script>
        // Show cookie banner if no consent given
        document.addEventListener('DOMContentLoaded', function() {
            const consent = getCookie('visitor_tracking_consent');
            const consentSet = getCookie('consent_set');
            
            // Only show banner if no consent has been given
            if (!consent || (consent !== 'accepted' && consent !== 'custom' && consent !== 'declined')) {
                showCookieBanner();
            }
        });

        function showCookieBanner() {
            document.getElementById('cookieBanner').classList.add('show');
        }

        function hideCookieBanner() {
            document.getElementById('cookieBanner').classList.remove('show');
        }

        function showSettings() {
            document.getElementById('cookieSettings').classList.add('show');
        }

        function acceptConsent() {
            setConsent('accept');
            hideCookieBanner();
            // Reload page to start tracking
            setTimeout(function() {
                window.location.reload();
            }, 500);
        }

        function declineConsent() {
            setConsent('decline');
            hideCookieBanner();
            // Don't reload for decline
        }

        function setConsent(action) {
            fetch('cookie_consent.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'consent_action=' + action
            })
            .then(response => response.json())
            .then(data => {
                console.log('Consent updated:', data.message);
            })
            .catch(error => {
                console.error('Error updating consent:', error);
            });
        }

        function toggleSetting(element) {
            element.classList.toggle('active');
        }

        function saveSettings() {
            const analytics = document.querySelector('[data-cookie="analytics"]').classList.contains('active');
            const marketing = document.querySelector('[data-cookie="marketing"]').classList.contains('active');
            
            // Save individual preferences
            setCookie('analytics_consent', analytics ? 'accepted' : 'declined', 365);
            setCookie('marketing_consent', marketing ? 'accepted' : 'declined', 365);
            setCookie('visitor_tracking_consent', 'custom', 365);
            
            hideCookieBanner();
            
            // Reload page to apply settings
            setTimeout(function() {
                window.location.reload();
            }, 500);
        }

        function acceptAllSettings() {
            document.querySelector('[data-cookie="analytics"]').classList.add('active');
            document.querySelector('[data-cookie="marketing"]').classList.add('active');
            acceptConsent();
        }

        function getCookie(name) {
            const value = "; " + document.cookie;
            const parts = value.split("; " + name + "=");
            if (parts.length === 2) return parts.pop().split(";").shift();
        }

        function setCookie(name, value, days) {
            const expires = new Date();
            expires.setTime(expires.getTime() + (days * 24 * 60 * 60 * 1000));
            document.cookie = name + "=" + value + ";expires=" + expires.toUTCString() + ";path=/;samesite=lax";
        }

        // Global functions for tracking control
        window.enableTracking = function() {
            console.log('Tracking enabled with user consent');
            // This will be called by the tracking system
        };

        window.disableTracking = function() {
            console.log('Tracking disabled - user declined consent');
            // This will be called by the tracking system
        };
    </script>
</body>
</html>
