<?php
require_once 'includes/functions.php';

// Errors and old values sent back by submit_leave.php
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

function old($name) {
    global $old;
    return e($old[$name] ?? '');
}

function input($name, $label, $type = 'text', $extra = '') {
    echo '<div class="col-md-6"><label class="form-label" for="' . $name . '">' . $label . '</label>';
    echo '<input class="form-control" type="' . $type . '" id="' . $name . '" name="' . $name . '" value="' . old($name) . '" ' . $extra . ' required></div>';
}

function select($name, $label, $choices) {
    global $old;
    echo '<div class="col-md-6"><label class="form-label" for="' . $name . '">' . $label . '</label>';
    echo '<select class="form-select" id="' . $name . '" name="' . $name . '" required><option value="">Choose one</option>';
    foreach ($choices as $choice) {
        $selected = ($old[$name] ?? '') === $choice ? ' selected' : '';
        echo '<option' . $selected . '>' . e($choice) . '</option>';
    }
    echo '</select></div>';
}

$pageTitle = 'Apply for Leave | LeaveDesk';
include 'includes/header.php';
?>
<div class="container my-4 form-wrap">
  <h1 class="h2 mb-3">Apply for leave</h1>

  <?php if ($errors): ?>
    <div class="alert alert-danger"><ul class="mb-0">
      <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
    </ul></div>
  <?php endif; ?>

  <form id="leaveForm" action="submit_leave.php" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <div class="card p-4 mb-3">
      <h2 class="h5 section-title">Employee information</h2>
      <div class="row g-3">
        <?php
        input('employee_id', 'Employee ID', 'text', 'maxlength="20"');
        input('employee_name', 'Full name', 'text', 'maxlength="100"');
        input('email', 'Email address', 'email', 'maxlength="100"');
        input('phone', 'Phone number (10 digits)', 'tel', 'maxlength="10"');
        select('department', 'Department', DEPARTMENTS);
        input('designation', 'Designation', 'text', 'maxlength="100"');
        ?>
        <div class="col-12 d-none" id="otherDeptBox">
          <label class="form-label" for="other_department">Department name</label>
          <input class="form-control" id="other_department" name="other_department" maxlength="50" value="<?= old('other_department') ?>">
        </div>
      </div>
    </div>

    <div class="card p-4 mb-3">
      <h2 class="h5 section-title">Leave information</h2>
      <div class="row g-3">
        <?php
        select('leave_type', 'Leave type', LEAVE_TYPES);
        input('start_date', 'Start date', 'date');
        input('end_date', 'End date', 'date');
        ?>
        <div class="col-md-6">
          <label class="form-label" for="total_days">Number of leave days</label>
          <input class="form-control" id="total_days" readonly>
        </div>
        <div class="col-12">
          <label class="form-label" for="reason">Reason for leave</label>
          <textarea class="form-control" id="reason" name="reason" rows="3" maxlength="1000" required><?= old('reason') ?></textarea>
        </div>
        <div class="col-12">
          <label class="form-label" for="address">Address during leave</label>
          <textarea class="form-control" id="address" name="address" rows="2" maxlength="500" required><?= old('address') ?></textarea>
        </div>
      </div>
    </div>

    <div class="card p-4 mb-3">
      <h2 class="h5 section-title">Additional information</h2>
      <label class="form-label" for="document">Supporting document (PDF, JPG or PNG, up to 2 MB)</label>
      <input class="form-control mb-1" type="file" id="document" name="document" accept=".pdf,.jpg,.jpeg,.png">
      <div class="form-text mb-3" id="documentHint">Optional unless you tick "Medical Certificate Attached".</div>
      <?php foreach (LEAVE_OPTIONS as $i => $option): ?>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="leave_options[]" id="opt<?= $i ?>" value="<?= e($option) ?>"
            <?= in_array($option, (array) ($old['leave_options'] ?? [])) ? 'checked' : '' ?>>
          <label class="form-check-label" for="opt<?= $i ?>"><?= e($option) ?></label>
        </div>
      <?php endforeach; ?>
    </div>

    <button type="submit" class="btn btn-accent btn-lg">Submit application</button>
    <button type="reset" class="btn btn-outline-secondary btn-lg">Reset</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
