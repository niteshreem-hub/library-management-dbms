<?php
include "config.php";

$success = "";

// Fetch books
$books = $conn->query("SELECT * FROM books");

// Fetch members
$members = $conn->query("SELECT * FROM members");

// Issue a book
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $book_id = $_POST['book_id'];
    $member_id = $_POST['member_id'];
    $date = date("Y-m-d");

    // Reduce copies only if available
    $update = $conn->query("UPDATE books SET copies = copies - 1 WHERE id = $book_id AND copies > 0");

    if ($conn->affected_rows > 0) {

        // Insert issue record
        $conn->query("
            INSERT INTO issue_records (book_id, member_id, issue_date, status)
            VALUES ($book_id, $member_id, '$date', 'Issued')
        ");

        $success = "Book Issued Successfully!";
    } else {
        $success = "No copies left for this book!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Issue Book</h2>

    <?php if ($success) echo "<div class='alert alert-info'>$success</div>"; ?>

    <div class="card p-4">

        <form method="POST">

            <!-- Select Book -->
            <label class="mt-2">Select Book</label>
            <select class="form-control" name="book_id" required>
                <option disabled selected>-- Choose Book --</option>

                <?php while($b = $books->fetch_assoc()) { ?>
                    <option value="<?= $b['id']; ?>">
                        <?= $b['title']; ?> (<?= $b['copies']; ?> copies)
                    </option>
                <?php } ?>
            </select>

            <!-- Select Member -->
            <label class="mt-3">Select Member</label>
            <select class="form-control" name="member_id" required>
                <option disabled selected>-- Choose Member --</option>

                <?php while($m = $members->fetch_assoc()) { ?>
                    <option value="<?= $m['id']; ?>">
                        <?= $m['name']; ?>
                    </option>
                <?php } ?>
            </select>

            <button class="btn btn-warning mt-4 w-100">Issue Book</button>

        </form>

    </div>
</div>

</body>
</html>
