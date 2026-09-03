<?php
/**
 * auth-debug.php — TEMPORARY diagnostic page
 * DELETE this file after diagnosis is complete.
 */
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/insforge.php';

// If JS forwarded a hash fragment as ?hash_fragment=..., use that
$hashFragment = $_GET['hash_fragment'] ?? '';

// Collect output
$out  = "=== INSFORGE CALLBACK DEBUG ===\n";
$out .= "Time: " . date('Y-m-d H:i:s') . "\n";
$out .= "INSFORGE_URL constant: " . INSFORGE_URL . "\n\n";

$out .= "--- GET PARAMS (what InsForge sent in URL) ---\n";
if (empty($_GET)) {
    $out .= "  (none — token may be in URL #fragment, see below)\n";
} else {
    foreach ($_GET as $k => $v) {
        $out .= "  $k = " . substr($v, 0, 500) . "\n";
    }
}

$out .= "\n--- SESSION ---\n";
foreach ($_SESSION as $k => $v) {
    $out .= "  $k = " . substr(is_array($v) ? json_encode($v) : (string)$v, 0, 300) . "\n";
}

if ($hashFragment) {
    $out .= "\n--- URL HASH FRAGMENT (captured by JS) ---\n  " . substr($hashFragment, 0, 1000) . "\n";
    // Parse it like query string
    parse_str($hashFragment, $hashParts);
    $out .= "  Parsed:\n";
    foreach ($hashParts as $k => $v) {
        $out .= "    $k = " . substr($v, 0, 300) . "\n";
    }
}

// Try every possible token source
$tokenSources = [
    'GET access_token'  => $_GET['access_token']  ?? '',
    'GET token'         => $_GET['token']          ?? '',
    'GET id_token'      => $_GET['id_token']       ?? '',
    'GET session_token' => $_GET['session_token']  ?? '',
    'hash access_token' => $hashParts['access_token'] ?? '',
];
$tokenSources = array_filter($tokenSources);
$authCode = $_GET['code'] ?? '';

$out .= "\n--- TOKEN DETECTION ---\n";
$out .= "  Tokens found: " . (empty($tokenSources) ? '(NONE)' : implode(', ', array_keys($tokenSources))) . "\n";
$out .= "  auth code (code=): " . ($authCode ?: '(none)') . "\n";

// If auth code, try exchanging it
if ($authCode && empty($tokenSources)) {
    $out .= "\n--- CODE EXCHANGE: POST " . INSFORGE_URL . "/api/auth/token ---\n";
    $body = json_encode([
        'grant_type'   => 'authorization_code',
        'code'         => $authCode,
        'redirect_uri' => rtrim(APP_URL, '/') . '/auth-debug.php',
    ]);
    $ch = curl_init(INSFORGE_URL . '/api/auth/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'apikey: '    . INSFORGE_ANON_KEY,
            'x-api-key: ' . INSFORGE_API_KEY,
        ],
        CURLOPT_TIMEOUT        => 7,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $res  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $out .= "  HTTP: $code\n  Body: $res\n";
    $decoded = json_decode($res, true);
    if (!empty($decoded['access_token'])) {
        $tokenSources['exchanged_access_token'] = $decoded['access_token'];
        $out .= "  -> access_token obtained from code exchange!\n";
    }
}

// Probe profile endpoints with each found token
foreach ($tokenSources as $srcName => $tok) {
    foreach (['/api/auth/me', '/api/auth/user'] as $ep) {
        $out .= "\n--- GET " . INSFORGE_URL . $ep . " [token=$srcName] ---\n";
        $ch = curl_init(INSFORGE_URL . $ep);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $tok,
                'apikey: '    . INSFORGE_ANON_KEY,
                'x-api-key: ' . INSFORGE_API_KEY,
            ],
            CURLOPT_TIMEOUT        => 7,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $res  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $out .= "  HTTP: $code\n  Body: $res\n";
    }
}

// Save to file (readable at /auth_debug_output.txt)
file_put_contents(__DIR__ . '/auth_debug_output.txt', $out);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>InsForge Auth Debug</title>
<style>body{font-family:monospace;background:#111;color:#0f0;padding:20px;white-space:pre-wrap;font-size:13px;}</style>
</head>
<body>
<?php echo htmlspecialchars($out); ?>

--- URL HASH FRAGMENT (read by JS — empty means no fragment token) ---
<span id="hash-display">checking...</span>
</body>
<script>
var h = window.location.hash;
document.getElementById('hash-display').textContent = h ? h : '(empty — no fragment token)';
if (h && h.length > 1) {
    // Forward fragment as query param so PHP can see it next load
    var newUrl = window.location.pathname + window.location.search
        + (window.location.search ? '&' : '?')
        + 'hash_fragment=' + encodeURIComponent(h.substring(1));
    document.getElementById('hash-display').textContent = 'FOUND: ' + h + '\n\nReloading to capture via PHP...';
    setTimeout(function(){ window.location.replace(newUrl); }, 800);
}
</script>
</html>
