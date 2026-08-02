<?php
/**
 * ============================================================
 *  login.php
 *  User login page.
 *  - Accepts a username OR an email address
 *  - Verifies the password with password_verify()
 *  - Starts the session and redirects to the dashboard
 *  - Protected against SQL injection (prepared statements)
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';

// Already logged in? Go straight to the dashboard.
if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Security: verify the CSRF token first
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {

        $login    = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($login === '' || $password === '') {
            $errors[] = 'Please enter your username/email and password.';
        } else {

            $conn = db_connect();

            // Prepared statement - the user can log in with username OR email
            $stmt = $conn->prepare(
                'SELECT id, full_name, username, email, password, role
                 FROM users
                 WHERE username = ? OR email = ?
                 LIMIT 1'
            );
            $stmt->bind_param('ss', $login, $login);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            // Verify the password against the stored bcrypt hash
            if ($user && password_verify($password, $user['password'])) {

                // Prevent session fixation attacks
                session_regenerate_id(true);

                // Store the user details in the session
                $_SESSION['user_id']     = (int)$user['id'];
                $_SESSION['full_name']   = $user['full_name'];
                $_SESSION['username']    = $user['username'];
                $_SESSION['email']       = $user['email'];
                $_SESSION['role']        = $user['role'];

                set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
                redirect('dashboard.php');

            } else {
                $errors[] = 'Invalid username/email or password.';
            }
        }
    }
}

$pageTitle = 'Login';
$authPage  = true;
require_once __DIR__ . '/includes/header.php';
?>

<form class="auth-form" action="login.php" method="post" data-validate novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <h2>Sign In</h2>
    <p class="auth-subtitle">Access your account</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <?php echo e(implode(' ', $errors)); ?>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label class="form-label" for="login">Username or Email</label>
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" id="login" name="login" class="form-control"
                   placeholder="Enter your username or email"
                   value="<?php echo e($_POST['login'] ?? ''); ?>"
                   data-required data-required-msg="Username or email is required.">
        </div>
        <small class="form-error"></small>
    </div>

    <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Enter your password"
                   data-required data-required-msg="Password is required.">
            <button type="button" class="toggle-password" data-target="password" aria-label="Show password">
                <i class="fas fa-eye"></i>
            </button>
        </div>
        <small class="form-error"></small>
    </div>

    <button type="submit" class="btn btn-primary btn-block btn-lg">
        <i class="fas fa-right-to-bracket"></i> Login
    </button>

    <p class="auth-footer">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
