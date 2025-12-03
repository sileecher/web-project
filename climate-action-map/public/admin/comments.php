<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
requireAdmin();
$pdo = getPDO();

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('UPDATE comments SET is_deleted=1 WHERE id=?');
    $stmt->execute([(int)$_GET['delete']]);
}

$comments = $pdo->query("
    SELECT c.id, c.content, c.created_at,
           u.name AS user_name,
           e.title AS event_title
    FROM comments c
    JOIN users u ON c.user_id=u.id
    JOIN events e ON c.event_id=e.id
    WHERE c.is_deleted=0
    ORDER BY c.created_at DESC
")->fetchAll();
?>

<section>
    <h1>Moderate Comments</h1>

    <div class="table-responsive">
        <table class="admin-table">
    <thead>
        <tr>
            <th>User</th>
            <th>Event</th>
            <th>Content</th>
            <th>Posted</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($comments as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['user_name']) ?></td>
            <td><?= htmlspecialchars($c['event_title']) ?></td>
            <td><?= htmlspecialchars($c['content']) ?></td>
            <td><?= htmlspecialchars($c['created_at']) ?></td>
            <td>
    		<a class="btn red"
       		href="comments.php?delete=<?= $c['id'] ?>"
       		onclick="return confirm('Delete this comment?');">
        		Remove
    		</a>
	    </td>

        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
