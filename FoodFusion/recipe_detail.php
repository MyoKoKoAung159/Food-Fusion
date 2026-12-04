<?php
include './connection_db/connection_db.php';

// Pagination setup
$recipes_per_page = 9; // Number of recipes per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $recipes_per_page;

// Check if search term is provided
$search_term = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';

// If search term is provided, search for recipes
if ($search_term) {
    $search_query = "SELECT * FROM recipes WHERE title LIKE ? OR description LIKE ? OR ingredients LIKE ? ORDER BY created_at DESC LIMIT ?, ?";
    $stmt = $conn->prepare($search_query);
    $search_param = "%" . $search_term . "%";
    $stmt->bind_param("ssssi", $search_param, $search_param, $search_param, $offset, $recipes_per_page);
    $stmt->execute();
    $search_result = $stmt->get_result();

    // Fetch total number of search results for pagination
    $total_search_query = "SELECT COUNT(*) AS total FROM recipes WHERE title LIKE ? OR description LIKE ? OR ingredients LIKE ?";
    $stmt = $conn->prepare($total_search_query);
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    $stmt->execute();
    $total_search_result = $stmt->get_result()->fetch_assoc()['total'];

    $total_pages = ceil($total_search_result / $recipes_per_page);
} else {
    // Fetch total number of recipes for pagination if no search term is provided
    $total_recipes_query = "SELECT COUNT(*) AS total FROM recipes";
    $total_recipes_result = $conn->query($total_recipes_query);
    $total_recipes = $total_recipes_result->fetch_assoc()['total'];
    $total_pages = ceil($total_recipes / $recipes_per_page);

    // Fetch recipes for the current page without search
    $recipes_query = "SELECT id, title, description, category, image_url FROM recipes ORDER BY created_at DESC LIMIT ?, ?";
    $stmt = $conn->prepare($recipes_query);
    $stmt->bind_param("ii", $offset, $recipes_per_page);
    $stmt->execute();
    $recipes_result = $stmt->get_result();
}
include 'header.php';
$is_admin = isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin';
if ($is_admin) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $ingredients = $_POST['ingredients'];
        $instructions = $_POST['instructions'];
        $category = $_POST['category'];
        $difficulty = $_POST['difficulty'];
        $author_id = $_SESSION['user']['id'];
        $prep_time = $_POST['prep_time'];
        $cook_time = $_POST['cook_time'];
        $servings = $_POST['servings'];
        $video_url = !empty($_POST['video_url']) ? $_POST['video_url'] : null;
        $image_url = 'images/' . basename($_FILES['image_url']['name']);
        move_uploaded_file($_FILES['image_url']['tmp_name'], $image_url);
        $insert_query = "INSERT INTO recipes (title, description, ingredients, instructions, category, difficulty, author_id, created_at, image_url, video_url, prep_time, cook_time, servings) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("ssssssissiii", $title, $description, $ingredients, $instructions, $category, $difficulty, $author_id, $image_url, $video_url, $prep_time, $cook_time, $servings);
        // $stmt->execute();
        if ($stmt->execute()) {
            $_SESSION['success'] = "Add Recipe successful!";
            echo '<script type="text/javascript">
            window.location.href = "recipe_detail.php";
          </script>';
            exit;
        } else {
            $_SESSION['error'] = "An error occurred. Please try again later.";
            echo '<script type="text/javascript">
            window.location.href = "recipe_detail.php";
          </script>';
            exit;
        }
    }
}
?>

<div class="container py-5">
    <h1 class="mb-4">Recipe Collection</h1>
    <div class="mb-4">
        <?php if ($is_admin): ?>
            <!-- Add Recipe Button -->
            <button class="btn btn-primary btn-lg shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addRecipeModal">
                <i class="bi bi-plus-circle"></i> Add Recipe
            </button>
        <?php endif; ?>
    </div>
    <?php if ($search_term): ?>
        <div class="container">
            <!-- <h2>Search Results for "<?= htmlspecialchars($search_term) ?>"</h2> -->
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if (isset($search_result) && $search_result->num_rows > 0): ?>
            <?php while ($recipe = $search_result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <?php if (!empty($recipe['image_url'])): ?>
                            <img src="<?= htmlspecialchars($recipe['image_url']); ?>" class="card-img-top fixed-height" alt="<?= htmlspecialchars($recipe['title']); ?>">
                        <?php else: ?>
                            <img src="default-image.jpg" class="card-img-top fixed-height" alt="Default Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($recipe['title']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars($recipe['description']); ?></p>
                            <span class="badge bg-info"><?= htmlspecialchars($recipe['category']); ?></span>
                            <a href="recipe_detail.php?id=<?= $recipe['id']; ?>" class="btn btn-primary mt-3">View Recipe</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php elseif (isset($recipes_result) && $recipes_result->num_rows > 0): ?>
            <?php while ($recipe = $recipes_result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <?php if (!empty($recipe['image_url'])): ?>
                            <img src="<?= htmlspecialchars($recipe['image_url']); ?>" class="card-img-top fixed-height" alt="<?= htmlspecialchars($recipe['title']); ?>">
                        <?php else: ?>
                            <img src="default-image.jpg" class="card-img-top fixed-height" alt="Default Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($recipe['title']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars($recipe['description']); ?></p>
                            <span class="badge bg-info"><?= htmlspecialchars($recipe['category']); ?></span>
                            <a href="recipe_collection.php?id=<?= $recipe['id']; ?>" class="btn btn-primary mt-3">View Recipe</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No recipes available.</p>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?search=<?= urlencode($search_term); ?>&page=<?= $page - 1; ?>">Previous</a></li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?search=<?= urlencode($search_term); ?>&page=<?= $i; ?>"><?= $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <li class="page-item"><a class="page-link" href="?search=<?= urlencode($search_term); ?>&page=<?= $page + 1; ?>">Next</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

<!-- Add Recipe Modal -->
<div class="modal fade" id="addRecipeModal" tabindex="-1" aria-labelledby="addRecipeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="recipe_detail.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRecipeModalLabel">Add Recipe</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="ingredients" class="form-label">Ingredients</label>
                        <textarea class="form-control" id="ingredients" name="ingredients" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="instructions" class="form-label">Instructions</label>
                        <textarea class="form-control" id="instructions" name="instructions" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="appetizer">Appetizer</option>
                            <option value="main course">Main Course</option>
                            <option value="dessert">Dessert</option>
                            <option value="beverage">Beverage</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="difficulty" class="form-label">Difficulty</label>
                        <select class="form-select" id="difficulty" name="difficulty" required>
                            <option value="easy">Easy</option>
                            <option value="medium">Medium</option>
                            <option value="hard">Hard</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="image_url" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image_url" name="image_url" required>
                    </div>
                    <div class="mb-3">
                        <label for="video_url" class="form-label">Video URL (optional)</label>
                        <input type="url" class="form-control" id="video_url" name="video_url">
                    </div>
                    <div class="mb-3">
                        <label for="prep_time" class="form-label">Prep Time (minutes)</label>
                        <input type="number" class="form-control" id="prep_time" name="prep_time" required>
                    </div>
                    <div class="mb-3">
                        <label for="cook_time" class="form-label">Cook Time (minutes)</label>
                        <input type="number" class="form-control" id="cook_time" name="cook_time" required>
                    </div>
                    <div class="mb-3">
                        <label for="servings" class="form-label">Servings</label>
                        <input type="number" class="form-control" id="servings" name="servings" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Recipe</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>