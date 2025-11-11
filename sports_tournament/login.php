<?php

ob_start();
include 'db.php';
include 'header.php';
?>

<!-- Header Start -->
<div class="container-fluid about-header bg-dark text-white py-1">
  <div class="container py-5 text-center">
    <h1 class="display-5 font-weight-bold text-light mt-5">Welcome Back!</h1>
    <p class="lead">Enter your credentials to access your account.</p>
  </div>
</div>
<!-- Header End -->

<div class="container d-flex justify-content-center align-items-center" style="min-height: 75vh;">
  <div class="row justify-content-center w-100">
    <!-- Login Form Column -->
    <div class="col-lg-6 col-md-8 col-sm-12">
      <section>
        <div class="bg-light shadow-lg rounded-lg p-5">
          <h4 class="text-center text-dark mb-4 font-weight-bold">Login to Your Account</h4>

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

          <form action="" method="post" id="login-form">
            <!-- Username Input -->
            <div class="form-group mb-4">
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" class="form-control form-control-lg rounded-pill border-0 bg-light text-dark shadow-sm"
                       id="username" name="username" required placeholder="Username">
              </div>
            </div>

            <!-- Password Input -->
            <div class="form-group mb-4">
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control form-control-lg rounded-pill border-0 bg-light text-dark shadow-sm"
                       id="password" name="password" required placeholder="Password">
              </div>
            </div>

            <!-- Login Button -->
            <div class="text-center">
              <button class="btn btn-primary w-100 rounded-pill shadow-lg mt-4 py-2" type="submit" name="submit">Login</button>
            </div>
          </form>

          <!-- Register Link -->
          
        </div>
      </section>
    </div>
  </div>
</div>

<?php
if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    // Club Login
    $sql_club = mysqli_query($con, "SELECT * FROM club_registration WHERE username='$username' AND password='$password' AND status='approved'");
    if (mysqli_num_rows($sql_club) > 0) {
        $row = mysqli_fetch_array($sql_club);
        $_SESSION['club'] = $row;
        header("location:club/index.php");
        exit();
    }


 $sql_player = mysqli_query($con, "SELECT * FROM players WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($sql_player) > 0) {
        $row = mysqli_fetch_array($sql_player);
        $_SESSION['player'] = $row;
        header("location:player/index.php");
        exit();
    }
    // Invalid Login
    echo '<script>alert("Invalid username or password"); window.location.href="login.php";</script>';
}
?>

<?php include 'footer.php'; ?>
