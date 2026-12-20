<?php
// includes/header.php - shared top of every page.
// Before including this file, a page sets:  $pageTitle = "Courses";
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/auth.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$navItems = [
    "index.php"     => "Home",
    "courses.php"   => "Courses",
    "materials.php" => "Study Materials",
    "media.php"     => "Video & Audio",
    "news.php"      => "News",
    "add.php"       => "Add Resource"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? "Home") ?> | LearnHub</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="wrap header-inner">
    <a class="logo" href="index.php"><span class="logo-mark">L</span>LearnHub</a>

    <nav class="main-nav" aria-label="Main">
      <?php foreach ($navItems as $file => $label): ?>
        <a href="<?= e($file) ?>" class="<?= $currentPage === $file ? 'active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="header-actions">
      <?php if (isLoggedIn()): ?>
        <span class="user-chip">Hi, <?= e($_SESSION["user"]) ?></span>
        <a class="btn btn-ghost" href="logout.php">Log out</a>
      <?php else: ?>
        <a class="btn btn-primary" href="login.php">Log in</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="wrap-main">
<?php $flash = pullFlash(); ?>
<?php if ($flash !== ""): ?>
  <div class="wrap"><div class="flash" role="status"><?= e($flash) ?></div></div>
<?php endif; ?>
