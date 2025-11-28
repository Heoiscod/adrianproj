<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "users");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$loginInput = $_POST["email"]; // can be username OR email
$password = $_POST["password"];

// Check if loginInput matches username OR email
$sql = "SELECT * FROM users WHERE email='$loginInput' OR username='$loginInput' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user["password"])) {
        // Save session
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        // Redirect based on role
        if ($user["role"] === "admin") {
            header("Location: admin.php");
        } else {
            header("Location: user.php");
        }
        exit();
    } else {
        echo "<script>alert('Incorrect password!'); window.location='index.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('No account found!'); window.location='index.php';</script>";
}

$conn->close();
?>
