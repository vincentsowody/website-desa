<?php
require_once '../includes/config.php';
// FIX 5: Proper session destroy untuk cegah session fixation
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $p['path'], $p['domain'], $p['secure'], $p['httponly']
    );
}
session_destroy();
// Redirect ke login dengan pesan
header('Location: ' . ADMIN_PATH . 'login.php?logout=1');
exit;
