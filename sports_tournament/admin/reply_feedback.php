<?php
include '../db.php';
include 'header.php';

// Handle reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_submit'])) {
    $reply = mysqli_real_escape_string($con, $_POST['reply']);
    $feedback_id = (int)$_POST['feedback_id'];

    if ($reply) {
        $update = "UPDATE feedback SET reply = '$reply' WHERE feedback_id = $feedback_id";
        if (mysqli_query($con, $update)) {
            $_SESSION['success'] = "✅ Reply sent successfully!";
        } else {
            $_SESSION['error'] = "Error: " . mysqli_error($con);
        }
    } else {
        $_SESSION['error'] = "Reply cannot be empty.";
    }

    header("Location:reply_feedback.php");
    exit();
}

// Fetch only unreplied feedbacks
$result = mysqli_query($con, "
    SELECT f.feedback_id, f.feedback, f.date, c.name
    FROM feedback f
    JOIN club_registration c ON f.club_id = c.club_id
    WHERE f.reply IS NULL OR f.reply = ''
    ORDER BY f.date ASC
");
?>

<main id="main" class="main">
  <div class="container mt-5">
    <h2 class="text-center text-primary mb-4">💬 New Feedbacks</h2>

    <!-- Flash messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-success text-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Club Name</th>
                        <th>Feedback</th>
                        <th>Action</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="text-center">
                            <td><?= $row['feedback_id']; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td class="text-wrap"><?= htmlspecialchars($row['feedback']); ?></td>
                            <td>
                                <form method="post" class="d-flex flex-column gap-2">
                                    <input type="hidden" name="feedback_id" value="<?= $row['feedback_id']; ?>">
                                    <textarea name="reply" class="form-control" rows="2" placeholder="Type your reply..." required></textarea>
                                    <button type="submit" name="reply_submit" class="btn btn-sm btn-primary">Reply</button>
                                </form>
                            </td>
                            <td><?= date('d-m-Y H:i', strtotime($row['date'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">No new feedbacks.</div>
    <?php endif; ?>
  </div>
</main>

<?php include 'footer.php'; ?>
