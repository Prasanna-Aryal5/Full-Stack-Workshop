<?php
// login.php - demo login form (see includes/auth.php)
require_once 'includes/auth.php';

$next = safeNextPage($_GET["next"] ?? $_POST["next"] ?? "index.php");

// Already logged in? Go straight to the page.
if (isLoggedIn()) {
    header("Location: " . $next);
    exit;
}

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Please enter your username and password.";
    } elseif (checkLogin($username, $password)) {
        session_regenerate_id(true);          // new session ID after login (safer)
        $_SESSION["user"] = $username;
        header("Location: " . $next);
        exit;
    } else {
        $error = "Wrong username or password.";
    }
}

$pageTitle = "Log in";
include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card">
    <h1>Welcome back</h1>
    <p class="muted">Log in to download study materials.</p>

    <?php if ($error !== ""): ?>
      <div class="alert" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
      <input type="hidden" name="next" value="<?= e($next) ?>">

      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="current-password" required>

      <button type="submit" class="btn btn-primary btn-block">Log in</button>
    </form>

    <p class="demo-hint">Demo account: <code>student</code> / <code>learnhub123</code></p>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
