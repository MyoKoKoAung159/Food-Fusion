<?php
// session_start();
include 'header.php';
include './connection_db/connection_db.php';
$isLoggedIn = isset($_SESSION['user']);
$is_admin = isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin';

// Fetch all resources from the database
$query = "
    SELECT 
        dr.id AS resource_id, 
        dr.recipe_id, 
        dr.resource_type, 
        dr.description AS resource_description, 
        dr.file_path, 
        dr.uploaded_at, 
        r.title AS recipe_title, 
        r.description AS recipe_description, 
        r.image_url
    FROM 
        downloadable_resources dr
    JOIN 
        recipes r 
    ON 
        dr.recipe_id = r.id
";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

if ($is_admin) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $recipe_id = $_POST['recipe_id'];
        $resource_type = $_POST['resource_type'];
        $description = $_POST['description'];

        // Handle file upload
        $file_path = 'uploads/' . basename($_FILES['file_path']['name']);
        if (!move_uploaded_file($_FILES['file_path']['tmp_name'], $file_path)) {
            $_SESSION['error'] = "Failed to upload the file. Please try again.";
            exit;
        }

        try {
            $query = "INSERT INTO downloadable_resources (recipe_id, resource_type, description, file_path) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("isss", $recipe_id, $resource_type, $description, $file_path);
            $stmt->execute();
            $_SESSION['success'] = "Add download resource successful!";
        } catch (mysqli_sql_exception $e) {
            $_SESSION['error'] = "An error occurred while adding the resource: " . $e->getMessage();
        }
        echo '<script type="text/javascript">
            window.location.href = "culinary_resource.php";
          </script>';
        exit();
    }
}
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Culinary Resources</h2>
    <div class="mb-4">
        <?php if ($is_admin): ?>
            <!-- Add Recipe Button -->
            <button class="btn btn-primary btn-lg shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addResourceModal">
                <i class="bi bi-plus-circle"></i> Create Download Resource
            </button>
        <?php endif; ?>
    </div>

    <?php if (!$isLoggedIn): ?>
        <div class="alert alert-warning text-center" role="alert">
            Please log in to download resources.
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img
                            src="<?= !empty($row['image_url']) ? htmlspecialchars($row['image_url']) : 'images/default-image.jpg'; ?>"
                            class="card-img-top"
                            alt="<?= htmlspecialchars($row['recipe_title']); ?>"
                            style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($row['recipe_title']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars($row['recipe_description']); ?></p>
                            <h6 class="mt-2"><?= htmlspecialchars($row['resource_type']); ?></h6>
                            <p class="card-text"><?= htmlspecialchars($row['resource_description']); ?></p>
                            <small class="text-muted">Uploaded on: <?= $row['uploaded_at']; ?></small>
                            <div class="mt-auto">
                                <?php if ($isLoggedIn): ?>
                                    <a href="<?= htmlspecialchars($row['file_path']); ?>" class="btn btn-primary w-100 mt-3" download>Download</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary w-100 mt-3" disabled>Login to Download</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>No resources available. Please check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="addResourceModal" tabindex="-1" aria-labelledby="addResourceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="culinary_resource.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="addResourceModalLabel">Add Resource</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="recipe_id" class="form-label">Recipe ID</label>
                        <input type="number" class="form-control" id="recipe_id" name="recipe_id" required>
                    </div>
                    <div class="mb-3">
                        <label for="resource_type" class="form-label">Resource Type</label>
                        <input type="text" class="form-control" id="resource_type" name="resource_type" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="file_path" class="form-label">File</label>
                        <input type="file" class="form-control" id="file_path" name="file_path" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Resource</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>