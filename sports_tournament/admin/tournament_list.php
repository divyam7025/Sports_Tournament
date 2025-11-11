<?php
include '../db.php'; // Database connection
include 'header.php';

// Fetch tournaments from database
$query = "SELECT * FROM tournaments ORDER BY date ASC, time ASC";
$result = mysqli_query($con, $query);
?>
<main id="main" class="main">
<div class="container mt-5 mb-5">
    <h2 class="mb-4 text-center text-primary">
        📅 Upcoming Tournaments
    </h2>

    <!-- Flash messages -->
    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            ✅ <?= htmlspecialchars($_GET['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Event Table -->
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle shadow-sm">
            <thead class="table-primary text-center">
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Date, Time & Location</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while($event = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <!-- Event Name -->
                            <td>
                                <strong><?= htmlspecialchars($event['name']) ?></strong>
                            </td>

                            <!-- Description -->
                            <td>
                                <small>
                                    <?= htmlspecialchars(strlen($event['description']) > 60 ? substr($event['description'], 0, 60) . "..." : $event['description']) ?>
                                </small>
                            </td>

                            <!-- Date, Time, and Location -->
                            <td>
                                <small>
                                    <i class="bi bi-calendar-event-fill text-primary"></i> <?= $event['date'] ?><br>
                                    <i class="bi bi-clock-fill text-secondary"></i> <?= $event['time'] ?><br>
                                    <i class="bi bi-geo-alt-fill text-danger"></i> <?= htmlspecialchars($event['location']) ?>
                                </small>
                            </td>

                            <!-- Amount -->
                            <td>
                                <strong>₹<?= number_format($event['amount'], 2) ?></strong>
                            </td>

                            <!-- Actions -->
                            <td class="text-center">
                                <a href="edit_tournament.php?tournament_id=<?= $event['tournament_id'] ?>" class="btn btn-sm btn-warning me-2" title="Edit Event">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="delete_tournament.php?tournament_id=<?= $event['tournament_id'] ?>" class="btn btn-sm btn-danger" title="Delete Event"
                                   onclick="return confirm('Are you sure you want to delete this event?');">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-emoji-frown fs-4"></i><br>
                            No tournaments found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
                </main>
<?php include 'footer.php'; ?>
