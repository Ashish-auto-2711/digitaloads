<?php
/**
 * Digital Road - Legacy Google Callback (Forwarder to InsForge Native Auth Complete)
 * @deprecated Use auth-complete.php for InsForge Native Auth return handling.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth-complete.php';
