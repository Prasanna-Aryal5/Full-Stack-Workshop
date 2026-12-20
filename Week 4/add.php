<?php
// add.php - Create: validate on the server, INSERT, then go back to the list.
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/includes/auth.php';
requireLogin('add.php');                         // only logged-in users may add

$errors        = [];
$values        = ['title' => '', 'type' => '', 'file_name' => '', 'course_id' => 0];
$thumbnailFile = null;                           // Part 2 sets this when an image is uploaded

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $errors[] = 'Your session expired. Please try again.';
        $values['title'] = trim($_POST['title'] ?? '');
    } else {
        [$errors, $values] = validateResourceForm($pdo, $_POST);

        if (!$errors) {
            $stmt = $pdo->prepare(
                'INSERT INTO Wp_Resource (Title, ResourceType, FileName, CourseID, ThumbnailFile)
                 VALUES (:title, :type, :file, :course, :thumbnail)'
            );
            $stmt->execute([
                'title'     => $values['title'],
                'type'      => $values['type'],
                'file'      => $values['file_name'],
                'course'    => $values['course_id'],
                'thumbnail' => $thumbnailFile,
            ]);
            setFlash('Resource added.');
            header('Location: materials.php');
            exit;
        }
    }
}

$courses    = getCourseOptions($pdo);            // for the dropdown
$buttonText = 'Add resource';
$pageTitle  = 'Add Resource';
include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card form-card">
    <h1>Add resource</h1>
    <p class="muted">Add a study resource to one of your courses.</p>
    <?php include 'includes/resource-form.php'; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
