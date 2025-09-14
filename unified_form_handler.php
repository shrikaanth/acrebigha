<?php
// Unified Form Handler for Vishwak Realty
// Handles all contact forms and sends emails to shrikaanthhyam@gmail.com

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include database configuration
require_once 'config.php';

// Email configuration
$admin_email = 'shrikaanthhyam@gmail.com';
$from_email = 'noreply@acrebigha.com'; // Change this to your domain email

// Function to sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate phone
function validatePhone($phone) {
    return preg_match('/^[+]?[0-9\s\-\(\)]{10,15}$/', $phone);
}

// Function to send email
function sendEmail($to, $subject, $message, $from) {
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: $from\r\n";
    $headers .= "Reply-To: $from\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    
    return mail($to, $subject, $message, $headers);
}

// Function to log email
function logEmail($pdo, $inquiry_id, $inquiry_type, $to_email, $subject, $status, $error_message = null) {
    try {
        $stmt = $pdo->prepare("INSERT INTO email_logs (inquiry_id, inquiry_type, to_email, subject, status, error_message, sent_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $sent_at = ($status === 'sent') ? date('Y-m-d H:i:s') : null;
        $stmt->execute([$inquiry_id, $inquiry_type, $to_email, $subject, $status, $error_message, $sent_at]);
    } catch (Exception $e) {
        error_log("Failed to log email: " . $e->getMessage());
    }
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get form type from hidden field or determine from referrer
        $form_type = sanitizeInput($_POST['form_type'] ?? 'contact');
        
        // Get client information
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        // Common fields
        $name = sanitizeInput($_POST['name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $phone = sanitizeInput($_POST['phone'] ?? '');
        $message = sanitizeInput($_POST['message'] ?? '');
        
        // Validate required fields
        if (empty($name) || empty($email) || empty($phone)) {
            throw new Exception("Name, email, and phone are required fields.");
        }
        
        // Validate email format
        if (!validateEmail($email)) {
            throw new Exception("Please enter a valid email address.");
        }
        
        // Validate phone format
        if (!validatePhone($phone)) {
            throw new Exception("Please enter a valid phone number.");
        }
        
        $inquiry_id = null;
        $inquiry_type = $form_type;
        
        // Handle different form types
        switch ($form_type) {
            case 'casa_grand':
                $bhk_type = sanitizeInput($_POST['bhkType'] ?? '');
                if (empty($bhk_type)) {
                    throw new Exception("BHK type is required.");
                }
                
                // Insert into casa_grand_inquiries table
                $stmt = $pdo->prepare("INSERT INTO casa_grand_inquiries (name, email, phone, bhk_type, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $bhk_type, $ip_address, $user_agent]);
                $inquiry_id = $pdo->lastInsertId();
                
                // Prepare email content
                $email_subject = "New Casa Grand Inquiry from $name";
                $email_message = "
                    <h2>New Casa Grand Inquiry</h2>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Phone:</strong> $phone</p>
                    <p><strong>BHK Type:</strong> $bhk_type</p>
                    <p><strong>Submitted:</strong> " . date('Y-m-d H:i:s') . "</p>
                    <p><strong>IP Address:</strong> $ip_address</p>
                ";
                break;
                
            case 'prestige_india':
                $interested_in = sanitizeInput($_POST['interested_in'] ?? '');
                $budget = sanitizeInput($_POST['budget'] ?? '');
                
                // Insert into prestige_india_inquiries table
                $stmt = $pdo->prepare("INSERT INTO prestige_india_inquiries (name, email, phone, interested_in, budget, message, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $interested_in, $budget, $message, $ip_address, $user_agent]);
                $inquiry_id = $pdo->lastInsertId();
                
                // Prepare email content
                $email_subject = "New Prestige India Inquiry from $name";
                $email_message = "
                    <h2>New Prestige India Inquiry</h2>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Phone:</strong> $phone</p>
                    <p><strong>Interested In:</strong> $interested_in</p>
                    <p><strong>Budget:</strong> $budget</p>
                    <p><strong>Message:</strong> $message</p>
                    <p><strong>Submitted:</strong> " . date('Y-m-d H:i:s') . "</p>
                    <p><strong>IP Address:</strong> $ip_address</p>
                ";
                break;
                
            case 'projects':
                $project_name = sanitizeInput($_POST['project_name'] ?? '');
                $interested_in = sanitizeInput($_POST['interested_in'] ?? '');
                $budget = sanitizeInput($_POST['budget'] ?? '');
                
                // Insert into projects_inquiries table
                $stmt = $pdo->prepare("INSERT INTO projects_inquiries (name, email, phone, project_name, interested_in, budget, message, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $project_name, $interested_in, $budget, $message, $ip_address, $user_agent]);
                $inquiry_id = $pdo->lastInsertId();
                
                // Prepare email content
                $email_subject = "New Projects Inquiry from $name";
                $email_message = "
                    <h2>New Projects Inquiry</h2>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Phone:</strong> $phone</p>
                    <p><strong>Project:</strong> $project_name</p>
                    <p><strong>Interested In:</strong> $interested_in</p>
                    <p><strong>Budget:</strong> $budget</p>
                    <p><strong>Message:</strong> $message</p>
                    <p><strong>Submitted:</strong> " . date('Y-m-d H:i:s') . "</p>
                    <p><strong>IP Address:</strong> $ip_address</p>
                ";
                break;
                
            default: // General contact form
                $interested_in = sanitizeInput($_POST['interested_in'] ?? '');
                $budget = sanitizeInput($_POST['budget'] ?? '');
                
                // Insert into contact_inquiries table
                $stmt = $pdo->prepare("INSERT INTO contact_inquiries (name, email, phone, interested_in, budget, message, form_type, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $interested_in, $budget, $message, $form_type, $ip_address, $user_agent]);
                $inquiry_id = $pdo->lastInsertId();
                
                // Prepare email content
                $email_subject = "New Contact Inquiry from $name";
                $email_message = "
                    <h2>New Contact Inquiry</h2>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Phone:</strong> $phone</p>
                    <p><strong>Interested In:</strong> $interested_in</p>
                    <p><strong>Budget:</strong> $budget</p>
                    <p><strong>Message:</strong> $message</p>
                    <p><strong>Form Type:</strong> $form_type</p>
                    <p><strong>Submitted:</strong> " . date('Y-m-d H:i:s') . "</p>
                    <p><strong>IP Address:</strong> $ip_address</p>
                ";
                break;
        }
        
        // Send email notification
        $email_sent = sendEmail($admin_email, $email_subject, $email_message, $from_email);
        
        // Log email attempt
        if ($email_sent) {
            logEmail($pdo, $inquiry_id, $inquiry_type, $admin_email, $email_subject, 'sent');
        } else {
            logEmail($pdo, $inquiry_id, $inquiry_type, $admin_email, $email_subject, 'failed', 'Mail function failed');
        }
        
        // Redirect to thank you page
        $redirect_url = 'thankyous.php';
        if ($form_type === 'casa_grand') {
            $redirect_url = 'Casa-Grand/thankyous.php';
        } elseif ($form_type === 'prestige_india') {
            $redirect_url = 'prestige-india/thankyous.php';
        }
        
        header("Location: $redirect_url");
        exit();
        
    } catch (Exception $e) {
        // Log error
        error_log("Form submission error: " . $e->getMessage());
        
        // Return error response
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
        exit();
    }
} else {
    // Not a POST request
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit();
}
?>
