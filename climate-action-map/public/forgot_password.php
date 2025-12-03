<?php
$authPage = true;
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';

$pdo = getPDO();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {

        // token
        $raw = bin2hex(random_bytes(32));
        $hash = hash("sha256", $raw);
        $expires = date("Y-m-d H:i:s", time() + 3600);

        $pdo->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE id=?")
            ->execute([$hash, $expires, $user['id']]);

        // local reset link
        $resetLink = "http://localhost" . BASE_URL . "/public/reset_password.php?token=" . $raw;

        // local log (email yerine)
        file_put_contents(
            __DIR__ . "/reset_log.txt",
            date("Y-m-d H:i:s") . " | Reset link: $resetLink" . PHP_EOL,
            FILE_APPEND
        );
    }

    // not exposing whether mail exists
    $msg = "Reset link sent to the given mail.";
}
?>

<section class="auth-wrapper">
    <div class="auth-card">

        <h1>Forgot Password</h1>

        <?php if ($msg): ?>
            <div class="alert success"><?= htmlspecialchars($msg) ?></div>

            <p class="center auth-links">
                <a href="<?= BASE_URL ?>/public/login.php">Back to login</a>
            </p>

        <?php else: ?>
            <form method="POST">
                <label>Email
                    <input type="email" name="email" required>
                </label>

                <button class="btn full" type="submit">Send Reset Link</button>
            </form>
        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
