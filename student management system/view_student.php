<?php
/**
 * ============================================================
 *  view_student.php
 *  Shows the full details of a single student.
 *  Any logged in user (admin or normal user) can view details.
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';
require_login();

$conn = db_connect();

// Read the student id from the URL and load the record
$studentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare('SELECT * FROM students WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $studentId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Student not found -> go back with an error message
if (!$student) {
    set_flash('error', 'Student not found.');
    redirect('students.php');
}

$pageTitle = 'Student Details';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h2 class="page-title">Student Details</h2>
        <p class="page-subtitle">Complete information about <?php echo e($student['student_name']); ?></p>
    </div>
    <a href="students.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Back to Students
    </a>
</div>

<section class="card detail-card">
    <div class="detail-head">
        <div class="detail-avatar"><?php echo strtoupper(substr(e($student['student_name']), 0, 1)); ?></div>
        <div>
            <h3><?php echo e($student['student_name']); ?></h3>
            <p><span class="badge badge-roll"><?php echo e($student['roll_number']); ?></span>
               <span class="badge badge-gender"><?php echo e($student['gender']); ?></span>
               <span class="badge badge-sem">Semester <?php echo (int)$student['semester']; ?></span></p>
        </div>
    </div>

    <div class="detail-grid">

        <div class="detail-item">
            <span class="detail-label"><i class="fas fa-envelope"></i> Email</span>
            <span class="detail-value"><?php echo e($student['email']); ?></span>
        </div>

        <div class="detail-item">
            <span class="detail-label"><i class="fas fa-phone"></i> Phone</span>
            <span class="detail-value"><?php echo e($student['phone']); ?></span>
        </div>

        <div class="detail-item">
            <span class="detail-label"><i class="fas fa-cake-candles"></i> Date of Birth</span>
            <span class="detail-value"><?php echo date('d F Y', strtotime($student['date_of_birth'])); ?></span>
        </div>

        <div class="detail-item">
            <span class="detail-label"><i class="fas fa-building-columns"></i> Department</span>
            <span class="detail-value"><?php echo e($student['department']); ?></span>
        </div>

        <div class="detail-item">
            <span class="detail-label"><i class="fas fa-layer-group"></i> Semester</span>
            <span class="detail-value">Semester <?php echo (int)$student['semester']; ?></span>
        </div>

        <div class="detail-item">
            <span class="detail-label"><i class="fas fa-calendar-check"></i> Registered</span>
            <span class="detail-value"><?php echo date('d M Y, h:i A', strtotime($student['registration_date'])); ?></span>
        </div>

        <div class="detail-item detail-item-full">
            <span class="detail-label"><i class="fas fa-location-dot"></i> Address</span>
            <span class="detail-value">
                <?php echo !empty($student['address']) ? e($student['address']) : '<em class="text-muted">Not provided</em>'; ?>
            </span>
        </div>

    </div>

    <?php if (is_admin()): ?>
        <div class="detail-actions">
            <a href="edit_student.php?id=<?php echo (int)$studentId; ?>" class="btn btn-warning">
                <i class="fas fa-pen"></i> Edit Student
            </a>
            <form class="delete-form" action="delete_student.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                <input type="hidden" name="student_id" value="<?php echo (int)$studentId; ?>">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete Student
                </button>
            </form>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
