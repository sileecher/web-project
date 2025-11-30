<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/db.php';
requireAdmin();

$pdo = getPDO();

/* ============================
   STATUS FILTER
============================ */
$statusFilter = $_GET['status'] ?? 'all';

/* ============================
   ACTIONS (APPROVE / REJECT / DELETE)
============================ */
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $pdo->prepare("UPDATE events SET status='approved' WHERE id=?")->execute([$id]);
    header("Location: " . BASE_URL . "/public/admin/events.php");
    exit;
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $pdo->prepare("UPDATE events SET status='rejected' WHERE id=?")->execute([$id]);
    header("Location: " . BASE_URL . "/public/admin/events.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM events WHERE id=?")->execute([$id]);
    header("Location: " . BASE_URL . "/public/admin/events.php");
    exit;
}

/* ============================
   FILTER BUILD
============================ */
$where = "";
$params = [];

if (in_array($statusFilter, ['pending','approved','rejected'], true)) {
    $where = "WHERE e.status = ?";
    $params[] = $statusFilter;
}

/* ============================
   FETCH EVENTS
============================ */
$sql = "
SELECT 
    e.*, 
    u.name AS creator,
    COUNT(ep.id) AS participants
FROM events e
LEFT JOIN users u ON e.created_by = u.id
LEFT JOIN event_participants ep ON ep.event_id = e.id
$where
GROUP BY e.id
ORDER BY e.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();
?>

<main class="page">
    <h1>Manage Events</h1>

    <!-- FILTER -->
    <form method="GET" class="grid two-cols" style="align-items:center; margin-bottom:20px;">
        <label>Status Filter
            <select name="status" onchange="this.form.submit()">
                <option value="all"      <?= $statusFilter==='all' ? 'selected' : '' ?>>All</option>
                <option value="pending"  <?= $statusFilter==='pending' ? 'selected' : '' ?>>Pending</option>
                <option value="approved" <?= $statusFilter==='approved' ? 'selected' : '' ?>>Approved</option>
                <option value="rejected" <?= $statusFilter==='rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </label>

        <div class="full muted">
            Approve events to make them visible in the public map.
        </div>
    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <tr>
                <th>Title</th>
                <th>Type</th>
                <th>City</th>
                <th>Status</th>
                <th>Capacity</th>
                <th>Participants</th>
                <th>Created By</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($events as $e): ?>
            <tr>
                <td><?= htmlspecialchars($e['title']) ?></td>
                <td><?= htmlspecialchars($e['type']) ?></td>
                <td><?= htmlspecialchars($e['city']) ?></td>
                <td><?= htmlspecialchars($e['status']) ?></td>
                <td><?= (int)$e['capacity'] ?></td>
                <td><?= (int)$e['participants'] ?></td>
                <td><?= htmlspecialchars($e['creator']) ?></td>

<td class="action-cell">

    <div class="dropdown">
        <button class="dropdown-btn">⋮</button>

        <div class="dropdown-menu">

            <?php if ($e['status'] === 'pending'): ?>
                <a href="?approve=<?= $e['id'] ?>">Approve</a>
                <a class="danger" href="?reject=<?= $e['id'] ?>">Reject</a>
            <?php endif; ?>

            <a href="<?= BASE_URL ?>/public/event_detail.php?id=<?= $e['id'] ?>">View</a>
            <a href="<?= BASE_URL ?>/public/admin/answers.php?event_id=<?= $e['id'] ?>">Answers</a>
            <a href="<?= BASE_URL ?>/public/admin/event_feedback.php?event_id=<?= $e['id'] ?>">Feedback</a>
            <a class="danger" href="?delete=<?= $e['id'] ?>" onclick="return confirm('Delete this event?');">Delete</a>

        </div>
    </div>

</td>

            </tr>

            <!-- PARTICIPANTS -->
            <tr>
                <td colspan="8" class="muted">
                    <strong>Participants & Answers:</strong><br>

                    <?php
                    $q = $pdo->prepare("
                        SELECT u.name, ep.answer
                        FROM event_participants ep
                        JOIN users u ON u.id=ep.user_id
                        WHERE ep.event_id=?
                        ORDER BY ep.joined_at ASC
                    ");
                    $q->execute([$e['id']]);
                    $rows = $q->fetchAll();

                    if (!$rows) {
                        echo "None yet";
                    } else {
                        foreach ($rows as $r) {
                            echo '<div><strong>'
                                 . htmlspecialchars($r['name'])
                                 . ':</strong> '
                                 . ($r['answer'] ? nl2br(htmlspecialchars($r['answer'])) : "<em>No answer</em>")
                                 . '</div>';
                        }
                    }
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
