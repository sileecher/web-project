<?php
// Bu sayfa login/register gibi auth sayfası olduğunu belirtmek için kullanılıyor
$authPage = true;

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$pdo   = getPDO();
$error = '';
$email = '';

// Zaten giriş yapmış kullanıcıyı login sayfasından uzak tut
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/public/index.php');
    exit;
}

// CSRF token hazırlama (login formu için ayrı key)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['csrf_login_token'])) {
    $_SESSION['csrf_login_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_login_token'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1) CSRF kontrolü
    if (
        !isset($_POST['csrf_token'], $_SESSION['csrf_login_token']) ||
        !hash_equals($_SESSION['csrf_login_token'], $_POST['csrf_token'])
    ) {
        $error = 'Invalid or expired form submission. Please try again.';

        // Token’i yenile
        $_SESSION['csrf_login_token'] = bin2hex(random_bytes(32));
        $csrfToken = $_SESSION['csrf_login_token'];
    } else {

        // Tek kullanımlık olsun
        unset($_SESSION['csrf_login_token']);

        // 2) Girdi al ve basit doğrulama yap
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $error = 'Email and password are required.';
        } else {

            // 3) Kullanıcıyı tek seferde çek
            $user = fetchUserByEmail($email); // auth.php içinde prepared statement kullanıyor

            // Her durumda generic hata mesajı ver (user enumeration azaltmak için)
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = 'Invalid email or password.';
            } else {
                // 4) Giriş başarılı → session fixation önle
                if (session_status() === PHP_SESSION_ACTIVE) {
                    session_regenerate_id(true);
                }

                // Parola hash’ini session’da tutmaya gerek yok
                unset($user['password_hash']);

                $_SESSION['user'] = $user;

                // Başarılı login sonrası yönlendirme
                header('Location: ' . BASE_URL . '/public/index.php');
                exit;
            }
        }
    }
}
?>

<section class="auth-wrapper">
    <div class="auth-card">

        <h1>Login</h1>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <label>Email
                <input
                    type="email"
                    name="email"
                    required
                    value="<?= e($email) ?>"
                >
            </label>

            <label>Password
                <div class="input-with-icon">
                    <input type="password" name="password" required>
                    <button type="button" class="icon-button" data-toggle="password">👁</button>
                </div>
            </label>

            <button class="btn full" type="submit">Login</button>

            <p class="auth-links">
                <a href="<?= BASE_URL ?>/public/forgot_password.php">Forgot password?</a>
            </p>

        </form>

        <p class="center auth-links">
            Don't have an account?
            <a href="<?= BASE_URL ?>/public/register.php">Sign up</a>
        </p>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
