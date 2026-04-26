<?php
require_once "auth.php";
require_once "db.php";

if (!isset($_GET['id_category'])) {
    header("Location: index.php");
    exit();
}

$id_category = (int)$_GET['id_category'];


$sql = "SELECT title FROM category WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id_category]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header("Location: index.php");
    exit();
}


if (isset($_GET['delete'])) {
    $id_book = (int)$_GET['delete'];
    $sql = "DELETE FROM book WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $id_book]);
    header("Location: book.php?id_category=" . $id_category);
    exit();
}


$sql = "SELECT b.id, b.title, b.quantity, GROUP_CONCAT(a.name SEPARATOR ', ') AS authors
        FROM book b
        LEFT JOIN book_author ba ON b.id = ba.book_id
        LEFT JOIN authors a ON ba.author_id = a.id
        WHERE b.id_category = :id_category
        GROUP BY b.id, b.title, b.quantity
        ORDER BY b.title ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id_category" => $id_category]);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books - <?= htmlspecialchars($category['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">Book Manager</div>
        <div class="nav-links">
            <span class="nav-user">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="index.php" class="nav-link">Categories</a>
            <a href="add_book.php" class="nav-link">Add a Book</a>
           
            <a href="logout.php" class="nav-link nav-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Books in category: <?= htmlspecialchars($category['title']) ?></h2>
            <a href="index.php" class="btn btn-secondary">Back to categories</a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Quantity</th>
                    <th>Authors</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($books) === 0): ?>
                    <tr>
                        <td colspan="5" class="text-center">No books in this category.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($books as $b): ?>
                        <tr>
                            <td><?= $b['id'] ?></td>
                            <td><?= htmlspecialchars($b['title']) ?></td>
                            <td><?= $b['quantity'] ?></td>
                            <td><?= htmlspecialchars($b['authors']) ?></td>
                            <td>
                                <a href="book.php?id_category=<?= $id_category ?>&delete=<?= $b['id'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this book?')">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="add_book.php?id_category=<?= $id_category ?>" class="btn btn-primary">
            Add a Book in this category
        </a>
    </div>
</body>
</html>