<?php
session_start();


$timeout_duration = 5; 

if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}

// Check for inactivity
if (isset($_SESSION['last_activity']) && 
    (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: index.html?timeout=1");
    exit();
}

$_SESSION['last_activity'] = time(); // update activity time
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
  <p>This is your protected dashboard.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
