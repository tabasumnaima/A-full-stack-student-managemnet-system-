<?php
/**
 * ============================================================
 *  index.php
 *  Entry point of the application.
 *  - Logged in users are sent to the dashboard
 *  - Everyone else is sent to the login page
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

redirect('login.php');
