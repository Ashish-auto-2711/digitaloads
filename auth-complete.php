<?php
/**
 * Digital Road - InsForge Native Auth Return Handler
 *
 * InsForge PKCE OAuth flow:
 *   1. login.php → GET /api/auth/oauth/google?redirect_uri=...&code_challenge=...
 *   2. InsForge → Google → back to InsForge → our redirect_uri with ?insforge_code=...
 *   3. HERE: POST /api/auth/oauth/exchange {code, code_verifier} → tokens + user data
 *   4. Sync user to "users" table → set session → redirect to dashboard
 */


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/insforge.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/sheet_logger.php';

// ── Helper: UUID v4 (guarded to avoid fatal on double-include) ────────────────
if (!function_exists('generateUuidV4')) {
    function generateUuidV4() {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}

try {

    // ── 0. Retrieve & clear PKCE verifier from session ────────────────────────
    $pkceVerifier = $_SESSION['pkce_code_verifier'] ?? '';
    unset($_SESSION['pkce_code_verifier']);

    // ── 1. Read insforge_code from query string ────────────────────────────────
    $insforgeCode = sanitize($_GET['insforge_code'] ?? $_GET['code'] ?? '');

    if (empty($insforgeCode)) {
        error_log('[auth-complete] No insforge_code or code in GET. GET=' . json_encode($_GET));
        $_SESSION['login_error'] = 'Google sign-in did not return an auth code. Please try again.';
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }

    if (empty($pkceVerifier)) {
        error_log('[auth-complete] pkce_code_verifier missing from session.');
        $_SESSION['login_error'] = 'Session expired during sign-in. Please try again.';
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }

    // ── 2. POST /api/auth/oauth/exchange → access_token + user ───────────────
    // Confirmed from InsForge schema (auth-api.schema.d.ts line 975):
    //   POST /api/auth/oauth/exchange
    //   Body: { "code": string, "code_verifier": string }
    $exchangeBody = json_encode([
        'code'          => $insforgeCode,
        'code_verifier' => $pkceVerifier,
    ]);

    $ch = curl_init(INSFORGE_URL . '/api/auth/oauth/exchange');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $exchangeBody,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'apikey: '    . INSFORGE_ANON_KEY,
            'x-api-key: ' . INSFORGE_API_KEY,
        ],
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $exchangeRaw    = curl_exec($ch);
    $exchangeHttp   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr        = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        throw new RuntimeException('cURL error during token exchange: ' . $curlErr);
    }

    error_log('[auth-complete] exchange HTTP=' . $exchangeHttp . ' body=' . $exchangeRaw);

    $exchangeData = json_decode($exchangeRaw, true);

    if ($exchangeHttp !== 200 || !is_array($exchangeData)) {
        error_log('[auth-complete] Exchange failed. HTTP=' . $exchangeHttp . ' raw=' . $exchangeRaw);
        $_SESSION['login_error'] = 'Google sign-in failed at token exchange (HTTP ' . $exchangeHttp . '). Please try again.';
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }

    // ── 3. Extract user data — check multiple response shapes ─────────────────
    $accessToken    = $exchangeData['access_token'] ?? $exchangeData['token'] ?? '';
    $userPayload    = $exchangeData['user']          ?? $exchangeData['data']  ?? [];

    // Prefer nested user object; fall back to top-level keys
    $email          = strtolower(trim($userPayload['email']      ?? $exchangeData['email']      ?? ''));
    $name           = $userPayload['name']       ?? $userPayload['full_name']  ?? $exchangeData['name'] ?? '';
    $avatarUrl      = $userPayload['avatar_url'] ?? $userPayload['picture']    ?? $exchangeData['avatar_url'] ?? '';
    $insforgeAuthId = $userPayload['id']         ?? $userPayload['sub']        ?? $exchangeData['id']    ?? '';

    // ── 4. If email still missing, hit /api/auth/me with access_token ─────────
    if (empty($email) && !empty($accessToken)) {
        foreach (['/api/auth/me', '/api/auth/user'] as $profileEp) {
            $ch = curl_init(INSFORGE_URL . $profileEp);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer ' . $accessToken,
                    'apikey: '    . INSFORGE_ANON_KEY,
                    'x-api-key: ' . INSFORGE_API_KEY,
                ],
                CURLOPT_TIMEOUT        => 7,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            $profileRaw  = curl_exec($ch);
            $profileHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            error_log('[auth-complete] ' . $profileEp . ' HTTP=' . $profileHttp . ' body=' . $profileRaw);

            if ($profileHttp === 200 && $profileRaw) {
                $pd = json_decode($profileRaw, true) ?? [];
                $pu = $pd['user'] ?? $pd['data'] ?? $pd;
                $email          = strtolower(trim($pu['email']      ?? ''));
                $name           = $name      ?: ($pu['name']        ?? $pu['full_name'] ?? '');
                $avatarUrl      = $avatarUrl ?: ($pu['avatar_url']  ?? $pu['picture']   ?? '');
                $insforgeAuthId = $insforgeAuthId ?: ($pu['id']     ?? $pu['sub']       ?? '');
                if (!empty($email)) break;
            }
        }
    }

    // ── 5. Hard stop if email still missing ───────────────────────────────────
    if (empty($email)) {
        error_log('[auth-complete] Email not found. exchange_raw=' . $exchangeRaw
            . ' access_token=' . (!empty($accessToken) ? substr($accessToken, 0, 20) . '…' : 'EMPTY'));
        $_SESSION['login_error'] = 'Google sign-in succeeded but your email could not be retrieved. Please use email/password login or contact support.';
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }

    if (empty($name)) {
        $name = explode('@', $email)[0];
    }

    $isPrimaryLeader = ($email === 'ak0002711@gmail.com');

    // ── 6. Sync user into "users" table ───────────────────────────────────────
    $existing = [];
    if (!empty($insforgeAuthId)) {
        $existing = insforge()->select('users', ['insforge_auth_id' => $insforgeAuthId]);
    }
    if (empty($existing)) {
        $existing = insforge()->select('users', ['email' => $email]);
    }

    // Normalise: InsForge returns either [] or [record, ...] or {error:...}
    if (!empty($existing) && isset($existing['error'])) {
        error_log('[auth-complete] select() returned error: ' . json_encode($existing));
        $existing = [];
    }

    $now = date('Y-m-d H:i:s');

    if (empty($existing)) {
        // ── New user ──────────────────────────────────────────────────────────
        $userId = generateUuidV4();
        $role   = $isPrimaryLeader ? 'admin' : 'client';

        $userRecord = [
            'id'                => $userId,
            'insforge_auth_id'  => $insforgeAuthId ?: ('oauth-' . uniqid()),
            'role'              => $role,
            'name'              => $name,
            'email'             => $email,
            'password_hash'     => '',
            'phone'             => '',
            'profile_image_url' => $avatarUrl,
            'avatar_url'        => $avatarUrl,
            'auth_provider'     => 'google',
            'created_at'        => $now,
            'last_login_at'     => $now,
        ];

        // InsForge insert() expects an ARRAY of records: insert([{...}])
        insforge()->insert('users', [$userRecord]);
        logToSheet('Users', [$now, $userId, $name, $email, $role, 'google', 'Y', $now]);

    } else {
        // ── Existing user ─────────────────────────────────────────────────────
        $userRecord = is_array($existing[0]) ? $existing[0] : (array)$existing[0];
        $userId     = $userRecord['id'];
        $role       = $isPrimaryLeader ? 'admin' : ($userRecord['role'] ?? 'client');

        $updateData = [
            'last_login_at'    => $now,
            'auth_provider'    => 'google',
            'insforge_auth_id' => $insforgeAuthId ?: ($userRecord['insforge_auth_id'] ?? ''),
        ];
        if (!empty($avatarUrl)) { $updateData['avatar_url'] = $avatarUrl; }
        if ($isPrimaryLeader)   { $updateData['role'] = 'admin'; }

        insforge()->update('users', $userId, $updateData);
    }

    // ── 7. Set session ────────────────────────────────────────────────────────
    $_SESSION['user'] = [
        'id'               => $userId,
        'insforge_auth_id' => $insforgeAuthId ?: ($userRecord['insforge_auth_id'] ?? ''),
        'name'             => $name,
        'email'            => $email,
        'role'             => $role,
        'avatar_url'       => $avatarUrl,
    ];

    setRememberCookie($userId, $email);

    // ── 8. Redirect ───────────────────────────────────────────────────────────
    $postOAuthRedirect = $_SESSION['post_oauth_redirect'] ?? '';
    unset($_SESSION['post_oauth_redirect']);

    if (!empty($postOAuthRedirect) && strpos($postOAuthRedirect, APP_URL) === 0) {
        header('Location: ' . $postOAuthRedirect);
        exit;
    }

    if ($role === 'admin') {
        header('Location: ' . APP_URL . '/admin/index.php');
    } elseif ($role === 'partner') {
        header('Location: ' . APP_URL . '/partner/index.php');
    } else {
        header('Location: ' . APP_URL . '/client/index.php');
    }
    exit;

} catch (Throwable $e) {
    $ref = date('His');
    error_log('[auth-complete] FATAL ref=' . $ref . ' | ' . $e->getMessage()
        . ' | in ' . $e->getFile() . ':' . $e->getLine());
    error_log('[auth-complete] Trace ref=' . $ref . ' | ' . $e->getTraceAsString());
    $_SESSION['login_error'] = 'An unexpected error occurred during sign-in. Please try again. (Ref: ' . $ref . ')';
    header('Location: ' . APP_URL . '/login.php');
    exit;
}
