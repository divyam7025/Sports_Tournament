<?php
include 'db.php';
include 'header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name      = mysqli_real_escape_string($con, $_POST['name']);
    $username  = mysqli_real_escape_string($con, $_POST['username']);
    $phone     = mysqli_real_escape_string($con, $_POST['phone']);
    $email     = mysqli_real_escape_string($con, $_POST['email']);
    $password  = mysqli_real_escape_string($con, $_POST['password']);
    $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);
    $address   = mysqli_real_escape_string($con, $_POST['address']);

    // Check if passwords match
    if ($password !== $cpassword) {
        $error = "Passwords do not match!";
    } else {
        // Check if username/email already exists
        $check = mysqli_query($con, "SELECT * FROM club_registration WHERE username='$username' OR email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Username or Email already exists!";
        } else {
            // Store password as plain text (⚠️ unsafe, demo only)
            $query = "INSERT INTO club_registration (name, username, phone, email, password, address, status) 
                      VALUES ('$name', '$username', '$phone', '$email', '$password', '$address', 'Pending')";
            if (mysqli_query($con, $query)) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Error: " . mysqli_error($con);
            }
        }
    }
}
?>

<!-- Hero Header -->
<div class="container-fluid bg-dark text-white py-5 mt-3" 
     style="background: linear-gradient(to right, #0f2027, #203a43, #2c5364);">
  <div class="container text-center">
    <h1 class="display-4 fw-bold mt-5">Become a Club Today!</h1>
  </div>
</div>

<!-- Registration Card -->
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-lg border-0 rounded-4 bg-light bg-opacity-75">
        <div class="card-body p-5">

          <?php if (!empty($success)): ?>
            <div class="alert alert-success text-center"><?php echo $success; ?></div>
          <?php endif; ?>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?php echo $error; ?></div>
          <?php endif; ?>

          <form action="" method="post" id="registrationForm" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required>
                  <label for="name" class="text-light"><i class="fas fa-user me-2"></i>Full Name</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                  <label for="username" class="text-light"><i class="fas fa-user-tag me-2"></i>Username</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone Number" required>
                  <label for="phone" class="text-light"><i class="fas fa-phone-alt me-2"></i>Phone Number</label>
                </div>
                <div id="phoneError" class="text-danger small"></div>
              </div>
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                  <label for="email" class="text-light"><i class="fas fa-envelope me-2"></i>Email</label>
                </div>
                <div id="emailError" class="text-danger small"></div>
              </div>
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="password" class="form-control" id="password1" name="password" placeholder="Password" required>
                  <label for="password1" class="text-light"><i class="fas fa-lock me-2"></i>Password</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="password" class="form-control" id="password2" name="cpassword" placeholder="Confirm Password" required>
                  <label for="password2" class="text-light"><i class="fas fa-lock me-2"></i>Confirm Password</label>
                </div>
                <div id="passwordError" class="text-danger small"></div>
              </div>
              <div class="col-12">
                <div class="form-floating">
                  <textarea class="form-control" id="address" name="address" placeholder="address" style="height: 100px" required></textarea>
                  <label for="address" class="text-light"><i class="fas fa-map-marker-alt me-2"></i>Address</label>
                </div>
              </div>
            </div>
            <div class="text-center mt-4">
              <button type="submit" class="btn btn-primary btn-lg px-5">
                <i class="fas fa-user-plus me-2"></i>Register
              </button>
            </div>
          </form>

          <div class="text-center mt-4">
            <p class="mb-0">Already have an account? 
              <a href="login.php" class="text-decoration-none fw-bold">Login here</a>
            </p>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<!-- Validation Script -->
<script>
  function validateForm() {
    let isValid = true;

    const phone = document.getElementById('phone').value;
    const phoneError = document.getElementById('phoneError');
    phoneError.textContent = '';
    if (!/^[6789]\d{9}$/.test(phone)) {
      phoneError.textContent = 'Phone number must be 10 digits and start with 6, 7, 8, or 9.';
      isValid = false;
    }

    const email = document.getElementById('email').value;
    const emailError = document.getElementById('emailError');
    emailError.textContent = '';
    const emailPattern = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
    if (!emailPattern.test(email)) {
      emailError.textContent = 'Please enter a valid email address.';
      isValid = false;
    }

    const password1 = document.getElementById('password1').value;
    const password2 = document.getElementById('password2').value;
    const passwordError = document.getElementById('passwordError');
    passwordError.textContent = '';
    if (password1 !== password2) {
      passwordError.textContent = 'Passwords do not match.';
      isValid = false;
    }

    return isValid;
  }
</script>
