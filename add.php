<?php
require 'connect.php';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_items (name, price, category_id) VALUES (?, ?, ?)');
    $stmt->execute([$_POST['name'], $_POST['price'], $_POST['category_id']]);
    header('Location: index.php');
    exit;
}

// categories for the dropdown
$categories = $pdo->query('SELECT * FROM exam_categories')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add item</h1>

    <form method="post">
        Name: <input type="text" name="name" required>
        Price: <input type="number" name="price" required>
        Category:
        <select name="category_id">
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['category_id'] ?>">
                    <?= htmlspecialchars($c['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Add</button>
    </form>

    <a href="index.php">Back</a>
</body>
</html>
