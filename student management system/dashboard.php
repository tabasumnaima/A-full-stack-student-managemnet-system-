<?php
/**
 * ============================================================
 *  dashboard.php
 *  Modern dashboard.
 *  - Statistics cards (total, male, female, departments, new)
 *  - Search bar
 *  - Recent registrations (latest 5 students)
 *  Login required.
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';
require_login();

$conn = db_connect();

// Statistics queries
$totalStudents    = (int)$conn->query('SELECT COUNT(*) AS c FROM students')->fetch_assoc()['c'];
$maleStudents     = (int)$conn->query("SELECT COUNT(*) AS c FROM students WHERE gender = 'Male'")->fetch_assoc()['c'];
$femaleStudents   = (int)$conn->query("SELECT COUNT(*) AS c FROM students WHERE gender = 'Female'")->fetch_assoc()['c'];
$totalDepartments = (int)$conn->query('SELECT COUNT(DISTINCT department) AS c FROM students')->fetch_assoc()['c'];
$newRegistrations = (int)$conn->query(
    'SELECT COUNT(*) AS c FROM students
     WHERE MONTH(registration_date) = MONTH(CURDATE())
       AND YEAR(registration_date)  = YEAR(CURDATE())'
)->fetch_assoc()['c'];

// Latest 5 registrations
$recentStudents = $conn->query(
    'SELECT id, student_name, roll_number, department, registration_date
     FROM students
     ORDER BY registration_date DESC, id DESC
     LIMIT 5'
);

$user  = current_user();
$firstName = explode(' ', $user['full_name'])[0];

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h2 class="page-title">Dashboard</h2>
        <p class="page-subtitle">Welcome back, <?php echo e($firstName); ?>!</p>
    </div>

    <?php if (is_admin()): ?>
        <a href="add_student.php" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Add Student
        </a>
    <?php endif; ?>
</div>

<!-- Search bar -->
<section class="search-hero card">
    <form class="dashboard-search" action="students.php" method="get">
        <div class="input-group">
            <i class="fas fa-search"></i>
            <input type="search" name="search" class="form-control"
                   placeholder="Search students by name, roll number, department or email..."
                   aria-label="Search students">
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</section>

<!-- Statistics cards -->
<section class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon" style="--stat-color:#2563EB;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $totalStudents; ?></h3>
            <p>Total Students</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="--stat-color:#3B82F6;">
            <i class="fas fa-person"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $maleStudents; ?></h3>
            <p>Male Students</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="--stat-color:#DB2777;">
            <i class="fas fa-person-dress"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $femaleStudents; ?></h3>
            <p>Female Students</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="--stat-color:#1E293B;">
            <i class="fas fa-building-columns"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $totalDepartments; ?></h3>
            <p>Departments</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="--stat-color:#22C55E;">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $newRegistrations; ?></h3>
            <p>New Registrations<br><small>this month</small></p>
        </div>
    </div>

</section>

<!-- Recent registrations -->
<section class="card recent-card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Recent Registrations</h3>
            <p class="card-subtitle">Latest <?php echo $recentStudents->num_rows; ?> registered students</p>
        </div>
        <a href="students.php" class="btn btn-outline btn-sm">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Roll Number</th>
                    <th>Department</th>
                    <th>Registered</th>
                    <th class="text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($recentStudents->num_rows === 0): ?>
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>No students registered yet.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php while ($row = $recentStudents->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <a class="student-link" href="view_student.php?id=<?php echo (int)$row['id']; ?>">
                                    <strong><?php echo e($row['student_name']); ?></strong>
                                </a>
                            </td>
                            <td><span class="badge badge-roll"><?php echo e($row['roll_number']); ?></span></td>
                            <td><?php echo e($row['department']); ?></td>
                            <td class="text-muted"><?php echo date('d M Y', strtotime($row['registration_date'])); ?></td>
                            <td class="text-right">
                                <a class="btn btn-sm btn-outline" href="view_student.php?id=<?php echo (int)$row['id']; ?>" title="View">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
