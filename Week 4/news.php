<?php
$pageTitle = "News";
require_once 'data.php';
include 'includes/header.php';
?>

<div class="page-head">
  <div class="wrap">
    <h1>News</h1>
    <p>What is new on LearnHub.</p>
  </div>
</div>

<div class="wrap narrow">
  <?php foreach ($news as $item): ?>
    <article class="card news-card news-wide">
      <div class="card-body">
        <time datetime="<?= e($item["date"]) ?>"><?= e(date("j F Y", strtotime($item["date"]))) ?></time>
        <h3><?= e($item["title"]) ?></h3>
        <p><?= e($item["text"]) ?></p>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
