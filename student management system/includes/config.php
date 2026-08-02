<?php
/**
 * ============================================================
 *  config.php
 *  Central configuration file - included by every page.
 *  - Starts the PHP session
 *  - Database connection (MySQLi)
 *  - Reusable helper functions
 * ============================================================
 */

// Start the session (must run before any HTML output)
session_start();

// Show all errors while developing. Set to 0 in production.
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ------------------ Database credentials ------------------ */
define('DB_HOST', '127.0.0.1:3307');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_management_system');

/**
 * Returns a shared MySQLi connection object.
 * Uses a static variable so the connection is created only once per request.
 */
function db_connect()
{
    static $conn = null;

    if ($conn === null) {
        $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($conn->connect_error) {
            die('Database connection failed: ' . $conn->connect_error);
        }

        // Use UTF-8 so that special characters are stored correctly
        $conn->set_charset('utf8mb4');
    }

    return $conn;
}

/**
 * Escape helper - safely outputs a value inside HTML.
 * Prevents XSS attacks by converting special characters to HTML entities.
 */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect the browser to another page and stop the script.
 */
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

/* ---------------------- Flash messages ---------------------- */

/**
 * Store a one-time message (success / error / warning) in the session.
 */
function set_flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Retrieve and clear the stored flash message (used once).
 */
function get_flash()
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/* ------------------------- CSRF ------------------------- */

/**
 * Generate (once) and return the CSRF token for this session.
 * A fresh token is stored in the session on the first call.
 */
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify that the submitted CSRF token matches the session token.
 */
function verify_csrf($token)
{
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

/* ------------------- Prepared statement helper ------------------- */

/**
 * Binds a dynamic list of parameters to a prepared statement.
 * This helper lets us use prepared statements even when the
 * number of parameters changes (e.g. optional search filter).
 *
 * @param mysqli_stmt $stmt   The prepared statement
 * @param string      $types  Type specifier string, e.g. 'ssi'
 * @param array       $params Values to bind, in the same order
 */
function bind_params($stmt, $types, $params)
{
    $args = [$types];

    // call_user_func_array needs the values passed by reference
    foreach ($params as $key => $value) {
        $args[] = &$params[$key];
    }

    return call_user_func_array([$stmt, 'bind_param'], $args);
}

/* ------------------- Student validation / helpers ------------------- */

/**
 * Validates student form data.
 * Returns an associative array of errors (empty array = valid).
 *
 * @param array $data The submitted $_POST data
 * @return array
 */
function validate_student($data)
{
    $errors = [];

    // Student name - required, minimum 3 characters
    if (empty(trim($data['student_name']))) {
        $errors['student_name'] = 'Student name is required.';
    } elseif (strlen(trim($data['student_name'])) < 3) {
        $errors['student_name'] = 'Student name must be at least 3 characters long.';
    }

    // Roll number - required, letters/numbers/dashes only
    if (empty(trim($data['roll_number']))) {
        $errors['roll_number'] = 'Roll number is required.';
    } elseif (!preg_match('/^[A-Za-z0-9\-]+$/', trim($data['roll_number']))) {
        $errors['roll_number'] = 'Roll number can only contain letters, numbers and dashes.';
    }

    // Email - required, must be a valid email address
    if (empty(trim($data['email']))) {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Phone - required, 10 to 15 digits (allows + - ( ) spaces)
    if (empty(trim($data['phone']))) {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^[0-9+\-\s()]{10,15}$/', trim($data['phone']))) {
        $errors['phone'] = 'Please enter a valid phone number (10-15 digits).';
    }

    // Gender - required, must be one of the allowed values
    if (empty($data['gender'])) {
        $errors['gender'] = 'Please select a gender.';
    } elseif (!in_array($data['gender'], ['Male', 'Female', 'Other'], true)) {
        $errors['gender'] = 'Invalid gender selected.';
    }

    // Date of birth - required
    if (empty($data['date_of_birth'])) {
        $errors['date_of_birth'] = 'Date of birth is required.';
    }

    // Department - required
    if (empty(trim($data['department']))) {
        $errors['department'] = 'Department is required.';
    }

    // Semester - required, must be between 1 and 8
    if ($data['semester'] === '' || $data['semester'] === null) {
        $errors['semester'] = 'Semester is required.';
    } elseif (!is_numeric($data['semester']) || (int)$data['semester'] < 1 || (int)$data['semester'] > 8) {
        $errors['semester'] = 'Semester must be between 1 and 8.';
    }

    return $errors;
}

/**
 * List of departments shown in the add / edit student forms.
 */
function departments_list()
{
    return [
        'Computer Science Engineering',
        'Information Technology',
        'Electronics & Communication Engineering',
        'Electrical Engineering',
        'Mechanical Engineering',
        'Civil Engineering',
    ];
}

/**
 * Check whether a roll number already exists.
 *
 * @param mysqli    $conn       Database connection
 * @param string    $rollNumber Roll number to check
 * @param int|null  $excludeId  When editing, exclude the current student id
 * @return bool True if the roll number is already taken
 */
function roll_number_exists($conn, $rollNumber, $excludeId = null)
{
    if ($excludeId !== null) {
        $stmt = $conn->prepare('SELECT id FROM students WHERE roll_number = ? AND id != ? LIMIT 1');
        $stmt->bind_param('si', $rollNumber, $excludeId);
    } else {
        $stmt = $conn->prepare('SELECT id FROM students WHERE roll_number = ? LIMIT 1');
        $stmt->bind_param('s', $rollNumber);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result->num_rows > 0;

    $stmt->close();
    return $exists;
}

/* ------------------- Student listing helpers ------------------- */

/**
 * Fetch a page of students, optionally filtered by a search term.
 * Search covers name, roll number, department and email.
 *
 * @param mysqli $conn    Database connection
 * @param string $search  Search term (empty string = all students)
 * @param int    $limit   Students per page
 * @param int    $offset  How many rows to skip
 * @return mysqli_result
 */
function fetch_students($conn, $search, $limit, $offset)
{
    $sql = 'SELECT * FROM students';

    $types  = '';
    $params = [];

    // Build the optional search filter with prepared statement placeholders
    if ($search !== '') {
        $sql   .= ' WHERE student_name LIKE ? OR roll_number LIKE ? OR department LIKE ? OR email LIKE ?';
        $like   = '%' . $search . '%';
        $types  = 'ssss';
        $params = [$like, $like, $like, $like];
    }

    $sql .= ' ORDER BY registration_date DESC, id DESC LIMIT ? OFFSET ?';
    $types  .= 'ii';
    $params[] = $limit;
    $params[] = $offset;

    $stmt = $conn->prepare($sql);
    bind_params($stmt, $types, $params);
    $stmt->execute();

    return $stmt->get_result();
}

/**
 * Count the number of students matching an optional search term.
 *
 * @param mysqli $conn   Database connection
 * @param string $search Search term
 * @return int
 */
function count_students($conn, $search)
{
    $sql = 'SELECT COUNT(*) AS total FROM students';

    $types  = '';
    $params = [];

    if ($search !== '') {
        $sql   .= ' WHERE student_name LIKE ? OR roll_number LIKE ? OR department LIKE ? OR email LIKE ?';
        $like   = '%' . $search . '%';
        $types  = 'ssss';
        $params = [$like, $like, $like, $like];
    }

    $stmt = $conn->prepare($sql);

    if ($types !== '') {
        bind_params($stmt, $types, $params);
    }

    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    return (int)$row['total'];
}
