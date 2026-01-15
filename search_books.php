<?php
include "config.php";

$search_result = [];

if (isset($_GET['query'])) {
    $q = $_GET['query'];

    $search_result = $conn->query("
        SELECT * FROM books 
        WHERE name LIKE '%$q%' 
        OR author LIKE '%$q%' 
        OR isbn LIKE '%$q%'
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Books</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container mt-5">

    <h2 class="text-center mb-4">Search Books</h2>

    <form method="GET" class="card p-4">
        <input type="text" name="query" placeholder="Search by Book Name, Author, ISBN..." 
               class="form-control" required>

        <button class="btn btn-primary mt-3 btn-custom w-100">Search</button>
    </form>

    <?php if (isset($_GET['query'])) { ?>
        <h4 class="mt-4">Search Results:</h4>

        <table class="table table-bordered table-striped mt-3">
            <tr class="bg-dark text-white">
                <th>Book Name</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Copies</th>
            </tr>

            <?php while($b = $search_result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $b['name']; ?></td>
                    <td><?= $b['author']; ?></td>
                    <td><?= $b['isbn']; ?></td>
                    <td><?= $b['copies']; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>

</div>
</body>
</html>
