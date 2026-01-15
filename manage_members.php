<?php
include "config.php";

// Handle optional success message via GET
$msg = isset($_GET['msg']) ? $_GET['msg'] : "";
$members = $conn->query("SELECT * FROM members ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Members</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
    <h2 class="text-center mb-4">Manage Members</h2>

    <?php if(!empty($msg)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="mb-3 text-end">
        <a href="add_member.php" class="btn btn-primary">Add New Member</a>
        <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th style="width:170px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($members->num_rows == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">No members found.</td>
                        </tr>
                    <?php else: ?>
                        <?php while($m = $members->fetch_assoc()): ?>
                            <tr>
                                <td><?= $m['id'] ?></td>
                                <td><?= htmlspecialchars($m['name']) ?></td>
                                <td><?= htmlspecialchars($m['phone'] ?? '') ?></td>
                                <td><?= htmlspecialchars($m['email'] ?? '') ?></td>
                                <td>
                                    <a href="edit_member.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="delete_member.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this member?');">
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
