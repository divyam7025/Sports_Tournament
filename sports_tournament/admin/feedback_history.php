<?php
include '../db.php';
include 'header.php';

// Fetch all feedbacks
$result = mysqli_query($con, "
    SELECT f.feedback_id, f.feedback, f.reply, f.date, c.name
    FROM feedback f
    JOIN club_registration c ON f.club_id = c.club_id
    WHERE f.reply IS NOT NULL AND f.reply != ''
    ORDER BY f.date DESC
");
?>

<main id="main" class="main">
  <div class="container mt-5">
    <h2 class="text-center text-success mb-4">📜 Feedback History</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="list-group">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="list-group-item mb-2 shadow-sm">
                    <small class="text-muted"><?= date('d-m-Y H:i', strtotime($row['date'])); ?> | <?= htmlspecialchars($row['name']); ?></small>
                    <p class="mb-1 fw-bold">Feedback: <?= htmlspecialchars($row['feedback']); ?></p>
                    <div class="alert alert-success p-2 mb-0">Reply: <?= htmlspecialchars($row['reply']); ?></div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center mb-0">No feedbacks with replies found.</div>
    <?php endif; ?>
  </div>
</main>

<?php include 'footer.php'; ?>
