<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
requireAdmin();

$pdo = getPDO();

$statusFilter = $_GET['status'] ?? 'all';


// Handle approve / reject
if (isset($_GET['action'], $_GET['id'])) {
    $status = $_GET['action'] === 'approve' ? 'approved' : 'rejected';
    $stmt = $pdo->prepare('UPDATE events SET status=? WHERE id=?');
    $stmt->execute([$status, (int)$_GET['id']]);
}


// Status filter
$whereClause = '';
$params = [];

if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
    $whereClause = 'WHERE e.status = ?';
    $params[] = $statusFilter;
}


// Query events
$query = "SELECT e.*, u.name AS creator, COUNT(ep.id) AS participants
          FROM events e
          LEFT JOIN users u ON e.created_by = u.id
          LEFT JOIN event_participants ep ON ep.event_id = e.id
          $whereClause
          GROUP BY e.id
          ORDER BY e.created_at DESC";

$eventsStmt = $pdo->prepare($query);
$eventsStmt->execute($params);
$events = $eventsStmt->fetchAll();
?>

<section>
    <h1>Manage Events</h1>

    <form method="GET" class="grid two-cols" style="align-items:center;">
        <label>Status Filter
            <select name="status" onchange="this.form.submit()">
                <option value="all"      <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All</option>
                <option value="pending"  <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="approved" <?php echo $statusFilter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                <option value="rejected" <?php echo $statusFilter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
            </select>
        </label>

        <div class="full muted">
            Approve events to make them visible in the public map. Rejected ones stay hidden.
        </div>
    </form>


    <div class="table-responsive">
        <table>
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
                    <td><?php echo htmlspecialchars($e['title']); ?></td>
                    <td><?php echo htmlspecialchars($e['type']); ?></td>
                    <td><?php echo htmlspecialchars($e['city']); ?></td>
                    <td><?php echo htmlspecialchars($e['status']); ?></td>
                    <td><?php echo $e['capacity']; ?></td>
                    <td><?php echo (int)$e['participants']; ?></td>
                    <td><?php echo htmlspecialchars($e['creator']); ?></td>
                    <td>
                        <a class="badge" href="?action=approve&id=<?php echo $e['id']; ?>">Approve</a>
                        <a class="badge warning" href="?action=rejected&id=<?php echo $e['id']; ?>">Reject</a>

                        <!-- Codex version correctly used BASE_URL -->
                        <a class="badge" href="<?php echo BASE_URL; ?>/public/event_detail.php?id=<?php echo $e['id']; ?>">
                            View
                        </a>
                    </td>
                </tr>

                <?php
                    $participants = $pdo->prepare(
                        'SELECT u.name 
                         FROM event_participants ep
                         JOIN users u ON ep.user_id = u.id
                         WHERE ep.event_id = ?'
                    );
                    $participants->execute([$e['id']]);
                    $names = $participants->fetchAll();
                ?>

                <tr>
                    <td colspan="8" class="muted">
                        Participants:
                        <?php echo $names
                            ? htmlspecialchars(implode(', ', array_column($names, 'name')))
                            : 'None yet'; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
