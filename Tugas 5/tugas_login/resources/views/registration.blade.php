<!DOCTYPE html>
<html>
<head><title>Registration</title></head>
<body style="padding: 20px; font-family: sans-serif;">
    <h2>Registration</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="/register" method="POST">
        @csrf
        Email <br> <input type="email" name="email" required> <br><br>
        Nama <br> <input type="text" name="name" required> <br><br>
        Password <br> <input type="password" name="password" required> <br><br>
        <button type="submit">Register</button>
    </form>
    <br>
    <a href="/login">Sudah punya akun? Login</a>
</body>
</html>