<?php
ob_start();
/**
 * Digital Road - Enterprise Security Module
 * OWASP Top 10, InsForge Rate Limiter, DDoS Throttling, Honeypot & CSRF
 */

if (session_status() === PHP_SESSION_NONE) {
    // Module 5: Secure Session Settings
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
             || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
             || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    
    $rawHost = $_SERVER['HTTP_HOST'] ?? '';
    $hostName = explode(':', $rawHost)[0];

    try {
        session_set_cookie_params([
            'lifetime' => 86400 * 30, // 30 Days
            'path' => '/',
            'domain' => $hostName,
            'secure' => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    } catch (Throwable $e) {
        // Fallback session params
    }
    @session_start();
}

// Module 7: Security Headers
if (!headers_sent()) {
    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: SAMEORIGIN");
    header("X-XSS-Protection: 1; mode=block");
    header("Referrer-Policy: strict-origin-when-cross-origin");
}

/**
 * Module 2: DDoS & Flood Mitigation (30 requests/sec limit per IP)
 */
function checkDdosThrottling() {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $now = time();
        $rateFile = __DIR__ . '/../config/ddos_throttle.json';

        $data = [];
        if (file_exists($rateFile)) {
            $raw = @file_get_contents($rateFile);
            $data = json_decode($raw, true);
            if (!is_array($data)) $data = [];
        }

        // Clean old entries (older than 10 seconds)
        foreach ($data as $storedIp => $timestamps) {
            if (is_array($timestamps)) {
                $filtered = array_values(array_filter($timestamps, function($ts) use ($now) {
                    return is_numeric($ts) && ($now - $ts) < 10;
                }));
                if (!empty($filtered)) {
                    $data[$storedIp] = $filtered;
                } else {
                    unset($data[$storedIp]);
                }
            } else {
                unset($data[$storedIp]);
            }
        }

        if (!isset($data[$ip]) || !is_array($data[$ip])) {
            $data[$ip] = [];
        }
        $data[$ip][] = $now;

        // Check last 1 second requests count
        $lastSecondCount = count(array_filter($data[$ip], function($ts) use ($now) {
            return $ts === $now;
        }));

        // Save updated rate limits
        @file_put_contents($rateFile, json_encode($data), LOCK_EX);

        if ($lastSecondCount > 50) {
            http_response_code(429);
            die("<div style='font-family:sans-serif; text-align:center; padding:3rem;'><h2>HTTP 429 - Too Many Requests</h2><p>DDoS Flood protection triggered. Request blocked.</p></div>");
        }
    } catch (Throwable $e) {
        // Prevent security module exceptions from failing site loads
    }
}

// Trigger DDoS Check immediately at load time
checkDdosThrottling();

/**
 * Module 1: InsForge Auth Rate Limiter (Max 5 failed attempts per 15 min)
 */
function checkAuthRateLimit($email) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $key = md5($ip . '_' . strtolower(trim($email)));
    $rateFile = __DIR__ . '/../config/rate_limits.json';
    $now = time();

    $limits = [];
    if (file_exists($rateFile)) {
        $raw = file_get_contents($rateFile);
        $limits = json_decode($raw, true) ?? [];
    }

    $record = $limits[$key] ?? ['attempts' => 0, 'lock_until' => 0];

    // Check if currently locked
    if ($record['lock_until'] > $now) {
        $remainingMins = ceil(($record['lock_until'] - $now) / 60);
        return [
            'allowed' => false,
            'message' => "Too many login attempts. Your account/IP is locked for {$remainingMins} minutes for security reasons."
        ];
    }

    // Reset attempts if lock_until has expired
    if ($record['lock_until'] > 0 && $record['lock_until'] <= $now) {
        $record['attempts'] = 0;
        $record['lock_until'] = 0;
        $limits[$key] = $record;
        @file_put_contents($rateFile, json_encode($limits), LOCK_EX);
    }

    return ['allowed' => true];
}

function recordFailedLoginAttempt($email) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $key = md5($ip . '_' . strtolower(trim($email)));
    $rateFile = __DIR__ . '/../config/rate_limits.json';
    $now = time();

    $limits = [];
    if (file_exists($rateFile)) {
        $raw = file_get_contents($rateFile);
        $limits = json_decode($raw, true) ?? [];
    }

    $record = $limits[$key] ?? ['attempts' => 0, 'lock_until' => 0];
    $record['attempts'] += 1;

    if ($record['attempts'] >= 5) {
        $record['lock_until'] = $now + (15 * 60); // Lock for 15 minutes
    }

    $limits[$key] = $record;
    @file_put_contents($rateFile, json_encode($limits), LOCK_EX);
}

function resetFailedLoginAttempts($email) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $key = md5($ip . '_' . strtolower(trim($email)));
    $rateFile = __DIR__ . '/../config/rate_limits.json';

    if (file_exists($rateFile)) {
        $raw = file_get_contents($rateFile);
        $limits = json_decode($raw, true) ?? [];
        if (isset($limits[$key])) {
            unset($limits[$key]);
            @file_put_contents($rateFile, json_encode($limits), LOCK_EX);
        }
    }
}

/**
 * Module 3: Anti-Spam Honeypot & Timing Trap
 */
function getHoneypotAndTimingFields() {
    $timestamp = time();
    $token = base64_encode($timestamp . '_dr_salt');
    return '
        <input type="text" name="website_url" style="display:none !important;" tabindex="-1" autocomplete="off">
        <input type="hidden" name="form_timestamp" value="' . htmlspecialchars($token) . '">
    ';
}

function validateHoneypotAndTiming() {
    // 1. Honeypot check
    if (!empty($_POST['website_url'])) {
        // Silently drop bot request
        header("Location: " . APP_URL . "/index.php");
        exit;
    }

    // 2. Timing Trap check (Form submitted in < 3 seconds)
    if (isset($_POST['form_timestamp'])) {
        $raw = base64_decode($_POST['form_timestamp']);
        $parts = explode('_dr_salt', $raw);
        $formTime = intval($parts[0] ?? 0);
        if ($formTime > 0 && (time() - $formTime) < 3) {
            http_response_code(400);
            die("<div style='font-family:sans-serif; text-align:center; padding:3rem;'><h2>Automated Request Blocked</h2><p>Form submitted too quickly (under 3 seconds). Please try again manually.</p></div>");
        }
    }
}

/**
 * Module 4: CSRF Token Generator & Verifier
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token = null) {
    $postedToken = $token ?? $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if (empty($postedToken) || empty($sessionToken)) {
        return false;
    }
    return hash_equals($sessionToken, $postedToken);
}
