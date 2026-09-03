<?php
/**
 * Digitaload - Configuration File
 */
require_once __DIR__ . '/../includes/security.php';

// Application Info - STRICT BRAND NAME IS DIGITALOAD
define('APP_NAME', 'Digitaload');

// Dynamic APP_URL Detection (Supports Hostinger SSL, Reverse Proxies, XAMPP & WAMP)
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        || (!empty($_SERVER['HTTP_FRONT_END_HTTPS']) && $_SERVER['HTTP_FRONT_END_HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Force HTTPS for production domain to prevent Mixed Content CSS block
if (strpos($host, 'digitaload.in') !== false) {
    $isHttps = true;
}

$protocol = $isHttps ? 'https' : 'http';
$baseUrl = $protocol . '://' . $host;

// Detect base folder path
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$dirName = str_replace('\\', '/', dirname($scriptName));
if ($dirName !== '/' && $dirName !== '.') {
    // If inside a subfolder like /admin or /partner, strip to root app folder
    $dirName = preg_replace('#/(admin|partner|client)$#i', '', $dirName);
    $baseUrl .= rtrim($dirName, '/');
}

define('APP_URL', rtrim($baseUrl, '/'));
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', APP_URL . '/uploads/');

// Helper to parse .env file if getenv isn't populated by webserver (e.g. Hostinger Apache)
if (!function_exists('loadEnvFileConfig')) {
    function loadEnvFileConfig($envPath) {
        if (!file_exists($envPath)) return;
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || strpos($line, '#') === 0) continue;
            if (strpos($line, '=') !== false) {
                list($name, $value) = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value, "\"' \t");
                putenv("$name=$value");
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

loadEnvFileConfig(__DIR__ . '/../.env');

// InsForge BaaS & Environment Credentials (Strictly loaded from .env with fallback)
$insforgeUrl = getenv('INSFORGE_URL') ?: ($_ENV['INSFORGE_URL'] ?? 'https://zgigtcw5.us-east.insforge.app');
$insforgeApiKey = getenv('INSFORGE_API_KEY') ?: ($_ENV['INSFORGE_API_KEY'] ?? 'ik_6430e3355d330a66b898c8985966192c');
$insforgeAnonKey = getenv('INSFORGE_ANON_KEY') ?: ($_ENV['INSFORGE_ANON_KEY'] ?? 'anon_a3bd9471dba0d0221150f6b990ce889d84ac8f8ea7b0783666f50e1ebb26302f');
$insforgeProjectId = getenv('INSFORGE_PROJECT_ID') ?: ($_ENV['INSFORGE_PROJECT_ID'] ?? '9b10b005-33e4-4de2-95f0-be2a41e4c0d8');

if (!defined('INSFORGE_URL')) define('INSFORGE_URL', rtrim($insforgeUrl, '/'));
if (!defined('INSFORGE_API_KEY')) define('INSFORGE_API_KEY', $insforgeApiKey);
if (!defined('INSFORGE_ANON_KEY')) define('INSFORGE_ANON_KEY', $insforgeAnonKey);
if (!defined('INSFORGE_PROJECT_ID')) define('INSFORGE_PROJECT_ID', $insforgeProjectId);

// Legacy Backward-Compatibility Aliases
if (!defined('SUPABASE_BASE_URL')) define('SUPABASE_BASE_URL', INSFORGE_URL);
if (!defined('SUPABASE_PROJECT_REF')) define('SUPABASE_PROJECT_REF', INSFORGE_PROJECT_ID);
if (!defined('SUPABASE_PUBLISHABLE_KEY')) define('SUPABASE_PUBLISHABLE_KEY', INSFORGE_ANON_KEY);
if (!defined('SUPABASE_SECRET_KEY')) define('SUPABASE_SECRET_KEY', INSFORGE_API_KEY);
if (!defined('SUPABASE_ANON_KEY')) define('SUPABASE_ANON_KEY', INSFORGE_ANON_KEY);

if (!defined('DB_HOST')) define('DB_HOST', getenv('DB_HOST') ?: '');
if (!defined('DB_PORT')) define('DB_PORT', getenv('DB_PORT') ?: '5432');
if (!defined('DB_NAME')) define('DB_NAME', getenv('DB_NAME') ?: 'postgres');
if (!defined('DB_USER')) define('DB_USER', getenv('DB_USER') ?: '');
if (!defined('DB_PASS')) define('DB_PASS', getenv('DB_PASS') ?: '');
if (!defined('DB_SSLMODE')) define('DB_SSLMODE', getenv('DB_SSLMODE') ?: 'require');
if (!defined('DATABASE_URL')) define('DATABASE_URL', getenv('DATABASE_URL') ?: '');




// Pricing & Commission Configuration (Placeholders customizable in Admin)
$GLOBALS['PRICING_CONFIG'] = [
    'custom_web' => [
        'title' => 'Custom Website Package',
        'client_price' => 14999,
        'partner_base' => 12000,
        'base_commission' => 3000
    ],
    'ecommerce_web' => [
        'title' => 'E-Commerce Web Package',
        'client_price' => 24999,
        'partner_base' => 20000,
        'base_commission' => 5000
    ],
    'brand_basic' => [
        'title' => 'Brand Setup - Basic Plan',
        'client_price' => 8999,
        'partner_base' => 7000,
        'base_commission' => 1999,
        'features' => ['Social Media Reg', 'GMB Listing', 'LinkedIn Page', 'Logo / Banner', 'Link-in-Bio Website']
    ],
    'brand_pro' => [
        'title' => 'Brand Setup - Pro Plan',
        'client_price' => 27999,
        'partner_base' => 22000,
        'base_commission' => 5999,
        'features' => ['Everything in Basic', 'Seller Acc (Amazon/Flipkart)', 'Udemy Setup', 'Legal Documents (MSME/Shop Est)', 'Payment Gateway', '1-Page Basic Website']
    ]
];

// Badge Tiers Configuration
$GLOBALS['BADGE_TIERS'] = [
    'bronze' => [
        'name' => 'Bronze Partner',
        'icon' => '🥉',
        'min_sales' => 0,
        'max_sales' => 5,
        'commission_pct' => 20.00,
        'css_class' => 'badge-bronze'
    ],
    'premium' => [
        'name' => 'Silver Partner',
        'icon' => '🥈',
        'min_sales' => 6,
        'max_sales' => 15,
        'commission_pct' => 25.00,
        'css_class' => 'badge-premium'
    ],
    'diamond' => [
        'name' => 'Gold Partner',
        'icon' => '💎',
        'min_sales' => 16,
        'max_sales' => 30,
        'commission_pct' => 30.00,
        'css_class' => 'badge-diamond'
    ],
    'sales_god' => [
        'name' => 'Sales God',
        'icon' => '👑',
        'min_sales' => 31,
        'max_sales' => 999999,
        'commission_pct' => 35.00,
        'css_class' => 'badge-sales-god'
    ]
];

// Ensure uploads directory exists
if (!file_exists(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0755, true);
}
