<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
requireAdmin();

$pdo = getPDO();

$pendingEvents = $pdo->query("SELECT COUNT(*) AS c FROM events WHERE status='pending'")->fetch()['c'];
$users         = $pdo->query("SELECT COUNT(*) AS c FROM users")->fetch()['c'];
$comments      = $pdo->query("SELECT COUNT(*) AS c FROM comments WHERE is_deleted=0")->fetch()['c'];
?>

<section>
    <h1>Admin Dashboard</h1>

    <div class="grid three-cols">

        <div class="card">
            <h3>Users</h3>
            <p><?php echo $users; ?></p>
            <a href="<?php echo BASE_URL; ?>/public/admin/users.php">Manage Users</a>
        </div>

        <div class="card">
            <h3>Pending Events</h3>
            <p><?php echo $pendingEvents; ?></p>
            <a href="<?php echo BASE_URL; ?>/public/admin/events.php">Review Events</a>
        </div>

        <div class="card">
            <h3>Comments</h3>
            <p><?php echo $comments; ?></p>
            <a href="<?php echo BASE_URL; ?>/public/admin/comments.php">Moderate</a>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
