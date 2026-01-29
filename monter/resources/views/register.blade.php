<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<form action="/register" method="POST">
    @csrf

    <input name="name" type="text" placeholder="Name" required><br><br>
    <input name="email" type="email" placeholder="Email" required><br><br>
    <input name="password" type="password" placeholder="Password" required><br><br>
    <input name="password_confirmation" type="password" placeholder="Confirm Password" required><br><br>
    <input name="phone" type="text" placeholder="Phone"><br><br>
    <input name="address" type="text" placeholder="Address"><br><br>

    <button>Register</button>
</form>

<p>Déjà un compte ? <a href="/login">Login</a></p>

</body>
</html>
