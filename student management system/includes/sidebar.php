<?php
/**
 * ============================================================
 *  sidebar.php
 *  Sidebar navigation shown on every logged-in page.
 *  Menu items are shown / hidden based on the user's role.
 * ============================================================
 */

// Name of the currently open page (used to highlight the active link)
$currentPage = basename($_SERVER['PHP_SELF']);

/**
 * Returns the CSS class 'active' when the given page is open.
 */
function is_active($name)
{
    global $currentPage;
    return $currentPage === $name ? 'active' : '';
}
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
        <span class="brand-text">SMS</span>
    </div>

    <nav class="sidebar-nav">
        <p class="nav-section">Main Menu</p>

        <a href="dashboard.php" class="nav-link <?php echo is_active('dashboard.php'); ?>">
            <i class="fas fa-gauge-high"></i><span>Dashboard</span>
        </a>

        <a href="students.php" class="nav-link <?php echo is_active('students.php'); ?>">
            <i class="fas fa-users"></i><span>Students</span>
        </a>

        <?php if (is_admin()): ?>
            <!-- Add Student is only shown to administrators -->
            <a href="add_student.php" class="nav-link <?php echo is_active('add_student.php'); ?>">
                <i class="fas fa-user-plus"></i><span>Add Student</span>
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <span class="avatar"><?php echo strtoupper(substr(e($_SESSION['full_name'] ?? 'U'), 0, 1)); ?></span>
            <div class="sidebar-user-info">
                <strong><?php echo e($_SESSION['full_name'] ?? 'User'); ?></strong>
                <small class="role-text"><?php echo ucfirst(e($_SESSION['role'] ?? 'user')); ?></small>
            </div>
            <a href="logout.php" class="sidebar-logout" title="Logout">
                <i class="fas fa-right-from-bracket"></i>
            </a>
        </div>
    </div>
</aside>
