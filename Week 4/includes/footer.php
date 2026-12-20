</main>

<footer class="site-footer">
  <div class="wrap footer-grid">
    <div>
      <a class="logo logo-light" href="index.php"><span class="logo-mark">L</span>LearnHub</a>
      <p>Learn something new every day. Courses, study materials and lessons for students.</p>
    </div>
    <div>
      <h4>Explore</h4>
      <ul>
        <li><a href="courses.php">Courses</a></li>
        <li><a href="materials.php">Study Materials</a></li>
        <li><a href="media.php">Video &amp; Audio</a></li>
        <li><a href="news.php">News</a></li>
      </ul>
    </div>
    <div>
      <h4>Account</h4>
      <ul>
        <?php if (isLoggedIn()): ?>
          <li><a href="logout.php">Log out</a></li>
        <?php else: ?>
          <li><a href="login.php">Log in</a></li>
        <?php endif; ?>
        <li><a href="https://www.khanacademy.org">Khan Academy</a></li>
      </ul>
    </div>
    <div>
      <h4>Contact</h4>
      <p>hello@learnhub.com</p>
    </div>
  </div>
  <div class="wrap footer-bottom">&copy; 2026 LearnHub. All rights reserved.</div>
</footer>

</body>
</html>
