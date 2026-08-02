<?php
/**
 * ============================================================
 *  edit_student.php
 *  Edit an existing student. Admin role only.
 *  - Loads the student record and pre-fills the form
 *  - Validates the form (server side)
 *  - Rejects duplicate roll numbers (excluding the current record)
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';
require_admin();

$conn = db_connect();

// Only admins can reach this point (require_admin above).
// Read the student id from the URL and load the record.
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

$errors = [];
$old    = [
    'student_name'  => $student['student_name'],
    'roll_number'   => $student['roll_number'],
    'email'         => $student['email'],
    'phone'         => $student['phone'],
    'gender'        => $student['gender'],
    'date_of_birth' => $student['date_of_birth'],
    'department'    => $student['department'],
    'semester'      => (string)$student['semester'],
    'address'       => $student['address'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Security: verify the CSRF token first
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors['form'] = 'Invalid security token. Please try again.';
    } else {

        $old = [
            'student_name'  => trim($_POST['student_name'] ?? ''),
            'roll_number'   => trim($_POST['roll_number'] ?? ''),
            'email'         => trim($_POST['email'] ?? ''),
            'phone'         => trim($_POST['phone'] ?? ''),
            'gender'        => $_POST['gender'] ?? '',
            'date_of_birth' => $_POST['date_of_birth'] ?? '',
            'department'    => trim($_POST['department'] ?? ''),
            'semester'      => $_POST['semester'] ?? '',
            'address'       => trim($_POST['address'] ?? ''),
        ];

        $errors = validate_student($old);

        // Duplicate roll number check, ignoring this student's own record
        if (empty($errors['roll_number'])
            && roll_number_exists($conn, $old['roll_number'], $studentId)) {
            $errors['roll_number'] = 'This roll number is already in use.';
        }

        // Update the student
        if (empty($errors)) {
            $semesterInt = (int)$old['semester'];

            $stmt = $conn->prepare(
                'UPDATE students
                 SET student_name = ?, roll_number = ?, email = ?, phone = ?,
                     gender = ?, date_of_birth = ?, department = ?,
                     semester = ?, address = ?
                 WHERE id = ?'
            );
            $stmt->bind_param(
                'ssssssssii',
                $old['student_name'],
                $old['roll_number'],
                $old['email'],
                $old['phone'],
                $old['gender'],
                $old['date_of_birth'],
                $old['department'],
                $semesterInt,
                $old['address'],
                $studentId
            );

            if ($stmt->execute()) {
                $stmt->close();
                set_flash('success', 'Student "' . $old['student_name'] . '" updated successfully.');
                redirect('students.php');
            }

            $stmt->close();
            $errors['form'] = 'Something went wrong while updating the student. Please try again.';
        }
    }
}

$pageTitle = 'Edit Student';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h2 class="page-title">Edit Student</h2>
        <p class="page-subtitle">Update the record for <?php echo e($student['student_name']); ?></p>
    </div>
    <a href="view_student.php?id=<?php echo (int)$studentId; ?>" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Back to Details
    </a>
</div>

<section class="card form-card">
    <?php
    $formAction  = 'edit_student.php?id=' . (int)$studentId;
    $formHeading = 'Update Student Information';
    require __DIR__ . '/includes/student_form.php';
    ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
