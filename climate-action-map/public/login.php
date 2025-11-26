<?php
$authPage = true; // (main branch'ten gelen flag)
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

<section class="auth-wrapper">
    <div class="auth-card">

        <h1>Login</h1>

        <?php if ($error): ?>
            <div class="alert danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_URL; ?>/public/login.php" onsubmit="return validateLogin();">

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

            <p><a href="<?php echo BASE_URL; ?>/public/reset_password.php">Forgot password?</a></p>

        </form>

        <p class="center">
            No account?
            <a href="<?php echo BASE_URL; ?>/public/register.php">Sign up</a>
        </p>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
