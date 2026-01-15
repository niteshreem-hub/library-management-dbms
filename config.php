<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library_db2";   // <-- use your NEW clean database
$port = 3306;              // MySQL default port (phpMyAdmin port does NOT matter)

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database Connected Successfully!";
}
?>
