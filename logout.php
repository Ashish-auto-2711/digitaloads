<?php
require_once __DIR__ . '/includes/auth_middleware.php';
logoutUser();
header('Location: ' . APP_URL . '/login.php');
exit;
