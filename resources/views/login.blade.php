<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Aplikasi Perpustakaan</title>
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <style>
    body{background:#f8f9fa;} .card{border-radius:20px;overflow:hidden;} .btn-primary{border-radius:50px;}
  </style>
</head>
<body class="d-flex align-items-center justify-content-center" style="height: 100vh;">
  <div class="col-md-4">
    <div class="card shadow">
      <div class="card-body p-5 text-center">
        <h3 class="mb-4">Selamat Datang</h3>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        <form action="{{ route('login') }}" method="POST">@csrf
          <div class="form-floating mb-3">
            <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
            <label for="email">Email</label>
          </div>
          <div class="form-floating mb-4">
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            <label for="password">Password</label>
          </div>
          <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Login</button>
          <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
        </form>
      </div>
    </div>
  </div>
  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
