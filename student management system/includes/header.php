<?php
/**
 * ============================================================
 *  header.php
 *  Common page header.
 *
 *  Before including this file a page should define:
 *    $pageTitle = 'Page Title';      (optional, defaults to site name)
 *    $authPage  = true;              (set to true on login/register pages)
 * ============================================================
 */

if (!isset($pageTitle)) {
    $pageTitle = 'Student Management System';
}

$authPage = isset($authPage) && $authPage === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> | Student Management System</title>

    <!-- Font Awesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?php echo $authPage ? 'auth-body' : 'app-body'; ?>">

<?php if ($authPage): ?>
    <!-- ============ AUTH LAYOUT (login / register) ============ -->
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-brand">
                <div class="auth-logo"><i class="fas fa-graduation-cap"></i></div>
                <h1>Student Management System</h1>
                <p>Manage students with ease</p>
            </div>

            <?php
            // Show a one-time flash message (success / error / warning)
            $flash = get_flash();
            if ($flash) {
                echo '<div class="alert alert-' . e($flash['type']) . '">'
                   . '<i class="fas fa-circle-info"></i> '
                   . e($flash['message'])
                   . '</div>';
            }
            ?>

<?php else: ?>
    <!-- ============ APP LAYOUT (logged in pages) ============ -->

    <?php require_once __DIR__ . '/sidebar.php'; ?>

    <div class="app-shell">

        <!-- Top navigation bar -->
        <header class="topbar">
            <button class="hamburger" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="fas fa-bars"></i>
            </button>

            <form class="topbar-search" action="students.php" method="get">
                <i class="fas fa-search"></i>
                <input type="search" name="search"
                       placeholder="Search students..."
                       value="<?php echo e($_GET['search'] ?? ''); ?>"
                       aria-label="Search students">
            </form>

            <div class="topbar-right">
                <span class="role-badge role-<?php echo e($_SESSION['role'] ?? 'user'); ?>">
                    <i class="fas fa-<?php echo (($_SESSION['role'] ?? '') === 'admin') ? 'shield-halved' : 'user'; ?>"></i>
                    <?php echo ucfirst(e($_SESSION['role'] ?? 'user')); ?>
                </span>

                <div class="user-menu">
                    <button class="user-chip" id="userMenuToggle" aria-label="User menu">
                        <span class="avatar"><?php echo strtoupper(substr(e($_SESSION['full_name'] ?? 'U'), 0, 1)); ?></span>
                        <span class="user-name"><?php echo e($_SESSION['full_name'] ?? 'User'); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>

                    <div class="user-dropdown" id="userDropdown">
                        <div class="dropdown-header">
                            <strong><?php echo e($_SESSION['full_name'] ?? 'User'); ?></strong>
                            <small><?php echo e($_SESSION['email'] ?? ''); ?></small>
                        </div>
                        <a href="dashboard.php" class="dropdown-item">
                            <i class="fas fa-gauge-high"></i> Dashboard
                        </a>
                        <a href="logout.php" class="dropdown-item danger">
                            <i class="fas fa-right-from-bracket"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main content area -->
        <main class="main-content">
            <?php
            // Show a one-time flash message (success / error / warning)
            $flash = get_flash();
            if ($flash) {
                echo '<div class="alert alert-' . e($flash['type']) . '">'
                   . '<i class="fas fa-circle-info"></i> '
                   . e($flash['message'])
                   . '</div>';
            }
            ?>
<?php endif; ?>
