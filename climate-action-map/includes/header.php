<?php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
</head>
<body>
<header class="site-header">
    <div class="logo">🌱 <?php echo APP_NAME; ?></div>
    <nav>
        <a href="/public/index.php">Home</a>
        <a href="/public/events.php">Events</a>
        <?php if (isLoggedIn()): ?>
            <a href="/public/dashboard.php">Dashboard</a>
            <?php if (isAdmin()): ?><a href="/public/admin/index.php">Admin</a><?php endif; ?>
            <a href="/public/logout.php">Logout (<?php echo htmlspecialchars(currentUser()['name']); ?>)</a>
        <?php else: ?>
            <a href="/public/login.php">Login</a>
            <a href="/public/register.php" class="btn">Sign up</a>
        <?php endif; ?>
    </nav>
</header>
<main class="content">
