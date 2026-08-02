<?php
/**
 * ============================================================
 *  auth.php
 *  Authentication helpers.
 *  - Check if a user is logged in
 *  - Protect pages (require login / require admin)
 *  - Get the current logged in user
 * ============================================================
 */

require_once __DIR__ . '/config.php';

/**
 * Returns true when a user is currently logged in.
 */
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

/**
 * Blocks access to a page when the user is not logged in.
 * Redirects to the login page with an informative message.
 */
function require_login()
{
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to access the dashboard.');
        redirect('login.php');
    }
}

/**
 * Returns an array describing the currently logged in user.
 */
function current_user()
{
    return [
        'id'        => $_SESSION['user_id'],
        'full_name' => $_SESSION['full_name'],
        'username'  => $_SESSION['username'],
        'email'     => $_SESSION['email'],
        'role'      => $_SESSION['role'],
    ];
}

/**
 * Returns true when the logged in user is an admin.
 */
function is_admin()
{
    return is_logged_in() && $_SESSION['role'] === 'admin';
}

/**
 * Blocks a page unless the user is logged in AND is an admin.
 * Normal users are redirected back to the dashboard.
 */
function require_admin()
{
    require_login();

    if (!is_admin()) {
        set_flash('error', 'You do not have permission to perform this action.');
        redirect('dashboard.php');
    }
}
