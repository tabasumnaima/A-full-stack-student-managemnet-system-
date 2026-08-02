<?php
/**
 * ============================================================
 *  students.php
 *  Student list page.
 *  - Pagination (10 students per page)
 *  - Live search via JavaScript (AJAX mode when ?ajax=1)
 *  - Admin users can add / edit / delete students
 *  - Normal users can only view students
 *  Login required.
 * ============================================================
 */

require_once __DIR__ . '/includes/auth.php';
require_login();

$conn = db_connect();

$perPage = 10; // students shown per page

// Read the search term and the requested page from the URL
$search = trim($_GET['search'] ?? '');
$page   = isset($_GET['page']) && is_numeric($_GET['page'])
    ? max(1, (int)$_GET['page'])
    : 1;

$totalStudents = count_students($conn, $search);
$totalPages    = max(1, (int)ceil($totalStudents / $perPage));

// Never allow a page number higher than the last page
if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;
$result = fetch_students($conn, $search, $perPage, $offset);

$isAdmin = is_admin();

/**
 * Renders the student table rows.
 * Shared between the normal page render and the AJAX search response.
 */
function render_student_rows($result, $isAdmin)
{
    if ($result->num_rows === 0) {
        echo '<tr><td colspan="10" class="empty-state">'
           . '<i class="fas fa-user-slash"></i>'
           . '<p>No students found.</p>'
           . '</td></tr>';
        return;
    }

    $index = 1;

    while ($row = $result->fetch_assoc()) {
        $id = (int)$row['id'];
        echo '<tr>';
        echo '<td>' . $index . '</td>';
        echo '<td><a class="student-link" href="view_student.php?id=' . $id . '"><strong>' . e($row['student_name']) . '</strong></a></td>';
        echo '<td><span class="badge badge-roll">' . e($row['roll_number']) . '</span></td>';
        echo '<td>' . e($row['email']) . '</td>';
        echo '<td>' . e($row['phone']) . '</td>';
        echo '<td><span class="badge badge-gender">' . e($row['gender']) . '</span></td>';
        echo '<td>' . e($row['department']) . '</td>';
        echo '<td>Sem ' . (int)$row['semester'] . '</td>';
        echo '<td class="text-muted">' . date('d M Y', strtotime($row['registration_date'])) . '</td>';

        // Action buttons (edit/delete only for administrators)
        echo '<td class="actions-cell">';
        echo '<a class="btn btn-sm btn-outline" href="view_student.php?id=' . $id . '" title="View"><i class="fas fa-eye"></i></a>';

        if ($isAdmin) {
            echo '<a class="btn btn-sm btn-warning" href="edit_student.php?id=' . $id . '" title="Edit"><i class="fas fa-pen"></i></a>';
            echo '<form class="delete-form" action="delete_student.php" method="post">';
            echo '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
            echo '<input type="hidden" name="student_id" value="' . $id . '">';
            echo '<button type="submit" class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>';
            echo '</form>';
        }

        echo '</td>';
        echo '</tr>';
        $index++;
    }
}

/**
 * Renders the pagination controls.
 * The data-total attribute lets the JavaScript update the result count.
 */
function render_pagination($page, $totalPages, $search, $totalStudents)
{
    $qs = $search !== '' ? '&search=' . urlencode($search) : '';

    $prevDisabled = $page <= 1 ? ' disabled' : '';
    $nextDisabled = $page >= $totalPages ? ' disabled' : '';
    $prevPage     = max(1, $page - 1);
    $nextPage     = min($totalPages, $page + 1);

    echo '<div class="pagination" data-total="' . $totalStudents . '">';
    echo '<span class="pagination-info">Showing ' . $totalStudents . ' student' . ($totalStudents === 1 ? '' : 's')
       . ' &middot; Page ' . $page . ' of ' . $totalPages . '</span>';

    echo '<div class="pagination-buttons">';
    echo '<a href="?page=' . $prevPage . $qs . '" class="btn btn-sm btn-outline' . $prevDisabled . '"><i class="fas fa-chevron-left"></i> Previous</a>';

    for ($i = 1; $i <= $totalPages; $i++) {
        $active = $i === $page ? ' active' : '';
        echo '<a href="?page=' . $i . $qs . '" class="page-number' . $active . '">' . $i . '</a>';
    }

    echo '<a href="?page=' . $nextPage . $qs . '" class="btn btn-sm btn-outline' . $nextDisabled . '">Next <i class="fas fa-chevron-right"></i></a>';
    echo '</div>';
    echo '</div>';
}

/* ================= AJAX response (live search) ================= */
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: text/html; charset=utf-8');
    echo '<tbody>';
    render_student_rows($result, $isAdmin);
    echo '</tbody>';
    render_pagination($page, $totalPages, $search, $totalStudents);
    exit;
}

/* ================= Full page render ================= */
$pageTitle = 'Students';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h2 class="page-title">Students</h2>
        <p class="page-subtitle"><?php echo $totalStudents; ?> student<?php echo $totalStudents === 1 ? '' : 's'; ?> in the system</p>
    </div>

    <?php if ($isAdmin): ?>
        <a href="add_student.php" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Add Student
        </a>
    <?php endif; ?>
</div>

<!-- Live search -->
<section class="card search-card">
    <div class="input-group">
        <i class="fas fa-search"></i>
        <input type="search" id="liveSearch" class="form-control"
               placeholder="Type to search by name, roll number, department or email..."
               value="<?php echo e($search); ?>"
               aria-label="Live search students">
    </div>
    <div id="searchInfo" class="search-info">
        <?php if ($search !== ''): ?>
            <span>Results for "<strong><?php echo e($search); ?></strong>"</span>
            <a href="students.php" class="clear-search">Clear</a>
        <?php endif; ?>
    </div>
</section>

<!-- Students table -->
<section class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Roll No</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Department</th>
                    <th>Semester</th>
                    <th>Registered</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="studentsTableBody">
                <?php render_student_rows($result, $isAdmin); ?>
            </tbody>
        </table>
    </div>

    <div id="paginationWrap">
        <?php render_pagination($page, $totalPages, $search, $totalStudents); ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
