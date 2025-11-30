<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
requireAdmin();
$pdo = getPDO();

if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $stmt = $pdo->prepare("UPDATE users SET status = IF(status='active','inactive','active') WHERE id=?");
    $stmt->execute([$id]);
}

$users = $pdo->query('SELECT id, name, email, role, city, status, created_at FROM users ORDER BY created_at DESC')->fetchAll();
?>

<section>
    <h1>Users</h1>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>City</th>
                    <th>Status</th>
                    <th>Joined Events</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($users as $u): ?>
                <?php
                    $count = $pdo->prepare('SELECT COUNT(*) FROM event_participants WHERE user_id=?');
                    $count->execute([$u['id']]);
                ?>

                <tr>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['role']) ?></td>
                    <td><?= htmlspecialchars($u['city']) ?></td>
                    <td><?= htmlspecialchars($u['status']) ?></td>
                    <td><?= $count->fetchColumn() ?></td>

                    <td>
                        <a class="btn blue" href="?toggle=<?= $u['id'] ?>">Toggle Active</a>
                    </td>
                </tr>

            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
