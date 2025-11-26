<?php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>

    <!-- Modern Fonts (shared both branches) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Correct CSS (both versions same path) -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">

    <!-- Leaflet (both branches included this) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
</head>
<body>

<!-- Codex'in "falling leaves" konteyneri -->
<div class="leaf-layer" id="leaf-layer"></div>

<header class="site-header">
    <a class="logo" href="<?php echo BASE_URL; ?>/public/index.php">🌱 <?php echo APP_NAME; ?></a>

    <nav class="nav-links">
        <a href="<?php echo BASE_URL; ?>/public/index.php">Home</a>
        <a href="<?php echo BASE_URL; ?>/public/events.php">Events</a>

        <?php if (isLoggedIn()): ?>
            <a href="<?php echo BASE_URL; ?>/public/dashboard.php">Dashboard</a>

            <?php if (isAdmin()): ?>
                <a href="<?php echo BASE_URL; ?>/public/admin/index.php">Admin</a>
            <?php endif; ?>

            <a class="pill" href="<?php echo BASE_URL; ?>/public/logout.php">
                Logout (<?php echo htmlspecialchars(currentUser()['name']); ?>)
            </a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>/public/login.php">Login</a>
            <a href="<?php echo BASE_URL; ?>/public/register.php" class="btn">Sign up</a>
        <?php endif; ?>
    </nav>
</header>

<!-- main branch’in page-container sarmalayıcısı -->
<div class="page-container">

<main class="content">
