<?php
// session_start();
include 'header.php';
$isLoggedIn = isset($_SESSION['user']);
include './connection_db/connection_db.php';

// Fetch all resources from the database
$query = "SELECT id, resource_type, description, image_url, file_path, uploaded_at FROM educational_resources ORDER BY uploaded_at DESC";
$result = $conn->query($query);
?>

<div class="container">
    <h2 class="text-center mb-4">Educational Resources</h2>
    <?php if (!$isLoggedIn): ?>
        <div class="alert alert-warning text-center" role="alert">
            Pleale log in to download resources.
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card resource-card">
                        <div class="image-container">
                            <img src="<?= htmlspecialchars($row['image_url']); ?>" class="card-img-top" alt="Resource Image">
                            <div class="overlay">
                                <h5 class="overlay-title"><?= htmlspecialchars($row['resource_type']); ?></h5>
                                <p class="overlay-description"><?= htmlspecialchars($row['description']); ?></p>
                                <?php if ($isLoggedIn): ?>
                                    <a href="<?= htmlspecialchars($row['file_path']); ?>" class="btn btn-light download-btn" download>Download</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary" disabled>Login to Download</button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-footer text-muted text-center">
                            Uploaded on: <?= date('F j, Y', strtotime($row['uploaded_at'])); ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No resources available.</p>
        <?php endif; ?>
    </div>
</div>

<script>
    // Add ripple effect to download button
    document.querySelectorAll('.download-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            ripple.className = 'ripple';
            this.appendChild(ripple);

            const rect = this.getBoundingClientRect();
            ripple.style.left = `${e.clientX - rect.left}px`;
            ripple.style.top = `${e.clientY - rect.top}px`;

            setTimeout(() => ripple.remove(), 500); // Remove ripple after animation
        });
    });
</script>
<?php include 'footer.php'; ?>
