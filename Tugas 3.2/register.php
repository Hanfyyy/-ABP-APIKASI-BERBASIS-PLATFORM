<?php
session_start();
if (isset($_POST['send'])) {
    $_SESSION['user_data'] = [
        'username' => $_POST['username'],
        'password' => $_POST['password']
    ];
    echo "user is added <a href='login.php'>Login</a>";
}
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Register</h2>
    <form method="post">
        Username: <input type="text" name="username" required><br>
         // 2311102239_Farhan Nafi
        Password: <input type="password" name="password" required><br>
        <button type="submit" name="send">Send</button>
    </form>
</body>
</html>