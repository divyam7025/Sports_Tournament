<?php
include 'header.php';
include '../db.php';

// Fetch tournaments from DB
$sql = "SELECT * FROM tournaments ORDER BY date ASC";
$result = mysqli_query($con, $sql);
?>

<div class="container py-5">
    <div class="main" style="height: 70px;"></div>
    <div class="pt-4 pb-2 text-center">
        <h2 class="text-primary fw-bold display-6">📅 Upcoming Tournaments</h2>
        <p class="text-muted">Don't miss your chance to compete!</p>
    </div>

    <div class="col-6 m-auto">
        <?php if(isset($_SESSION['message'])): ?>
            <div class="alert alert-success" role="alert" id="success-message">
                <?= $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    const message = document.getElementById('success-message');
                    if(message){
                        setTimeout(() => { message.style.display = 'none'; }, 3000);
                    }
                });
            </script>
        <?php endif; ?>
    </div>

    <!-- Tournament Cards -->
    <div class="row g-4">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($event = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-6 col-lg-6">
                <div class="card border-0 shadow-lg h-100 hover-shadow" style="transition: transform 0.3s;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary fw-bold mb-1"><?= $event['name']; ?></h5>

                        <p class="card-text text-dark mb-3">
                            <?= substr($event['description'], 0, 100); ?>
                            <?php if(strlen($event['description']) > 100) echo '...'; ?>
                        </p>

                        <ul class="list-unstyled small mb-4">
                            <li class="mb-1">
                                <i class="bi bi-calendar-event-fill text-primary me-2"></i>
                                <strong>Date:</strong> <?= $event['date']; ?>
                            </li>
                            <li class="mb-1">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                <strong>Location:</strong> <?= $event['location']; ?>
                            </li>
                        </ul>

                        <!-- Booking Button -->
                        <div class="ms-auto">
                            <a href="book.php?t_id=<?= $event['tournament_id']; ?>" class="btn btn-secondary w-50">
                                📝 Book Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted">
                <i class="bi bi-emoji-frown fs-4"></i><br>
                No tournaments found.
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.hover-shadow:hover {
    transform: scale(1.03);
    box-shadow: 0 0.5rem 1.2rem rgba(199, 13, 84, 0.15) !important;
}
.btn-secondary:hover{
    background-color: rgb(243, 49, 88);
    color: black;
}
</style>

<?php include 'footer.php'; ?>
