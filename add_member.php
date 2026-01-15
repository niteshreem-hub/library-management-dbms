<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO members (name, phone) VALUES ('$name', '$phone')";
    if ($conn->query($sql)) {
        $msg = "Member Registered Successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Member</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Register Member</h2>

    <?php if(!empty($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

    <div class="card p-4">
        <form method="post">

            <label class="mt-2">Member Name</label>
            <input type="text" class="form-control" name="name" required>

            <label class="mt-3">Phone</label>
            <input type="text" class="form-control" name="phone" required>

            <button class="btn btn-success mt-4 btn-custom w-100">Add Member</button>
        </form>
    </div>
</div>

</body>
</html>
