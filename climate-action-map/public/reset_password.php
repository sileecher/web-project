<?php
$authPage = true;
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';

$pdo = getPDO();
$token = $_GET['token'] ?? '';
$msg = '';
$user = null;

// Şu eklenmeli
$now = date("Y-m-d H:i:s");

if ($token) {

    $hash = hash("sha256", $token);

    $stmt = $pdo->prepare("
        SELECT id 
        FROM users 
        WHERE reset_token = ? 
          AND reset_expires > ?
        LIMIT 1
    ");
    $stmt->execute([$hash, $now]);
    $user = $stmt->fetch();

    if (!$user) {
        $msg = "Invalid or expired token.";
    }

} else {
    $msg = "Invalid or expired token.";
}


// şifre güncelleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {

    $p1 = $_POST['password'] ?? '';
    $p2 = $_POST['password2'] ?? '';

    if ($p1 !== $p2) {
        $msg = "Passwords do not match.";
    } else {

        $hashedPass = password_hash($p1, PASSWORD_BCRYPT);

        $pdo->prepare("
            UPDATE users
            SET password_hash=?, reset_token=NULL, reset_expires=NULL
            WHERE id=?
        ")->execute([$hashedPass, $user['id']]);

        header("Location: " . BASE_URL . "/public/login.php?reset=1");
        exit;
    }
}
?>

<section class="auth-wrapper">
    <div class="auth-card">

        <h1>Reset Password</h1>

        <?php if ($msg): ?>
            <div class="alert error"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>


        <?php if ($user): ?>
        <form method="POST">

            <label>New Password
                <input type="password" name="password" required>
            </label>

            <label>Repeat Password
                <input type="password" name="password2" required>
            </label>

            <button class="btn full" type="submit">Save New Password</button>

        </form>
        <?php endif; ?>

        <p class="center auth-links">
            <a href="<?= BASE_URL ?>/public/login.php">Back to login</a>
        </p>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
