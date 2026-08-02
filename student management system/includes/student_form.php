<?php
/**
 * ============================================================
 *  student_form.php  (reusable partial)
 *  Renders the shared Add / Edit student form.
 *
 *  Expects these variables to be defined before including:
 *    $formAction  - URL the form submits to
 *    $formHeading - Title shown above the form
 *    $old         - array of previously submitted values
 *    $errors      - array of field errors
 * ============================================================
 */

// Small helpers to keep the markup below readable
function fval($old, $key)
{
    return e($old[$key] ?? '');
}

function ferr($errors, $key)
{
    if (!empty($errors[$key])) {
        return '<small class="form-error show">' . e($errors[$key]) . '</small>';
    }
    return '<small class="form-error"></small>';
}

function is_selected($old, $key, $value)
{
    return (($old[$key] ?? '') === $value) ? 'selected' : '';
}
?>

<form class="student-form" action="<?php echo e($formAction); ?>" method="post" data-validate novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <div class="form-heading">
        <h3><?php echo e($formHeading); ?></h3>
        <p>All fields marked with * are required.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <i class="fas fa-circle-exclamation"></i>
            Please fix the errors highlighted below and try again.
        </div>
    <?php endif; ?>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label" for="student_name">Student Name *</label>
            <div class="input-group">
                <i class="fas fa-user-graduate"></i>
                <input type="text" id="student_name" name="student_name" class="form-control"
                       placeholder="Enter full name"
                       value="<?php echo fval($old, 'student_name'); ?>"
                       data-required data-required-msg="Student name is required.">
            </div>
            <?php echo ferr($errors, 'student_name'); ?>
        </div>

        <div class="form-group">
            <label class="form-label" for="roll_number">Roll Number *</label>
            <div class="input-group">
                <i class="fas fa-hashtag"></i>
                <input type="text" id="roll_number" name="roll_number" class="form-control"
                       placeholder="e.g. CS2023001"
                       value="<?php echo fval($old, 'roll_number'); ?>"
                       data-required data-required-msg="Roll number is required."
                       data-pattern="^[A-Za-z0-9\-]+$"
                       data-pattern-msg="Roll number can only contain letters, numbers and dashes.">
            </div>
            <?php echo ferr($errors, 'roll_number'); ?>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label" for="email">Email *</label>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="student@example.com"
                       value="<?php echo fval($old, 'email'); ?>"
                       data-required data-required-msg="Email is required."
                       data-email data-email-msg="Please enter a valid email address.">
            </div>
            <?php echo ferr($errors, 'email'); ?>
        </div>

        <div class="form-group">
            <label class="form-label" for="phone">Phone Number *</label>
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="tel" id="phone" name="phone" class="form-control"
                       placeholder="e.g. 9876543210"
                       value="<?php echo fval($old, 'phone'); ?>"
                       data-required data-required-msg="Phone number is required."
                       data-pattern="^[0-9+\-\s()]{10,15}$"
                       data-pattern-msg="Enter a valid phone number (10-15 digits).">
            </div>
            <?php echo ferr($errors, 'phone'); ?>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label" for="gender">Gender *</label>
            <div class="input-group">
                <i class="fas fa-venus-mars"></i>
                <select id="gender" name="gender" class="form-control"
                        data-required data-required-msg="Please select a gender.">
                    <option value="">-- Select Gender --</option>
                    <option value="Male"   <?php echo is_selected($old, 'gender', 'Male'); ?>>Male</option>
                    <option value="Female" <?php echo is_selected($old, 'gender', 'Female'); ?>>Female</option>
                    <option value="Other"  <?php echo is_selected($old, 'gender', 'Other'); ?>>Other</option>
                </select>
            </div>
            <?php echo ferr($errors, 'gender'); ?>
        </div>

        <div class="form-group">
            <label class="form-label" for="date_of_birth">Date of Birth *</label>
            <div class="input-group">
                <i class="fas fa-cake-candles"></i>
                <input type="date" id="date_of_birth" name="date_of_birth" class="form-control"
                       value="<?php echo fval($old, 'date_of_birth'); ?>"
                       data-required data-required-msg="Date of birth is required.">
            </div>
            <?php echo ferr($errors, 'date_of_birth'); ?>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label" for="department">Department *</label>
            <div class="input-group">
                <i class="fas fa-building-columns"></i>
                <select id="department" name="department" class="form-control"
                        data-required data-required-msg="Please select a department.">
                    <option value="">-- Select Department --</option>
                    <?php foreach (departments_list() as $dept): ?>
                        <option value="<?php echo e($dept); ?>" <?php echo is_selected($old, 'department', $dept); ?>>
                            <?php echo e($dept); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php echo ferr($errors, 'department'); ?>
        </div>

        <div class="form-group">
            <label class="form-label" for="semester">Semester *</label>
            <div class="input-group">
                <i class="fas fa-layer-group"></i>
                <select id="semester" name="semester" class="form-control"
                        data-required data-required-msg="Please select a semester.">
                    <option value="">-- Select Semester --</option>
                    <?php for ($s = 1; $s <= 8; $s++): ?>
                        <option value="<?php echo $s; ?>" <?php echo is_selected($old, 'semester', (string)$s); ?>>
                            Semester <?php echo $s; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <?php echo ferr($errors, 'semester'); ?>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label" for="address">Address</label>
        <div class="input-group">
            <i class="fas fa-location-dot"></i>
            <textarea id="address" name="address" class="form-control textarea"
                      rows="3" placeholder="Enter full address (optional)"><?php echo fval($old, 'address'); ?></textarea>
        </div>
        <?php echo ferr($errors, 'address'); ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-check"></i> <span class="btn-text">Save Student</span>
        </button>
        <a href="students.php" class="btn btn-outline btn-lg">
            <i class="fas fa-arrow-left"></i> Cancel
        </a>
    </div>
</form>
