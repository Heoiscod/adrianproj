<?php
session_start();
if ($_SESSION["role"] != "admin") {
    header("Location: login.html");
    exit();
}
?>
<h1>Welcome Admin, <?php echo $_SESSION["username"]; ?>!</h1>
<a href="logout.php">Logout</a>
