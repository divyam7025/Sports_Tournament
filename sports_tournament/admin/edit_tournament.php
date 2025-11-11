<?php
include '../db.php';
include 'header.php';

$success = $error = "";

// Get tournament ID
if (!isset($_GET['tournament_id'])) {
    header("Location: tournament_list.php");
    exit;
}

$t_id = intval($_GET['tournament_id']);

// Fetch existing tournament
$result = mysqli_query($con, "SELECT * FROM tournaments WHERE tournament_id=$t_id");
if (mysqli_num_rows($result) == 0) {
    $error = "Tournament not found.";
} else {
    $tournament = mysqli_fetch_assoc($result);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $amount = $_POST['amount'];

    if (empty($name) || empty($description) || empty($location) || empty($date) || empty($time) || empty($amount)) {
        $error = "All fields are required.";
    } else {
        $update = mysqli_query($con, "UPDATE tournaments SET 
            name='$name', 
            description='$description', 
            location='$location', 
            date='$date', 
            time='$time', 
            amount='$amount'
            WHERE tournament_id=$t_id"
        );

        if ($update) {
            $success = "Tournament updated successfully!";
            // Refresh tournament data
            $tournament = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM tournaments WHERE tournament_id=$t_id"));
        } else {
            $error = "Error: " . mysqli_error($con);
        }
    }
}
?>
<main id="main" class="main">
<div class="container my-5">
    <h2 class="text-center text-primary mb-4">Edit Tournament</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="col-lg-8 m-auto p-4 bg-light rounded shadow-sm">
        <form method="POST" class="needs-validation" novalidate>
            <!-- Event Name -->
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Event Name</label>
                <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($tournament['name']) ?>" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label fw-bold">Description</label>
                <textarea name="description" id="description" class="form-control" rows="3" required><?= htmlspecialchars($tournament['description']) ?></textarea>
            </div>

            <!-- Location -->
            <div class="mb-3">
                <label for="location" class="form-label fw-bold">Location</label>
                <input type="text" name="location" id="location" class="form-control" value="<?= htmlspecialchars($tournament['location']) ?>" required>
            </div>

            <!-- Date, Time, Amount -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="date" class="form-label fw-bold">Date</label>
                    <input type="date" name="date" id="date" class="form-control" value="<?= $tournament['date'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="time" class="form-label fw-bold">Time</label>
                    <input type="time" name="time" id="time" class="form-control" value="<?= $tournament['time'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="amount" class="form-label fw-bold">Entry Fee</label>
                    <input type="number" name="amount" id="amount" class="form-control" value="<?= $tournament['amount'] ?>" step="0.01" required>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Update Tournament
                </button>
                <a href="tournament_list.php" class="btn btn-secondary btn-lg px-5 ms-2">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </form>
    </div>
</div>
    </main>
<?php include 'footer.php'; ?>
