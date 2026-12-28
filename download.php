<?php
require_once 'includes/functions.php';
require_once 'db_connect.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT application_id, document_path FROM leave_applications WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$path = __DIR__ . '/uploads/' . basename($row['document_path'] ?? '');
if (!$row || !is_file($path)) {
    http_response_code(404);
    exit('File not found.');
}
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $row['application_id'] . '.' . pathinfo($path, PATHINFO_EXTENSION) . '"');
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
readfile($path);
