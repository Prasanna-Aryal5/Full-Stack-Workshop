<?php
// edit.php - Update: load the record, fill the form, validate, UPDATE.
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/includes/auth.php';
requireLogin('materials.php');                   // only logged-in users may edit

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

$errors = [];
$values = [
    'title'     => $resource['Title'],
    'type'      => $resource['ResourceType'],
    'file_name' => $resource['FileName'],
    'course_id' => (int) $resource['CourseID'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        [$errors, $values] = validateResourceForm($pdo, $_POST);

        if (!$errors) {
            $stmt = $pdo->prepare(
                'UPDATE Wp_Resource
                 SET Title = :title, ResourceType = :type, FileName = :file, CourseID = :course
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title'  => $values['title'],
                'type'   => $values['type'],
                'file'   => $values['file_name'],
                'course' => $values['course_id'],
                'id'     => $id,
            ]);
            setFlash('Resource updated.');
            header('Location: materials.php');
            exit;
        }
    }
}

$courses    = getCourseOptions($pdo);
$buttonText = 'Save changes';
$pageTitle  = 'Edit Resource';
include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card form-card">
    <h1>Edit resource</h1>
    <p class="muted">Change the details of this resource.</p>
    <?php include 'includes/resource-form.php'; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
