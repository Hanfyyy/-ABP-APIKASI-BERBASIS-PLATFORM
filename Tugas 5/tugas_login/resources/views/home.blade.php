<!DOCTYPE html>
<html>
<head><title>Home</title></head>
<body style="padding: 20px; font-family: sans-serif;">
    <h2>Selamat datang, {{ Auth::user()->name }}</h2>
    <br>
    <a href="/logout"><button>Logout</button></a>
</body>
</html>