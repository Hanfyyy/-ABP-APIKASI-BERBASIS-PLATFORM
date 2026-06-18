<?php
session_start();

$message = "";

if (isset($_POST['send'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $_SESSION['registered_user'] = [
        'username' => $username,
        'password' => $password
    ];

    $message = "user is added";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    <form method="post">
        <label>Username</label><br>
        <input type="text" name="username" required><br> 
        <label>Password</label><br>
        <input type="password" name="password" required><br><br> 
        <button type="submit" name="send">Send</button>
    </form>

    <?php if ($message): ?>
        <p><?php echo $message; ?> <a href="login.php">Login</a></p>
    <?php endif; ?>
</body>
</html>