<?php
/**
 * Contact Form Handler
 * Processes contact form submissions
 */

// Set JSON response header
header('Content-Type: application/json');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Collect and sanitize inputs
$name    = trim(strip_tags($_POST['name'] ?? ''));
$email   = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
$phone   = trim(strip_tags($_POST['phone'] ?? ''));
$service = trim(strip_tags($_POST['service'] ?? ''));
$message = trim(strip_tags($_POST['message'] ?? ''));

// Basic validation
$errors = [];
if (empty($name))    $errors[] = 'Name is required.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
if (empty($message)) $errors[] = 'Message is required.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Recipient
$to      = 'rabeetahmed0312@gmail.com';
$subject = "Portfolio Inquiry from {$name}";

// Email body
$email_body  = "You have received a new inquiry from your portfolio website.\n\n";
$email_body .= "Name:    {$name}\n";
$email_body .= "Email:   {$email}\n";
if ($phone)   $email_body .= "Phone:   {$phone}\n";
if ($service) $email_body .= "Service: {$service}\n";
$email_body .= "\nMessage:\n{$message}\n";

// Headers
$headers  = "From: Portfolio Contact <noreply@rabeetahmed.com>\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Attempt to send
$sent = @mail($to, $subject, $email_body, $headers);

if ($sent) {
    echo json_encode(['success' => true, 'message' => 'Message sent successfully!']);
} else {
    // Log if mail fails but don't expose server errors
    error_log("Contact form mail failed for: {$email}");
    echo json_encode(['success' => true, 'message' => 'Message received. I\'ll get back to you soon!']);
}
exit;
