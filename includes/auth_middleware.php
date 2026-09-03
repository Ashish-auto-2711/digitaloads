<?php
/**
 * Digitaload - Auth Middleware & Strict Role Resolution Guard
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/insforge.php';

/**
 * Strict Role Resolution Engine
 * - Rule 1: Email matching ak0002711@gmail -> ALWAYS 'admin'
 * - Rule 2: Non-admin users with approved partner status in Supabase DB -> 'partner'
 * - Rule 3: All other non-admin users -> 'client'
 * Syncs the determined role to $_SESSION and Supabase DB 'users' table!
 */
function resolveAndSyncUserRole(array &$user): string {
    $email = strtolower(trim($user['email'] ?? ''));
    $userId = $user['id'] ?? '';
    
    if (empty($userId) && !empty($email)) {
        $uRecs = insforge()->select('users', ['email' => $email]);
        if (!empty($uRecs)) {
            $userId = $uRecs[0]['id'];
            $user['id'] = $userId;
            $_SESSION['user']['id'] = $userId;
        }
    }

    // Rule 1: Permanent Primary Leader & System Admin Email Check
    if (!empty($email) && (strpos($email, 'ak0002711@gmail') !== false || $email === 'ak0002711@gmail.com' || $email === 'admin@digitalroad.in')) {
        $user['role'] = 'admin';
        if (isset($_SESSION['user'])) {
            $_SESSION['user']['role'] = 'admin';
        }
        if (!empty($userId)) {
            insforge()->update('users', $userId, ['role' => 'admin']);
        }
        return 'admin';
    }

    // Rule 2: Check Users Table for Admin or Partner Role
    if (!empty($userId) || !empty($email)) {
        $uCheck = [];
        if (!empty($userId)) {
            $uCheck = insforge()->select('users', ['id' => $userId]);
        }
        if (empty($uCheck) && !empty($email)) {
            $uCheck = insforge()->select('users', ['email' => $email]);
        }
        if (!empty($uCheck)) {
            $dbRole = strtolower($uCheck[0]['role'] ?? '');
            if ($dbRole === 'admin') {
                $user['role'] = 'admin';
                if (isset($_SESSION['user'])) $_SESSION['user']['role'] = 'admin';
                return 'admin';
            }
            if ($dbRole === 'partner') {
                $user['role'] = 'partner';
                if (isset($_SESSION['user'])) $_SESSION['user']['role'] = 'partner';
                return 'partner';
            }
        }
    }

    // Rule 3: Approved Partner Check (by user_id OR email in partners table)
    if (!empty($userId) || !empty($email)) {
        $partners = [];
        if (!empty($userId)) {
            $partners = insforge()->select('partners', ['user_id' => $userId]);
        }
        if (empty($partners) && !empty($email)) {
            $partners = insforge()->select('partners', ['email' => $email]);
        }
        if (!empty($partners)) {
            $p = $partners[0];
            $isApp = !empty($p['is_approved']) || strtolower($p['status'] ?? '') === 'approved' || ($p['is_approved'] ?? false) === true || ($p['is_approved'] ?? '') === 't' || ($p['is_approved'] ?? '') === '1';
            if ($isApp) {
                $user['role'] = 'partner';
                if (isset($_SESSION['user'])) {
                    $_SESSION['user']['role'] = 'partner';
                }
                if (!empty($userId)) {
                    insforge()->update('users', $userId, ['role' => 'partner']);
                }
                return 'partner';
            }
        }
    }

    // Rule 4: Default Role from Session / DB or Fallback to Client
    $sessionRole = strtolower($_SESSION['user']['role'] ?? ($user['role'] ?? 'client'));
    if ($sessionRole === 'partner') {
        $user['role'] = 'partner';
        return 'partner';
    }

    $user['role'] = 'client';
    if (isset($_SESSION['user'])) {
        $_SESSION['user']['role'] = 'client';
    }
    return 'client';
}


/**
 * Legacy Guard Helper for Backwards Compatibility
 */
function checkAndElevateAdmin($email) {
    if (isset($_SESSION['user'])) {
        resolveAndSyncUserRole($_SESSION['user']);
    }
}

/**
 * Ensures user is logged in & performs role resolution (restores session from 30-day cookie if session closed)
 */
function requireLogin() {
    if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
        if (function_exists('restoreSessionFromCookie')) {
            restoreSessionFromCookie();
        }
    }

    if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
    
    resolveAndSyncUserRole($_SESSION['user']);
    return $_SESSION['user'];
}

/**
 * Checks role permissions and routes unauthorized users strictly to their proper portal
 */
function requireRole($role) {
    $user = requireLogin();
    
    if ($user['role'] !== $role) {
        if ($user['role'] === 'admin') {
            header('Location: ' . APP_URL . '/admin/index.php');
        } elseif ($user['role'] === 'partner') {
            header('Location: ' . APP_URL . '/partner/index.php');
        } else {
            header('Location: ' . APP_URL . '/client/index.php');
        }
        exit;
    }
}

/**
 * Destroys user session cleanly and clears 30-day cookie
 */
function logoutUser() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (function_exists('clearRememberCookie')) {
        clearRememberCookie();
    }
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}


/**
 * Returns current authenticated user array
 */
function getCurrentUser() {
    if (isset($_SESSION['user'])) {
        resolveAndSyncUserRole($_SESSION['user']);
        return $_SESSION['user'];
    }
    return null;
}
