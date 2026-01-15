<?php
include "config.php";

$records = $conn->query("
    SELECT issue_records.*, books.name AS book_name, members.name AS member_name
    FROM issue_records
    JOIN books ON books.id = issue_records.book_id
    JOIN members ON members.id = issue_records.member_id
    ORDER BY issue_records.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issued Books List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container mt-5">

    <h2 class="text-center mb-4">All Issued & Returned Books</h2>

    <table class="table table-bordered table-striped">
        <tr class="bg-primary text-white">
            <th>Book</th>
            <th>Member</th>
            <th>Issued Date</th>
            <th>Returned Date</th>
            <th>Status</th>
        </tr>

        <?php while($r = $records->fetch_assoc()) { ?>
            <tr>
                <td><?= $r['book_name']; ?></td>
                <td><?= $r['member_name']; ?></td>
                <td><?= $r['issue_date']; ?></td>

                <td>
                    <?= $r['return_date'] ? $r['return_date'] : "-" ?>
                </td>

                <td>
                    <?php if ($r['status'] == "Issued") { ?>
                        <span class="badge bg-warning text-dark">Issued</span>
                    <?php } else { ?>
                        <span class="badge bg-success">Returned</span>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>

    </table>
</div>
</body>
</html>
