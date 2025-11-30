<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getPDO();

/* ============================================================
   1) LOAD EVENT
============================================================ */
$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT e.*, 
           u.name AS organizer_name,
           (e.capacity - COUNT(ep.id)) AS remaining
    FROM events e
    JOIN users u ON u.id = e.created_by
    LEFT JOIN event_participants ep ON ep.event_id = e.id
    WHERE e.id = ?
    GROUP BY e.id
");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event || $event['status'] !== 'approved') {
    echo "<h2>Event not found.</h2>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$userId = current_user_id();
$errors = [];
$messages = [];

/* ============================================================
   2) COMMENT HANDLER (MUST BE FIRST)
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {

    if (!$userId) {
        $errors[] = "You must be logged in to comment.";
    } else {
        $content = trim($_POST['comment_content']);
        if ($content === "") {
            $errors[] = "Comment cannot be empty.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO comments (event_id, user_id, content, created_at)
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$eventId, $userId, $content]);

            header("Location: event_detail.php?id={$eventId}#comments");
            exit;
        }
    }
}

/* ============================================================
   3) CHECK JOIN STATUS
============================================================ */
$isJoined = false;
$userAnswer = null;

$check = $pdo->prepare("
    SELECT answer
    FROM event_participants
    WHERE event_id = ? AND user_id = ?
");
$check->execute([$eventId, $userId]);
$row = $check->fetch();

if ($row) {
    $isJoined = true;
    $userAnswer = $row['answer'];
}

/* ============================================================
   4) JOIN EVENT HANDLER
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['join'])) {

    if (!$userId) {
        $errors[] = "You must be logged in.";
    } elseif ($isJoined) {
        $messages[] = "You already joined this event.";
    } elseif ($event['remaining'] <= 0) {
        $errors[] = "No remaining slots.";
    } else {

        $answer = trim($_POST['answer'] ?? '');

        $stmt = $pdo->prepare("
            INSERT INTO event_participants (event_id, user_id, answer, joined_at)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$eventId, $userId, $answer]);

        $messages[] = "You joined successfully!";
        $isJoined = true;
        $userAnswer = $answer;
        $event['remaining']--;
    }
}


/* ============================================================
   4b) LEAVE EVENT HANDLER
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['leave'])) {

    if (!$userId) {
        $errors[] = "You must be logged in.";
    } elseif (!$isJoined) {
        $messages[] = "You are not joined to this event.";
    } else {

        $stmt = $pdo->prepare("
            DELETE FROM event_participants
            WHERE event_id = ? AND user_id = ?
            LIMIT 1
        ");
        $stmt->execute([$eventId, $userId]);

        $messages[] = "You left the event.";
        $isJoined = false;
        $userAnswer = null;
        $event['remaining']++;
    }
}

/* ============================================================
   5) FEEDBACK HANDLER
============================================================ */
$feedbackRow = null;
$feedbackFlash = "";
$eventHasFinished = false;

if ($userId && $isJoined) {

    $eventTimestamp = strtotime($event['date_time']);
    $nowTimestamp   = time();
    $eventHasFinished = ($eventTimestamp < $nowTimestamp);

    if ($eventHasFinished) {

        // Load existing feedback
        $stmtFb = $pdo->prepare("
            SELECT *
            FROM event_feedback
            WHERE event_id = ? AND user_id = ?
        ");
        $stmtFb->execute([$eventId, $userId]);
        $feedbackRow = $stmtFb->fetch();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {

            if ($feedbackRow) {
                $feedbackFlash = "You already submitted feedback.";
            } else {

                $rating = (int)$_POST['rating'];
                $fbText = trim($_POST['feedback_text']);

                if ($rating < 1 || $rating > 5) {
                    $errors[] = "Rating must be between 1 and 5.";
                } else {
                    $insertFb = $pdo->prepare("
                        INSERT INTO event_feedback (event_id, user_id, rating, feedback)
                        VALUES (?, ?, ?, ?)
                    ");
                    $insertFb->execute([$eventId, $userId, $rating, $fbText]);

                    $feedbackFlash = "Thank you for your feedback!";
                    $feedbackRow = [
                        'rating' => $rating,
                        'feedback' => $fbText,
                        'created_at' => date("Y-m-d H:i:s"),
                    ];
                }
            }
        }
    }
}

/* ============================================================
   6) PARTICIPANTS
============================================================ */
$participantsStmt = $pdo->prepare("
    SELECT u.name, u.avatar_url, u.bio, ep.answer
    FROM event_participants ep
    JOIN users u ON u.id = ep.user_id
    WHERE ep.event_id = ?
    ORDER BY ep.joined_at ASC
");
$participantsStmt->execute([$eventId]);
$participants = $participantsStmt->fetchAll();

/* ============================================================
   7) COMMENTS
============================================================ */
$commentsStmt = $pdo->prepare("
    SELECT c.*, u.name
    FROM comments c
    JOIN users u ON u.id = c.user_id
    WHERE c.event_id = ? AND c.is_deleted = 0
    ORDER BY c.created_at ASC
");
$commentsStmt->execute([$eventId]);
$comments = $commentsStmt->fetchAll();

/* ============================================================
   8) WEATHER & AIR QUALITY
============================================================ */
$weather = null;
$aqValue = null;

$lat = $event['latitude'];
$lng = $event['longitude'];

if ($lat && $lng) {
    $json = @file_get_contents("https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lng}&current_weather=true");
    $weather = $json ? json_decode($json, true) : null;

    $aqJson = @file_get_contents("https://api.openaq.org/v2/latest?coordinates={$lat},{$lng}&radius=5000");
    $aqData = $aqJson ? json_decode($aqJson, true) : null;

    if ($aqData && !empty($aqData['results'][0]['measurements'][0])) {
        $aqValue = $aqData['results'][0]['measurements'][0];
    }
}
?>

<main class="page">

<!-- ============================================================
     EVENT HEADER
============================================================ -->
<section class="event-header card">
    <h1><?= htmlspecialchars($event['title']) ?></h1>

    <p>
        <?= htmlspecialchars($event['type']) ?> •
        <?= htmlspecialchars($event['city']) ?> •
        <?= date('M d, Y H:i', strtotime($event['date_time'])) ?>
    </p>

    <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>

    <p><strong>Address:</strong> <?= htmlspecialchars($event['address']) ?></p>
    <p><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer_name']) ?></p>
    <p><strong>Remaining slots:</strong> <?= (int)$event['remaining'] ?></p>
</section>


<!-- ============================================================
     PARTICIPATION
============================================================ -->
<section class="event-participate card">
    <h2>Participate</h2>

    <?php if ($errors): ?>
        <div class="alert error">
            <?php foreach ($errors as $e): ?>
                <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($messages): ?>
        <div class="alert success">
            <?php foreach ($messages as $m): ?>
                <p><?= htmlspecialchars($m) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!$userId): ?>
        <p>Please <a class="login-inline" href="login.php">login</a> to join.</p>

    <?php elseif ($isJoined): ?>
        <p>You already joined this event.</p>

        <?php if ($userAnswer): ?>
            <h3>Your Note</h3>
            <p><?= nl2br(htmlspecialchars($userAnswer)) ?></p>
        <?php endif; ?>

        <form method="POST" style="margin-top: 10px;">
            <button class="btn" name="leave">Leave Event</button>
        </form>

    <?php elseif ($event['remaining'] <= 0): ?>
        <p>No remaining slots.</p>

    <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label><strong>Optional Note</strong></label>
                <textarea name="answer" rows="4"></textarea>
            </div>
            <button class="btn" name="join">Join Event</button>
        </form>
    <?php endif; ?>
</section>


<!-- ============================================================
     PARTICIPANTS
============================================================ -->
<section class="card">
    <h2>Participants</h2>

    <div class="participants-grid">
    <?php foreach ($participants as $p): ?>
    <div class="participant-card">
        <div class="participant-card-inner">

            <!-- FRONT -->
            <div class="participant-card-face participant-card-front">

                <img class="avatar" src="<?= htmlspecialchars($avatar) ?>" alt="profile">

                <div class="info">
                    <strong><?= htmlspecialchars($p['name']) ?></strong>

                    <?php if (!empty($p['answer'])): ?>
                        <p class="bio"><?= htmlspecialchars($p['answer']) ?></p>
                    <?php endif; ?>
                </div>

            </div>

            <!-- BACK -->
            <div class="participant-card-face participant-card-back">
                <div class="participant-card-back-inner">
                    <h4>About this participant</h4>
                    <p>
                        <?= $p['bio']
                            ? nl2br(htmlspecialchars($p['bio']))
                            : 'No bio provided yet.' ?>
                    </p>
                </div>
            </div>

        </div>
    </div>
<?php endforeach; ?>

    <?php if (empty($participants)): ?>
        <p>No participants yet.</p>
    <?php endif; ?>
    </div>
</section>


<!-- ============================================================
     FEEDBACK
============================================================ -->
<section class="card feedback-section" id="feedback">
    <h2>Event Feedback</h2>

    <?php if (!$userId): ?>
        <p>Please <a class="login-inline" href="login.php">login</a> to leave feedback.</p>

    <?php elseif (!$isJoined): ?>
        <p>You must join before giving feedback.</p>

    <?php elseif (!$eventHasFinished): ?>
        <p>Feedback opens after the event ends.</p>

    <?php else: ?>

        <?php if ($feedbackFlash): ?>
            <div class="alert success"><p><?= htmlspecialchars($feedbackFlash) ?></p></div>
        <?php endif; ?>

        <?php if ($feedbackRow): ?>
            <div class="feedback-summary">
                <p><strong>Your rating:</strong> <?= $feedbackRow['rating'] ?>/5</p>

                <?php if ($feedbackRow['feedback']): ?>
                    <p><strong>Your note:</strong></p>
                    <p><?= nl2br(htmlspecialchars($feedbackRow['feedback'])) ?></p>
                <?php endif; ?>

                <p class="feedback-meta">Submitted: <?= $feedbackRow['created_at'] ?></p>
            </div>

        <?php else: ?>
            <form method="POST" class="feedback-form">
                <div class="form-group">
                    <label><strong>Your Rating</strong></label>
                    <select name="rating" required>
                        <option value="">Select rating</option>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?= $i ?>"><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Optional Feedback</label>
                    <textarea name="feedback_text" rows="3"></textarea>
                </div>

                <button class="btn" type="submit" name="submit_feedback">Submit</button>
            </form>
        <?php endif; ?>

    <?php endif; ?>
</section>


<!-- ============================================================
     COMMENTS
============================================================ -->
<section class="card comments-section" id="comments">
    <h2>Comments</h2>

    <?php if (empty($comments)): ?>
        <p>No comments yet.</p>

    <?php else: ?>
        <div class="comments-list">
            <?php foreach ($comments as $c): ?>
                <div class="comment-item">
                    <div class="comment-meta">
                        <strong><?= htmlspecialchars($c['name']) ?></strong>
                        <span><?= htmlspecialchars(date("M d, Y H:i", strtotime($c['created_at']))) ?></span>
                    </div>
                    <p class="comment-body"><?= nl2br(htmlspecialchars($c['content'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($userId): ?>
        <form method="POST" class="comment-form">
            <div class="form-group">
                <label><strong>Add Comment</strong></label>
                <textarea name="comment_content" rows="3" required></textarea>
            </div>
            <button class="btn" type="submit" name="add_comment">Post Comment</button>
        </form>
    <?php else: ?>
        <p>Please <a class="login-inline" href="login.php">login</a> to comment.</p>
    <?php endif; ?>
</section>


<!-- ============================================================
     WEATHER & AIR QUALITY
============================================================ -->

<?php if ($weather && isset($weather['current_weather'])): ?>
<div class="card weather-card">
    <h3>Weather</h3>
    <p><strong>Temp:</strong> <?= $weather['current_weather']['temperature'] ?> °C</p>
    <p><strong>Wind:</strong> <?= $weather['current_weather']['windspeed'] ?> km/h</p>
</div>
<?php endif; ?>

<?php if ($aqValue): ?>
<div class="card air-card">
    <h3>Air Quality</h3>
    <p><strong><?= htmlspecialchars($aqValue['parameter']) ?>:</strong>
       <?= htmlspecialchars($aqValue['value']) . " " . htmlspecialchars($aqValue['unit']) ?></p>
</div>
<?php endif; ?>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.participant-card').forEach(card => {
        card.addEventListener('click', () => card.classList.toggle('is-flipped'));
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
