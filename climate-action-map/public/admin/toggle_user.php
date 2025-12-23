<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

requireAdmin();
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request');
}

if (!isset($_POST['user_id'])) {
    die('Missing user id');
}

$id = (int)$_POST['user_id'];

$stmt = $pdo->prepare("
    UPDATE users
    SET status = IF(status='active','inactive','active')
    WHERE id = ?
");
$stmt->execute([$id]);

header("Location: users.php");
exit;
