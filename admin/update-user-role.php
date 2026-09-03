<?php
/**
 * Admin API: Update User Role Endpoint
 * Path: admin/update-user-role.php
 */
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/insforge.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

// Guard: Only logged-in Admin can access
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data) {
    $data = $_POST;
}

$userId  = sanitize($data['user_id'] ?? '');
$newRole = strtolower(trim(sanitize($data['new_role'] ?? '')));

$validRoles = ['client', 'partner', 'admin'];

if (empty($userId) || !in_array($newRole, $validRoles)) {
    echo json_encode(['success' => false, 'error' => 'Invalid parameters or role value provided.']);
    exit;
}

// Fetch target user from InsForge DB
$users = insforge()->select('users', ['id' => $userId]);

if (empty($users)) {
    echo json_encode(['success' => false, 'error' => 'Target user record not found.']);
    exit;
}

$targetUser = $users[0];
$targetEmail = strtolower(trim($targetUser['email'] ?? ''));

// IMMUTABILITY SECURITY CHECK: Reject any attempt to modify ak0002711@gmail.com
if ($targetEmail === 'ak0002711@gmail.com') {
    echo json_encode([
        'success' => false,
        'error' => 'SECURITY DENIAL: The primary leader admin account (ak0002711@gmail.com) is permanent and immutable.'
    ]);
    exit;
}

// Perform InsForge update
$updateRes = insforge()->update('users', $userId, ['role' => $newRole]);

if (isset($updateRes['error']) && $updateRes['error']) {
    echo json_encode(['success' => false, 'error' => $updateRes['message'] ?? 'Failed to update user role in InsForge.']);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Role updated successfully to ' . ucfirst($newRole) . '.',
    'user_id' => $userId,
    'new_role' => $newRole
]);
exit;
