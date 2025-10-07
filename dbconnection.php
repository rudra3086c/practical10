<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "prac10";  // no spaces, no backticks

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
