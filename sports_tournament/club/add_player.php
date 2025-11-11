<?php
include '../db.php';
include 'header.php';

// Ensure club is logged in
if (!isset($_SESSION['club'])) {
    header("Location: login.php");
    exit();
}

$club = $_SESSION['club'];
$club_id = intval($club['club_id']);

$success = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_player'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);
    $address = mysqli_real_escape_string($con, $_POST['address']);

    if (!preg_match("/^[6789][0-9]{9}$/", $phone)) {
        $error = "Invalid phone number format.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $cpassword) {
        $error = "Passwords do not match.";
    } else {
        $check = mysqli_query($con, "SELECT * FROM players WHERE username='$username' OR email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Username or Email already exists.";
        } else {
            $query = "INSERT INTO players (club_id, name, username, phone, email, password, address) 
                      VALUES ('$club_id', '$name', '$username', '$phone', '$email', '$password', '$address')";
            if (mysqli_query($con, $query)) {
                $success = "Player added successfully!";
            } else {
                $error = "Error: " . mysqli_error($con);
            }
        }
    }
}
?>
<br><br><br>
<div class="d-flex justify-content-center align-items-center mt-5 mb-5">
    <div class="card bg-dark text-light shadow-lg p-4" style="width: 380px; border-radius: 15px;">
        <h4 class="text-center mb-4 fw-bold">Add New Player</h4>

        <?php if($success): ?>
            <div class="alert alert-success rounded-pill text-center"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger rounded-pill text-center"><?= $error ?></div>
        <?php endif; ?>
<form method="post">
    <div class="mb-3">
        <label class="form-label text-muted small">Full Name</label>
        <input type="text" name="name" class="form-control bg-secondary text-light border-0 shadow-sm rounded-pill" placeholder="Enter full name" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-muted small">Username</label>
        <input type="text" name="username" class="form-control bg-secondary text-light border-0 shadow-sm rounded-pill" placeholder="Choose username" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-muted small">Phone</label>
        <input type="text" name="phone" class="form-control bg-secondary text-light border-0 shadow-sm rounded-pill" placeholder="10-digit phone" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-muted small">Email</label>
        <input type="email" name="email" class="form-control bg-secondary text-light border-0 shadow-sm rounded-pill" placeholder="Enter email" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-muted small">Password</label>
        <input type="password" name="password" class="form-control bg-secondary text-light border-0 shadow-sm rounded-pill" placeholder="Enter password" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-muted small">Confirm Password</label>
        <input type="password" name="cpassword" class="form-control bg-secondary text-light border-0 shadow-sm rounded-pill" placeholder="Re-enter password" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-muted small">Address</label>
        <textarea name="address" class="form-control bg-secondary text-light border-0 shadow-sm rounded-pill" rows="2" placeholder="Enter address" required></textarea>
    </div>

    <button type="submit" name="add_player" class="btn btn-success w-100 shadow-sm rounded-pill">Add Player</button>
</form>

    </div>
</div>

<?php include 'footer.php'; ?>
