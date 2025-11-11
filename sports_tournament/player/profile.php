<?php
include '../db.php';

if (!isset($_SESSION['player'])) {
    header("location: index.php");
    exit();
}

$user = $_SESSION['player'];
$user_id = $user['player_id']; 

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $sql = "UPDATE players SET 
              name='$name',
              address='$address',
              phone='$phone',
              email='$email'
            WHERE player_id='$user_id'";
    
    if (mysqli_query($con, $sql)) {
        $result = mysqli_query($con, "SELECT * FROM players WHERE player_id='$user_id'");
        $_SESSION['player'] = mysqli_fetch_assoc($result);
        $success = "✅ Profile updated successfully.";
    } else {
        $error = "❌ Failed to update profile.";
    }
}
?>

<?php include 'header.php'; ?>

<br><br><br>

<div class="container-fluid text-center py-5" style="background: #111;">
    <h1 class="display-4 fw-bold text-light"> Welcome, <?php echo $user['name']; ?>!</h1>
    <p class="lead text-secondary">Manage and update your profile details below.</p>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden bg-dark text-light">
                <div class="card-header text-center bg-black text-warning py-4">
                    <h5 class="fw-bold m-0">Profile Details</h5>
                </div>

                <div class="card-body p-4">
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php elseif (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="post" onsubmit="return validateProfileForm();">

                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" id="name" class="form-control bg-black text-white border-secondary" name="name" value="<?php echo $user['name']; ?>" placeholder="Full Name" required>
                                    <label for="name" class="text-dark">👤 Full Name</label>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" id="phone" class="form-control bg-black text-white border-secondary" name="phone" value="<?php echo $user['phone']; ?>" placeholder="Phone Number" required>
                                    <label for="phone" class="text-dark">📞 Phone Number</label>
                                    <div id="phoneError" class="text-danger small"></div>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" id="email" class="form-control bg-black text-white border-secondary" name="email" value="<?php echo $user['email']; ?>" placeholder="Email" required>
                                    <label for="email" class="text-dark">✉️ Email</label>
                                    <div id="emailError" class="text-danger small"></div>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea id="address" name="address" class="form-control bg-black text-white border-secondary" placeholder="Address" rows="3" required><?php echo $user['address']; ?></textarea>
                                    <label for="address" class="text-dark">🏠 Address</label>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center mt-4">
                            <button type="submit" name="update" class="btn btn-warning btn-lg px-5 fw-bold shadow-sm">
                                💾 Update Profile
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function validateProfileForm() {
    let isValid = true;

    const phone = document.getElementById('phone').value;
    const phoneError = document.getElementById('phoneError');
    phoneError.textContent = '';
    if (!/^[6789]\d{9}$/.test(phone)) {
        phoneError.textContent = '⚠️ Phone number must be 10 digits & start with 6, 7, 8, or 9.';
        isValid = false;
    }

    const email = document.getElementById('email').value;
    const emailError = document.getElementById('emailError');
    emailError.textContent = '';
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        emailError.textContent = '⚠️ Please enter a valid email (example@gmail.com).';
        isValid = false;
    }

    return isValid;
}
</script>

<style>
body {
    background-color: #000 !important;
    color: #eee !important;
}
.card {
    background: #111 !important;
}
.form-control {
    border-radius: 10px;
}
.form-floating label {
    font-weight: 600;
}
.btn-warning:hover {
    background-color: #ffb703 !important;
    transform: scale(1.05);
}
</style>

<?php include 'footer.php'; ?>
