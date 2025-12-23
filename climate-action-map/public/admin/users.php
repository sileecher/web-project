<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
requireAdmin();
$pdo = getPDO();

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
                    <th class="actions-col">Actions</th>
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
			<td class="actions-col">
    				<form method="post" action="toggle_user.php" style="display:inline">
        			<input type="hidden" name="user_id" value="<?= $u['id'] ?>">
        				<button class="btn blue" type="submit">
            					<?= $u['status'] === 'active' ? 'Deactivate' : 'Activate' ?>
        				</button>
    				</form>
			</td>

                </tr>

            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
