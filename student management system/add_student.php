<?php
/**
 * ============================================================
 *  add_student.php
 *  Add a new student. Admin role only.
 *  - Validates the form (server side)
 *  - Rejects duplicate roll numbers
 *  - Saves the record using a prepared statement
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';
require_admin();

$errors = [];
$old    = [
    'student_name'  => '',
    'roll_number'   => '',
    'email'         => '',
    'phone'         => '',
    'gender'        => '',
    'date_of_birth' => '',
    'department'    => '',
    'semester'      => '',
    'address'       => '',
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

        // Duplicate roll number check (prepared statement)
        if (empty($errors['roll_number'])) {
            $conn = db_connect();
            if (roll_number_exists($conn, $old['roll_number'])) {
                $errors['roll_number'] = 'This roll number is already in use.';
            }
        }

        // Save the student
        if (empty($errors)) {
            $conn = db_connect();

            $semesterInt = (int)$old['semester'];

            $stmt = $conn->prepare(
                'INSERT INTO students
                    (student_name, roll_number, email, phone, gender,
                     date_of_birth, department, semester, address)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param(
                'sssssssis',
                $old['student_name'],
                $old['roll_number'],
                $old['email'],
                $old['phone'],
                $old['gender'],
                $old['date_of_birth'],
                $old['department'],
                $semesterInt,
                $old['address']
            );

            if ($stmt->execute()) {
                $stmt->close();
                set_flash('success', 'Student "' . $old['student_name'] . '" added successfully.');
                redirect('students.php');
            }

            $stmt->close();
            $errors['form'] = 'Something went wrong while saving the student. Please try again.';
        }
    }
}

$pageTitle = 'Add Student';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h2 class="page-title">Add Student</h2>
        <p class="page-subtitle">Create a new student record</p>
    </div>
    <a href="students.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Back to Students
    </a>
</div>

<section class="card form-card">
    <?php
    $formAction  = 'add_student.php';
    $formHeading = 'Student Information';
    require __DIR__ . '/includes/student_form.php';
    ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
