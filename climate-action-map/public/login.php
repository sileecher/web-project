<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (login($email, $password)) {
        header('Location: /public/dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials or inactive account.';
    }
}
?>
<section class="auth-form">
    <h1>Login</h1>
    <?php if ($error): ?><div class="alert danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST" onsubmit="return validateLogin();">
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button class="btn" type="submit">Login</button>
    </form>
    <p>No account? <a href="/public/register.php">Sign up</a></p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
