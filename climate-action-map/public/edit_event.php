<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin();

$pdo = getPDO();
$user = currentUser();
$userId = (int)$user['id'];

/* ============================
   EVENT ID
============================ */
$eventId = (int)($_GET['id'] ?? 0);
if (!$eventId) {
    die('Event ID missing');
}

/* ============================
   FETCH EVENT
============================ */
$stmt = $pdo->prepare("
    SELECT *
    FROM events
    WHERE id = ?
");
$stmt->execute([$eventId]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    die('Event not found');
}

/* ============================
   AUTHORIZATION
============================ */
/*
    Allow edit if:
    - Admin
    - OR event creator
*/
if (
    !isAdmin() &&
    (int)$event['created_by'] !== $userId
) {
    die('Unauthorized');
}

/* ============================
   FINISHED LOCK
============================ */
$isFinished =
    $event['finished_at'] !== null ||
    strtotime($event['date_time']) < time();

if ($isFinished) {
    die('Finished events cannot be edited');
}

/* ============================
   FORM SUBMIT
============================ */
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title   = trim($_POST['title'] ?? '');
    $city    = trim($_POST['city'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $date    = trim($_POST['date_time'] ?? '');

    if ($title === '' || $city === '' || $date === '') {
        $errors[] = 'Please fill all required fields.';
    }

    $eventDate = strtotime($date);
    if (!$eventDate || $eventDate <= time()) {
        $errors[] = 'Event date must be in the future.';
    }

    if (empty($errors)) {

        $update = $pdo->prepare("
            UPDATE events
            SET
                title = ?,
                city = ?,
                address = ?,
                date_time = ?,
                status = 'pending'
            WHERE id = ?
        ");

        $update->execute([
            $title,
            $city,
            $address,
            $date,
            $eventId
        ]);

        header("Location: organizer_dashboard.php"); 
        exit;
    }
}
?>

<section class="card">
    <h1>Edit Event</h1>

    <?php if ($errors): ?>
        <div class="alert error">
            <?php foreach ($errors as $e): ?>
                <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form-card">

        <label>Title</label>
        <input type="text" name="title"
               value="<?= htmlspecialchars($event['title']) ?>" required>

        <label>City</label>
        <input type="text" name="city"
               value="<?= htmlspecialchars($event['city']) ?>" required>

        <label>Address</label>
        <input type="text" name="address"
               value="<?= htmlspecialchars($event['address']) ?>">

        <label>Date & Time</label>
        <input type="datetime-local" name="date_time"
               value="<?= date('Y-m-d\TH:i', strtotime($event['date_time'])) ?>"
               required>
		<div class="edit-actions">
    <button type="submit" class="btn-primary">
        Save Changes
    </button>

    <a href="organizer_dashboard.php" class="btn-secondary">
        Cancel
    </a>
</div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


<style>
/* === Edit Event Buttons === */
.edit-actions {
    display: flex;
    gap: 14px;
    margin-top: 18px;
}

/* Save */
.btn-primary {
    padding: 10px 26px;
    background: linear-gradient(135deg, #41e3c2, #2edbb5);
    color: #001a14;
    font-weight: 600;
    border: none;
    border-radius: 14px;
    cursor: pointer;
    box-shadow: 0 8px 24px rgba(65,227,194,0.25);
    transition: 0.2s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 30px rgba(65,227,194,0.35);
}

/* Cancel */
.btn-secondary {
    padding: 10px 22px;
    color: #9fb5aa;
    border-radius: 14px;
    border: 1px solid rgba(166, 194, 182, 0.35);
    text-decoration: none;
    transition: 0.2s ease;
}

.btn-secondary:hover {
    color: #ffffff;
    border-color: #4df0cf;
    background: rgba(77,240,207,0.08);
}
</style>
