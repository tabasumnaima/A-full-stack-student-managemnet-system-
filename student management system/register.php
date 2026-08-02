<?php
/**
 * ============================================================
 *  register.php
 *  User registration page.
 *  - Validates all fields (required, email, password length,
 *    password match, unique username, unique email)
 *  - Stores the password with password_hash() (bcrypt)
 *  - New users always get the 'user' role
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';

// Already logged in? Go straight to the dashboard.
if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
$old    = ['full_name' => '', 'username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Security: verify the CSRF token first
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {

        $fullName        = trim($_POST['full_name'] ?? '');
        $username        = trim($_POST['username'] ?? '');
        $email           = trim($_POST['email'] ?? '');
        $password        = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $old = [
            'full_name' => $fullName,
            'username'  => $username,
            'email'     => $email,
        ];

        /* ---------------- Server-side validation ---------------- */

        // Full name
        if ($fullName === '') {
            $errors[] = 'Full name is required.';
        } elseif (strlen($fullName) < 3) {
            $errors[] = 'Full name must be at least 3 characters long.';
        }

        // Username
        if ($username === '') {
            $errors[] = 'Username is required.';
        } elseif (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
            $errors[] = 'Username must be 3-20 characters (letters, numbers, underscore only).';
        }

        // Email
        if ($email === '') {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        // Password
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }

        // Confirm password
        if ($password !== $confirmPassword) {
            $errors[] = 'Password and Confirm Password do not match.';
        }

        // Username / email uniqueness (only when the basic checks passed)
        if (empty($errors)) {
            $conn = db_connect();

            $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $errors[] = 'Username is already taken. Please choose another one.';
            }
            $stmt->close();

            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $errors[] = 'An account with this email already exists.';
            }
            $stmt->close();
        }

        /* ---------------- Save the new user ---------------- */
        if (empty($errors)) {
            // Hash the password with bcrypt (default algorithm)
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role           = 'user'; // every new registration is a normal user

            $stmt = $conn->prepare(
                'INSERT INTO users (full_name, username, email, password, role)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('sssss', $fullName, $username, $email, $hashedPassword, $role);

            if ($stmt->execute()) {
                $stmt->close();
                set_flash('success', 'Registration successful! You can now log in.');
                redirect('login.php');
            }

            $stmt->close();
            $errors[] = 'Something went wrong while saving your account. Please try again.';
        }
    }
}

$pageTitle = 'Register';
$authPage  = true;
require_once __DIR__ . '/includes/header.php';
?>

<form class="auth-form" action="register.php" method="post" data-validate novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <h2>Create Account</h2>
    <p class="auth-subtitle">Register to get started</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <?php echo e(implode(' ', $errors)); ?>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label class="form-label" for="full_name">Full Name</label>
        <div class="input-group">
            <i class="fas fa-id-card"></i>
            <input type="text" id="full_name" name="full_name" class="form-control"
                   placeholder="Enter your full name"
                   value="<?php echo e($old['full_name']); ?>"
                   data-required data-required-msg="Full name is required.">
        </div>
        <small class="form-error"></small>
    </div>

    <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" id="username" name="username" class="form-control"
                   placeholder="Choose a username (3-20 chars)"
                   value="<?php echo e($old['username']); ?>"
                   data-required data-required-msg="Username is required."
                   data-pattern="^[A-Za-z0-9_]{3,20}$"
                   data-pattern-msg="Username must be 3-20 characters (letters, numbers, underscore only).">
        </div>
        <small class="form-error"></small>
    </div>

    <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" id="email" name="email" class="form-control"
                   placeholder="Enter your email address"
                   value="<?php echo e($old['email']); ?>"
                   data-required data-required-msg="Email is required."
                   data-email data-email-msg="Please enter a valid email address.">
        </div>
        <small class="form-error"></small>
    </div>

    <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Minimum 8 characters"
                   data-required data-required-msg="Password is required."
                   data-minlength="8"
                   data-minlength-msg="Password must be at least 8 characters long.">
            <button type="button" class="toggle-password" data-target="password" aria-label="Show password">
                <i class="fas fa-eye"></i>
            </button>
        </div>
        <small class="form-error"></small>
    </div>

    <div class="form-group">
        <label class="form-label" for="confirm_password">Confirm Password</label>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                   placeholder="Re-enter your password"
                   data-required data-required-msg="Please confirm your password."
                   data-match="password"
                   data-match-msg="Passwords do not match.">
            <button type="button" class="toggle-password" data-target="confirm_password" aria-label="Show password">
                <i class="fas fa-eye"></i>
            </button>
        </div>
        <small class="form-error"></small>
    </div>

    <button type="submit" class="btn btn-primary btn-block btn-lg">
        <i class="fas fa-user-plus"></i> Register
    </button>

    <p class="auth-footer">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
