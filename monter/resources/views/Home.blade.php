<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>

<h2>Bienvenue {{ auth()->user()->name }}</h2>

<p>Email : {{ auth()->user()->email }}</p>
<p>Phone : {{ auth()->user()->phone ?? 'N/A' }}</p>
<p>Address : {{ auth()->user()->address ?? 'N/A' }}</p>

<form action="/logout" method="POST">
    @csrf
    <button>Logout</button>
</form>

</body>
</html>
