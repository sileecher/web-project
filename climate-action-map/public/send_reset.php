<?php
// test için
file_put_contents(__DIR__ . "/WHICH_FILE.txt", __FILE__ . PHP_EOL);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';


$pdo = getPDO();
$email = trim($_POST['email'] ?? '');

$stmt = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {

    $rawToken = bin2hex(random_bytes(32));
    $hash = hash("sha256", $rawToken);
    $expires = date("Y-m-d H:i:s", time() + 3600);

    $pdo->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE id=?")
        ->execute([$hash, $expires, $user['id']]);

    // Mail için log taklidi olduğu için başına localhost eklenmeli
    $host = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'];

    $resetLink = $host . BASE_URL . "/public/reset_password.php?token=" . $rawToken;

    file_put_contents(
        __DIR__ . "/reset_log.txt",
        date("Y-m-d H:i:s") . " | Reset link: " . $resetLink . PHP_EOL,
        FILE_APPEND
    );
}

echo "Reset link sent to the given mail";
