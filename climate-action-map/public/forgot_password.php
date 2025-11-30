<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';

$pdo = getPDO();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    // Kullanıcı var mı?
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $rawToken = bin2hex(random_bytes(32));
        $hash = hash('sha256', $rawToken);
        $expires = date("Y-m-d H:i:s", time() + 3600); // 1 saat

        $update = $pdo->prepare("
            UPDATE users 
            SET reset_token=?, reset_expires=? 
            WHERE id=?
        ");
        $update->execute([$hash, $expires, $user['id']]);

        // LOG dosyasına yaz (public klasörü)
        $resetLink = BASE_URL . "/public/reset_password.php?token=" . $rawToken;
        file_put_contents(__DIR__ . '/../public/reset_log.txt', $resetLink . PHP_EOL, FILE_APPEND);
    }

    // Güvenlik için her zaman aynı mesaj
    $message = "If this email exists, a reset link was sent.";
}
?>

<h1>Forgot Password</h1>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email:</label>
    <input type="email" name="email" required>
    <button type="submit">Send Reset Link</button>
</form>
