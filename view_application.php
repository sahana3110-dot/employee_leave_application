<?php
require_once 'includes/functions.php';
require_once 'includes/details.php';
require_once 'db_connect.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM leave_applications WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) redirect('admin_dashboard.php');

$message = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
$pageTitle = 'Application Details';
include 'includes/header.php';
?>
<div class="container my-4 form-wrap">
  <?php if ($message): ?><div class="alert alert-success notify"><?= e($message) ?></div><?php endif; ?>
  <div class="card p-4">
    <h1 class="h3 section-title">Application details</h1>
    <?php show_details($row); ?>
    <?php if ($row['document_path']): ?>
      <a class="btn btn-outline-success mt-3 align-self-start" href="download.php?id=<?= $id ?>">Download document</a>
    <?php endif; ?>
    <form action="update_status.php" method="post" class="mt-3 status-form">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $id ?>">
      <button class="btn btn-success" name="status" value="Approved">Approve</button>
      <button class="btn btn-danger" name="status" value="Rejected">Reject</button>
      <button class="btn btn-warning" name="status" value="Pending">Mark pending</button>
    </form>
  </div>
  <a href="admin_dashboard.php" class="btn btn-link mt-2">Back to dashboard</a>
</div>
<?php include 'includes/footer.php'; ?>
