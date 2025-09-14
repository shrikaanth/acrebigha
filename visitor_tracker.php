<?php
/**
 * GDPR-Compliant Visitor Tracking System for Vishwak Realty
 * Ethical visitor tracking with user consent and data protection
 */

// Include database configuration
require_once 'config.php';

// Include cookie consent system
require_once 'cookie_consent.php';

// Email configuration
$admin_email = 'shrikaanthhyam@gmail.com';
$from_email = 'noreply@acrebigha.com';

// Function to get client IP address
function getClientIP() {
    $ip_keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($ip_keys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
}

// Function to get device type from user agent
function getDeviceType($user_agent) {
    if (preg_match('/Mobile|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $user_agent)) {
        return 'Mobile';
    } elseif (preg_match('/Tablet|iPad/i', $user_agent)) {
        return 'Tablet';
    } else {
        return 'Desktop';
    }
}

// Function to get browser from user agent
function getBrowser($user_agent) {
    if (strpos($user_agent, 'Chrome') !== false) return 'Chrome';
    if (strpos($user_agent, 'Firefox') !== false) return 'Firefox';
    if (strpos($user_agent, 'Safari') !== false) return 'Safari';
    if (strpos($user_agent, 'Edge') !== false) return 'Edge';
    if (strpos($user_agent, 'Opera') !== false) return 'Opera';
    return 'Unknown';
}

// Function to get OS from user agent
function getOS($user_agent) {
    if (strpos($user_agent, 'Windows') !== false) return 'Windows';
    if (strpos($user_agent, 'Mac') !== false) return 'macOS';
    if (strpos($user_agent, 'Linux') !== false) return 'Linux';
    if (strpos($user_agent, 'Android') !== false) return 'Android';
    if (strpos($user_agent, 'iOS') !== false) return 'iOS';
    return 'Unknown';
}

// Privacy protection functions
function anonymizeIP($ip) {
    if ($ip === 'Unknown' || $ip === '127.0.0.1' || strpos($ip, '192.168.') === 0) {
        return 'Local';
    }
    
    // Anonymize last octet of IPv4 or last 4 groups of IPv6
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        return substr($ip, 0, strrpos($ip, '.')) . '.0';
    } elseif (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
        $parts = explode(':', $ip);
        $parts = array_slice($parts, 0, -4);
        return implode(':', $parts) . ':0000:0000:0000:0000';
    }
    
    return 'Unknown';
}

function sanitizeReferrer($referrer) {
    if (empty($referrer)) return null;
    
    // Remove sensitive parameters
    $parsed = parse_url($referrer);
    if (!$parsed) return null;
    
    // Only allow certain domains for referrer tracking
    $allowed_domains = ['google.com', 'bing.com', 'yahoo.com', 'facebook.com', 'instagram.com'];
    $domain = $parsed['host'] ?? '';
    
    foreach ($allowed_domains as $allowed) {
        if (strpos($domain, $allowed) !== false) {
            return $parsed['scheme'] . '://' . $domain;
        }
    }
    
    return 'External';
}

function sanitizeURL($url) {
    // Remove sensitive parameters from URLs
    $parsed = parse_url($url);
    if (!$parsed) return $url;
    
    $clean_url = $parsed['scheme'] . '://' . $parsed['host'];
    if (isset($parsed['path'])) {
        $clean_url .= $parsed['path'];
    }
    
    return $clean_url;
}

// Function to get location from IP (using a free service) - Privacy Enhanced
function getLocationFromIP($ip) {
    if ($ip === 'Unknown' || $ip === 'Local' || strpos($ip, '127.0.0.') === 0 || strpos($ip, '192.168.') === 0) {
        return ['country' => 'Local', 'city' => 'Local'];
    }
    
    try {
        // Use a privacy-focused IP geolocation service
        $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=country,city&lang=en");
        if ($response) {
            $data = json_decode($response, true);
            return [
                'country' => $data['country'] ?? 'Unknown',
                'city' => $data['city'] ?? 'Unknown'
            ];
        }
    } catch (Exception $e) {
        error_log("Location API error: " . $e->getMessage());
    }
    
    return ['country' => 'Unknown', 'city' => 'Unknown'];
}

// Function to send email alert
function sendVisitorAlert($visitor_data, $admin_email, $from_email) {
    $subject = "New Visitor Alert - Vishwak Realty Website";
    
    $message = "
    <html>
    <head>
        <title>New Visitor Alert</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #1a1a1a; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background: #f9f9f9; }
            .info-row { margin: 10px 0; padding: 10px; background: white; border-left: 4px solid #007bff; }
            .label { font-weight: bold; color: #007bff; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>🔔 New Visitor Alert</h2>
                <p>Someone just visited your Vishwak Realty website!</p>
            </div>
            <div class='content'>
                <div class='info-row'>
                    <span class='label'>📍 Location:</span> {$visitor_data['city']}, {$visitor_data['country']}
                </div>
                <div class='info-row'>
                    <span class='label'>🌐 IP Address:</span> {$visitor_data['ip_address']}
                </div>
                <div class='info-row'>
                    <span class='label'>📱 Device:</span> {$visitor_data['device_type']} ({$visitor_data['os']})
                </div>
                <div class='info-row'>
                    <span class='label'>🌍 Browser:</span> {$visitor_data['browser']}
                </div>
                <div class='info-row'>
                    <span class='label'>📄 Page Visited:</span> {$visitor_data['page_title']}
                </div>
                <div class='info-row'>
                    <span class='label'>🔗 URL:</span> {$visitor_data['page_url']}
                </div>
                <div class='info-row'>
                    <span class='label'>⏰ Time:</span> " . date('Y-m-d H:i:s') . "
                </div>
                " . (!empty($visitor_data['referrer']) ? "
                <div class='info-row'>
                    <span class='label'>🔙 Referrer:</span> {$visitor_data['referrer']}
                </div>
                " : "") . "
            </div>
            <div class='footer'>
                <p>This alert was sent automatically by your Vishwak Realty visitor tracking system.</p>
            </div>
        </div>
    </body>
    </html>";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: $from_email\r\n";
    $headers .= "Reply-To: $from_email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    
    return mail($admin_email, $subject, $message, $headers);
}

// Main tracking function - GDPR Compliant
function trackVisitor($pdo, $admin_email, $from_email) {
    try {
        // Check if user has consented to tracking
        if (!hasUserConsented()) {
            return [
                'success' => false,
                'message' => 'User has not consented to tracking',
                'consent_required' => true
            ];
        }
        
        // Get visitor information with privacy protection
        $session_id = session_id() ?: uniqid('visitor_', true);
        $ip_address = anonymizeIP(getClientIP()); // Anonymize IP
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        $referrer = sanitizeReferrer($_SERVER['HTTP_REFERER'] ?? null);
        $page_url = sanitizeURL((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . 
                   '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        $page_title = isset($_GET['page_title']) ? sanitizeInput($_GET['page_title']) : 'Vishwak Realty';
        
        // Get location information
        $location = getLocationFromIP($ip_address);
        
        // Get device information
        $device_type = getDeviceType($user_agent);
        $browser = getBrowser($user_agent);
        $os = getOS($user_agent);
        
        // Check if visitor already exists
        $stmt = $pdo->prepare("SELECT id, visit_count, is_new_visitor FROM visitor_tracking WHERE session_id = ? OR ip_address = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$session_id, $ip_address]);
        $existing_visitor = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $is_new_visitor = false;
        $visitor_id = null;
        
        if ($existing_visitor) {
            // Update existing visitor
            $visitor_id = $existing_visitor['id'];
            $new_visit_count = $existing_visitor['visit_count'] + 1;
            $is_new_visitor = false;
            
            $stmt = $pdo->prepare("UPDATE visitor_tracking SET 
                last_visit = CURRENT_TIMESTAMP, 
                visit_count = ?,
                page_url = ?,
                page_title = ?,
                referrer = ?
                WHERE id = ?");
            $stmt->execute([$new_visit_count, $page_url, $page_title, $referrer, $visitor_id]);
        } else {
            // Insert new visitor
            $is_new_visitor = true;
            
            $stmt = $pdo->prepare("INSERT INTO visitor_tracking 
                (session_id, ip_address, user_agent, referrer, page_url, page_title, 
                 country, city, device_type, browser, os, is_new_visitor, visit_count) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $session_id, $ip_address, $user_agent, $referrer, $page_url, $page_title,
                $location['country'], $location['city'], $device_type, $browser, $os, 
                $is_new_visitor, 1
            ]);
            
            $visitor_id = $pdo->lastInsertId();
        }
        
        // Send email alert for new visitors
        if ($is_new_visitor) {
            $visitor_data = [
                'ip_address' => $ip_address,
                'city' => $location['city'],
                'country' => $location['country'],
                'device_type' => $device_type,
                'os' => $os,
                'browser' => $browser,
                'page_title' => $page_title,
                'page_url' => $page_url,
                'referrer' => $referrer
            ];
            
            sendVisitorAlert($visitor_data, $admin_email, $from_email);
        }
        
        return [
            'success' => true,
            'visitor_id' => $visitor_id,
            'is_new_visitor' => $is_new_visitor,
            'visit_count' => $existing_visitor ? $existing_visitor['visit_count'] + 1 : 1
        ];
        
    } catch (Exception $e) {
        error_log("Visitor tracking error: " . $e->getMessage());
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

// Function to track visitor contact information
function trackVisitorContact($pdo, $visitor_id, $contact_data) {
    try {
        $stmt = $pdo->prepare("INSERT INTO visitor_contacts 
            (visitor_id, name, email, phone, company, interests, source) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $visitor_id,
            $contact_data['name'] ?? null,
            $contact_data['email'] ?? null,
            $contact_data['phone'] ?? null,
            $contact_data['company'] ?? null,
            $contact_data['interests'] ?? null,
            $contact_data['source'] ?? 'website'
        ]);
        
        return ['success' => true, 'contact_id' => $pdo->lastInsertId()];
    } catch (Exception $e) {
        error_log("Visitor contact tracking error: " . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Handle AJAX tracking requests from JavaScript
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input && isset($input['event_type'])) {
        // Handle JavaScript tracking events
        session_start();
        
        // Get or create visitor session
        if (!isset($_SESSION['visitor_id'])) {
            $tracking_result = trackVisitor($pdo, $admin_email, $from_email);
            if ($tracking_result['success']) {
                $_SESSION['visitor_id'] = $tracking_result['visitor_id'];
                $_SESSION['is_new_visitor'] = $tracking_result['is_new_visitor'];
            }
        }
        
        // Log the event (you can create an events table if needed)
        error_log("Visitor Event: " . $input['event_type'] . " - Visitor ID: " . ($_SESSION['visitor_id'] ?? 'unknown'));
        
        // Send response
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Event tracked']);
        exit;
    }
}

// Auto-track visitor when this file is included
if (!defined('SKIP_VISITOR_TRACKING')) {
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $tracking_result = trackVisitor($pdo, $admin_email, $from_email);
    
    // Store visitor ID in session for later use
    if ($tracking_result['success'] && isset($tracking_result['visitor_id'])) {
        $_SESSION['visitor_id'] = $tracking_result['visitor_id'];
        $_SESSION['is_new_visitor'] = $tracking_result['is_new_visitor'] ?? false;
    }
}
?>
