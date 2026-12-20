<?php
// includes/course-card.php - one course card. Used inside a foreach loop,
// so the $course variable (one database row) already exists here.
// Keys come from the AS aliases in getCourses(): title, description, image, alt, subject, level, length.
?>
<article class="card course-card">
  <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>" loading="lazy">
  <div class="card-body">
    <div class="meta">
      <span class="badge"><?= e($course["subject"]) ?></span>
      <span class="badge level level-<?= e(strtolower($course["level"])) ?>"><?= e($course["level"]) ?></span>
    </div>
    <h3><?= e($course["title"]) ?></h3>
    <p><?= e($course["description"]) ?></p>
    <p class="duration">&#9201; <?= e(formatDuration($course["length"])) ?></p>
  </div>
</article>
