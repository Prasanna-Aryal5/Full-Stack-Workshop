<?php
require 'connect.php';

$id = (int) ($_GET['id'] ?? 0);

// UPDATE (using bindValue)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_items SET name = ?, price = ?, category_id = ? WHERE id = ?');
    $stmt->bindValue(1, $_POST['name']);
    $stmt->bindValue(2, $_POST['price']);
    $stmt->bindValue(3, $_POST['category_id']);
    $stmt->bindValue(4, $id);
    $stmt->execute();
    header('Location: index.php');
    exit;
}

// get ONE item to fill the form (using bindParam and fetch)
$stmt = $pdo->prepare('SELECT * FROM exam_items WHERE id = ?');
$stmt->bindParam(1, $id);
$stmt->execute();
$item = $stmt->fetch();

if (!$item) {
    header('Location: index.php');
    exit;
}

$categories = $pdo->query('SELECT * FROM exam_categories')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit item</h1>

    <form method="post">
        Name: <input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>" required>
        Price: <input type="number" name="price" value="<?= htmlspecialchars($item['price']) ?>" required>
        Category:
        <select name="category_id">
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['category_id'] ?>"
                    <?= $c['category_id'] == $item['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Save</button>
    </form>

    <a href="index.php">Back</a>
</body>
</html>
