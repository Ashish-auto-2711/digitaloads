<?php
/**
 * Digitaload - Supabase Account Registration Processing Handler
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/insforge.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/sheet_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/login.php');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $_SESSION['register_error'] = 'Security validation failed (CSRF token missing or expired). Please try again.';
    $_SESSION['active_tab'] = 'register';
    header('Location: ' . APP_URL . '/login.php' . ($redirect ? '?redirect='.urlencode($redirect) : ''));
    exit;
}

$name     = sanitize($_POST['name'] ?? '');
$email    = strtolower(trim(sanitize($_POST['email'] ?? '')));
$phone    = sanitize($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';
$redirect = sanitize($_POST['redirect'] ?? '');

if (empty($name) || empty($email) || empty($password)) {
    $_SESSION['register_error'] = 'Please fill in all required fields (Name, Email, Password).';
    $_SESSION['active_tab'] = 'register';
    header('Location: ' . APP_URL . '/login.php' . ($redirect ? '?redirect='.urlencode($redirect) : ''));
    exit;
}

if ($password !== $confirm) {
    $_SESSION['register_error'] = 'Passwords do not match. Please try again.';
    $_SESSION['active_tab'] = 'register';
    header('Location: ' . APP_URL . '/login.php' . ($redirect ? '?redirect='.urlencode($redirect) : ''));
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['register_error'] = 'Password must be at least 6 characters long.';
    $_SESSION['active_tab'] = 'register';
    header('Location: ' . APP_URL . '/login.php' . ($redirect ? '?redirect='.urlencode($redirect) : ''));
    exit;
}

// Check if user already exists
$existing = insforge()->select('users', ['email' => $email]);
if (!empty($existing)) {
    $_SESSION['register_error'] = "An account with email '$email' already exists. Please Sign In instead.";
    $_SESSION['active_tab'] = 'login';
    header('Location: ' . APP_URL . '/login.php' . ($redirect ? '?redirect='.urlencode($redirect) : ''));
    exit;
}

$supabaseAuthId = 'auth-' . uniqid(); // InsForge auth ID assigned at email verification

// Admin Email Detection
$isAdmin = (strpos($email, 'ak0002711@gmail') !== false || $email === 'ak0002711@gmail.com');
$role = $isAdmin ? 'admin' : 'client';
$userId = generateUuidV4();

// Create user record in Supabase DB
$userRecord = [
    'id'               => $userId,
    'insforge_auth_id' => $supabaseAuthId,
    'role'             => $role,
    'name'             => $name,
    'email'            => $email,
    'password_hash'    => password_hash($password, PASSWORD_DEFAULT),
    'phone'            => $phone,
    'profile_image_url'=> '',
    'created_at'       => date('Y-m-d H:i:s')
];

insforge()->insert('users', [$userRecord]);

// Mirror log to Google Sheet
logToSheet('Users', [
    date('Y-m-d H:i:s'),
    $userId,
    $name,
    $email,
    $role,
    'email',
    'Y',
    date('Y-m-d H:i:s')
]);

// Auto log in
$_SESSION['user'] = [
    'id'               => $userId,
    'insforge_auth_id' => $supabaseAuthId,
    'name'             => $name,
    'email'            => $email,
    'role'             => $role
];

$_SESSION['register_success'] = 'Account created successfully with Supabase Auth! Welcome to Digitaload.';

// STRICT ROLE REDIRECT
if ($role === 'admin') {
    header('Location: ' . APP_URL . '/admin/index.php');
} else {
    header('Location: ' . APP_URL . ($redirect ? '/' . ltrim($redirect, '/') : '/index.php'));
}
exit;

