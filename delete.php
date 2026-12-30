<?php
require 'connect.php';

$id = (int) ($_GET['id'] ?? 0);

// DELETE (only after the button is clicked)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM exam_items WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Delete item</h1>
    <p>Are you sure?</p>

    <form method="post">
        <button type="submit">Yes, delete</button>
    </form>

    <a href="index.php">Cancel</a>
</body>
</html>
