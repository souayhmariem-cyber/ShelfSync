<?php
require_once "auth.php";
require_once "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);

    if (empty($name)) {
        $error = "Author name is required.";
    } else {
        $sql = "INSERT INTO authors (name) VALUES (:name)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":name" => $name]);

        $success = "Author added successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Author - Books Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">Books Manager</div>
    <div class="nav-links">
        <span class="nav-user">Welcome, <?php echo htmlspecialchars($_SESSION['user_nom']); ?></span>
        <a href="index.php" class="nav-link">Categories</a>
        <a href="authors.php" class="nav-link active">Authors</a>
        <a href="add_book.php" class="nav-link">Add Book</a>
        <a href="logout.php" class="nav-link nav-logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h2>Add Author</h2>
        <a href="authors.php" class="btn btn-secondary">Back to Authors</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label for="name">Author Name</label>
                <input type="text" name="name" id="name" placeholder="Enter author name" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Add Author</button>
        </form>
    </div>
</div>

</body>
</html>