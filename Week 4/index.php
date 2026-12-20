<?php
$pageTitle = "Home";
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require_once 'data.php';                      // news items (no table yet)
include 'includes/header.php';

// Numbers for the stats strip: one query, four sub-counts (Week 3 aggregates)
$stmt = $pdo->prepare(
    'SELECT (SELECT COUNT(*) FROM Wp_Course)                                          AS courses,
            (SELECT COALESCE(SUM(LengthWeeks), 0) FROM Wp_Course)                      AS weeks,
            (SELECT COUNT(*) FROM Wp_Resource)                                         AS resources,
            (SELECT COUNT(*) FROM Wp_Resource WHERE ResourceType IN (\'Video\', \'Audio\')) AS media'
);
$stmt->execute();
$stats = $stmt->fetch();

// The first 3 courses, straight from the database
$topCourses = getCourses($pdo, null, '', 3);
$latestNews = array_slice($news, 0, 2);
?>

<section class="hero">
  <div class="wrap hero-inner">
    <div class="hero-text">
      <span class="eyebrow">Student learning platform</span>
      <h1>Learn something new <span class="hl">every day</span></h1>
      <p class="lead">Pick a course, read the study materials, watch short video lessons and listen to audio lessons, all in one place.</p>
      <div class="hero-actions">
        <a class="btn btn-accent btn-lg" href="courses.php">Browse courses</a>
        <?php if (!isLoggedIn()): ?>
          <a class="btn btn-outline btn-lg" href="login.php">Log in</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="hero-art" aria-hidden="true">
      <div class="art-card art-1"><strong>Web Design</strong><span>6 weeks &middot; Beginner</span></div>
      <div class="art-card art-2"><strong>English</strong><span>4 weeks &middot; Beginner</span></div>
      <div class="art-card art-3"><strong>Mathematics</strong><span>8 weeks &middot; Intermediate</span></div>
    </div>
  </div>
</section>

<div class="wrap">

  <section class="stats">
    <div class="stat"><strong><?= e($stats['courses']) ?></strong><span>Courses</span></div>
    <div class="stat"><strong><?= e($stats['weeks']) ?></strong><span>Weeks of learning</span></div>
    <div class="stat"><strong><?= e($stats['resources']) ?></strong><span>Study resources</span></div>
    <div class="stat"><strong><?= e($stats['media']) ?></strong><span>Video &amp; audio lessons</span></div>
  </section>

  <section class="block">
    <div class="block-head">
      <div>
        <h2>Popular courses</h2>
        <p class="muted">Choose a subject and start learning.</p>
      </div>
      <a class="link-arrow" href="courses.php">View all courses &rarr;</a>
    </div>
    <div class="grid grid-3">
      <?php if (!$topCourses): ?>
        <p>No records found.</p>
      <?php endif; ?>
      <?php foreach ($topCourses as $course): ?>
        <?php include 'includes/course-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="block">
    <h2>Everything you need to study</h2>
    <div class="grid grid-3">
      <a class="tile" href="materials.php">
        <span class="tile-icon">&#128196;</span>
        <h3>Study Materials</h3>
        <p>Formula sheets, notes and guides to download.</p>
      </a>
      <a class="tile" href="media.php">
        <span class="tile-icon">&#127909;</span>
        <h3>Video &amp; Audio</h3>
        <p>Short lessons you can watch or listen to.</p>
      </a>
      <a class="tile" href="news.php">
        <span class="tile-icon">&#128240;</span>
        <h3>News</h3>
        <p>See what is new on LearnHub this week.</p>
      </a>
    </div>
  </section>

  <section class="block">
    <div class="block-head">
      <h2>Latest news</h2>
      <a class="link-arrow" href="news.php">All news &rarr;</a>
    </div>
    <div class="grid grid-2">
      <?php foreach ($latestNews as $item): ?>
        <article class="card news-card">
          <div class="card-body">
            <time datetime="<?= e($item["date"]) ?>"><?= e(date("j M Y", strtotime($item["date"]))) ?></time>
            <h3><?= e($item["title"]) ?></h3>
            <p><?= e($item["text"]) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

</div>

<?php include 'includes/footer.php'; ?>
