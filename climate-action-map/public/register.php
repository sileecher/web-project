<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cities.php';

$pdo = getPDO();
$cities = getCityList();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $city = trim($_POST['city'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    if (!$name || !$email || !$password || !$confirm) {
        $error = 'Please fill all required fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'Email already registered';
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO users 
                (name, email, password_hash, city, bio, role, status, created_at, updated_at)
                VALUES (?,?,?,?,?,'user','active',NOW(),NOW())
            ");
            $stmt->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                $city,
                $bio
            ]);

            $success = 'Registration successful. You can now login.';
        }
    }
}
?>
<section class="auth-form">
    <h1>Sign Up</h1>

    <?php if ($error): ?>
        <div class="alert danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo BASE_URL; ?>/public/register.php" onsubmit="return validateRegister();">

        <label>Name
            <input type="text" name="name" required>
        </label>

        <label>Email
            <input type="email" name="email" required>
        </label>

        <label>City
            <input type="text" name="city" list="city-list" placeholder="Start typing your city">
            <datalist id="city-list">
                <?php foreach ($cities as $c): ?>
                    <option value="<?php echo htmlspecialchars($c); ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </label>

        <label>Bio <span class="muted">(optional)</span>
            <textarea name="bio" rows="2"></textarea>
        </label>

        <label class="password-field">Password
            <div class="input-with-icon">
                <input type="password" name="password" required minlength="6">
                <button type="button" class="icon-button" data-toggle="password">👁</button>
            </div>
        </label>

        <label class="password-field">Confirm Password
            <div class="input-with-icon">
                <input type="password" name="confirm" required minlength="6">
                <button type="button" class="icon-button" data-toggle="password">👁</button>
            </div>
        </label>

        <button class="btn full-width" type="submit">Create Account</button>
    </form>

    <p class="center-text">
        Already registered? 
        <a href="<?php echo BASE_URL; ?>/public/login.php">Login</a>
    </p>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
