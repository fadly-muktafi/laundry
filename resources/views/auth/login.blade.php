<!DOCTYPE html>
<html>
<head>
    <title>Login Laundry</title>
</head>
<body>
    <h2>Login</h2>

    @if ($errors->has('loginError'))
        <p style="color:red;">{{ $errors->first('loginError') }}</p>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf
        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>
