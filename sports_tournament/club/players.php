<?php
include '../db.php'; // DB connection
include 'header.php';

// Ensure club is logged in
if (!isset($_SESSION['club'])) {
    header("Location: login.php");
    exit();
}

$club = $_SESSION['club'];
$club_id = intval($club['club_id']); // logged-in club's ID

// Fetch players only for this club
$query = "SELECT * FROM players WHERE club_id = $club_id ORDER BY player_id DESC";
$result = mysqli_query($con, $query);
?>

<div class="container py-5">
    <div class="main mt-3" style="height: 80px;"></div>

    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold display-6">
            <i class="bi bi-people-fill me-2"></i>My Team Members
        </h2>
        <a href="add_player.php" class="btn btn-primary shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Add New Player
        </a>
    </div>

    <!-- Card and Table -->
    <div class="card shadow border-0">
        <div class="card-body">
            <?php if(mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-center text-primary">
                            <th scope="col">#</th>
                            <th scope="col">Player Details</th>
                            <th scope="col" style="width: 25%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $count = 1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <th scope="row" class="text-center"><?= $count++ ?></th>
                            <td>
                                <h6 class="text-dark"><strong><?= htmlspecialchars($row['name']) ?></strong><br>
                                    <span class="text-muted"><i class="bi bi-envelope"></i> <?= htmlspecialchars($row['email']) ?></span><br>
                                    <span class="text-muted"><i class="bi bi-telephone"></i> <?= htmlspecialchars($row['phone']) ?></span>
                                </h6>
                            </td>
                            <td class="text-center">
                                <a href="pl_delete.php?player_id=<?= $row['player_id'] ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Are you sure you want to delete this player?');">
                                   <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <h5 class="text-muted">No players found for your club.</h5>
                <p><a href="add_player.php" class="btn btn-outline-primary mt-3">Add Your First Player</a></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>
