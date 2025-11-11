<?php

include '../db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Secure Portal</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-card {
      background: #fff;
      border-radius: 20px;
      padding: 40px 30px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      transition: transform 0.3s ease-in-out;
    }
    .login-card:hover {
      transform: translateY(-5px);
    }
    .login-card h3 {
      font-weight: bold;
      color: #2a5298;
    }
    .form-control {
      border-radius: 50px;
      padding: 12px 20px;
    }
    .btn-custom {
      background: #2a5298;
      border: none;
      border-radius: 50px;
      padding: 12px;
      font-size: 16px;
      font-weight: bold;
      color: #fff;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background: #1e3c72;
    }
    .alert {
      border-radius: 50px;
      padding: 10px 20px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-5 col-md-7 col-sm-10">
      <div class="login-card text-center">
        <h3 class="mb-4"><i class="fas fa-user-circle"></i> Login</h3>
        <p class="text-muted">Enter your username & password</p>

        <?php if (!empty($error)) : ?>
          <div class="alert alert-danger text-center"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)) : ?>
          <div class="alert alert-success text-center" id="success-message"><?php echo $success; ?></div>
          <script>
            setTimeout(() => {
              document.getElementById('success-message').style.display = 'none';
            }, 3000);
          </script>
        <?php endif; ?>

        <form action="" method="post">
          <div class="mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
              <input type="text" class="form-control" name="username" placeholder="Username" required>
            </div>
          </div>

          <div class="mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
              <input type="password" class="form-control" name="password" placeholder="Password" required>
            </div>
          </div>

          <button type="submit" name="submit" class="btn btn-custom w-100">Login</button>
        </form>

        <div class="mt-3">
          <p class="text-muted">Don't have an account? <a href="registration.php" class="fw-bold text-decoration-none" style="color:#2a5298;">Sign Up</a></p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
if (isset($_POST['submit'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  
  $sql = mysqli_query($con, "SELECT * FROM tbl_login WHERE username='$username' AND password='$password' AND status='approve'");
  $n = mysqli_num_rows($sql);

  if ($n > 0) {
    $row = mysqli_fetch_array($sql);
    $_SESSION['admin'] = $row;
    header("location:home.php");
    exit();
  } else {
    echo "<script>alert('Invalid username or password...'); window.location.href='index.php';</script>";
  }
}
?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
