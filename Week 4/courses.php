<?php
$pageTitle = "Courses";
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
include 'includes/header.php';

// Filter and search come from the address bar, e.g. courses.php?level=Beginner&q=web
$levels = getUsedLevels($pdo);                         // filter buttons come from the database
$level  = $_GET["level"] ?? "";
if (!in_array($level, $levels, true)) {
    $level = "";                                        // unknown value: show all
}
$q = mb_substr(trim($_GET["q"] ?? ""), 0, 50);

// The filtering happens in SQL (WHERE), not with array_filter()
$shownCourses = getCourses($pdo, $level, $q);
$totalWeeks   = array_sum(array_column($shownCourses, "length"));

function courseLink($level, $q) {
    $query = http_build_query(array_filter(["level" => $level, "q" => $q], fn($v) => $v !== ""));
    return "courses.php" . ($query !== "" ? "?" . $query : "");
}
?>

<div class="page-head">
  <div class="wrap">
    <h1>Courses</h1>
    <p>Choose a subject and start learning.</p>
  </div>
</div>

<div class="wrap">

  <div class="toolbar">
    <div class="filters" role="group" aria-label="Filter by level">
      <a class="pill <?= $level === '' ? 'active' : '' ?>" href="<?= e(courseLink('', $q)) ?>">All</a>
      <?php foreach ($levels as $lvl): ?>
        <a class="pill <?= $level === $lvl ? 'active' : '' ?>" href="<?= e(courseLink($lvl, $q)) ?>"><?= e($lvl) ?></a>
      <?php endforeach; ?>
    </div>

    <form method="get" class="search" action="courses.php">
      <?php if ($level !== ""): ?><input type="hidden" name="level" value="<?= e($level) ?>"><?php endif; ?>
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search courses" aria-label="Search courses" maxlength="50">
      <button type="submit" class="btn btn-primary">Search</button>
    </form>
  </div>

  <div class="layout-side">
    <section>
      <?php if (!$shownCourses): ?>
        <p class="empty">No records found.</p>
      <?php endif; ?>
      <div class="grid grid-2">
        <?php foreach ($shownCourses as $course): ?>
          <?php include 'includes/course-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>

    <aside class="panel">
      <h3>Course at a glance</h3>
      <ul class="plain-list">
        <?php foreach ($shownCourses as $course): ?>
          <li><?= e($course["title"]) ?> (<?= e(formatDuration($course["length"])) ?>)</li>
        <?php endforeach; ?>
      </ul>
      <p class="total">Total study time: <?= e(formatDuration($totalWeeks)) ?></p>
      <h3>Study tip</h3>
      <p class="muted">Take a short break every 30 minutes.</p>
    </aside>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
