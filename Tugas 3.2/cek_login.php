<?php
session_start();
if (isset($_POST['username'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    if (isset($_SESSION['user_data']) && 
        $_SESSION['user_data']['username'] == $u && 
        $_SESSION['user_data']['password'] == $p) {
        echo "welcome " . $u;
         // 2311102239_Farhan Nafi
    } else {
        echo "wrong username/password";
    }
}
?>