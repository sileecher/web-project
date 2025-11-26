<?php
require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-form">
    <h1>Reset Password</h1>
    <p class="muted">Enter the email associated with your account and we'll send reset guidance. For classroom demos, share this with the instructor to trigger a manual reset.</p>
    <form method="POST" action="mailto:admin@example.com">
        <label>Email
            <input type="email" name="email" required placeholder="you@example.com">
        </label>
        <button class="btn full-width" type="submit">Request Reset</button>
    </form>
    <p class="center-text"><a href="<?php echo BASE_URL; ?>/public/login.php">Back to login</a></p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
