<?php
$pageTitle = "Video & Audio";
include 'includes/header.php';
?>

<div class="page-head">
  <div class="wrap">
    <h1>Video &amp; Audio</h1>
    <p>Short lessons you can watch or listen to.</p>
  </div>
</div>

<div class="wrap">
  <div class="grid grid-2 media-grid">

    <article class="card media-card">
      <video controls preload="metadata" poster="media/video-poster.jpg">
        <source src="media/web-design-lesson.mp4" type="video/mp4">
        Your browser does not support video.
      </video>
      <div class="card-body">
        <div class="meta"><span class="badge">Video</span><span class="badge level">1 minute</span></div>
        <h3>Web Design Basics</h3>
        <p>An introduction to HTML, CSS, Flexbox, Grid and responsive design.</p>
      </div>
    </article>

    <article class="card media-card">
      <div class="audio-art" aria-hidden="true">&#127911;</div>
      <div class="card-body">
        <div class="meta"><span class="badge">Audio</span><span class="badge level">1 minute</span></div>
        <h3>5 Study Skills That Work</h3>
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
    </article>

  </div>
</div>

<?php include 'includes/footer.php'; ?>
