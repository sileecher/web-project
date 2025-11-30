<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$email = trim($_POST["email"] ?? '');

if ($email === '') {
    exit("Email is required.");
}

$pdo = getPDO();

$q = $pdo->prepare("SELECT id FROM users WHERE email=? AND status='active'");
$q->execute([$email]);

$user = $q->fetch();
if (!$user) {
    // Güvenlik için her zaman aynı mesaj
    exit("If this email exists, a reset link has been generated.");
}

$rawToken = bin2hex(random_bytes(32));   // raw token
$hash = hash('sha256', $rawToken);       // only hash stored

$update = $pdo->prepare("UPDATE users 
                         SET reset_token=?, reset_expires=DATE_ADD(NOW(), INTERVAL 1 HOUR)
                         WHERE email=?");
$update->execute([$hash, $email]);

$link = BASE_URL . "/public/reset_password.php?token=" . $rawToken;

// Üretim ortamında burada mail() gönderilir.
// Demo ortamında sadece log dosyasına yazıyoruz:
file_put_contents(__DIR__ . '/../reset_log.txt', $link . PHP_EOL, FILE_APPEND);

// Her durumda aynı mesaj döndürülür (email enumeration yok)
exit("If this email exists, a reset link has been generated.");
