<?php
require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-wrapper">
    <div class="auth-card">

        <h1>Forgot Password</h1>

        <form method="post" action="<?php echo BASE_URL; ?>/public/send_reset.php" class="auth-form">

            <label>Email
                <input type="email" name="email" required>
            </label>

            <button class="btn full" type="submit">Send Reset Link</button>

        </form>

        <p class="auth-links">
            <a href="login.php">Back to login</a>
        </p>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
