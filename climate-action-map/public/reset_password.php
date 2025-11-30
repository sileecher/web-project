<?php
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

// 1) Raw token al
if (!isset($_GET['token'])) {
    die("Invalid or expired token.");
}

$raw = $_GET['token'];
$hash = hash("sha256", $raw);

// 2) DB’de arama
$stmt = $pdo->prepare("
    SELECT id, reset_expires
    FROM users 
    WHERE reset_token=?
    LIMIT 1
");
$stmt->execute([$hash]);
$user = $stmt->fetch();

if (!$user || strtotime($user['reset_expires']) < time()) {
    die("Invalid or expired token.");
}

// 3) POST geldiyse şifreyi değiştir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $newPass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $pdo->prepare("
        UPDATE users
        SET password_hash=?, reset_token=NULL, reset_expires=NULL
        WHERE id=?
    ")->execute([$newPass, $user['id']]);

    echo "Password changed.";
    exit;
}
