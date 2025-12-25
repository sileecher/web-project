<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

if (!isset($_GET['id'])) {
    die("Event ID missing");
}

$eventId = (int)$_GET['id'];

/* Event'i çek */
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    die("Event not found");
}

/* Organizer kontrolü */
if ($event['organizer_id'] != $_SESSION['user_id']) {
    die("Access denied");
}

/* Form submit */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = $_POST['title'];
    $city    = $_POST['city'];
    $address = $_POST['address'];
    $date    = $_POST['date_time'];

    $update = $pdo->prepare("
        UPDATE events
        SET title = ?, city = ?, address = ?, date_time = ?
        WHERE id = ?
    ");

    $update->execute([
        $title,
        $city,
        $address,
        $date,
        $eventId
    ]);

    header("Location: my_events.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Event</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "../includes/header.php"; ?>

<main class="container">

    <h1>Edit Event</h1>

    <form method="post" class="form-card">

        <label>Title</label>
        <input type="text" name="title"
               value="<?= htmlspecialchars($event['title']) ?>" required>

        <label>City</label>
        <input type="text" name="city"
               value="<?= htmlspecialchars($event['city']) ?>" required>

        <label>Address</label>
        <input type="text" name="address"
               value="<?= htmlspecialchars($event['address']) ?>" required>

        <label>Date & Time</label>
        <input type="datetime-local" name="date_time"
               value="<?= date('Y-m-d\TH:i', strtotime($event['date_time'])) ?>" required>

        <button type="submit" class="btn-primary">
            Save Changes
        </button>

        <a href="my_events.php" class="btn-secondary">
            Cancel
        </a>

    </form>

</main>

<?php include "../includes/footer.php"; ?>

</body>
</html>
