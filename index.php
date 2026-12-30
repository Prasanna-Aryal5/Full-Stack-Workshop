<?php
require 'connect.php';

// READ with JOIN: get each item and its category name
$items = $pdo->query(
    'SELECT exam_items.*, exam_categories.category_name
     FROM exam_items
     JOIN exam_categories ON exam_items.category_id = exam_categories.category_id
     ORDER BY exam_items.id'
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Items</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Items</h1>
    <a href="add.php">Add item</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['id']) ?></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['price']) ?></td>
            <td><?= htmlspecialchars($item['category_name']) ?></td>
            <td>
                <a href="edit.php?id=<?= (int) $item['id'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $item['id'] ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
