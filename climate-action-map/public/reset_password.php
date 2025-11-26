<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email           = trim($_POST['email'] ?? '');
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!$email || !$newPassword || !$confirmPassword) {
        $error = 'Please fill in your email and new password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please provide a valid email address.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (strlen($newPassword) < 6) {
        $error = 'Password should be at least 6 characters.';
    } else {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND status='active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            $error = 'No active account found with that email.';
        } else {

            $update = $pdo->prepare("
                UPDATE users 
                SET password_hash=?, updated_at=NOW() 
                WHERE id=?
            ");

            $update->execute([
                password_hash($newPassword, PASSWORD_DEFAULT),
                $user['id']
            ]);

            $message = 'Password updated. You can now log in with your new credentials.';
        }
    }
}
?>

<section class="auth-form themed-card">
    <h1>Reset Password</h1>
    <p class="muted">Enter your account email and a new password. We will update it instantly so you can sign back in.</p>

    <?php if ($error): ?>
        <div class="alert danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($message): ?>
        <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo BASE_URL; ?>/public/reset_password.php">

        <label>Email
            <input type="email" name="email" required placeholder="you@example.com"
                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
        </label>

        <label class="password-field">New Password
            <div class="input-with-icon">
                <input type="password" name="new_password" required minlength="6">
                <button type="button" class="icon-button" data-toggle="password">👁</button>
            </div>
        </label>

        <label class="password-field">Confirm New Password
            <div class="input-with-icon">
                <input type="password" name="confirm_password" required minlength="6">
                <button type="button" class="icon-button" data-toggle="password">👁</button>
            </div>
        </label>

        <button class="btn full-width" type="submit">Update Password</button>
    </form>

    <p class="center-text">
        <a href="<?php echo BASE_URL; ?>/public/login.php">Back to login</a>
    </p>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
