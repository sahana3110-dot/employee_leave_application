<?php
require_once 'includes/functions.php';
require_once 'db_connect.php';
require_admin();

$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()
    || !in_array($status, ['Pending', 'Approved', 'Rejected'], true)) {
    redirect('admin_dashboard.php');
}
$stmt = $conn->prepare('UPDATE leave_applications SET status = ? WHERE id = ?');
$stmt->bind_param('si', $status, $id);
$stmt->execute();
$_SESSION['success'] = 'Status updated to ' . $status . '.';
redirect('view_application.php?id=' . $id);
