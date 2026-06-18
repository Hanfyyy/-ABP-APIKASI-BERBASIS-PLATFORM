<!DOCTYPE html>
<html>
<head>
    <title>Login AJAX</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>Login</h2>
    <form id="form1">
        Username: <input type="text" name="username" required><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="button" id="shoutbutton">Login</button>
        <a href="register.php">Register</a>
    </form>

    <div id="data"></div> <script>
    $(document).ready(function() {
        $("#shoutbutton").click(function() {
            $.ajax({
                 // 2311102239_Farhan Nafi
                type: "POST", 
                url: "cek_login.php",
                data: $("#form1").serialize(),
                success: function(rsp) {
                    $("#data").html("<div>"+rsp+"</div>"); // Partial update [cite: 171]
                }
            });
        });
    });
    </script>
</body>
</html>