<?php include 'config.php'; ?>

<h2>Update Book Copies</h2>

<form method="POST">
    Select Book:
    <select name="book_id">
        <?php
        $books = $conn->query("SELECT * FROM books");
        if ($books->num_rows == 0) {
            echo "<option>No books available</option>";
        } else {
            while ($row = $books->fetch_assoc()) {
                echo "<option value='".$row['id']."'>".$row['title']."</option>";
            }
        }
        ?>
    </select><br><br>

    New Copies Count:
    <input type="number" name="copies" required><br><br>

    <button type="submit">Update</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $book_id = $_POST['book_id'];
    $copies = $_POST['copies'];

    $sql = "UPDATE books SET copies='$copies' WHERE id='$book_id'";

    if ($conn->query($sql)) {
        echo "<br>Book Copies Updated Successfully!";
    } else {
        echo "<br>Error: " . $conn->error;
    }
}
?>
