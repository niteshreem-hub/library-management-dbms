<?php
include "config.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: manage_members.php");
    exit;
}

// Fetch member (safe)
$stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$member = $result->fetch_assoc();
$stmt->close();

if (!$member) {
    header("Location: manage_members.php");
    exit;
}

$msg = "";

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? "");
    $phone = trim($_POST['phone'] ?? "");
    $email = trim($_POST['email'] ?? "");

    if ($name === "") {
        $msg = "<div class='alert alert-danger'>Name is required.</div>";
    } else {
        $upd = $conn->prepare("UPDATE members SET name = ?, phone = ?, email = ? WHERE id = ?");
        $upd->bind_param("sssi", $name, $phone, $email, $id);
        if ($upd->execute()) {
            $upd->close();
            // Redirect back with success message
            header("Location: manage_members.php?msg=" . urlencode("Member updated successfully."));
            exit;
        } else {
            $msg = "<div class='alert alert-danger'>Database error: " . htmlspecialchars($conn->error) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
    <h2 class="text-center mb-4">Edit Member</h2>

    <?php if ($msg) echo $msg; ?>

    <div class="card p-4 shadow-sm">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Member Name</label>
                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($member['name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Email (optional)</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($member['email'] ?? '') ?>">
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-success">Save Changes</button>
                <a href="manage_members.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
