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
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $bio  = trim($_POST['bio'] ?? '');

    // Avatar upload (size & mime checks)
    if (!empty($_FILES['avatar']['name'])) {

        $file = $_FILES['avatar'];

        if ($file['error'] === 0) {

            if ($file['size'] > 2 * 1024 * 1024) {
                $error = 'Max file size is 2MB.';
            } else {
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png'];

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = finfo_file($finfo, $file['tmp_name']) ?: '';
                finfo_close($finfo);

                $allowedMimes = ['image/jpeg','image/png'];

                if (in_array($ext, $allowed) && in_array($mime, $allowedMimes)) {

                    $newName = 'avatar_' . $user['id'] . '_' . time() . '.' . $ext;
                    $path = __DIR__ . '/../uploads/avatars/' . $newName;

                    move_uploaded_file($file['tmp_name'], $path);

                    // DB update
                    $stmt = $pdo->prepare("UPDATE users SET avatar_url=? WHERE id=?");
                    $stmt->execute([BASE_URL . '/uploads/avatars/' . $newName, $user['id']]);

                    // Session update
                    $_SESSION['user']['avatar_url'] = BASE_URL . '/uploads/avatars/' . $newName;

                } else {
                    $error = 'Only JPG and PNG images are allowed.';
                }
            }
        }
    }

    if ($name) {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET name=?, city=?, bio=?, updated_at=NOW() 
            WHERE id=?
        ");
        $stmt->execute([$name, $city, $bio, $user['id']]);

        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['city'] = $city;
        $_SESSION['user']['bio']  = $bio;

        $message = 'Profile updated.';
    }
}
?>

<section class="auth-form">
    <h1>Edit Profile</h1>

    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Avatar</label>
        <?php
            $rawAvatar = $user['avatar_url'] ?? '';
            if (!$rawAvatar || strpos($rawAvatar, 'assets/img/default-avatar.png') !== false) {
                $avatar = BASE_URL . '/uploads/avatars/default.jpg';
            } else {
                $avatar = $rawAvatar;
            }
        ?>
        <div class="avatar-upload">
            <img src="<?= htmlspecialchars($avatar) ?>" class="avatar-preview" alt="profile avatar">
            <label class="btn secondary">
                Choose file
                <input type="file" name="avatar" class="file-input-hidden" accept="image/*">
            </label>
        </div>

        <label>Name
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
        </label>

        <label>City
            <input type="text" name="city" list="city-list" value="<?= htmlspecialchars($user['city']) ?>">
            <datalist id="city-list">
                <?php foreach ($cities as $c): ?>
                    <option value="<?= htmlspecialchars($c) ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </label>

        <label>Bio
            <textarea name="bio" rows="3"><?= htmlspecialchars($user['bio']) ?></textarea>
        </label>

        <button class="btn" type="submit">Save</button>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>