<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cities.php';

requireLogin();

$pdo = getPDO();
$user = currentUser();
$cities = getCityList();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $bio  = trim($_POST['bio'] ?? '');

    if ($name) {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET name=?, city=?, bio=?, updated_at=NOW() 
            WHERE id=?
        ");
        $stmt->execute([$name, $city, $bio, $user['id']]);

        // Update session
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['city'] = $city;
        $_SESSION['user']['bio']  = $bio;

        $message = 'Profile updated';
    }
}
?>
<section class="auth-form">
    <h1>Edit Profile</h1>

    <?php if ($message): ?>
        <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Name
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        </label>

        <label>City
            <input type="text" name="city" list="city-list" value="<?php echo htmlspecialchars($user['city']); ?>">
            <datalist id="city-list">
                <?php foreach ($cities as $c): ?>
                    <option value="<?php echo htmlspecialchars($c); ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </label>

        <label>Bio
            <textarea name="bio" rows="3"><?php echo htmlspecialchars($user['bio']); ?></textarea>
        </label>

        <button class="btn" type="submit">Save</button>

    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
