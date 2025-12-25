<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT id, title, city, date_time, status
    FROM events
    WHERE organizer_id = ?
    ORDER BY date_time DESC
");
$stmt->execute([$userId]);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Events</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "../includes/header.php"; ?>

<main class="container">

    <h1>My Events</h1>

    <?php if (!$events): ?>
        <p>You have not created any events yet.</p>
    <?php endif; ?>

    <?php foreach ($events as $event): ?>
        <div class="card">
            <h3><?= htmlspecialchars($event['title']) ?></h3>
            <p>
                <?= htmlspecialchars($event['city']) ?> ·
                <?= date("d M Y H:i", strtotime($event['date_time'])) ?>
            </p>
            <p>Status: <strong><?= htmlspecialchars($event['status']) ?></strong></p>

            <a href="edit_event.php?id=<?= $event['id'] ?>" class="btn">
                Edit Event
            </a>
        </div>
    <?php endforeach; ?>

</main>

<?php include "../includes/footer.php"; ?>

</body>
</html>
