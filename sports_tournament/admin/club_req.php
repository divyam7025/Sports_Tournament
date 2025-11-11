<?php

include "../db.php"; // your DB connection file


// Handle Approve/Reject actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $club_id = intval($_POST['club']);
    $action = $_POST['action'];

    if ($action === 'approve') {
        $sql = "UPDATE club_registration SET status='approved' WHERE club_id=$club_id";
        mysqli_query($con, $sql);
        $_SESSION['message'] = "✅ Club approved successfully!";
    } elseif ($action === 'reject') {
        $sql = "UPDATE club_registration SET status='rejected' WHERE club_id=$club_id";
        mysqli_query($con, $sql);
        $_SESSION['message'] = "❌ Club rejected successfully!";
    }

    header("Location: club_req.php");
    exit();
}

// Fetch pending club requests
$result = mysqli_query($con, "SELECT * FROM club_registration WHERE status='pending'");
?>
<?php
include "header.php";
?>
<main id="main" class="main">
<div class="container mt-5">

    <!-- Success Message -->
    <div class="col-6 m-auto">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success" role="alert" id="success-message">
                <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']);
                ?>
            </div>
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    const messageElement = document.getElementById('success-message');
                    if (messageElement) {
                        setTimeout(() => {
                            messageElement.style.display = 'none';
                        }, 3000);
                    }
                });
            </script>
        <?php endif; ?>
    </div>

    <!-- Card with Club Requests Table -->
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4>Club Registration Requests</h4>
        </div>

        <div class="card-body">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact Details</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($club = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>🏷️ <?php echo htmlspecialchars($club['name']); ?></td>
                            <td>
                                <strong>Phone:</strong> <?php echo htmlspecialchars($club['phone']); ?><br>
                                <strong>Email:</strong> <?php echo htmlspecialchars($club['email']); ?>
                            </td>
                            <td>
                                <form method="post" action="club_req.php" style="display:inline-block;">
                                    <input type="hidden" name="club" value="<?php echo $club['club_id']; ?>">
                                    <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">
                                        Approve
                                    </button>
                                </form>

                                <form method="post" action="club_req.php" style="display:inline-block;">
                                    <input type="hidden" name="club" value="<?php echo $club['club_id']; ?>">
                                    <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">
                                        Reject
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="text-center mt-3">
                    <h5 class="text-center text-light bg-danger"> 🚫 No new requests</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</main>

<?php include "footer.php"; ?>
