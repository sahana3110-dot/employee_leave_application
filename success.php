<?php
require_once 'includes/functions.php';
require_once 'includes/details.php';
require_once 'db_connect.php';

$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
// Visitors may only open applications they submitted or looked up
if (!in_array($id, $_SESSION['my_apps'] ?? [], true)) {
    redirect('my_applications.php');
}
$stmt = $conn->prepare('SELECT * FROM leave_applications WHERE application_id = ?');
$stmt->bind_param('s', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) redirect('my_applications.php');

$message = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
$pageTitle = 'Application Confirmation';
include 'includes/header.php';
?>
<div class="container my-4 form-wrap">
  <?php if ($message): ?><div class="alert alert-success notify"><?= e($message) ?></div><?php endif; ?>
  <div class="card p-4">
    <h1 class="h3 section-title">Application confirmation</h1>
    <?php show_details($row); ?>
  </div>
  <a href="my_applications.php" class="btn btn-accent mt-3">Track my applications</a>
</div>
<?php include 'includes/footer.php'; ?>
