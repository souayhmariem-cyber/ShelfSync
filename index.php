<?php

require_once "auth.php";
require_once "db.php";

$sql = "SELECT c.id, c.title, COUNT(b.id) AS nb_books
        FROM category c 
        LEFT JOIN book b ON c.id = b.id_category
        GROUP BY c.id, c.title 
        ORDER BY c.title ASC";

$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Books Manager</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Cinzel&display=swap" rel="stylesheet">
</head>
<body>

    <nav class="navbar">
        <div class="nav-brand">Books Manager</div>
        <div class="nav-links">
            <span class="nav-user">
                Welcome to our magical world, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>
            <a href="index.php" class="nav-link active">Categories</a>
            <a href="add_book.php" class="nav-link">Add a Book</a>
            <a href="logout.php" class="nav-link nav-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2>List of Categories</h2>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Number of Books</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($categories) === 0): ?>
                    <tr>
                        <td colspan="4" class="text-center">No categories found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><?php echo $cat['id']; ?></td>
                            <td><?php echo htmlspecialchars($cat['title']); ?></td>
                            <td><?php echo $cat['nb_books']; ?></td>
                            <td>
                                <a href="book.php?id_category=<?php echo $cat['id']; ?>" class="btn btn-primary btn-sm">
                                    View Books
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>