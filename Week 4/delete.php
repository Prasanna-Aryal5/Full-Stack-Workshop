<?php
// delete.php - Delete: an "Are you sure?" page with a POST form (never a plain link).
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/includes/auth.php';
requireLogin('materials.php');                   // only logged-in users may delete

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: materials.php');
    exit;
}

$resource = getResource($pdo, $id);
if (!$resource) {
    http_response_code(404);
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $error = 'Your session expired. Please try again.';
    } else {
        try {
            $del = $pdo->prepare('DELETE FROM Wp_Resource WHERE ResourceID = :id');
            $del->execute(['id' => $id]);
            setFlash('Resource deleted.');
            header('Location: materials.php');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'This record could not be deleted. It may still be in use.';
        }
    }
}

$pageTitle = 'Delete Resource';
include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card form-card">
    <h1>Delete resource</h1>

    <?php if ($error): ?>
      <p class="alert" role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete <strong><?= e($resource['Title']) ?></strong>?</p>

    <form method="post">
      <?= csrfField() ?>
      <button type="submit" class="btn btn-danger btn-block">Yes, delete</button>
      <p class="form-back"><a href="materials.php">Cancel</a></p>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
