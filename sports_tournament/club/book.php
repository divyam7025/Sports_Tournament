<?php
include '../db.php';
include 'header.php';

if (!isset($_SESSION['club'])) {
    header("Location: login.php");
    exit();
}

$club = $_SESSION['club'];
$club_id = intval($club['club_id']);

$success = "";
$error = "";

// Ensure tournament id is passed
if (!isset($_GET['t_id'])) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Tournament ID not provided.</div></div>");
}
$tournament_id = intval($_GET['t_id']);

// Fetch tournament details
$tournament_query = mysqli_query($con, "SELECT * FROM tournaments WHERE tournament_id = '$tournament_id'");
$tournament = mysqli_fetch_assoc($tournament_query);

if (!$tournament) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Tournament not found.</div></div>");
}

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $upi = mysqli_real_escape_string($con, $_POST['upi']);
    $amount = $tournament['amount']; // Take from tournament table to prevent cheating

    if (!$upi) {
        $error = "Please enter your UPI ID.";
    } else {
        $query = "INSERT INTO bookings (tournament_id, club_id, upi, amount) 
                  VALUES ('$tournament_id', '$club_id', '$upi', '$amount')";
        if (mysqli_query($con, $query)) {
            $success = "Booking successful! ✅";
        } else {
            $error = "Error: " . mysqli_error($con);
        }
    }
}
?>

<br><br><br>
<main id="main" class="main">
<div class="container mb-5">
<br><br><br>
    <h2 class="text-center text-primary mb-4">🎯 Tournament Booking</h2>

    <!-- Flash Messages -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- Left Side: Booking Form -->
        <div class="col-lg-5 mb-4">
            <div class="bg-light rounded shadow p-4 h-100">
                <h4 class="text-center text-success mb-3">💳 Confirm Your Booking</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label for="upi" class="form-label fw-bold">Enter UPI ID</label>
                        <input type="text" name="upi" id="upi" class="form-control border-0 shadow-sm" placeholder="example@upi" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">✅ Pay & Book</button><br><br>
                     <a href="tournaments.php" class="btn btn-secondary w-100">⬅ Back</a>
                </form>
            </div>
        </div>

        <!-- Right Side: Tournament Details (Black Theme) -->
        <div class="col-lg-7 mb-4">
            <div class="bg-dark text-white rounded shadow p-4 h-100">
                <h4 class="mb-3"><?= htmlspecialchars($tournament['name']) ?></h4>
                <p class="text-light"><?= htmlspecialchars($tournament['description']) ?></p>
                
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item bg-dark text-white border-secondary"><strong>📍 Location:</strong> <?= htmlspecialchars($tournament['location']) ?></li>
                    <li class="list-group-item bg-dark text-white border-secondary"><strong>📅 Date:</strong> <?= $tournament['date'] ?></li>
                    <li class="list-group-item bg-dark text-white border-secondary"><strong>⏰ Time:</strong> <?= $tournament['time'] ?></li>
                    <li class="list-group-item bg-dark text-white border-secondary"><strong>💰 Entry Fee:</strong> ₹<?= $tournament['amount'] ?></li>
                </ul>

                <div class="text-center mt-4">
                    <img src="https://img.icons8.com/fluency/200/trophy.png" alt="Tournament" class="img-fluid" style="max-height:180px;">
                </div>
            </div>
        </div>
    </div>
</div>
</main>

<?php include 'footer.php'; ?>
