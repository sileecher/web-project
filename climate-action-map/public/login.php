<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (login($email, $password)) {
        header('Location: ' . BASE_URL . '/public/dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials or inactive account.';
    }
}
?>
<section class="auth-form">
    <h1>Login</h1>

    <?php if ($error): ?>
        <div class="alert danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo BASE_URL; ?>/public/login.php" onsubmit="return validateLogin();">

        <label>Email
            <input type="email" name="email" required>
        </label>

        <label class="password-field">Password
            <div class="input-with-icon">
                <input type="password" name="password" required>
                <button type="button" class="icon-button" data-toggle="password">👁</button>
            </div>
        </label>

        <div class="form-actions">
            <button class="btn" type="submit">Login</button>
            <a class="link" href="<?php echo BASE_URL; ?>/public/reset_password.php">Forgot password?</a>
        </div>

    </form>

    <p>No account? <a href="<?php echo BASE_URL; ?>/public/register.php">Sign up</a></p>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
