<?php
require __DIR__ . '/../core/admin_auth.php';
require __DIR__ . '/../core/admin_db.php';
header('Content-Type: application/json');
$id  = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$val = isset($_POST['value']) ? (int)$_POST['value'] : 0;
if ($id <= 0) {
    echo json_encode(['ok' => false, 'error' => 'ID invalide']); exit;
}
$stmt = $pdo->prepare('UPDATE base_modules SET is_default = :val WHERE id = :id');
$stmt->execute([':val' => $val, ':id' => $id]);
echo json_encode(['ok' => true]);
