<?php
/**
 * ============================================================
 *  logout.php
 *  Destroys the session and redirects to the login page.
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';

$message = 'You have been logged out successfully.';

// 1. Clear the session superglobal
$_SESSION = [];

// 2. Remove the session cookie from the browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3. Destroy the session data on the server
session_destroy();

// 4. Start a fresh session so the logout flash message can be stored
session_start();
set_flash('success', $message);

redirect('login.php');
