
<?php
include "config.php";

$authors = $pdo->query("SELECT * FROM authors ORDER BY name ASC")
               ->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Authors</h2>

<a href="add_author.php">Add Author</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Actions</th>
</tr>

<?php if (empty($authors)): ?>
<tr>
    <td colspan="3">No authors found.</td>
</tr>
<?php endif; ?>

<?php foreach ($authors as $a): ?>
<tr>
    <td><?= $a['id'] ?></td>
    <td><?= htmlspecialchars($a['name']) ?></td>
    <td>
        <a href="edit_author.php?id=<?= $a['id'] ?>">Edit</a>
        <a href="delete_author.php?id=<?= $a['id'] ?>"
           onclick="return confirm('Delete this author?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

