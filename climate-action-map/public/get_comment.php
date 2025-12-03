<?php
// Bu dosya: climate-action-map/public/get_comment.php

require_once __DIR__ . '/../includes/auth.php'; // içinde session_start ve current_user_id var
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$pdo    = getPDO();
$userId = current_user_id();

// Kullanıcı login değilse
if (!$userId) {
    http_response_code(401);
    echo json_encode(['error' => 'unauthenticated']);
    exit;
}

// ID kontrolü
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'missing_id']);
    exit;
}

$id = (int)$_GET['id'];

// Yorumu çek
$stmt = $pdo->prepare("
    SELECT id, user_id, content
    FROM comments
    WHERE id = ? AND is_deleted = 0
");
$stmt->execute([$id]);
$comment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$comment) {
    http_response_code(404);
    echo json_encode(['error' => 'not_found']);
    exit;
}

// Yorum sahibinden başkası editleyemesin
if ((int)$comment['user_id'] !== (int)$userId) {
    http_response_code(403);
    echo json_encode(['error' => 'forbidden']);
    exit;
}

// Her şey yolundaysa
echo json_encode([
    'id'      => (int)$comment['id'],
    'content' => $comment['content'],
]);
