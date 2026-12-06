<?php
require_once 'functions.php';

// Each course is its own array. "category" is an array too, so we can
// filter by Level and add up Length (in weeks).
$featuredCourses = [
    [
        "title" => "Web Design",
        "description" => "Learn HTML and CSS.",
        "image" => "https://picsum.photos/id/1/300/200.jpg",
        "alt" => "Laptop on a desk for learning to code",
        "category" => ["Subject" => "Technology", "Level" => "Beginner", "Length" => 6]
    ],
    [
        "title" => "English",
        "description" => "Improve reading and writing.",
        "image" => "https://picsum.photos/id/24/300/200.jpg",
        "alt" => "Open book for reading and study",
        "category" => ["Subject" => "Language", "Level" => "Beginner", "Length" => 4]
    ],
    [
        "title" => "Mathematics",
        "description" => "Algebra and geometry basics.",
        "image" => "https://picsum.photos/id/20/300/200.jpg",
        "alt" => "Notebook and pen for taking notes",
        "category" => ["Subject" => "Science", "Level" => "Intermediate", "Length" => 8]
    ],
    [
        "title" => "PHP Fundamentals",
        "description" => "Arrays, loops and functions in PHP.",
        "image" => "https://picsum.photos/id/0/300/200.jpg",
        "alt" => "Laptop and coffee on a work desk",
        "category" => ["Subject" => "Technology", "Level" => "Intermediate", "Length" => 5]
    ],
    [
        "title" => "Study Skills",
        "description" => "Plan your time and take better notes.",
        "image" => "https://picsum.photos/id/60/300/200.jpg",
        "alt" => "Bright workspace set up for studying",
        "category" => ["Subject" => "Skills", "Level" => "Beginner", "Length" => 1]
    ]
];

// Data prepared with the functions from functions.php
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnHub - Student Learning Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>LearnHub</h1>
    <p>Learn something new every day</p>
  </header>

  <nav>
    <a href="#courses">Courses</a>
    <a href="#beginner">Beginner Courses</a>
    <a href="#materials">Study Materials</a>
    <a href="#media">Video and Audio</a>
    <a href="#news">News</a>
  </nav>

  <div class="container">

    <main>

      <section id="courses">
        <h2>Courses</h2>
        <p>Choose a subject and start learning.</p>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="course">
              <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>">
              <h3><?= e($course["title"]) ?></h3>
              <p><?= e($course["description"]) ?></p>
              <p class="meta">
                <span class="badge"><?= e($course["category"]["Subject"]) ?></span>
                <span class="badge level"><?= e($course["category"]["Level"]) ?></span>
                <span class="duration"><?= e(formatDuration($course["category"]["Length"])) ?></span>
              </p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <p>New to a subject? Start with these.</p>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="course">
              <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>">
              <h3><?= e($course["title"]) ?></h3>
              <p><?= e($course["description"]) ?></p>
              <p class="meta">
                <span class="badge"><?= e($course["category"]["Subject"]) ?></span>
                <span class="badge level"><?= e($course["category"]["Level"]) ?></span>
                <span class="duration"><?= e(formatDuration($course["category"]["Length"])) ?></span>
              </p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="materials">
        <h2>Study Materials</h2>
        <ul>
          <li><a href="#">Math formula sheet</a></li>
          <li><a href="#">Science notes</a></li>
          <li><a href="#">Essay writing guide</a></li>
        </ul>
        <figure>
          <img src="https://picsum.photos/id/180/500/250.jpg" alt="Students studying at a table">
          <figcaption>Study in groups to learn faster.</figcaption>
        </figure>
      </section>

      <section id="media">
        <h2>Video and Audio</h2>

        <div class="media-item">
          <h3>Video Lesson: Web Design Basics</h3>
          <p>A 1-minute introduction to HTML, CSS, Flexbox, Grid and responsive design.</p>
          <video controls preload="metadata" width="640" poster="media/video-poster.jpg">
            <source src="media/web-design-lesson.mp4" type="video/mp4">
            Your browser does not support video.
          </video>
        </div>

        <div class="media-item">
          <h3>Audio Lesson: 5 Study Skills That Work</h3>
          <p>Listen on the go to learn how to study smarter.</p>
          <audio controls preload="metadata">
            <source src="media/study-skills-lesson.mp3" type="audio/mpeg">
            Your browser does not support audio.
          </audio>
          <details>
            <summary>Read the transcript</summary>
            <ol>
              <li>Set a small goal for every session.</li>
              <li>Study in short blocks: about 30 minutes, then a 5 minute break.</li>
              <li>Practise recalling: close your notes and explain the topic from memory.</li>
              <li>Study in groups to understand ideas better.</li>
              <li>Sleep well, because your brain stores what you learned while you rest.</li>
            </ol>
          </details>
        </div>
      </section>

    </main>

    <aside>
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#beginner">Beginner Courses</a></li>
        <li><a href="#materials">Materials</a></li>
        <li><a href="https://www.khanacademy.org">Khan Academy</a></li>
      </ul>

      <h3>Course at a glance</h3>
      <ul class="glance">
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= e($summary) ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="total">Total study time: <?= e(formatDuration($totalWeeks)) ?></p>

      <h3>Study Tip</h3>
      <p>Take a short break every 30 minutes.</p>
    </aside>

    <section id="news">
      <h2>News</h2>
      <p>New science lessons are added this week.</p>
    </section>

  </div>

  <footer>
    <p>&copy; 2026 LearnHub. Contact: hello@learnhub.com</p>
  </footer>

</body>
</html>
