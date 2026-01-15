<?php
include "config.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: manage_books.php");
    exit;
}

$d = $conn->prepare("DELETE FROM books WHERE id = ?");
$d->bind_param("i", $id);

if ($d->execute()) {
    header("Location: manage_books.php?msg=" . urlencode("Book deleted successfully"));
} else {
    header("Location: manage_books.php?msg=" . urlencode("Could not delete book"));
}
exit;
