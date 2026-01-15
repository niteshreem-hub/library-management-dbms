<?php
include "config.php";

$msg = "";

// Get issued books list
$issued = $conn->query("
    SELECT issue_records.id, books.title, members.name, issue_records.issue_date 
    FROM issue_records
    JOIN books ON books.id = issue_records.book_id
    JOIN members ON members.id = issue_records.member_id
    WHERE issue_records.status = 'Issued'
");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $issue_id = $_POST['issue_id'];

    // Mark as returned
    $conn->query("UPDATE issue_records SET status='Returned', return_date=NOW() WHERE id=$issue_id");

    // Increase book copies by 1
    $conn->query("
        UPDATE books SET copies = copies + 1 
        WHERE id = (SELECT book_id FROM issue_records WHERE id=$issue_id)
    ");

    $msg = "Book Returned Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<h2 class="text-center mb-4">🔙 Return Book</h2>

<?php if($msg) echo "<div class='alert alert-success'>$msg</div>"; ?>

<form method="post" class="card p-4">

    <label>Select Issued Book</label>
    <select name="issue_id" class="form-control" required>
        <option value="">-- Select --</option>
        <?php while($row = $issued->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>">
                <?= $row['title'] ?> - (<?= $row['name'] ?>)
            </option>
        <?php endwhile; ?>
    </select>

    <button class="btn btn-primary mt-3 w-100">Return Book</button>
</form>

</body>
</html>
