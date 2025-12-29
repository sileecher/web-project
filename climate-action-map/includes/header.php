<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
$user = isLoggedIn() ? currentUser() : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css?v=10">

    <script>
        const BASE_URL = "<?= BASE_URL ?>";
    </script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css" />
    <script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
</head>

<body>
<header class="site-header">

    <a class="logo" href="<?= BASE_URL ?>/public/index.php">
        <?= APP_NAME ?>
    </a>

    <nav class="nav-links">
        <a href="<?= BASE_URL ?>/public/index.php">Home</a>
        <a href="<?= BASE_URL ?>/public/events.php">Events</a>
        <a href="<?= BASE_URL ?>/public/create_event.php">Create Event</a>

        <?php if (isAdmin()): ?>
            <a href="<?= BASE_URL ?>/public/admin/index.php">Admin</a>
        <?php endif; ?>

        <?php if (isLoggedIn()): ?>
            <?php
                $u = currentUser();
                $rawAvatar = $u['avatar_url'] ?? '';

                if (!$rawAvatar || strpos($rawAvatar, 'assets/img/default-avatar.png') !== false) {
                    $avatar = BASE_URL . '/uploads/avatars/default.jpg';
                } elseif (strpos($rawAvatar, 'http://') === 0 || strpos($rawAvatar, 'https://') === 0) {
                    $avatar = $rawAvatar;
                } elseif (strpos($rawAvatar, BASE_URL) === 0) {
                    $avatar = $rawAvatar;
                } elseif ($rawAvatar[0] === '/') {
                    $avatar = BASE_URL . $rawAvatar;
                } else {
                    $avatar = BASE_URL . '/uploads/avatars/' . $rawAvatar;
                }
            ?>

		<?php if ($user): ?>
    				<a href="<?= BASE_URL ?>/public/organizer_dashboard.php">My Events</a>
		<?php endif; ?>

            <a href="<?= BASE_URL ?>/public/profile_edit.php" class="profile-avatar">
                <img src="<?= htmlspecialchars($avatar) ?>" class="avatar-small" alt="avatar">
            </a>

            <a href="<?= BASE_URL ?>/public/logout.php" class="pill">
                Logout (<?= htmlspecialchars($u['name']) ?>)
            </a>

        <?php else: ?>

            <a href="<?= BASE_URL ?>/public/login.php">Login</a>
            <a href="<?= BASE_URL ?>/public/register.php" class="btn">Sign up</a>

        <?php endif; ?>
    </nav>

</header>

<div class="page-container">
<main class="content">
