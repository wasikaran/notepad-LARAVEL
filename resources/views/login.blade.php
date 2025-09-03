<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Log In</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #373b44, #4286f4);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .card {
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    .form-control:focus {
      box-shadow: 0 0 10px #4286f4;
    }
  </style>
</head>
<body>
  <div class="card p-4 col-md-6 col-lg-4 col-sm-10 bg-white">
    <h3 class="text-center mb-4">Welcome Back</h3>
    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" name="email" required />
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required />
      </div>

      <button type="submit" class="btn btn-primary w-100">Log In</button>

      <div class="text-center mt-3">
        Don't have an account? <a href="{{ route('signup') }}">Sign Up</a>
      </div>
    </form>
  </div>
</body>
</html>
