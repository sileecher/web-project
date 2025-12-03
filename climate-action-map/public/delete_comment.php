<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$pdo = getPDO();
$userId = current_user_id();

$id = intval($_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT user_id FROM comments WHERE id=? AND is_deleted=0");
$stmt->execute([$id]);
$comment = $stmt->fetch();

if (!$comment) {
    echo json_encode(['success' => false]);
    exit;
}

if ($comment['user_id'] != $userId) {
    echo json_encode(['success' => false]);
    exit;
}

$pdo->prepare("UPDATE comments SET is_deleted=1 WHERE id=?")->execute([$id]);

echo json_encode(['success' => true]);
