<?php
session_start();
if (isset($_SESSION['user'])) {
  header("Location: ../../index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Absensi</title>
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/css/style.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-card {
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      overflow: hidden;
    }

    .login-card .card-header {
      background: #2575fc;
      color: #fff;
      font-weight: bold;
      font-size: 1.2rem;
      text-align: center;
    }

    .login-card .card-body {
      padding: 2rem;
    }

    .login-card .btn-primary {
      background: #6a11cb;
      border: none;
      transition: all 0.3s;
    }

    .login-card .btn-primary:hover {
      background: #2575fc;
    }

    .alert {
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-5">
        <div class="card login-card">
          <div class="card-body">
            <h4 class="mb-5 text-center text-dark font-weight-bold">
              LOGIN ADMIN / GURU
            </h4>
            <?php if (isset($_GET['error'])): ?>
              <div class="alert alert-danger">Username atau Password salah</div>
            <?php endif; ?>
            <form action="./login.php" method="POST">
              <div class="mb-3">
                <label class="form-label font-weight-bold">Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label font-weight-bold">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-primary w-100 font-weight-bold">Login</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>