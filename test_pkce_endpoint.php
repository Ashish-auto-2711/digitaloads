<?php
header('Content-Type: text/plain');
ini_set('display_errors', 1);

function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

$codeVerifier = base64url_encode(random_bytes(32));
$codeChallenge = base64url_encode(hash('sha256', $codeVerifier, true));

$baseUrl = 'https://zgigtcw5.us-east.insforge.app';
$redirectUri = 'http://localhost/digitalroad/auth-complete.php';

$params = [
    'redirect_uri' => $redirectUri,
    'code_challenge' => $codeChallenge,
    'code_challenge_method' => 'S256'
];

$url = $baseUrl . '/api/auth/oauth/google?' . http_build_query($params);

echo "=== TESTING INSFORGE OAUTH PKCE ENDPOINT ===\n\n";
echo "Generated Code Verifier: $codeVerifier\n";
echo "Generated Code Challenge: $codeChallenge\n";
echo "Testing URL: $url\n\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP CODE: $code\n";
if ($response) {
    $parts = explode("\r\n\r\n", $response, 2);
    echo "HEADERS:\n" . trim($parts[0]) . "\n";
    if (isset($parts[1])) {
        echo "BODY:\n" . trim($parts[1]) . "\n";
    }
}
