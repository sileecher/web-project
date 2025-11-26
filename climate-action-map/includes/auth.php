<?php
require_once __DIR__ . '/db.php';

session_start();

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool {
    return isset($_SESSION['user']);
}

function isAdmin(): bool {
    return isLoggedIn() && ($_SESSION['user']['role'] === 'admin');
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/public/login.php?msg=Please+login');
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . '/public/login.php?msg=Admin+access+required');
        exit;
    }
}

function fetchUserByEmail(string $email) {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND status = "active"');
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function login(string $email, string $password): bool {
    $user = fetchUserByEmail($email);
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

function logout() {
    session_unset();
    session_destroy();
}
?>
