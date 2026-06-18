<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body style="padding: 20px; font-family: sans-serif;">
    <h2>Login</h2>

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <form action="/auth" method="POST">
        @csrf
        Email <br> <input type="email" name="email" required> <br><br>
        Password <br> <input type="password" name="password" required> <br><br>
        <button type="submit">Login</button>
    </form>
    <br>
    <a href="/registration">Belum punya akun? Register</a>
</body>
</html>