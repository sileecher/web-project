<?php
require_once __DIR__ . '/db.php';

session_start();

/* --------------------------------------
   GET CURRENT USER (full user array)
-------------------------------------- */
function currentUser() {
    return $_SESSION['user'] ?? null;
}

/* --------------------------------------
   GET ONLY USER ID
-------------------------------------- */
function current_user_id() {
    return $_SESSION['user']['id'] ?? null;
}

/* --------------------------------------
   CHECK LOGIN
-------------------------------------- */
function isLoggedIn(): bool {
    return isset($_SESSION['user']);
}
/* --------------------------------------
      CHECK LOGIN(ACTIVE/DEACTIVE)
-------------------------------------- */
function requireActiveUser() {
  if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
  }

  if ($_SESSION['user']['status'] !== 'active') {
    session_destroy();
    header("Location: login.php?error=inactive");
    exit;
  }
}


/* --------------------------------------
   ADMIN CHECK
-------------------------------------- */
function isAdmin(): bool {
    return isLoggedIn() && ($_SESSION['user']['role'] === 'admin');
}

/* --------------------------------------
   REQUIRE LOGIN (redirect)
-------------------------------------- */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/public/login.php?msg=Please+login');
        exit;
    }
}

/* --------------------------------------
   REQUIRE ADMIN (redirect)
-------------------------------------- */
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . '/public/login.php?msg=Admin+access+required');
        exit;
    }
}

/* --------------------------------------
   FIND USER BY EMAIL
-------------------------------------- */
function fetchUserByEmail(string $email) {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND status = "active"');
    $stmt->execute([$email]);
    return $stmt->fetch();
}

/* --------------------------------------
   LOGIN
-------------------------------------- */
function login(string $email, string $password): bool {
    $user = fetchUserByEmail($email);
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

/* --------------------------------------
   LOGOUT
-------------------------------------- */
function logout() {
    session_unset();
    session_destroy();
}
?>
