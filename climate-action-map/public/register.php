<?php
$authPage = true;

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cities.php';

$pdo = getPDO();
$cities = getCityList();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    $city     = trim($_POST['city'] ?? '');
    $bio      = trim($_POST['bio'] ?? '');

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

<section class="auth-wrapper">
    <div class="auth-card">
        <h1>Sign Up</h1>

        <?php if ($error): ?>
            <div class="alert danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" onsubmit="return validateRegister();">

            <label>Name
                <input type="text" name="name" required>
            </label>

            <label>Email
                <input type="email" name="email" required>
            </label>

            <!-- Modern city dropdown (Google style) -->
		<label>City
    			<select name="city" required class="form-select">
        		<option value="">Select city…</option>
        			<?php foreach ($cities as $c): ?>
            				<option value="<?php echo htmlspecialchars($c); ?>" 
                				<?php echo ($user['city'] ?? '') === $c ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($c); ?>
           				 </option>
        			<?php endforeach; ?>
    			</select>
		</label>


            <label>Bio (optional)
                <textarea name="bio" rows="2"></textarea>
            </label>

            <label>Password
                <div class="input-with-icon">
                    <input type="password" name="password" required>
                    <button type="button" class="icon-button" data-toggle="password">👁</button>
                </div>
            </label>

            <label>Confirm Password
                <div class="input-with-icon">
                    <input type="password" name="confirm" required>
                    <button type="button" class="icon-button" data-toggle="password">👁</button>
                </div>
            </label>

            <button class="btn full" type="submit">Create Account</button>

        </form>

        <p class="center">Already registered? 
            <a href="<?php echo BASE_URL; ?>/public/login.php">Login</a>
        </p>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
