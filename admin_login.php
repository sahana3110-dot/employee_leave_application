<?php
require_once 'includes/functions.php';
require_once 'db_connect.php';
if (!empty($_SESSION['admin_id'])) redirect('admin_dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $stmt = $conn->prepare('SELECT id, password FROM admin WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    if (csrf_valid() && $admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        redirect('admin_dashboard.php');
    }
    $error = 'Wrong username or password.';
}
$pageTitle = 'Admin Login';
include 'includes/header.php';
?>
<div class="container my-5 login-wrap">
  <form method="post" class="card p-4">
    <?= csrf_field() ?>
    <h1 class="h3 section-title">Admin login</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <label class="form-label" for="username">Username</label>
    <input class="form-control mb-3" id="username" name="username" required>
    <label class="form-label" for="password">Password</label>
    <input class="form-control mb-3" type="password" id="password" name="password" required>
    <button class="btn btn-accent">Log in</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
