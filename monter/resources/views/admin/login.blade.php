<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

  <div class="card shadow p-4" style="width: 380px;">
    <h3 class="text-center mb-3">Login</h3>
    <p class="text-center text-muted">Sign in to your account</p>
 
    <!-- message de error -->
    @if(Session::has('error_message'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Erreur :</strong> {{ Session::get('error_message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

    <!-- Erreurs de validation -->
    @if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Erreurs :</strong>
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif 


<form action="{{ route('admin.login.request') }}" method="POST">
  @csrf

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input name="email" type="email" class="form-control" placeholder="Enter your email" required>
  </div>

  <div class="mb-3">
    <label class="form-label">mot de passe</label>
    <input type="password" name="mot_de_passe" class="form-control" placeholder="Mot de passe" required>

  </div>

  <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="remember" id="remember">
    <label class="form-check-label" for="remember">
      Remember me
    </label>
  </div>

  <button type="submit" class="btn btn-primary w-100">
    Sign In
  </button>
</form>


  </div>

</body>
</html>
