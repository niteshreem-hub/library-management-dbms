<?php
include "config.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: manage_books.php");
    exit;
}

// Fetch book
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$book = $res->fetch_assoc();
$stmt->close();

if (!$book) {
    header("Location: manage_books.php");
    exit;
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $copies = intval($_POST['copies']);

    if ($title === "" || $author === "" || $copies < 0) {
        $msg = "<div class='alert alert-danger'>All fields are required.</div>";
    } else {
        $u = $conn->prepare("UPDATE books SET title=?, author=?, copies=? WHERE id=?");
        $u->bind_param("ssii", $title, $author, $copies, $id);

        if ($u->execute()) {
            header("Location: manage_books.php?msg=" . urlencode("Book updated successfully"));
            exit;
        } else {
            $msg = "<div class='alert alert-danger'>Error updating.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
    <h2 class="text-center mb-4">Edit Book</h2>

    <?= $msg ?>

    <div class="card p-4 shadow-sm">
        <form method="POST">

            <label class="mt-2">Book Title</label>
            <input type="text" class="form-control" name="title"
                   value="<?= htmlspecialchars($book['title']) ?>" required>

            <label class="mt-3">Author</label>
            <input type="text" class="form-control" name="author"
                   value="<?= htmlspecialchars($book['author']) ?>" required>

            <label class="mt-3">Copies</label>
            <input type="number" class="form-control" name="copies"
                   value="<?= $book['copies'] ?>" required>

            <button class="btn btn-success mt-4">Save Changes</button>
            <a href="manage_books.php" class="btn btn-secondary mt-4">Cancel</a>

        </form>
    </div>
</div>

</body>
</html>
