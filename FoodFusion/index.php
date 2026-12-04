<?php
// Start session and include database connection
include './connection_db/connection_db.php';

// Fetch featured recipes and upcoming events from the database
$recipes_query = "SELECT id, title, description, category, image_url FROM recipes ORDER BY created_at DESC LIMIT 3";
$recipes_result = $conn->query($recipes_query);

$events_query = "SELECT event_name, description, event_date FROM events ORDER BY event_date ASC LIMIT 5";
$events_result = $conn->query($events_query);
include 'header.php';
?>
<!-- Hero Section -->
<section class="custom-hero bg-light text-center py-5 position-relative">
    <!-- Text Section -->
    <div id="dynamicTextContainer" class="custom-hero-text container position-absolute top-50 start-50 translate-middle text-center animate-fade-bounce">
        <h1 class="display-4 custom-colorful-text" id="dynamicHeading">Welcome to FoodFusion</h1>
        <p class="lead custom-colorful-text" id="dynamicParagraph">Your hub for culinary creativity and community. Explore, share, and celebrate the art of cooking!</p>
        <?php if ($isLoggedIn): ?>
            <span class="me-3 lead custom-colorful-text">Thank you for joining with us</span>
        <?php else: ?>
            <button class="btn btn-primary btn-lg mb-4" data-bs-toggle="modal" data-bs-target="#registerModal">Join Us</button>
        <?php endif; ?>
    </div>

    <!-- Carousel Section -->
    <div id="customHeroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="./images/Delicious-Mangalore-Foods.png" class="d-block w-100 custom-carousel-image animate-zoom" alt="Delicious Dish 1">
            </div>
            <div class="carousel-item">
                <img src="./images/depositphotosheader2.jpg" class="d-block w-100 custom-carousel-image animate-zoom" alt="Delicious Dish 2">
            </div>
            <div class="carousel-item">
                <img src="./images/header3.jpg" class="d-block w-100 custom-carousel-image animate-zoom" alt="Delicious Dish 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#customHeroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#customHeroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- News Feed Section -->
<section class="news-feed py-5">
    <div class="container">
        <h2 class="mb-4 text-center">Featured Recipes</h2>
        <div class="row">
            <?php if ($recipes_result->num_rows > 0): ?>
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
    </div>
</section>

<!-- Events Carousel -->
<section class="events-carousel py-5 bg-dark text-white">
    <div class="container">
        <h2 class="mb-4 text-center">Upcoming Cooking Events</h2>
        <div id="eventsCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php if ($events_result->num_rows > 0): ?>
                    <?php $active = true; ?>
                    <?php while ($event = $events_result->fetch_assoc()): ?>
                        <div class="carousel-item <?= $active ? 'active' : ''; ?>">
                            <div class="d-flex flex-column align-items-center">
                                <h3><?= htmlspecialchars($event['event_name']); ?></h3>
                                <p><?= htmlspecialchars($event['description']); ?></p>
                                <span class="badge bg-primary"><?= htmlspecialchars($event['event_date']); ?></span>
                            </div>
                        </div>
                        <?php $active = false; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center">No events available.</p>
                <?php endif; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#eventsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#eventsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<!-- Footer -->


<!-- Cookie Consent -->
<div id="cookieConsent" class="cookie-consent bg-dark text-white p-3 position-fixed bottom-0 start-50 translate-middle-x">
    <div class="d-flex justify-content-between align-items-center">
        <span>We use cookies to improve your experience. By using our site, you accept our <a href="privacy_policy.php" class="text-info">Privacy Policy</a>.</span>
        <button id="acceptCookies" class="btn btn-info btn-sm">Accept</button>
    </div>
</div>
<?php include './footer.php'; ?>