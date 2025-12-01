<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('styles/styles.css') }}">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ url('/') }}">
<img src="{{ asset('assets/finditlogo.png') }}" alt="Logo" style="height: 40px; width: auto; margin-right: 8px;">
      </a>
    </div>
  </nav>

  <div class="container vh-100 d-flex flex-column justify-content-center">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h1 class="fw-bold mb-3" style="color: #174D94;">Welcome Back!</h1>
        <p class="mb-4">Enter your details to continue</p>

        @if (session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>

          <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
        </form>

        <div class="text-center mt-3">
          Don’t have an account yet?
         <a href="{{ url('/register') }}" class="fw-semibold">Sign up</a>
        </div>
      </div>

      <div class="col-md-6 text-center">
        <img src="{{ asset('assets/logo.png') }}" class="img-fluid" alt="Login Illustration" style="max-height: 350px;">

      </div>
    </div>
  </div>
</body>
</html>
