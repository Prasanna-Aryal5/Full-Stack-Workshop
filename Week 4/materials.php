<?php
$pageTitle = "Study Materials";
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
include 'includes/header.php';

// Filter by type and search, both done in SQL
$type = $_GET["type"] ?? "";
if (!in_array($type, RESOURCE_TYPES, true)) {
    $type = "";
}
$q = mb_substr(trim($_GET["q"] ?? ""), 0, 50);

$resources = getResources($pdo, $type, $q);

function materialsLink($type, $q) {
    $query = http_build_query(array_filter(["type" => $type, "q" => $q], fn($v) => $v !== ""));
    return "materials.php" . ($query !== "" ? "?" . $query : "");
}
?>

<div class="page-head">
  <div class="wrap">
    <h1>Study Materials</h1>
    <p>Notes, guides, videos and audio for your courses.</p>
  </div>
</div>

<div class="wrap">

  <?php if (!isLoggedIn()): ?>
    <div class="notice">
      <strong>Log in to open files and manage resources.</strong>
      <span>You can browse the list below without an account.</span>
      <a class="btn btn-primary btn-sm" href="login.php?next=materials.php">Log in</a>
    </div>
  <?php else: ?>
    <div class="toolbar-actions">
      <a class="btn btn-accent" href="add.php">+ Add resource</a>
    </div>
  <?php endif; ?>

  <div class="toolbar">
    <div class="filters" role="group" aria-label="Filter by type">
      <a class="pill <?= $type === '' ? 'active' : '' ?>" href="<?= e(materialsLink('', $q)) ?>">All</a>
      <?php foreach (RESOURCE_TYPES as $t): ?>
        <a class="pill <?= $type === $t ? 'active' : '' ?>" href="<?= e(materialsLink($t, $q)) ?>"><?= e($t) ?></a>
      <?php endforeach; ?>
    </div>

    <form method="get" class="search" action="materials.php">
      <?php if ($type !== ""): ?><input type="hidden" name="type" value="<?= e($type) ?>"><?php endif; ?>
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search resources" aria-label="Search resources" maxlength="50">
      <button type="submit" class="btn btn-primary">Search</button>
    </form>
  </div>

  <section class="resource-grid grid grid-3">
    <?php if (!$resources): ?>
      <p class="empty">No records found.</p>
    <?php endif; ?>

    <?php foreach ($resources as $row): ?>
      <article class="card resource-card">
        <?php if (!empty($row['ThumbnailFile'])): ?>
          <img src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>" alt="<?= e($row['Title']) ?>">
        <?php else: ?>
          <img src="images/placeholder.png" alt="">
        <?php endif; ?>

        <div class="card-body">
          <div class="meta">
            <span class="badge"><?= e($row['CourseName']) ?></span>
            <span class="badge level"><?= e($row['ResourceType']) ?></span>
          </div>
          <h3><?= e($row['Title']) ?></h3>

          <div class="card-actions">
            <?php if (isLoggedIn()): ?>
              <a class="btn btn-primary btn-sm" href="<?= e($row['FileName']) ?>" target="_blank" rel="noopener">Open file</a>
              <a class="btn btn-ghost btn-sm" href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
              <a class="btn btn-danger btn-sm" href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
            <?php else: ?>
              <a class="btn btn-ghost btn-sm" href="login.php?next=materials.php">&#128274; Log in to open</a>
            <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

</div>

<?php include 'includes/footer.php'; ?>
