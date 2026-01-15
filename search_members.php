<?php
include "config.php";

$results = [];

if (isset($_GET['query'])) {
    $q = $_GET['query'];

    $results = $conn->query("
        SELECT * FROM members 
        WHERE name LIKE '%$q%' 
        OR phone LIKE '%$q%'
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Members</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container mt-5">

    <h2 class="text-center mb-4">Search Members</h2>

    <form method="GET" class="card p-4">
        <input type="text" name="query" placeholder="Search by Name or Phone..." 
               class="form-control" required>

        <button class="btn btn-success mt-3 btn-custom w-100">Search</button>
    </form>

    <?php if (isset($_GET['query'])) { ?>
        <h4 class="mt-4">Search Results:</h4>

        <table class="table table-bordered table-striped mt-3">
            <tr class="bg-success text-white">
                <th>Name</th>
                <th>Phone</th>
            </tr>

            <?php while($m = $results->fetch_assoc()) { ?>
                <tr>
                    <td><?= $m['name']; ?></td>
                    <td><?= $m['phone']; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>

</div>
</body>
</html>
