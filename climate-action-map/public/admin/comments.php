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
$comments = $pdo->query('SELECT c.id, c.content, c.created_at, u.name AS user_name, e.title AS event_title FROM comments c JOIN users u ON c.user_id=u.id JOIN events e ON c.event_id=e.id WHERE c.is_deleted=0 ORDER BY c.created_at DESC')->fetchAll();
?>
<section>
    <h1>Moderate Comments</h1>
    <table>
        <tr><th>User</th><th>Event</th><th>Content</th><th>Posted</th><th>Actions</th></tr>
        <?php foreach ($comments as $c): ?>
            <tr>
                <td><?php echo htmlspecialchars($c['user_name']); ?></td>
                <td><?php echo htmlspecialchars($c['event_title']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($c['content'])); ?></td>
                <td><?php echo $c['created_at']; ?></td>
                <td><a class="badge danger" href="?delete=<?php echo $c['id']; ?>">Remove</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
