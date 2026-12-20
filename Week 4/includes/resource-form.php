<?php
// includes/resource-form.php - the form used by BOTH add.php and edit.php.
// The page sets: $errors, $values (title, type, file_name, course_id), $courses, $buttonText
?>
<?php if ($errors): ?>
  <ul class="errors" role="alert">
    <?php foreach ($errors as $error): ?>
      <li><?= e($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post">
  <?= csrfField() ?>

  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="<?= TITLE_MAX ?>"
         value="<?= e($values['title']) ?>">

  <label for="course_id">Course</label>
  <select id="course_id" name="course_id">
    <option value="">-- Choose a course --</option>
    <?php foreach ($courses as $c): ?>
      <option value="<?= (int) $c['CourseID'] ?>"
        <?= (int) $c['CourseID'] === (int) $values['course_id'] ? 'selected' : '' ?>>
        <?= e($c['CourseName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="type">Type</label>
  <select id="type" name="type">
    <option value="">-- Choose a type --</option>
    <?php foreach (RESOURCE_TYPES as $t): ?>
      <option value="<?= e($t) ?>" <?= $values['type'] === $t ? 'selected' : '' ?>><?= e($t) ?></option>
    <?php endforeach; ?>
  </select>

  <label for="file_name">File name</label>
  <input type="text" id="file_name" name="file_name" maxlength="<?= FILENAME_MAX ?>"
         placeholder="materials/my-notes.pdf" value="<?= e($values['file_name']) ?>">

  <button type="submit" class="btn btn-primary btn-block"><?= e($buttonText) ?></button>
  <p class="form-back"><a href="materials.php">Cancel</a></p>
</form>
