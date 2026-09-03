<?php
/**
 * Digital Road - Contact Form Submission Handler
 */
header('Content-Type: application/json');

require_once __DIR__ . '/config/insforge.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/notification.php';
require_once __DIR__ . '/includes/sheet_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Security validation failed (CSRF token missing or expired). Please refresh and try again.']);
    exit;
}

$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$service = sanitize($_POST['service'] ?? 'Custom Requirement');
$messageText = sanitize($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($messageText)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

// Insert into InsForge / Local Storage messages table
$msgRecord = [
    'id' => generateUuidV4(),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'service' => $service,
    'message' => $messageText,
    'status' => 'new',
    'created_at' => date('Y-m-d H:i:s')
];

insforge()->insert('messages', [$msgRecord]);

// Mirror log to Google Sheet
logToSheet('Leads', [date('Y-m-d H:i:s'), $name, $email, $phone, $messageText, $service, 'new']);

// Trigger notification helper
NotificationSystem::sendAdminAlert("New Inquiry from $name for $service ($email)");

echo json_encode([
    'success' => true,
    'message' => 'Thank you! Your message has been received. Our team will contact you on WhatsApp within 2 hours.'
]);
exit;
