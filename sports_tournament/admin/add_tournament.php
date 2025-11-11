<?php
include '../db.php'; // Database connection


$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $date = mysqli_real_escape_string($con, $_POST['date']);
    $time = mysqli_real_escape_string($con, $_POST['time']);
    $amount = mysqli_real_escape_string($con, $_POST['amount']);

    // Validation
    if (!$name || !$description || !$location || !$date || !$time || !$amount) {
        $error = "Please fill in all fields.";
    } else {
        $query = "INSERT INTO tournaments (name, description, location, date, time, amount) 
                  VALUES ('$name', '$description', '$location', '$date', '$time', '$amount')";
        if (mysqli_query($con, $query)) {
            $success = "Tournament created successfully!";
        } else {
            $error = "Error: " . mysqli_error($con);
        }
    }
}
?>
<?php
include 'header.php';
?>
<br><br><br><br>
<main id="main" class="main">
<div class="container mb-5" style="margin-bottom: 100px;">
    <!-- Page Title -->
    <h1 class="h3 text-center mb-4 text-primary">
        🎯 Create Tournament
    </h1>

    <!-- Form Card -->
    <div class="col-lg-8 m-auto p-4 bg-light rounded shadow-lg mb-5">

        <!-- Flash Messages -->
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ℹ️ <?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                ⚠️ <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Form Start -->
        <form method="POST" class="needs-validation mb-3" novalidate>
            <!-- Event Name -->
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Event Name</label>
                <input type="text" name="name" id="name" class="form-control border-0 shadow-sm" placeholder="E.g. Summer Championship" required>
                <div class="invalid-feedback">Please provide the event name.</div>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label fw-bold">Description</label>
                <textarea name="description" id="description" class="form-control border-0 shadow-sm" rows="3" placeholder="Describe your tournament..." required></textarea>
                <div class="invalid-feedback">Please provide a description.</div>
            </div>

            <!-- Location -->
            <div class="mb-3">
                <label for="location" class="form-label fw-bold">📍 Location</label>
                <input type="text" name="location" id="location" class="form-control border-0 shadow-sm" placeholder="Tournament venue" required>
                <div class="invalid-feedback">Please provide the location.</div>
            </div>

            <!-- Date, Time, Amount -->
            <div class="row mb-4">
                <!-- Date -->
                <div class="col-md-4 mb-3">
                    <label for="date" class="form-label fw-bold">📅 Date</label>
                    <input type="date" name="date" id="date" class="form-control border-0 shadow-sm" required>
                    <div class="invalid-feedback">Select a valid date.</div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const today = new Date().toISOString().split('T')[0];
                        document.getElementById('date').setAttribute('min', today);
                    });
                </script>

                <!-- Time -->
                <div class="col-md-4 mb-3">
                    <label for="time" class="form-label fw-bold">⏰ Time</label>
                    <input type="time" name="time" id="time" class="form-control border-0 shadow-sm" required>
                    <div class="invalid-feedback">Select a time.</div>
                </div>

                <!-- Amount -->
                <div class="col-md-4 mb-3">
                    <label for="amount" class="form-label fw-bold">💰 Entry Fee</label>
                    <input type="number" step="0.01" id="amount" name="amount" class="form-control border-0 shadow-sm" placeholder="e.g. 99.00" required>
                    <div class="invalid-feedback">Please enter an amount.</div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100 shadow">
                Create Tournament
            </button>
        </form>
    </div>
</div>
                </main>
<?php include 'footer.php'; ?>
