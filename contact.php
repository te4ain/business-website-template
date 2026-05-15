<?php
/**
 * Contact Form Handler
 *
 * Accepts POST requests from the contact form.
 * Validates inputs, inserts into `contacts` table,
 * and returns a JSON response.
 */

header('Content-Type: application/json');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/includes/db.php';

// --- Collect & sanitize inputs ---
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

// --- Validation ---
$errors = [];

if (empty($name)) {
    $errors['name'] = 'Name is required.';
} elseif (strlen($name) < 2 || strlen($name) > 100) {
    $errors['name'] = 'Name must be between 2 and 100 characters.';
}

if (empty($email)) {
    $errors['email'] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please provide a valid email address.';
}

if (!empty($phone) && !preg_match('/^[\d\s\-\+\(\)]{7,20}$/', $phone)) {
    $errors['phone'] = 'Please provide a valid phone number.';
}

if (empty($message)) {
    $errors['message'] = 'Message is required.';
} elseif (strlen($message) < 10) {
    $errors['message'] = 'Message must be at least 10 characters.';
} elseif (strlen($message) > 2000) {
    $errors['message'] = 'Message must not exceed 2000 characters.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Please fix the errors below.',
        'errors'  => $errors,
    ]);
    exit;
}

// --- Insert into database (prepared statement) ---
try {
    $db = getDB();

    $stmt = $db->prepare(
        'INSERT INTO contacts (name, email, phone, message, created_at)
         VALUES (:name, :email, :phone, :message, NOW())'
    );

    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':phone'   => $phone ?: null,
        ':message' => $message,
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your message has been received. We\'ll get back to you within 24 hours.',
    ]);

} catch (PDOException $e) {
    error_log('Contact form DB error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Something went wrong on our end. Please try again later.',
    ]);
}
