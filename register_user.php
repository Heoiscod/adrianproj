<?php

$conn = new mysqli("localhost", "root", "", "users");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$username = $_POST["username"];
$email = $_POST["email"];
$password = $_POST["password"];
$role = $_POST["role"];


$hashed_password = password_hash($password, PASSWORD_DEFAULT);


$check = $conn->query("SELECT * FROM users WHERE email='$email'");

if ($check->num_rows > 0) {
    echo "<script>alert('Email already exists!'); window.location='register.php';</script>";
    exit();
}

$sql = "INSERT INTO users (username, email, password, role)
        VALUES ('$username', '$email', '$hashed_password', '$role')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Account created successfully!'); window.location='index.html';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
