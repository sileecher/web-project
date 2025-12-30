<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/db.php';

requireAdmin();
$pdo = getPDO();

/* ============================
   FILTERS
============================ */
$statusFilter = $_GET['status'] ?? 'all';
$search       = trim($_GET['search'] ?? '');

/* ============================
   ACTIONS
============================ */
if (isset($_GET['approve'])) {
    $pdo->prepare("UPDATE events SET status='approved' WHERE id=?")
        ->execute([(int)$_GET['approve']]);
    header("Location: events.php");
    exit;
}

if (isset($_GET['reject'])) {
    $pdo->prepare("UPDATE events SET status='rejected' WHERE id=?")
        ->execute([(int)$_GET['reject']]);
    header("Location: events.php");
    exit;
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM events WHERE id=?")
        ->execute([(int)$_GET['delete']]);
    header("Location: events.php");
    exit;
}

/* FORCE FINISH */
if (isset($_GET['force_finish'])) {
    $pdo->prepare("
        UPDATE events
        SET finished_at = NOW(),
            impact_locked = 1
        WHERE id = ?
    ")->execute([(int)$_GET['force_finish']]);

    header("Location: events.php");
    exit;
}

/* ============================
   QUERY BUILD
============================ */
$whereParts = [];
$params = [];

/* status filter */
if (in_array($statusFilter, ['pending','approved','rejected'], true)) {
    $whereParts[] = "e.status = ?";
    $params[] = $statusFilter;
}

/* search filter */
if ($search !== '') {
    $whereParts[] = "e.title LIKE ?";
    $params[] = "%$search%";
}

$where = '';
if ($whereParts) {
    $where = 'WHERE ' . implode(' AND ', $whereParts);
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
LEFT JOIN users u ON u.id = e.created_by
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

    <!-- FILTER + SEARCH -->
    <form method="GET" class="grid two-cols" style="align-items:end; margin-bottom:20px;">

        <label>
            Status
            <select name="status" onchange="this.form.submit()">
                <option value="all" <?= $statusFilter==='all' ? 'selected' : '' ?>>All</option>
                <option value="pending" <?= $statusFilter==='pending' ? 'selected' : '' ?>>Pending</option>
                <option value="approved" <?= $statusFilter==='approved' ? 'selected' : '' ?>>Approved</option>
                <option value="rejected" <?= $statusFilter==='rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </label>

        <label>
            Search Event
            <div style="display:flex; gap:8px;">
                <input
                    type="text"
                    name="search"
                    placeholder="Event title..."
                    value="<?= htmlspecialchars($search) ?>"
                >
                <button type="submit" class="search-btn">Search</button>
            </div>
        </label>

    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <tr>
                <th>Title</th>
                <th>City</th>
                <th>Status</th>
                <th>Date</th>
                <th>Capacity</th>
                <th>Participants</th>
                <th>Created By</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($events as $e): ?>
                <?php
                    $isFinished =
                        !empty($e['finished_at']) ||
                        strtotime($e['date_time']) < time();
                ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($e['title']) ?>
                        <?php if ($isFinished): ?>
                            <span class="badge finished">Finished</span>
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($e['city']) ?></td>
                    <td><?= htmlspecialchars($e['status']) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($e['date_time'])) ?></td>
                    <td><?= (int)$e['capacity'] ?></td>
                    <td><?= (int)$e['participants'] ?></td>
                    <td><?= htmlspecialchars($e['creator']) ?></td>

                    <td class="action-cell">
                        <div class="dropdown">
                            <button class="dropdown-btn">⋮</button>
                            <div class="dropdown-menu">

                                <?php if ($e['status'] === 'pending'): ?>
                                    <a href="?approve=<?= $e['id'] ?>">Approve</a>
                                    <a href="?reject=<?= $e['id'] ?>" class="danger">Reject</a>
                                <?php endif; ?>

                                <a href="<?= BASE_URL ?>/public/event_detail.php?id=<?= $e['id'] ?>">View</a>

                                <?php if (!$isFinished): ?>
                                    <a href="?force_finish=<?= $e['id'] ?>" class="danger"
                                       onclick="return confirm('Force finish this event?')">
                                        Force Finish
                                    </a>
                                <?php endif; ?>

                                <a href="?delete=<?= $e['id'] ?>" class="danger"
                                   onclick="return confirm('Delete this event?')">
                                    Delete
                                </a>

                            </div>
                        </div>
                    </td>
                </tr>

                <!-- PARTICIPANTS -->
                <tr>
                    <td colspan="8" class="muted">
                        <strong>Participants & Answers</strong><br>

                        <?php
                        $q = $pdo->prepare("
                            SELECT u.name, ep.answer
                            FROM event_participants ep
                            JOIN users u ON u.id = ep.user_id
                            WHERE ep.event_id = ?
                            ORDER BY ep.joined_at ASC
                        ");
                        $q->execute([$e['id']]);
                        $rows = $q->fetchAll();

                        if (!$rows) {
                            echo "<em>No participants yet.</em>";
                        } else {
                            foreach ($rows as $r) {
                                echo "<div><strong>"
                                    . htmlspecialchars($r['name'])
                                    . ":</strong> "
                                    . ($r['answer']
                                        ? nl2br(htmlspecialchars($r['answer']))
                                        : "<em>No answer</em>")
                                    . "</div>";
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
