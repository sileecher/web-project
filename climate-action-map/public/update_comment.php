<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = getPDO();
$userId = current_user_id();

if (!$userId) {
    echo json_encode(['success' => false, 'error' => 'not_logged_in']);
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$content = trim($_POST['content'] ?? '');

$stmt = $pdo->prepare("SELECT user_id FROM comments WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row || (int)$row['user_id'] !== (int)$userId) {
    echo json_encode(['success' => false, 'error' => 'forbidden']);
    exit;
}

$upd = $pdo->prepare("UPDATE comments SET content = ?, edited_at = NOW() WHERE id = ?");
$upd->execute([$content, $id]);

echo json_encode(['success' => true]);
