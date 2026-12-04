<?php
// session_start();

// Check if the user is logged in
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit();
// }

// Include database connection
include './connection_db/connection_db.php';

// Fetch recipe details using the ID from the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $recipe_id = intval($_GET['id']);
    $recipe_query = "SELECT * FROM recipes WHERE id = ?";
    $stmt = $conn->prepare($recipe_query);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $recipe_result = $stmt->get_result();

    if ($recipe_result->num_rows > 0) {
        $recipe = $recipe_result->fetch_assoc();
    } else {
        echo "Recipe not found.";
        exit();
    }
} else {
    echo "Invalid recipe ID.";
    exit();
}

include 'header.php';
?>

<div class="container">
    <h1><?= htmlspecialchars($recipe['title']); ?></h1>
    <img src="<?= htmlspecialchars($recipe['image_url']); ?>" alt="<?= htmlspecialchars($recipe['title']); ?>" class="img-fluid">
    <p><strong>Description:</strong> <?= htmlspecialchars($recipe['description']); ?></p>
    <p><strong>Ingredients:</strong> <?= nl2br(htmlspecialchars($recipe['ingredients'])); ?></p>
    <p><strong>Instructions:</strong> <?= nl2br(htmlspecialchars($recipe['instructions'])); ?></p>
    <p><strong>Category:</strong> <?= htmlspecialchars($recipe['category']); ?></p>
    <p><strong>Difficulty:</strong> <?= htmlspecialchars($recipe['difficulty']); ?></p>
    <p><strong>Preparation Time:</strong> <?= htmlspecialchars($recipe['prep_time']); ?> minutes</p>
    <p><strong>Cooking Time:</strong> <?= htmlspecialchars($recipe['cook_time']); ?> minutes</p>
    <p><strong>Servings:</strong> <?= htmlspecialchars($recipe['servings']); ?></p>
    <a href="<?= htmlspecialchars($recipe['video_url']); ?>" target="_blank" class="btn btn-primary">Watch Video</a>
    <a href="recipe_detail.php" class="btn btn-primary">Back to Recipes</a>
</div>

<?php
include 'footer.php';
?>