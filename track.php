<?php
/**
 * Secure Tracking Endpoint
 * Hidden from direct access, only accessible via AJAX
 */

// Security check - only allow AJAX requests
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || 
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
    http_response_code(403);
    exit('Access denied');
}

// Include tracking system
require_once 'visitor_tracker.php';

// Handle tracking requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input && isset($input['event_type'])) {
        // Check consent before tracking
        if (!hasUserConsented()) {
            http_response_code(403);
            echo json_encode(['error' => 'Consent required']);
            exit;
        }
        
        // Log the event
        error_log("Visitor Event: " . $input['event_type'] . " - IP: " . getClientIP());
        
        // Send response
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Event tracked']);
        exit;
    }
}

// Default response
http_response_code(400);
echo json_encode(['error' => 'Invalid request']);
?>
