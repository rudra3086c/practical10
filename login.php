<?php
session_start();
include 'dbconnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        $_SESSION['last_activity'] = time(); // for session timeout
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid Username or Password. <a href='index.html'>Try Again</a>";
    }
}
?>
