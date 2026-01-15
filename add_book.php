<?php
include "config.php";

$msg = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Fetch values safely
    $title  = trim($_POST['title'] ?? "");
    $author = trim($_POST['author'] ?? "");
    $copies = trim($_POST['copies'] ?? "");

    // Validation message
    if (empty($title) || empty($author) || empty($copies)) {
        $msg = "<div class='alert alert-danger'>All fields are required!</div>";
    } else {

        // Insert into database
        $sql = "INSERT INTO books (title, author, copies) 
                VALUES ('$title', '$author', '$copies')";

        if ($conn->query($sql)) {
            $msg = "<div class='alert alert-success'>Book Added Successfully!</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Add New Book</h2>

    <!-- Show Message -->
    <?php 
        if (!empty($msg)) echo $msg; 
    ?>

    <div class="card p-4 shadow-sm">
        <form method="post">

            <label class="mt-2">Book Title</label>
            <input type="text" class="form-control" name="title" required>

            <label class="mt-3">Author</label>
            <input type="text" class="form-control" name="author" required>

            <label class="mt-3">Number of Copies</label>
            <input type="number" class="form-control" name="copies" required>

            <button class="btn btn-primary mt-4 w-100">Add Book</button>
        </form>
    </div>
</div>

</body>
</html>
