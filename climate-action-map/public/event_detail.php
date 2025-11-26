<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();
$eventId = (int)($_GET['id'] ?? 0);

/* -------------------------------------------------------
   FETCH EVENT
------------------------------------------------------- */
$stmt = $pdo->prepare("
    SELECT e.*, u.name AS organizer, (e.capacity - COUNT(ep.id)) AS remaining
    FROM events e
    LEFT JOIN users u ON e.created_by = u.id
    LEFT JOIN event_participants ep ON e.id = ep.event_id
    WHERE e.id=?
    GROUP BY e.id
");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    echo '<p>Event not found.</p>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

/* -------------------------------------------------------
   PARTICIPANTS
------------------------------------------------------- */
$participants = $pdo->prepare("
    SELECT u.name 
    FROM event_participants ep 
    JOIN users u ON ep.user_id = u.id 
    WHERE ep.event_id=?
");
$participants->execute([$eventId]);
$participantList = $participants->fetchAll();

/* -------------------------------------------------------
   COMMENTS
------------------------------------------------------- */
$comments = $pdo->prepare("
    SELECT c.*, u.name 
    FROM comments c 
    JOIN users u ON c.user_id=u.id 
    WHERE c.event_id=? AND c.is_deleted=0 
    ORDER BY c.created_at DESC
");
$comments->execute([$eventId]);
$commentList = $comments->fetchAll();

/* -------------------------------------------------------
   CHECK JOIN STATUS
------------------------------------------------------- */
$alreadyJoined = false;

if (isLoggedIn()) {
    $check = $pdo->prepare("
        SELECT id 
        FROM event_participants 
        WHERE event_id=? AND user_id=?
    ");
    $check->execute([$eventId, currentUser()['id']]);
    $alreadyJoined = (bool) $check->fetch();
}

$flash = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';
?>

<section>
    <h1><?php echo htmlspecialchars($event['title']); ?></h1>

    <p class="muted">
        <?php echo htmlspecialchars($event['type']); ?> •
        <?php echo htmlspecialchars($event['city']); ?> •
        <?php echo date('M d, Y H:i', strtotime($event['date_time'])); ?>
    </p>

    <div class="grid two-cols">
        <div>
            <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>

            <p><strong>Address:</strong> <?php echo htmlspecialchars($event['address']); ?></p>
            <p><strong>Organizer:</strong> <?php echo htmlspecialchars($event['organizer']); ?></p>
            <p><strong>Remaining slots:</strong> <?php echo max(0, (int)$event['remaining']); ?> / <?php echo $event['capacity']; ?></p>

            <?php if ($event['status'] !== 'approved'): ?>
                <div class="badge warning">Pending approval</div>
            <?php endif; ?>
        </div>

        <!-- participation card -->
        <div class="card">
            <h3>Participate</h3>

            <?php if ($flash): ?>
                <div class="alert success"><?php echo htmlspecialchars($flash); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!isLoggedIn()): ?>
                <p>Please <a href="<?php echo BASE_URL; ?>/public/login.php">login</a> to join.</p>

            <?php elseif ($event['status'] !== 'approved'): ?>
                <p>This event is awaiting admin review.</p>

            <?php elseif ($alreadyJoined): ?>
                <p>You have already joined this event.</p>

            <?php elseif ($event['remaining'] <= 0): ?>
                <div class="badge danger">This event is full.</div>

            <?php else: ?>
                <form method="POST" action="<?php echo BASE_URL; ?>/public/join_event.php">
                    <input type="hidden" name="event_id" value="<?php echo $eventId; ?>">
                    <button class="btn" type="submit">Join Event</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>


<!-- PARTICIPANTS -->
<section>
    <h2>Participants (<?php echo count($participantList); ?>)</h2>

    <ul class="chips">
        <?php foreach ($participantList as $p): ?>
            <li><?php echo htmlspecialchars($p['name']); ?></li>
        <?php endforeach; ?>

        <?php if (empty($participantList)): ?>
            <li>No participants yet.</li>
        <?php endif; ?>
    </ul>
</section>


<!-- COMMENTS -->
<section>
    <h2>Comments</h2>

    <?php if (isLoggedIn()): ?>
        <form method="POST" action="<?php echo BASE_URL; ?>/public/event_detail.php?id=<?php echo $eventId; ?>">
            <textarea name="content" rows="3" required maxlength="500" placeholder="Share your thoughts"></textarea>
            <button class="btn" type="submit">Post Comment</button>
        </form>
    <?php else: ?>
        <p>Please login to comment.</p>
    <?php endif; ?>

    <div class="comments">
        <?php foreach ($commentList as $c): ?>
            <div class="comment">
                <div class="comment-meta">
                    By <?php echo htmlspecialchars($c['name']); ?>
                    on <?php echo date('M d, Y H:i', strtotime($c['created_at'])); ?>
                </div>
                <p><?php echo nl2br(htmlspecialchars($c['content'])); ?></p>
            </div>
        <?php endforeach; ?>

        <?php if (empty($commentList)): ?>
            <p>No comments yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php
/* -------------------------------------------------------
   HANDLE COMMENT SUBMIT
------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {

    $content = trim($_POST['content'] ?? '');

    if ($content) {
        $stmt = $pdo->prepare("
            INSERT INTO comments (event_id, user_id, content, created_at, is_deleted)
            VALUES (?,?,?,?,0)
        ");
        $stmt->execute([
            $eventId,
            currentUser()['id'],
            $content,
            date('Y-m-d H:i:s')
        ]);
    }

    header('Location: ' . BASE_URL . '/public/event_detail.php?id=' . $eventId);
    exit;
}
?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
