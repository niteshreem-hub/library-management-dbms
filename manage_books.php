<?php
include "config.php";

$msg = isset($_GET['msg']) ? $_GET['msg'] : "";
$books = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
    <h2 class="text-center mb-4">Manage Books</h2>

    <?php if(!empty($msg)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="mb-3 text-end">
        <a href="add_book.php" class="btn btn-primary">Add New Book</a>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Copies</th>
                        <th style="width:170px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($books->num_rows == 0): ?>
                        <tr><td colspan="5" class="text-center py-4">No books found.</td></tr>
                    <?php else: ?>
                        <?php while($b = $books->fetch_assoc()): ?>
                            <tr>
                                <td><?= $b['id'] ?></td>
                                <td><?= htmlspecialchars($b['title']) ?></td>
                                <td><?= htmlspecialchars($b['author']) ?></td>
                                <td><?= $b['copies'] ?></td>
                                <td>
                                    <a href="edit_book.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="delete_book.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Delete this book?');">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

</body>
</html>
