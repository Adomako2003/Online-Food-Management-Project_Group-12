<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (isset($_SESSION['user']) && 
        $_SESSION['user']['email'] == $email && 
        $_SESSION['user']['password'] == $password) {
        $_SESSION['logged_in'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<header class = "header">
    <h1>Online Food Management</h1>
</header>
<nav>
    <a href="index.html">Home</a> |
    <a href="register.php">Register</a>
</nav>
<section>
    <h2>Login</h2>
    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" required><br>
        <label>Password:</label>
        <input type="password" name="password" required><br>
        <button type="submit">Login</button>
    </form>
    <?php if (!empty($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
</section>
</body>
</html>