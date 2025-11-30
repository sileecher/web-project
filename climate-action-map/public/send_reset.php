<?php
file_put_contents(__DIR__ . "/post_arrived.txt", date("H:i:s") . " POST ARRIVED\n", FILE_APPEND);


require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';

// PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

$pdo = getPDO();
$email = $_POST['email'] ?? '';

$stmt = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {

    // === TOKEN OLUŞTUR ===
    $rawToken = bin2hex(random_bytes(32));
    $hash = hash("sha256", $rawToken);
    $expires = date("Y-m-d H:i:s", time() + 3600);

    $pdo->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE id=?")
        ->execute([$hash, $expires, $user['id']]);

    // === RESET LİNKİ ===
    $resetLink = BASE_URL . "/public/reset_password.php?token=" . $rawToken;

    // === PHPMailer ===
    $mail = new PHPMailer(true);

    try {

        // 📌 SMTP DEBUG AKTİF (LOG dosyasına yazıyor)
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = function($msg) {
            file_put_contents(__DIR__ . '/../smtp_debug_log.txt',
                $msg . PHP_EOL,
                FILE_APPEND
            );
        };

        // SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'unabdulhamid17849@gmail.com';
        $mail->Password   = 'dndtvhdqyzfuoqf'; // ← BOŞLUKSUZ ŞEKLİ
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // MAIL BİLGİLERİ
        $mail->setFrom('unabdulhamid17849@gmail.com', 'Climate Action Map');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Reset Your Password';
        $mail->Body    = "
            <h2>Password Reset</h2>
            <p>Click the link below to reset your password:</p>
            <a href='$resetLink'>$resetLink</a>
        ";

        $mail->send();

    } catch (Exception $e) {

        // PHPMailer error log
        file_put_contents(
            __DIR__ . '/../mail_error_log.txt',
            "MAIL ERROR: " . $mail->ErrorInfo . PHP_EOL,
            FILE_APPEND
        );
    }
}

// Her durumda aynı mesaj
echo "If this email exists, a reset link was sent.";
