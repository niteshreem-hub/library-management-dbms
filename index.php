<!DOCTYPE html>
<html>
<head>
    <title>Library Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #eef3f7;
        }
        .card-box {
            border-radius: 18px;
            padding: 25px;
            color: white;
            text-align: center;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        }
        .btn-custom {
            border-radius: 50px;
            padding: 10px 20px;
        }
        h2 {
            margin-top: 25px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container text-center">
    <h2>Library Dashboard</h2>

    <div class="row mt-4">

        <!-- Add Book -->
        <div class="col-md-4 mt-3">
            <div class="card-box" style="background:#03c6fc;">
                <h4>Add Book</h4>
                <p>Insert new books into the system.</p>
                <a href="add_book.php" class="btn btn-primary btn-custom">Add Book</a>
            </div>
        </div>

        <!-- Add Member -->
        <div class="col-md-4 mt-3">
            <div class="card-box" style="background:#1aa260;">
                <h4>Add Member</h4>
                <p>Register new library members.</p>
                <a href="add_member.php" class="btn btn-success btn-custom">Add Member</a>
            </div>
        </div>

        <!-- Issue / Return -->
        <div class="col-md-4 mt-3">
            <div class="card-box" style="background:#f4b400;">
                <h4>Issue / Return</h4>
                <p>Issue or return books.</p>
                <a href="issue_book.php" class="btn btn-warning btn-custom">Issue</a>
                <a href="return_book.php" class="btn btn-dark btn-custom mt-2">Return</a>
            </div>
        </div>

    </div>

    <div class="row mt-4">

        <!-- View Books -->
        <div class="col-md-6 mt-3">
            <div class="card-box" style="background:#5c6bc0;">
                <h4>View Books</h4>
                <p>See all books in the library database.</p>
                <a href="view_books.php" class="btn btn-light btn-custom">View Books</a>
            </div>
        </div>

        <!-- View Members -->
        <div class="col-md-6 mt-3">
            <div class="card-box" style="background:#8e24aa;">
                <h4>View Members</h4>
                <p>See all registered library members.</p>
                <a href="view_members.php" class="btn btn-light btn-custom">View Members</a>
            </div>
        </div>

    </div>

</div>

</body>
</html>
