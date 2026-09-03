<?php
/**
 * Digital Road - Helper Utilities
 */

require_once __DIR__ . '/../config/config.php';

if (!function_exists('generateUuidV4')) {
    function generateUuidV4() {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}

/**
 * Image Optimizer using PHP GD library (Saves Hostinger space & speeds up rendering)
 */
function compressImage(string $sourcePath, string $destinationPath, int $quality = 80): bool {
    $info = getimagesize($sourcePath);
    if ($info === false) {
        return false;
    }

    $mime = $info['mime'];
    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($sourcePath);
            break;
        case 'image/png':
            $image = imagecreatefrompng($sourcePath);
            // Convert PNG transparency
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
            break;
        case 'image/webp':
            $image = imagecreatefromwebp($sourcePath);
            break;
        default:
            return move_uploaded_file($sourcePath, $destinationPath);
    }

    if (!$image) {
        return false;
    }

    // Save as JPEG compressed
    $result = imagejpeg($image, $destinationPath, $quality);
    imagedestroy($image);
    return $result;
}

/**
 * Encrypt sensitive partner fields (PAN, Aadhaar, Bank Acc)
 */
function encryptData(string $data): string {
    $secretKey = defined('SUPABASE_SECRET_KEY') ? SUPABASE_SECRET_KEY : (defined('SUPABASE_PUBLISHABLE_KEY') ? SUPABASE_PUBLISHABLE_KEY : 'digitaload-key');
    $projectRef = defined('SUPABASE_PROJECT_REF') ? SUPABASE_PROJECT_REF : 'ubpwuctzbyibwkocvddg';
    $key = hash('sha256', $secretKey);
    $iv = substr(hash('sha256', $projectRef), 0, 16);
    return base64_encode(openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv));
}

/**
 * Decrypt sensitive partner fields
 */
function decryptData(string $encrypted): string {
    if (empty($encrypted)) return '';
    $secretKey = defined('SUPABASE_SECRET_KEY') ? SUPABASE_SECRET_KEY : (defined('SUPABASE_PUBLISHABLE_KEY') ? SUPABASE_PUBLISHABLE_KEY : 'digitaload-key');
    $projectRef = defined('SUPABASE_PROJECT_REF') ? SUPABASE_PROJECT_REF : 'ubpwuctzbyibwkocvddg';
    $key = hash('sha256', $secretKey);
    $iv = substr(hash('sha256', $projectRef), 0, 16);
    $decrypted = openssl_decrypt(base64_decode($encrypted), 'AES-256-CBC', $key, 0, $iv);
    return $decrypted !== false ? $decrypted : $encrypted;
}


/**
 * Calculate badge tier based on total approved sales
 */
function getBadgeDetails(int $salesCount): array {
    $tiers = $GLOBALS['BADGE_TIERS'];
    if ($salesCount >= 100) return array_merge($tiers['sales_god'], ['key' => 'sales_god']);
    if ($salesCount >= 50) return array_merge($tiers['diamond'], ['key' => 'diamond']);
    if ($salesCount >= 10) return array_merge($tiers['premium'], ['key' => 'premium']);
    return array_merge($tiers['bronze'], ['key' => 'bronze']);
}

/**
 * Calculate partner commission amount based on order price & commission percentage
 */
function calculateCommission(float $orderPrice, float $commissionPct): float {
    return round(($orderPrice * $commissionPct) / 100, 2);
}

function formatINR(float $amount): string {
    return '₹' . number_format($amount, 0, '.', ',');
}

/**
 * Detects if current visitor is accessing from outside India (Non-India / International).
 */
function isInternationalUser(): bool {
    if (isset($_GET['country'])) {
        return strtoupper(trim($_GET['country'])) !== 'IN';
    }
    if (isset($_GET['currency'])) {
        return strtoupper(trim($_GET['currency'])) === 'USD';
    }

    $country = $_SERVER['HTTP_CF_IPCOUNTRY'] ?? $_SERVER['HTTP_X_COUNTRY_CODE'] ?? $_SERVER['HTTP_GEOIP_COUNTRY_CODE'] ?? '';
    if (!empty($country) && strtoupper($country) !== 'XX') {
        return strtoupper($country) !== 'IN';
    }

    return false;
}

/**
 * Returns calculated plan prices considering International pricing (3x for general, 4x for automation).
 * Formats both USD ($) and INR (₹).
 */
function getCalculatedPrice(float $basePriceInr, bool $isAutomation = false): array {
    $isInternational = isInternationalUser();
    $multiplier = $isInternational ? ($isAutomation ? 4 : 3) : 1;
    
    $finalInr = $basePriceInr * $multiplier;
    $finalUsd = round($finalInr / 85, 2);
    
    $mrpInr = round($finalInr * 1.25);
    $mrpUsd = round($mrpInr / 85, 2);

    if ($isInternational) {
        $usdFormatted = '$' . number_format($finalUsd, 0, '.', ',');
        $inrFormatted = '₹' . number_format($finalInr, 0, '.', ',');
        $mrpUsdFormatted = '$' . number_format($mrpUsd, 0, '.', ',');
        $mrpInrFormatted = '₹' . number_format($mrpInr, 0, '.', ',');

        return [
            'is_international' => true,
            'multiplier'       => $multiplier,
            'inr'              => $finalInr,
            'usd'              => $finalUsd,
            'primary_display'  => $usdFormatted,
            'secondary_display'=> '(' . $inrFormatted . ' INR)',
            'combined_display' => $usdFormatted . ' <span style="font-size: 0.55em; color: var(--text-muted); font-weight: 600;">(' . $inrFormatted . ' INR)</span>',
            'mrp_display'      => $mrpUsdFormatted . ' MRP (' . $mrpInrFormatted . ')'
        ];
    }
    
    return [
        'is_international' => false,
        'multiplier'       => 1,
        'inr'              => $basePriceInr,
        'usd'              => round($basePriceInr / 85, 2),
        'primary_display'  => '₹' . number_format($basePriceInr, 0, '.', ','),
        'secondary_display'=> '($' . number_format(round($basePriceInr / 85), 0, '.', ',') . ' USD)',
        'combined_display' => '₹' . number_format($basePriceInr, 0, '.', ','),
        'mrp_display'      => '₹' . number_format(round($basePriceInr * 1.25), 0, '.', ',') . ' MRP'
    ];
}

/**
 * Sanitize User Input
 */
function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Set 30-Day Persistent "Remember Me" Cookie
 */
function setRememberCookie(string $userId, string $email): void {
    $token = bin2hex(random_bytes(32));
    $cookieValue = base64_encode($userId . ':' . $token . ':' . hash('sha256', $email . 'DigitaloadSecretKey2026'));
    $expireTime = time() + (30 * 86400); // 30 Days
    setcookie('digitaload_remember_token', $cookieValue, $expireTime, '/', '', false, true);
    
    insforge()->update('users', $userId, ['remember_token' => $token]);
}

/**
 * Clear Persistent "Remember Me" Cookie
 */
function clearRememberCookie(): void {
    if (isset($_COOKIE['digitaload_remember_token'])) {
        setcookie('digitaload_remember_token', '', time() - 3600, '/');
        unset($_COOKIE['digitaload_remember_token']);
    }
}

/**
 * Automatically restores Session from 30-Day "Remember Me" Cookie
 */
function restoreSessionFromCookie(): bool {
    if (isset($_SESSION['user']) && !empty($_SESSION['user']['id'])) {
        return true;
    }
    
    if (empty($_COOKIE['digitaload_remember_token'])) {
        return false;
    }
    
    $decoded = base64_decode($_COOKIE['digitaload_remember_token']);
    $parts = explode(':', $decoded);
    if (count($parts) !== 3) {
        clearRememberCookie();
        return false;
    }
    
    list($userId, $token, $signature) = $parts;
    $users = insforge()->select('users', ['id' => $userId]);
    if (empty($users)) {
        clearRememberCookie();
        return false;
    }
    
    $user = $users[0];
    $expectedSignature = hash('sha256', ($user['email'] ?? '') . 'DigitaloadSecretKey2026');
    if (!hash_equals($expectedSignature, $signature)) {
        clearRememberCookie();
        return false;
    }
    
    // Restore Session cleanly
    $_SESSION['user'] = [
        'id'               => $user['id'],
        'insforge_auth_id' => $user['insforge_auth_id'] ?? '',
        'name'             => $user['name'] ?? 'User',
        'email'            => $user['email'] ?? '',
        'role'             => $user['role'] ?? 'client'
    ];
    
    // Refresh cookie for another 30 days
    setRememberCookie($user['id'], $user['email']);
    return true;
}

/**
 * Extract or derive clean Full Display Name from Gmail / SSO metadata or email handle
 */
function deriveDisplayName(string $email, string $providedName = ''): string {
    $cleanName = trim($providedName);
    if (!empty($cleanName) && strtolower($cleanName) !== 'google user' && strtolower($cleanName) !== 'user') {
        return ucwords($cleanName);
    }
    
    // Fallback: derive clean title-cased name from email handle (e.g. john.doe@gmail.com -> John Doe)
    $parts = explode('@', $email);
    $handle = $parts[0] ?? 'User';
    $formatted = str_replace(['.', '_', '-'], ' ', $handle);
    $formatted = preg_replace('/([a-z])([A-Z])/', '$1 $2', $formatted);
    $formatted = ucwords(trim($formatted));
    
    return !empty($formatted) ? $formatted : 'User';
}



