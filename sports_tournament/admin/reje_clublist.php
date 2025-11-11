<?php

include "../db.php";


?>
<?php

include "header.php";
?>
<main id="main" class="main">
<div class="container mt-5">

    <!-- Success Message Alert -->
    <div class="col-md-8 mx-auto">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-danger shadow-sm" role="alert" id="success-message">
                ❌ <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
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

    <!-- Card with Rejected Clubs -->
    <div class="card shadow-lg border-0">
        <div class="card-header text-dark text-center bg-warning">
            <h4>Rejected Clubs List</h4>
        </div>

        <div class="card-body">
            <?php
            $sql = mysqli_query($con, "SELECT * FROM club_registration WHERE status='rejected'");
            if (mysqli_num_rows($sql) > 0):
            ?>
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-danger">
                        <tr>
                            <th>🔢 SL No</th>
                            <th>🏷️ Club Name</th>
                            <th>📞 Contact Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($sql)):
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>
                                <strong>📞:</strong> <?php echo htmlspecialchars($row['phone']); ?><br>
                                <strong>📧:</strong> <?php echo htmlspecialchars($row['email']); ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="text-center mt-4">
                    <h5 class="text-light bg-danger p-2 rounded">🚫 No rejected clubs found.</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</main>

<?php
include "footer.php";
?>
