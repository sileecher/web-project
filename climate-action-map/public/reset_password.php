<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';

$pdo = getPDO();

$token = $_GET['token'] ?? '';

if (!$token) {
    exit("Invalid or expired token.");
}

// Token hashle
$hash = hash("sha256", $token);

// DB'de ara
$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1");
$stmt->execute([$hash]);
$user = $stmt->fetch();

if (!$user) {
    exit("Invalid or expired token.");
}

// Eğer POST ile yeni şifre gönderilmişse
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = $_POST['password'] ?? '';

    if (strlen($pass) < 6) {
        echo "Password too short.";
        exit;
    }

    $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

    $pdo->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE id=?")
        ->execute([$hashedPass, $user['id']]);

    echo "Password updated successfully.";
    exit;
}
?>

<form method="POST">
    <h2>Set New Password</h2>
    <input type="password" name="password" placeholder="New Password" required>
    <button type="submit">Update Password</button>
</form>
