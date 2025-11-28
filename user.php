<?php
session_start();

// If not logged in → redirect to login
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION["username"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>

<style>
/* Background Gradient */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #a8edea, #fed6e3);
    height: 100vh;
    overflow: hidden;
}

/* Navbar */
nav {
    width: 100%;
    padding: 15px 20px;
    background: rgba(255,255,255,0.4);
    backdrop-filter: blur(10px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 20px rgba(0,0,0,0.1);
}

.logo {
    font-size: 22px;
    font-weight: 700;
}

/* Hamburger Button */
.menu-btn {
    position: absolute;
    top: 10px;
    right: 40px; /* current position */
    margin-right: 10px; /* move slightly left */
    font-size: 28px;
    cursor: pointer;
    outline: none;
    border: none;
}


/* Sidebar Menu */
.sidebar {
    height: 100%;
    width: 0;
    position: fixed;
    top: 0;
    right: 0;
    background: #ffffff;
    backdrop-filter: blur(12px);
    box-shadow: -5px 0 20px rgba(0,0,0,0.1);
    overflow-x: hidden;
    transition: 0.35s;
    padding-top: 70px;
}

.sidebar a {
    display: block;
    padding: 14px 30px;
    font-size: 18px;
    color: #333;
    text-decoration: none;
    font-weight: 500;
}

.sidebar a:hover {
    background: #f7f7f7;
}

.close-btn {
    position: absolute;
    top: 15px;
    right: 25px;
    font-size: 34px;
    cursor: pointer;
}

/* Welcome Card */
.container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255,255,255,0.3);
    padding: 40px;
    width: 350px;
    text-align: center;
    border-radius: 25px;
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

h1 {
    font-size: 30px;
    color: #333;
    margin: 0;
    margin-bottom: 10px;
}

p {
    font-size: 16px;
    color: #444;
    margin-top: 5px;
}
</style>

</head>
<body>

<nav>
    <div class="logo">User Dashboard</div>
    <button class="menu-btn" onclick="openMenu()">☰</button>
</nav>

<!-- Sidebar -->
<div id="sidebar" class="sidebar">
    <span class="close-btn" onclick="closeMenu()">×</span>
    <a href="#">About</a>
    <a href="#">Services</a>
    <a href="#">Contact</a>
    <a href="logout.php">Logout</a>
</div>

<!-- Center Card -->
<div class="container">
    <h1>Welcome, <?php echo $username; ?>!</h1>
    <p>Enjoy navigating your personal dashboard.</p>
</div>

<script>
function openMenu() {
    document.getElementById("sidebar").style.width = "260px";
}
function closeMenu() {
    document.getElementById("sidebar").style.width = "0";
}
</script>

</body>
</html>
