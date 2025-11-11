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

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback_submit'])) {
    $feedback = mysqli_real_escape_string($con, $_POST['feedback']);

    if ($feedback) {
        $insert = "INSERT INTO feedback (club_id, feedback, date) VALUES ('$club_id', '$feedback', NOW())";
        if (mysqli_query($con, $insert)) {
            $success = "✅ Feedback submitted successfully!";
        } else {
            $error = "Error: " . mysqli_error($con);
        }
    } else {
        $error = "Please enter your feedback.";
    }
}

// Fetch previous feedbacks by this club
$feedbacks_query = mysqli_query($con, "
    SELECT feedback, reply, date 
    FROM feedback 
    WHERE club_id = '$club_id' 
    ORDER BY date DESC
");
?>
<br><br><br>
  <div class="container mt-5">
    <h2 class="text-center text-success mb-4">💬 Club Feedback Portal</h2>

    <div class="row">
      <!-- Left: Submit Feedback -->
      <div class="col-lg-5 mb-4">
        <div class="card shadow-lg border-0">
          <div class="card-header bg-success text-white d-flex align-items-center justify-content-center">
            <i class="bi bi-chat-left-text me-2 fs-4"></i>
            <span class="fs-5 fw-bold">Submit Feedback</span>
          </div>
          <div class="card-body p-4 bg-light">
            <?php if ($success): ?>
                <div class="alert alert-success rounded-pill"><?= $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger rounded-pill"><?= $error; ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Your Feedback</label>
                    <textarea name="feedback" rows="5" 
                        placeholder="Write your feedback..." 
                        required
                        style="
                            width: 100%;
                            padding: 12px;
                            font-size: 1rem;
                            color: black;
                            background-color: #fff;
                            border: 2px solid #28a745;
                            border-radius: 8px;
                            box-shadow: 2px 2px 6px rgba(0,0,0,0.1);
                            resize: none;
                        "></textarea>
                </div>
                <button type="submit" name="feedback_submit" class="btn btn-success w-100 shadow-sm">
                    <i class="bi bi-send-fill me-2"></i>Submit Feedback
                </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Right: Previous Feedbacks -->
      <div class="col-lg-7 mb-4">
        <div class="card shadow-lg border-0">
          <!-- Match color scheme to left card -->
          <div class="card-header bg-success text-white d-flex align-items-center justify-content-center">
            <i class="bi bi-list-check me-2 fs-4"></i>
            <span class="fs-5 fw-bold">Previous Feedbacks & Replies</span>
          </div>
          <div class="card-body p-4 bg-light">
            <?php if(mysqli_num_rows($feedbacks_query) > 0): ?>
                <div class="list-group">
                    <?php while($row = mysqli_fetch_assoc($feedbacks_query)): ?>
                        <div class="list-group-item mb-2 shadow-sm">
                            <small class="text-muted"><?= date('d-m-Y H:i', strtotime($row['date'])); ?></small>
                            <p class="mb-1 fw-bold"><?= htmlspecialchars($row['feedback']); ?></p>
                            <?php if($row['reply']): ?>
                                <div class="alert alert-success p-2 mt-2 mb-0">Admin Reply: <?= htmlspecialchars($row['reply']); ?></div>
                            <?php else: ?>
                                <span class="text-muted small">No reply yet</span>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning text-center mb-0">No feedback submitted yet.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>

    </div>
  </div>



<?php include 'footer.php'; ?>
