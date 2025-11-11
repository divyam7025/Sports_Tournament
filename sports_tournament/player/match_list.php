<?php
include '../db.php';
include 'header.php';

// Ensure player is logged in
if (!isset($_SESSION['player'])) {
    header("Location: login.php");
    exit();
}

$player = $_SESSION['player'];
$club_id = intval($player['club_id']); // player's club

// Fetch matches booked by player's club
$query = "
    SELECT b.booking_id, t.name AS tournament_name, t.date, t.time, t.location, t.description, b.booking_date AS booking_date
    FROM bookings b
    JOIN tournaments t ON b.tournament_id = t.tournament_id
    WHERE b.club_id = $club_id
    ORDER BY b.booking_date DESC
";

$result = mysqli_query($con, $query);
?>

<style>
    body {
        background-color: #121212;
        color: #e0e0e0;
    }
    .card {
        background-color: #1e1e1e;
        color: #fff;
    }
    .table thead {
        background-color: #333 !important;
        color: #fff !important;
    }
    .table tbody tr {
        background-color: #1e1e1e;
        color: #fff;
    }
    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    .modal-content {
        background-color: #1e1e1e;
        color: #fff;
    }
    .modal-header {
        border-bottom: 1px solid #444;
    }
    .modal-footer {
        border-top: 1px solid #444;
    }
</style>

<br><br><br><br><br><br>
<main id="main" class="main">
  <div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success">
            <i class="bi bi-trophy-fill me-2"></i>Your Club's Booked Matches
        </h2>
        <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if(mysqli_num_rows($result) > 0): ?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0 text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tournament</th>
                            <th>Date & Time</th>
                            <th>Location</th>
                            <th>Booking Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td>
                                <!-- Button trigger modal -->
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tournamentModal<?= $row['booking_id'] ?>">
                                    <?= htmlspecialchars($row['tournament_name']); ?>
                                </button>

                                <!-- Modal -->
                                <div class="modal fade" id="tournamentModal<?= $row['booking_id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $row['booking_id'] ?>" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                      <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title" id="modalLabel<?= $row['booking_id'] ?>"><?= htmlspecialchars($row['tournament_name']); ?> Details</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                      </div>
                                      <div class="modal-body">
                                        <p><strong>Date:</strong> <?= date('d-m-Y', strtotime($row['date'])); ?></p>
                                        <p><strong>Time:</strong> <?= htmlspecialchars($row['time']); ?></p>
                                        <p><strong>Location:</strong> <?= htmlspecialchars($row['location']); ?></p>
                                        <p><strong>Booking Date:</strong> <?= date('d-m-Y H:i', strtotime($row['booking_date'])); ?></p>
                                        <p><strong>Details:</strong> <?= htmlspecialchars($row['description']); ?></p>
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                            </td>
                            <td>
                                <?= date('d-m-Y', strtotime($row['date'])); ?><br>
                                <small><?= htmlspecialchars($row['time']); ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['location']); ?></td>
                            <td>
                                <small class="text-primary">
                                    <i class="bi bi-clock me-1"></i><?= date('d-m-Y H:i', strtotime($row['booking_date'])); ?>
                                </small>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-warning text-center">
        <i class="bi bi-info-circle-fill me-2"></i>No booked matches found for your club.
    </div>
    <?php endif; ?>
  </div>
</main>

<?php include 'footer.php'; ?>
