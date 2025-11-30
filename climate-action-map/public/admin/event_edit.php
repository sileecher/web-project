<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
$pdo = getPDO();

$id = (int)$_GET['id'];
$event = $pdo->prepare("SELECT * FROM events WHERE id=?");
$event->execute([$id]);
$event = $event->fetch();

if (!$event) {
    die("Event not found");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("UPDATE events SET title=?, city=?, type=?, description=?, capacity=?, date_time=? WHERE id=?");

    $stmt->execute([
        $_POST['title'],
        $_POST['city'],
        $_POST['type'],
        $_POST['description'],
        $_POST['capacity'],
        $_POST['date_time'],
        $id
    ]);

    header("Location: events.php");
    exit;
}
?>

<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<h1>Edit Event</h1>

<form method="POST">
<label>Title <input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>"></label>
<label>City <input type="text" name="city" value="<?= htmlspecialchars($event['city']) ?>"></label>
<label>Type <input type="text" name="type" value="<?= htmlspecialchars($event['type']) ?>"></label>
<label>Capacity <input type="number" name="capacity" value="<?= $event['capacity'] ?>"></label>
<label>Date <input type="datetime-local" name="date_time" value="<?= str_replace(" ", "T", $event['date_time']) ?>"></label>
<label>Description <textarea name="description"><?= htmlspecialchars($event['description']) ?></textarea></label>

<button class="btn green">Save</button>
</form>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
