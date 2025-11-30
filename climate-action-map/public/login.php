<?php
$authPage = true;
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
        $error = 'Invalid credentials.';
    }
}
?>

<section class="auth-wrapper">
    <div class="auth-card">

        <h1>Login</h1>

        <?php if ($error): ?>
            <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">

            <label>Email
                <input type="email" name="email" required>
            </label>

            <label>Password
                <div class="input-with-icon">
                    <input type="password" name="password" required>
                    <button type="button" class="icon-button" data-toggle="password">👁</button>
                </div>
            </label>

            <button class="btn full" type="submit">Login</button>

            <p class="auth-links">
                <a href="<?php echo BASE_URL; ?>/public/reset_password.php">Forgot password?</a>
            </p>

        </form>

        <p class="center auth-links">
            Don't have an account?
            <a href="<?php echo BASE_URL; ?>/public/register.php">Sign up</a>
        </p>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
