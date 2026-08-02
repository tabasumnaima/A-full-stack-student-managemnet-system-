<?php
/**
 * ============================================================
 *  delete_student.php
 *  Deletes a student record. Admin role only.
 *  Accepts POST requests only and requires a valid CSRF token.
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';
require_admin();

$conn = db_connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Security: verify the CSRF token first
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid security token. Please try again.');
        redirect('students.php');
    }

    $studentId = isset($_POST['student_id']) ? (int)$_POST['student_id'] : 0;

    if ($studentId <= 0) {
        set_flash('error', 'Invalid student record.');
        redirect('students.php');
    }

    // Delete using a prepared statement
    $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
    $stmt->bind_param('i', $studentId);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        set_flash('success', 'Student deleted successfully.');
    } else {
        set_flash('error', 'Student not found or could not be deleted.');
    }

    $stmt->close();
}

// Any GET request (or invalid access) is simply redirected back
redirect('students.php');
