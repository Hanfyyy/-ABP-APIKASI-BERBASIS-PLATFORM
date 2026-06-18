<?php
session_start();

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($_SESSION['registered_user']) && 
        $_SESSION['registered_user']['username'] === $username && 
        $_SESSION['registered_user']['password'] === $password) {
        
        $message = "welcome " . $username;
    } else {
        $message = "wrong username/password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="post">
        <label>Username</label><br>
        <input type="text" name="username" required><br>
        <label>Password</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit" name="login">Login</button>
        <a href="register.php">Register</a>
    </form>

    <?php if ($message): ?>
        <p><strong><?php echo $message; ?></strong></p>
    <?php endif; ?>
</body>
</html>