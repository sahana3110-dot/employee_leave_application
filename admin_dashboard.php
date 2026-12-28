<?php
require_once 'includes/functions.php';
require_once 'db_connect.php';
require_admin();

$search = trim((string) ($_GET['search'] ?? ''));
$type = (string) ($_GET['type'] ?? '');
$status = (string) ($_GET['status'] ?? '');

$counts = ['Total' => 0, 'Pending' => 0, 'Approved' => 0, 'Rejected' => 0];
foreach ($conn->query('SELECT status, COUNT(*) AS n FROM leave_applications GROUP BY status') as $c) {
    $counts[$c['status']] = $c['n'];
    $counts['Total'] += $c['n'];
}

// An empty filter value means "show all"
$like = '%' . $search . '%';
$stmt = $conn->prepare("SELECT * FROM leave_applications
    WHERE (employee_name LIKE ? OR employee_id LIKE ?)
      AND (? = '' OR leave_type = ?)
      AND (? = '' OR status = ?)
    ORDER BY id DESC");
$stmt->bind_param('ssssss', $like, $like, $type, $type, $status, $status);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

function options($choices, $current) {
    foreach ($choices as $c) {
        echo '<option' . ($c === $current ? ' selected' : '') . '>' . e($c) . '</option>';
    }
}
$pageTitle = 'Admin Dashboard';
include 'includes/header.php';
?>
<div class="container-fluid"><div class="row">
  <aside class="col-md-2 sidebar p-3">
    <a href="admin_dashboard.php"><i class="fa-solid fa-gauge me-2"></i>All applications</a>
    <a href="admin_dashboard.php?status=Pending"><i class="fa-solid fa-clock me-2"></i>Pending</a>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Log out</a>
  </aside>
  <section class="col-md-10 p-4">
    <h1 class="h2">Dashboard</h1>
    <div class="row g-3 mb-3">
      <?php foreach ($counts as $label => $n): ?>
        <div class="col-6 col-lg-3"><div class="card stat p-3"><span><?= $label ?></span><strong><?= (int) $n ?></strong></div></div>
      <?php endforeach; ?>
    </div>
    <form class="row g-2 mb-3">
      <div class="col-md-4"><input class="form-control" name="search" placeholder="Name or Employee ID" value="<?= e($search) ?>"></div>
      <div class="col-md-3"><select class="form-select" name="type"><option value="">All leave types</option><?php options(LEAVE_TYPES, $type); ?></select></div>
      <div class="col-md-3"><select class="form-select" name="status"><option value="">All statuses</option><?php options(['Pending', 'Approved', 'Rejected'], $status); ?></select></div>
      <div class="col-md-2"><button class="btn btn-accent w-100">Search</button></div>
    </form>
    <div class="card p-3 table-responsive"><table class="table table-hover align-middle mb-0">
      <tr><th>Application ID</th><th>Employee</th><th>Type</th><th>Days</th><th>Status</th><th></th></tr>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= e($r['application_id']) ?></td>
          <td><?= e($r['employee_name']) ?><br><small><?= e($r['employee_id']) ?></small></td>
          <td><?= e($r['leave_type']) ?></td><td><?= e($r['total_days']) ?></td>
          <td><?= status_badge($r['status']) ?></td>
          <td><a class="btn btn-sm btn-outline-success" href="view_application.php?id=<?= (int) $r['id'] ?>">View</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="6">No applications match.</td></tr><?php endif; ?>
    </table></div>
  </section>
</div></div>
<?php include 'includes/footer.php'; ?>
