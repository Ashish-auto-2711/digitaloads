<?php
define('PAGE_TITLE', 'Sign In or Register');
require_once __DIR__ . '/includes/header.php';

$loginError    = $_SESSION['login_error'] ?? '';
$registerError = $_SESSION['register_error'] ?? '';
$registerSuccess = $_SESSION['register_success'] ?? '';
$activeTab     = $_SESSION['active_tab'] ?? 'login';

unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['register_success'], $_SESSION['active_tab']);

$redirect = sanitize($_GET['redirect'] ?? '');

// ── PKCE: Generate code_verifier + code_challenge ─────────────────────────
function pkce_base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

$pkceVerifier  = pkce_base64url_encode(random_bytes(32));
$pkceChallenge = pkce_base64url_encode(hash('sha256', $pkceVerifier, true));

// Store verifier in session for possible future use (InsForge embeds challenge
// in its signed JWT state so callback verification is server-side on InsForge)
$_SESSION['pkce_code_verifier'] = $pkceVerifier;

// ── Fetch InsForge authUrl (InsForge returns JSON {"authUrl":"..."}) ────────
// IMPORTANT: redirect_uri MUST match InsForge whitelist EXACTLY — no extra query params.
// Store the post-login destination in session; auth-complete.php will read it.
if (!empty($redirect)) {
    $_SESSION['post_oauth_redirect'] = $redirect;
} else {
    unset($_SESSION['post_oauth_redirect']);
}

// Clean whitelisted redirect_uri — no trailing slash, no query string
$_callbackUri = rtrim(APP_URL, '/') . '/auth-complete.php';
$_insforgeParams = http_build_query([
    'redirect_uri'          => $_callbackUri,
    'code_challenge'        => $pkceChallenge,
    'code_challenge_method' => 'S256',
]);
$_insforgeEndpoint = INSFORGE_URL . '/api/auth/oauth/google?' . $_insforgeParams;

$_ch = curl_init($_insforgeEndpoint);
curl_setopt($_ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($_ch, CURLOPT_TIMEOUT, 5);
curl_setopt($_ch, CURLOPT_SSL_VERIFYPEER, false);
$_rawResponse = curl_exec($_ch);
$_httpCode    = curl_getinfo($_ch, CURLINFO_HTTP_CODE);
curl_close($_ch);

$googleAuthUrl = '';
if ($_rawResponse && $_httpCode === 200) {
    $_decoded = json_decode($_rawResponse, true);
    $googleAuthUrl = $_decoded['authUrl'] ?? '';
}

// Fallback with error log if InsForge doesn't return a valid authUrl
if (empty($googleAuthUrl)) {
    error_log('[login.php] InsForge PKCE authUrl fetch failed. HTTP=' . $_httpCode . ' Body=' . $_rawResponse);
    // Fall back to bare endpoint — user will see InsForge error rather than silent failure
    $googleAuthUrl = $_insforgeEndpoint;
}
?>

<style>
.auth-page-section {
    padding: 3.5rem 1rem;
    min-height: 75vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.auth-container-card {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 24px;
    padding: 2.2rem 2rem;
    width: 100%;
    max-width: 440px;
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.06);
    position: relative;
    z-index: 10;
    box-sizing: border-box;
}
.auth-tab-bar {
    display: flex;
    background: #FAF9F6;
    border: 1px solid var(--border-color);
    border-radius: 14px;
    padding: 4px;
    margin-bottom: 1.8rem;
}
.auth-tab-btn {
    flex: 1;
    padding: 0.7rem 0.8rem;
    border: none;
    background: transparent;
    border-radius: 10px;
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--text-muted);
    cursor: pointer;
    transition: all 0.2s ease;
}
.auth-tab-btn.active {
    background: #FFFFFF;
    color: var(--text-color);
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}
.auth-input-group {
    margin-bottom: 1.2rem;
}
.auth-input-group label {
    display: block;
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--text-color);
    margin-bottom: 0.4rem;
}
.auth-input-group input {
    width: 100%;
    box-sizing: border-box;
}
.google-sso-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.7rem;
    width: 100%;
    padding: 0.85rem;
    border-radius: 12px;
    border: 1px solid var(--border-color);
    color: var(--text-color);
    background: #FAF9F6;
    font-weight: 800;
    font-size: 0.92rem;
    text-decoration: none;
    transition: all 0.25s ease;
    box-sizing: border-box;
}
.google-sso-btn:hover {
    background: #FFFFFF;
    border-color: #4285F4;
    color: #4285F4;
    box-shadow: 0 6px 20px rgba(66, 133, 244, 0.15);
    transform: translateY(-1px);
}

@media (max-width: 480px) {
    .auth-page-section {
        padding: 1.5rem 0.5rem;
    }
    .auth-container-card {
        padding: 1.6rem 1.2rem;
        border-radius: 18px;
    }
    .auth-tab-btn {
        font-size: 0.8rem;
        padding: 0.6rem 0.4rem;
    }
    .google-sso-btn {
        font-size: 0.88rem;
        padding: 0.8rem;
    }
}
</style>

<section class="auth-page-section">
    <div class="auth-container-card">

        <!-- Header Title -->
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <span class="badge-sticker badge-premium" style="margin-bottom: 0.6rem;">SECURE ACCESS</span>
            <h1 style="font-size: 1.6rem; font-weight: 900; margin: 0; color: var(--text-color);">
                Welcome to Digitaload
            </h1>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin: 0.3rem 0 0;">
                Sign in to your account or create a new profile
            </p>
        </div>

        <?php if ($redirect === 'partner-application.php'): ?>
            <div style="background: rgba(232, 185, 74, 0.15); border: 1px solid var(--secondary-accent); padding: 0.85rem 1rem; border-radius: 12px; font-size: 0.85rem; color: #7A5E00; font-weight: 600; text-align: center; margin-bottom: 1.2rem;">
                🔐 <strong>Login Required:</strong> Please Sign In or Create an Account below to fill out the Partner Application.
            </div>
        <?php endif; ?>

        <?php if ($loginError && $activeTab === 'login'): ?>
            <div style="background: rgba(217, 119, 87, 0.15); color: var(--primary-accent); padding: 0.75rem 1rem; border-radius: 10px; font-size: 0.85rem; font-weight: 600; text-align: center; margin-bottom: 1.2rem;">
                ⚠️ <?php echo htmlspecialchars($loginError); ?>
            </div>
        <?php endif; ?>

        <?php if ($registerError): ?>
            <div style="background: rgba(217, 119, 87, 0.15); color: var(--primary-accent); padding: 0.75rem 1rem; border-radius: 10px; font-size: 0.85rem; font-weight: 600; text-align: center; margin-bottom: 1.2rem;">
                ⚠️ <?php echo htmlspecialchars($registerError); ?>
            </div>
        <?php endif; ?>

        <?php if ($registerSuccess): ?>
            <div style="background: rgba(39, 174, 96, 0.15); color: #27ae60; padding: 0.75rem 1rem; border-radius: 10px; font-size: 0.85rem; font-weight: 600; text-align: center; margin-bottom: 1.2rem;">
                ✅ <?php echo htmlspecialchars($registerSuccess); ?>
            </div>
        <?php endif; ?>

        <!-- 2-TAB SWITCHER -->
        <div class="auth-tab-bar">
            <button type="button" class="auth-tab-btn <?php echo ($activeTab === 'login') ? 'active' : ''; ?>" onclick="switchAuthTab('login', this)">
                🔑 Sign In
            </button>
            <button type="button" class="auth-tab-btn <?php echo ($activeTab === 'register') ? 'active' : ''; ?>" onclick="switchAuthTab('register', this)">
                ✨ Create Account
            </button>
        </div>

        <!-- ─── TAB 1: SIGN IN FORM ────────────────────────────────────────── -->
        <div id="auth-panel-login" style="display: <?php echo ($activeTab === 'login') ? 'block' : 'none'; ?>;">
            
            <form action="<?php echo APP_URL; ?>/process_login.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <?php if ($redirect): ?>
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
                <?php endif; ?>

                <div class="auth-input-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required class="form-control" placeholder="you@example.com">
                </div>

                <div class="auth-input-group">
                    <label>Password *</label>
                    <input type="password" name="password" required class="form-control" placeholder="••••••••">
                </div>

                <button type="submit" class="sleek-black-btn" style="width: 100%; padding: 0.9rem; font-size: 0.95rem; margin-top: 0.5rem;">
                    Sign In to Account ➔
                </button>
            </form>

            <div style="margin: 1.4rem 0 1rem; display: flex; align-items: center; gap: 0.8rem; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">
                <div style="flex: 1; height: 1px; background: var(--border-color);"></div>
                <span>or</span>
                <div style="flex: 1; height: 1px; background: var(--border-color);"></div>
            </div>

            <!-- Official InsForge Native Auth Google OAuth Button (PKCE) -->
            <a href="<?php echo htmlspecialchars($googleAuthUrl, ENT_QUOTES, 'UTF-8'); ?>" class="google-sso-btn">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.64 9.20455C17.64 8.56636 17.5827 7.95273 17.4764 7.36364H9V10.845H13.8436C13.635 11.97 13.0009 12.9232 12.0477 13.5614V15.8195H14.9564C16.6582 14.2527 17.64 11.9455 17.64 9.20455Z" fill="#4285F4"/>
                    <path d="M9 18C11.43 18 13.4673 17.1941 14.9564 15.8195L12.0477 13.5614C11.2418 14.1014 10.2109 14.4205 9 14.4205C6.65591 14.4205 4.67182 12.8373 3.96409 10.71H0.957275V13.0418C2.43818 15.9832 5.48182 18 9 18Z" fill="#34A853"/>
                    <path d="M3.96409 10.71C3.78409 10.17 3.68182 9.59318 3.68182 9C3.68182 8.40682 3.78409 7.83 3.96409 7.29V4.95818H0.957275C0.347727 6.17318 0 7.54773 0 9C0 10.4523 0.347727 11.8268 0.957275 13.0418L3.96409 10.71Z" fill="#FBBC05"/>
                    <path d="M9 3.57955C10.3214 3.57955 11.5077 4.03364 12.4405 4.92545L15.0218 2.34409C13.4632 0.891818 11.4259 0 9 0C5.48182 0 2.43818 2.01682 0.957275 4.95818L3.96409 7.29C4.67182 5.16273 6.65591 3.57955 9 3.57955Z" fill="#EA4335"/>
                </svg>
                Sign in with Google
            </a>





        </div>

        <!-- ─── TAB 2: CREATE ACCOUNT FORM ─────────────────────────────────── -->
        <div id="auth-panel-register" style="display: <?php echo ($activeTab === 'register') ? 'block' : 'none'; ?>;">
            
            <form action="<?php echo APP_URL; ?>/process_register.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <?php if ($redirect): ?>
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
                <?php endif; ?>

                <div class="auth-input-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" required class="form-control" placeholder="e.g. Rahul Sharma">
                </div>

                <div class="auth-input-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required class="form-control" placeholder="rahul@example.com">
                </div>

                <div class="auth-input-group">
                    <label>Phone / WhatsApp Number</label>
                    <input type="tel" name="phone" class="form-control" placeholder="+91 9811122233">
                </div>

                <div class="auth-input-group">
                    <label>Create Password *</label>
                    <input type="password" name="password" required minlength="6" class="form-control" placeholder="At least 6 characters">
                </div>

                <div class="auth-input-group">
                    <label>Confirm Password *</label>
                    <input type="password" name="confirm_password" required minlength="6" class="form-control" placeholder="Re-enter password">
                </div>

                <button type="submit" class="sleek-black-btn" style="width: 100%; padding: 0.9rem; font-size: 0.95rem; margin-top: 0.5rem;">
                    Create Account &amp; Continue ➔
                </button>
            </form>

            <div style="margin: 1.4rem 0 1rem; display: flex; align-items: center; gap: 0.8rem; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">
                <div style="flex: 1; height: 1px; background: var(--border-color);"></div>
                <span>or</span>
                <div style="flex: 1; height: 1px; background: var(--border-color);"></div>
            </div>

            <!-- InsForge Native Auth Google OAuth button (same flow as Login tab) -->
            <a href="<?php echo htmlspecialchars($googleAuthUrl, ENT_QUOTES, 'UTF-8'); ?>" class="google-sso-btn">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.64 9.20455C17.64 8.56636 17.5827 7.95273 17.4764 7.36364H9V10.845H13.8436C13.635 11.97 13.0009 12.9232 12.0477 13.5614V15.8195H14.9564C16.6582 14.2527 17.64 11.9455 17.64 9.20455Z" fill="#4285F4"/>
                    <path d="M9 18C11.43 18 13.4673 17.1941 14.9564 15.8195L12.0477 13.5614C11.2418 14.1014 10.2109 14.4205 9 14.4205C6.65591 14.4205 4.67182 12.8373 3.96409 10.71H0.957275V13.0418C2.43818 15.9832 5.48182 18 9 18Z" fill="#34A853"/>
                    <path d="M3.96409 10.71C3.78409 10.17 3.68182 9.59318 3.68182 9C3.68182 8.40682 3.78409 7.83 3.96409 7.29V4.95818H0.957275C0.347727 6.17318 0 7.54773 0 9C0 10.4523 0.347727 11.8268 0.957275 13.0418L3.96409 10.71Z" fill="#FBBC05"/>
                    <path d="M9 3.57955C10.3214 3.57955 11.5077 4.03364 12.4405 4.92545L15.0218 2.34409C13.4632 0.891818 11.4259 0 9 0C5.48182 0 2.43818 2.01682 0.957275 4.95818L3.96409 7.29C4.67182 5.16273 6.65591 3.57955 9 3.57955Z" fill="#EA4335"/>
                </svg>
                Continue with Google
            </a>


        </div>

    </div>
</section>

<!-- Official Google Identity Services SDK -->
<script src="https://accounts.google.com/gsi/client" async defer></script>

<script>
function switchAuthTab(tab, btn) {
    document.getElementById('auth-panel-login').style.display = (tab === 'login') ? 'block' : 'none';
    document.getElementById('auth-panel-register').style.display = (tab === 'register') ? 'block' : 'none';
    
    document.querySelectorAll('.auth-tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>




