<?php
include '../db.php';
include 'header.php';

if (!isset($_SESSION['club'])) {
    header("Location: login.php");
    exit();
}

$club = $_SESSION['club'];
$club_id = intval($club['club_id']);

// Fetch matches with tournament details
$query = "
    SELECT b.booking_id, b.booking_date, 
           t.name AS tournament_name, t.date, t.time, t.location
    FROM bookings b
    INNER JOIN tournaments t ON b.tournament_id = t.tournament_id
    WHERE b.club_id = '$club_id'
    ORDER BY b.booking_date DESC
";
$result = mysqli_query($con, $query);

?>
<br><br><br>
<main id="main" class="main">
    <br><br><br>
<div class="container mt-4">
    <h2 class="mb-4 text-success">
        <i class="bi bi-trophy-fill me-2"></i>Tournament Match Details
    </h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle shadow-sm bg-white">
                <thead class="table-success text-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col"><i class="bi bi-award me-1"></i>Tournament</th>
                        <th scope="col"><i class="bi bi-calendar-event me-1"></i>Date & Time</th>
                        <th scope="col"><i class="bi bi-geo-alt-fill me-1"></i>Location</th>
                        <th scope="col"><i class="bi bi-calendar-check me-1"></i>Booking Date</th>
                    </tr>
                </thead>
                <tbody class="text-dark">
                    <?php $count = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $count++ ?></td>
                            <td><?= htmlspecialchars($row['tournament_name']) ?></td>
                            <td>
                                <?= htmlspecialchars($row['date']) ?><br>
                                <small><?= htmlspecialchars($row['time']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['location']) ?></td>
                            <td>
                                <small class="text-primary">
                                    <i class="bi bi-clock me-1"></i><?= htmlspecialchars($row['booking_date']) ?>
                                </small>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>No tournament bookings found.
        </div>
    <?php endif; ?>
</div>
</main>

<?php include 'footer.php'; ?>
