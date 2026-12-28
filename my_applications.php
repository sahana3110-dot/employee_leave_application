<?php
require_once 'includes/functions.php';
require_once 'db_connect.php';

$rows = null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = 'Refresh the page and try again.';
    } else {
        // Both values must match, so nobody can browse with an ID alone
        $emp = trim((string) ($_POST['employee_id'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $stmt = $conn->prepare('SELECT * FROM leave_applications WHERE employee_id = ? AND email = ? ORDER BY id DESC');
        $stmt->bind_param('ss', $emp, $email);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($rows as $r) $_SESSION['my_apps'][] = $r['application_id'];
    }
}
$pageTitle = 'My Applications';
include 'includes/header.php';
?>
<div class="container my-4">
  <h1 class="h2">My applications</h1>
  <form method="post" class="card p-4 row g-2 flex-row mx-0">
    <?= csrf_field() ?>
    <div class="col-md-5"><input class="form-control" name="employee_id" placeholder="Employee ID" aria-label="Employee ID" required></div>
    <div class="col-md-5"><input class="form-control" type="email" name="email" placeholder="Email address" aria-label="Email address" required></div>
    <div class="col-md-2"><button class="btn btn-accent w-100">View status</button></div>
  </form>
  <?php if ($error): ?><div class="alert alert-danger mt-3"><?= e($error) ?></div><?php endif; ?>
  <?php if ($rows === []): ?>
    <div class="alert alert-warning mt-3">No applications found. Check your Employee ID and email.</div>
  <?php elseif ($rows): ?>
    <div class="card p-3 mt-3 table-responsive"><table class="table align-middle mb-0">
      <tr><th>Application ID</th><th>Type</th><th>Dates</th><th>Days</th><th>Status</th><th></th></tr>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= e($r['application_id']) ?></td><td><?= e($r['leave_type']) ?></td>
          <td><?= e($r['start_date']) ?> to <?= e($r['end_date']) ?></td><td><?= e($r['total_days']) ?></td>
          <td><?= status_badge($r['status']) ?></td>
          <td><a class="btn btn-sm btn-outline-success" href="success.php?id=<?= urlencode($r['application_id']) ?>">Details</a></td>
        </tr>
      <?php endforeach; ?>
    </table></div>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
