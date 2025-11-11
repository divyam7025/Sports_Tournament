<?php
include '../db.php';
include 'header.php';

// Fetch clubs for filter
$clubs = mysqli_query($con, "SELECT club_id, name FROM club_registration ORDER BY name ASC");

// Handle filter
$selected_club = isset($_GET['club_id']) ? intval($_GET['club_id']) : 0;

$where = "";
if ($selected_club > 0) {
    $where = "WHERE p.club_id = $selected_club";
}

// Fetch players with club info
$query = "
    SELECT p.*, c.name AS club_name, c.email AS club_email 
    FROM players p
    JOIN club_registration c ON p.club_id = c.club_id
    $where
    ORDER BY c.name, p.player_id DESC
";
$result = mysqli_query($con, $query);
?>

<main id="main" class="main">
<div class="container py-5">

    <h2 class="text-primary fw-bold display-6 mb-4">
        <i class="bi bi-people-fill me-2"></i>Players by Club
    </h2>

    <!-- Filter -->
    <form method="get" class="mb-4 d-flex align-items-center">
        <label class="me-2 fw-bold">Select Club:</label>
        <select name="club_id" class="form-select w-auto me-2" onchange="this.form.submit()">
            <option value="0">All Clubs</option>
            <?php while($club = mysqli_fetch_assoc($clubs)): ?>
                <option value="<?= $club['club_id'] ?>" <?= $selected_club==$club['club_id']?'selected':'' ?>>
                    <?= htmlspecialchars($club['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <?php if($selected_club>0): ?>
            <a href="admin_players.php" class="btn btn-outline-secondary btn-sm">Reset</a>
        <?php endif; ?>
    </form>

    <div class="card shadow border-0">
        <div class="card-body">
            <?php if(mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-center text-primary">
                            <th>#</th>
                            <th>Player</th>
                            <th>Contact</th>
                            <th>Club</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $count = 1; 
                        while($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td class="text-center fw-bold"><?= $count++ ?></td>
                            <td>
                                <strong class="text-dark"><?= htmlspecialchars($row['name']) ?></strong><br>
                                <span class="badge bg-info">@<?= htmlspecialchars($row['username']) ?></span>
                            </td>
                            <td>
                                <i class="bi bi-envelope text-primary"></i> <?= htmlspecialchars($row['email']) ?><br>
                                <i class="bi bi-telephone text-success"></i> <?= htmlspecialchars($row['phone']) ?>
                            </td>
                            <td>
                                <strong class="text-primary"><?= htmlspecialchars($row['club_name']) ?></strong><br>
                                <span class="text-muted"><i class="bi bi-building"></i> <?= htmlspecialchars($row['club_email']) ?></span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <h5 class="text-muted">No players found.</h5>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</main>

<?php include 'footer.php'; ?>
