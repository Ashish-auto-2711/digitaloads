<?php
/**
 * auth-fragment-catcher.php
 * TEMPORARY - catches tokens delivered in URL #fragment (hash) which PHP can't read.
 * If InsForge uses implicit flow, the token arrives as: auth-complete.php#access_token=...
 * This page reads it via JS and forwards it as a GET param to auth-complete.php
 * DELETE after diagnosis.
 */
?><!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Completing sign-in...</title></head>
<body>
<p id="msg">Completing sign-in, please wait...</p>
<script>
// Parse URL hash (#access_token=...&token_type=bearer&...)
var hash = window.location.hash.substring(1); // remove leading #
if (hash) {
    // Show what we got (for debugging)
    document.getElementById('msg').textContent = 'Fragment params: ' + hash;
    // Forward to auth-complete.php as query params
    var target = '<?php echo rtrim($_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'], '/'); ?>/auth-complete.php?' + hash;
    console.log('[auth-fragment-catcher] Forwarding to: ' + target);
    window.location.replace(target);
} else {
    document.getElementById('msg').textContent = 'No hash fragment found. Redirecting to login...';
    setTimeout(function() {
        window.location.replace('<?php echo rtrim($_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'], '/'); ?>/login.php');
    }, 3000);
}
</script>
</body>
</html>
