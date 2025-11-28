<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Glass effect */
.container {
    width: 380px;
    padding: 30px;
    background: rgba(255, 255, 255, 0.25);
    border-radius: 20px;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

input, select {
    width: 93%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: none;
    outline: none;
    font-size: 14px;
    background: rgba(255,255,255,0.5);
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    background: linear-gradient(135deg, #a8edea, #fed6e3);
    color: #333;
    font-weight: 600;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    transform: scale(1.03);
    background: linear-gradient(135deg, #ff9a9e, #fad0c4);
}

a {
    display: block;
    text-align: center;
    margin-top: 12px;
    text-decoration: none;
    font-size: 14px;
    color: #333;
}
a:hover {
    text-decoration: underline;
}
</style>

</head>
<body>

<div class="container">

<h2>Create Account</h2>

<form action="register_user.php" method="POST">

    <input type="text" name="username" placeholder="Username" required>

    <input type="email" name="email" placeholder="Email Address" required>

    <input type="password" name="password" placeholder="Password" required>

    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>

    <button type="submit">Register</button>

    <a href="index.html">Already have an account? Login</a>

</form>

</div>

</body>
</html>
