
<?php

require_once "auth.php";
require_once "db.php";

$error = "";
$success = "";

$sql = "SELECT * FROM category ORDER BY title ASC";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM authors ORDER BY name ASC";
$stmt = $pdo->query($sql);
$authors = $stmt->fetchAll(PDO::FETCH_ASSOC);


$title = "";
$quantity = 1;
$selected_category = $_GET['id_category'] ?? 0;
$author_ids = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"]);
    $quantity = (int)$_POST["quantity"];
    $id_category = (int)$_POST["id_category"];
    $author_ids = $_POST['authors'] ?? [];

   
    if (empty($title)) {
        $error = "Please enter the book title.";
    } elseif ($quantity < 0) {
        $error = "Quantity cannot be negative.";
    } elseif ($id_category <= 0) {
        $error = "Please select a category.";
    } elseif (empty($author_ids)) {
        $error = "Please select at least one author.";
    } else {

       
        $stmt = $pdo->prepare("SELECT id FROM category WHERE id = ?");
        $stmt->execute([$id_category]);

        if (!$stmt->fetch()) {
            $error = "Invalid category.";
        } else {

         
            $placeholders = implode(',', array_fill(0, count($author_ids), '?'));
            $stmt = $pdo->prepare("SELECT id FROM authors WHERE id IN ($placeholders)");
            $stmt->execute($author_ids);

            if ($stmt->rowCount() !== count($author_ids)) {
                $error = "Invalid author selection.";
            } else {

                try {
                    $pdo->beginTransaction();

                    $stmt = $pdo->prepare("
                        INSERT INTO book (title, quantity, id_category)
                        VALUES (?, ?, ?)
                    ");
                    $stmt->execute([$title, $quantity, $id_category]);

                    $book_id = $pdo->lastInsertId();

                    $stmt = $pdo->prepare("
                        INSERT INTO book_author (book_id, author_id)
                        VALUES (?, ?)
                    ");

                    foreach ($author_ids as $aid) {
                        $stmt->execute([$book_id, $aid]);
                    }

                    $pdo->commit();

                    $success = "The book has been added successfully!";

                  
                    $title = "";
                    $quantity = 1;
                    $selected_category = 0;
                    $author_ids = [];

                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = "Error adding book.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a Book - Books Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">Books Manager</div>
    <div class="nav-links">
        <span class="nav-user">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        <a href="index.php" class="nav-link">Categories</a>
        <a href="add_book.php" class="nav-link active">Add a Book</a>
        <a href="logout.php" class="nav-link nav-logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h2>Add a Book</h2>
        <a href="index.php" class="btn btn-secondary">Back to Categories</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form action="add_book.php" method="POST">

            <div class="form-group">
                <label for="title">Title :</label>
                <input type="text" id="title" name="title"
                       value="<?php echo htmlspecialchars($title); ?>"
                       placeholder="Enter the book title" required>
            </div>

            <div class="form-group">
                <label for="quantity">Quantity :</label>
                <input type="number" id="quantity" name="quantity"
                       min="0" value="<?php echo $quantity; ?>" required>
            </div>

            <div class="form-group">
                <label for="id_category">Category :</label>
                <select id="id_category" name="id_category" required>
                    <option value="">-- Select a category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"
                            <?php echo ($selected_category == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Authors :</label>
                <?php foreach ($authors as $author): ?>
                    <label>
                        <input type="checkbox" name="authors[]"
                               value="<?php echo $author['id']; ?>"
                            <?php echo in_array($author['id'], $author_ids) ? 'checked' : ''; ?>>
                        <?php echo htmlspecialchars($author['name']); ?>
                    </label><br>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Add Book
            </button>

        </form>
    </div>
</div>

</body>
</html>

