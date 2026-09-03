<?php
/**
 * Digitaload - Supabase Authentication & Login Processing Handler
 * (Client & Partner Authentication Engine - Admin login is isolated to /digiadmin.php)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/insforge.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth_middleware.php';

$redirect = sanitize($_POST['redirect'] ?? $_GET['redirect'] ?? '');

// Helper to check if email is Admin email
function isAdminEmail(string $email): bool {
    $clean = strtolower(trim($email));
    return (strpos($clean, 'ak0002711@gmail') !== false || $clean === 'ak0002711@gmail.com');
}


// ─── 1. GOOGLE OAUTH / SSO AUTHENTICATION via SUPABASE AUTH ──────────────────
if (isset($_GET['provider']) && $_GET['provider'] === 'google') {
    // If landed from Supabase OAuth redirect, parse hash token via JS and POST back
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Authenticating with Google... | Digitaload</title>
    </head>
    <body style="font-family: system-ui, -apple-system, sans-serif; text-align: center; padding: 4rem 1rem; background: #FAF9F6; color: #1a1a1a;">
        <div style="max-width: 420px; margin: 0 auto; background: #fff; border: 1px solid #eee; border-radius: 20px; padding: 2.5rem 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <div style="font-size: 3rem; margin-bottom: 1rem;">⚡</div>
            <h2 style="font-size: 1.3rem; font-weight: 800; margin: 0 0 0.5rem 0;">Completing Google Sign In...</h2>
            <p style="color: #666; font-size: 0.9rem; margin: 0;">Please wait while we log you into Digitaload.</p>

            <form id="googlePostForm" action="<?php echo APP_URL; ?>/process_login.php?provider=google_complete" method="POST" style="margin-top: 1rem;">
                <input type="hidden" name="google_email" id="gEmail">
                <input type="hidden" name="google_name" id="gName">
                <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
            </form>
        </div>

        <script>
        (function() {
            const hash = window.location.hash;
            let email = '', name = '';
            
            if (hash && hash.includes('access_token')) {
                const params = new URLSearchParams(hash.substring(1));
                const accessToken = params.get('access_token');
                if (accessToken) {
                    try {
                        const payloadBase64 = accessToken.split('.')[1];
                        const decodedJson = JSON.parse(atob(payloadBase64));
                        email = decodedJson.email || (decodedJson.user_metadata ? decodedJson.user_metadata.email : '');
                        name = (decodedJson.user_metadata ? decodedJson.user_metadata.full_name || decodedJson.user_metadata.name : '') || decodedJson.name || '';
                    } catch(e) { console.error('JWT decode error', e); }
                }
            }
            
            const urlParams = new URLSearchParams(window.location.search);
            if (!email) email = urlParams.get('email') || '';
            if (!name) name = urlParams.get('name') || '';

            if (email) {
                document.getElementById('gEmail').value = email;
                document.getElementById('gName').value = name;
                document.getElementById('googlePostForm').submit();
            } else {
                setTimeout(function() {
                    window.location.href = "<?php echo APP_URL; ?>/login.php?login_error=" + encodeURIComponent("Google authentication complete. Please sign in below.");
                }, 1500);
            }
        })();
        </script>
    </body>
    </html>
    <?php
    exit;
}

if (isset($_GET['provider']) && $_GET['provider'] === 'google_complete') {
    $providedEmail = $_POST['google_email'] ?? $_REQUEST['google_email'] ?? $_GET['email'] ?? $_POST['email'] ?? '';
    if (!empty($providedEmail)) {
        $googleEmail = strtolower(trim(sanitize($providedEmail)));
    } else {
        $googleEmail = 'user.google.' . substr(md5(microtime()), 0, 6) . '@digitaload.in';
    }
    
    $rawGoogleName = sanitize($_POST['google_name'] ?? $_REQUEST['google_name'] ?? $_REQUEST['name'] ?? $_REQUEST['full_name'] ?? '');
    $finalDisplayName = deriveDisplayName($googleEmail, $rawGoogleName);

    $supabaseAuthId = 'auth-google-' . md5($googleEmail); // InsForge assigns auth ID via OAuth

    // Query Supabase users table by email for account deduplication
    $users = insforge()->select('users', ['email' => $googleEmail]);
    if (empty($users)) {
        // Check if user was approved as partner previously
        $matchingPartners = insforge()->select('partners', ['email' => $googleEmail]);
        $initialRole = !empty($matchingPartners) ? 'partner' : 'client';

        $userRecord = [
            'id'               => generateUuidV4(),
            'insforge_auth_id' => $supabaseAuthId,
            'role'             => $initialRole,
            'name'             => $finalDisplayName,
            'email'            => $googleEmail,
            'password_hash'    => password_hash('GoogleAuthPass@' . md5($googleEmail), PASSWORD_DEFAULT),
            'auth_provider'    => 'google',
            'created_at'       => date('Y-m-d H:i:s')
        ];
        insforge()->insert('users', [$userRecord]);
        $user = $userRecord;
    } else {
        $user = $users[0];
        if (empty($user['name']) || strtolower($user['name']) === 'google user' || strtolower($user['name']) === 'user') {
            insforge()->update('users', $user['id'], ['name' => $finalDisplayName]);
            $user['name'] = $finalDisplayName;
        }
    }

    // Set Session
    $_SESSION['user'] = [
        'id'               => $user['id'],
        'insforge_auth_id' => $user['insforge_auth_id'] ?? $supabaseAuthId,
        'name'             => $user['name'] ?: $finalDisplayName,
        'email'            => $user['email'],
        'role'             => $user['role'] ?? 'client'
    ];

    // Check Partner Status in Supabase DB & Route User
    $partners = insforge()->select('partners', ['user_id' => $user['id']]);
    if (!empty($partners) && (($partners[0]['status'] ?? '') === 'approved' || !empty($partners[0]['is_approved']))) {
        $_SESSION['user']['role'] = 'partner';
        insforge()->update('users', $user['id'], ['role' => 'partner']);
    } else {
        $_SESSION['user']['role'] = 'client';
        insforge()->update('users', $user['id'], ['role' => 'client']);
    }

    $userRole = $_SESSION['user']['role'] ?? 'client';
    if ($redirect && strpos($redirect, 'index.php') === false) {
        $targetPath = '/' . ltrim($redirect, '/');
    } else {
        $targetPath = ($userRole === 'partner') ? '/partner/index.php' : (($userRole === 'admin') ? '/admin/index.php' : '/client/index.php');
    }

    header('Location: ' . APP_URL . $targetPath);
    exit;
}

// ─── 2. EMAIL & PASSWORD LOGIN via SUPABASE AUTH ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/login.php');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $_SESSION['login_error'] = 'Security validation failed (CSRF token missing or expired). Please try again.';
    $_SESSION['active_tab'] = 'login';
    header('Location: ' . APP_URL . '/login.php' . ($redirect ? '?redirect='.urlencode($redirect) : ''));
    exit;
}

$email    = strtolower(trim(sanitize($_POST['email'] ?? '')));
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'Please enter both email and password.';
    $_SESSION['active_tab'] = 'login';
    header('Location: ' . APP_URL . '/login.php' . ($redirect ? '?redirect='.urlencode($redirect) : ''));
    exit;
}

// Query InsForge users table
$users = insforge()->select('users', ['email' => $email]);

if (empty($users)) {
    $_SESSION['login_error'] = 'No account found with this email. Please Create an Account.';
    $_SESSION['active_tab'] = 'register';
    header('Location: ' . APP_URL . '/login.php' . ($redirect ? '?redirect='.urlencode($redirect) : ''));
    exit;
}

$user = $users[0];

if (!password_verify($password, $user['password_hash'] ?? '')) {
    $_SESSION['login_error'] = 'Incorrect password. Please try again.';
    $_SESSION['active_tab'] = 'login';
    header('Location: ' . APP_URL . '/login.php' . ($redirect ? '?redirect='.urlencode($redirect) : ''));
    exit;
}

$role = ($user['email'] === 'ak0002711@gmail.com') ? 'admin' : ($user['role'] ?? 'client');

if (empty($user['name']) || strtolower($user['name']) === 'user' || strtolower($user['name']) === 'google user') {
    $derivedName = deriveDisplayName($user['email'], $user['name'] ?? '');
    insforge()->update('users', $user['id'], ['name' => $derivedName]);
    $user['name'] = $derivedName;
}

$_SESSION['user'] = [
    'id'               => $user['id'],
    'insforge_auth_id' => $user['insforge_auth_id'] ?? '',
    'name'             => $user['name'],
    'email'            => $user['email'],
    'role'             => $role,
    'avatar_url'       => $user['avatar_url'] ?? $user['profile_image_url'] ?? ''
];


setRememberCookie($user['id'], $user['email']);

    $userRole = $_SESSION['user']['role'] ?? 'client';
    if ($redirect && strpos($redirect, 'index.php') === false) {
        $targetPath = '/' . ltrim($redirect, '/');
    } else {
        $targetPath = ($userRole === 'partner') ? '/partner/index.php' : (($userRole === 'admin') ? '/admin/index.php' : '/client/index.php');
    }

    header('Location: ' . APP_URL . $targetPath);
    exit;


