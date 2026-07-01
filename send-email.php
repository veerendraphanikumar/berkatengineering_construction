<?php
// Set error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Email configuration
$to_emails = [
    'business@berkatengg.my',
    'enquiry@berkatengg.my',
    'hrmanager@berkatengg.my'
];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and validate input
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $country_code = strip_tags(trim($_POST["countryCode"]));
    $phone = strip_tags(trim($_POST["phone"]));
    $subject = strip_tags(trim($_POST["subject"]));
    $message = strip_tags(trim($_POST["message"]));
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($subject) || empty($message)) {
        http_response_code(400);
        echo "Please fill in all required fields.";
        exit;
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Please provide a valid email address.";
        exit;
    }
    
    // Build the email content
    $email_subject = "New Contact Form Submission - $subject";
    $full_phone = $country_code . " " . $phone;
    
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Phone: $full_phone\n";
    $email_content .= "Service/Subject: $subject\n\n";
    $email_content .= "Message:\n$message\n";
    
    // Build the email headers
    $email_headers = "From: $name <$email>\r\n";
    $email_headers .= "Reply-To: $email\r\n";
    $email_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Send email to all recipients
    $success = true;
    foreach ($to_emails as $recipient) {
        if (!mail($recipient, $email_subject, $email_content, $email_headers)) {
            $success = false;
        }
    }
    
    // Set response code and message
    if ($success) {
        http_response_code(200);
        echo "Thank you! Your message has been sent successfully. We will contact you soon.";
    } else {
        http_response_code(500);
        echo "Oops! Something went wrong. Please try again later or contact us directly.";
    }
    
} else {
    // Not a POST request
    http_response_code(403);
    echo "There was a problem with your submission. Please try again.";
}
?>
