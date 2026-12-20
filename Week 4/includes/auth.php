<?php
// includes/auth.php - demo login, CSRF protection and one-time messages (sessions).
// NOTE: still one demo user. Users are not stored in the database in this workshop.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Password is stored as a hash (never as plain text). Demo password: learnhub123
const DEMO_USERS = [
    "student" => '$2y$10$MB9iI1iAuGkquCtIYp2WG.TenrVfSmqrh/C9L8H04wnQ5sPRFbaY6'
];

function isLoggedIn() {
    return isset($_SESSION["user"]);
}

function checkLogin($username, $password) {
    return isset(DEMO_USERS[$username]) && password_verify($password, DEMO_USERS[$username]);
}

// Only allow redirects to our own pages (stops "open redirect" tricks).
function safeNextPage($page) {
    $allowed = ["index.php", "courses.php", "materials.php", "media.php", "news.php", "add.php"];
    return in_array($page, $allowed, true) ? $page : "index.php";
}

/** Pages that change data (add, edit, delete) call this first. */
function requireLogin($returnTo = "materials.php") {
    if (!isLoggedIn()) {
        header("Location: login.php?next=" . urlencode(safeNextPage($returnTo)));
        exit;
    }
}

/* ---------- CSRF: stops another website from submitting our forms ---------- */
function csrfToken() {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(16));
    }
    return $_SESSION["csrf"];
}

function csrfField() {
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrfValid() {
    return isset($_POST["csrf"], $_SESSION["csrf"]) && hash_equals($_SESSION["csrf"], $_POST["csrf"]);
}

/* ---------- One-time message shown after a redirect ("Resource added.") ---------- */
function setFlash($message) {
    $_SESSION["flash"] = $message;
}

function pullFlash() {
    $message = $_SESSION["flash"] ?? "";
    unset($_SESSION["flash"]);
    return $message;
}
