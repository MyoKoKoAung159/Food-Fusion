<?php
include 'header.php';
include './connection_db/connection_db.php';
$is_admin = isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin';
if ($is_admin) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $role = $_POST['role'];
        $bio = $_POST['bio'];
        $author_id = $_SESSION['user']['id'];

        // Handle image upload
        $profile_image = 'images/' . basename($_FILES['profile_image']['name']);
        move_uploaded_file($_FILES['profile_image']['tmp_name'], $profile_image);

        // Insert into database
        try {
            $insert_query = "INSERT INTO team_members (name, role, bio, profile_image, author_id, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ssssi", $name, $role, $bio, $profile_image, $author_id);
            $stmt->execute();
            $_SESSION['success'] = "Add team member successful!";
            echo '<script type="text/javascript">
                    window.location.href = "about_us.php";
                  </script>';
            exit;
        } catch (mysqli_sql_exception $e) {
            $_SESSION['error'] = "An error occurred while adding the team member: " . $e->getMessage();
            echo '<script type="text/javascript">
                    window.location.href = "about_us.php";
                  </script>';
            exit;
        }
    }
}
?>

<section class="about-us">
    <div class="container">
        <h1 class="text-center">About FoodFusion</h1>
        <p class="lead text-center">
            Welcome to FoodFusion, a culinary platform dedicated to promoting home cooking and culinary creativity among food enthusiasts.
        </p>

        <!-- Philosophy Section -->
        <div class="row">
            <div class="col-md-6 about1">
                <h2>Culinary Philosophy</h2>
                <p>
                    At FoodFusion, we believe that food is more than just sustenance—it’s a creative expression, a way to bring people together, and an essential part of every culture. Our culinary philosophy is rooted in the idea that cooking at home can be both fun and rewarding, no matter your skill level.
                </p>
                <p>
                    Our goal is to empower home cooks with the knowledge, tools, and inspiration they need to create delicious, healthy meals. We believe in using fresh, seasonal ingredients and embracing diverse cooking techniques from around the world. Whether you're a beginner or an experienced chef, FoodFusion is here to help you enhance your culinary skills.
                </p>
            </div>
            <div class="col-md-6">
                <img src="./images/about1.jpg" alt="Culinary Philosophy" class="img-fluid">
            </div>
        </div>

        <!-- Values Section -->
        <div class="row mt-5">
            <div class="col-md-6 about1">
                <h2>Our Values</h2>
                <ul>
                    <li><strong>Creativity:</strong> We encourage culinary experimentation and creativity in the kitchen.</li>
                    <li><strong>Community:</strong> FoodFusion is a space for food lovers to connect, share, and learn from one another.</li>
                    <li><strong>Inspiration:</strong> Our platform is designed to inspire home cooks with new ideas, recipes, and techniques.</li>
                    <li><strong>Sustainability:</strong> We promote sustainable cooking practices, including the use of local and seasonal ingredients.</li>
                    <li><strong>Inclusivity:</strong> FoodFusion welcomes cooks of all backgrounds and skill levels to join our community.</li>
                </ul>
            </div>
            <div class="col-md-6">
                <img src="./images/about2.jpg" alt="Our Values" class="img-fluid">
            </div>
        </div>
        <div>
            <?php if ($is_admin): ?>
                <!-- Add Team Member Button -->
                <button class="btn btn-primary btn-lg shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addTeamMemberModal">
                    <i class="bi bi-plus-circle"></i> Add Team Member
                </button>
            <?php endif; ?>
        </div>
        <!-- The Team Section -->
        <div class="row mt-5">
            <div class="col-12">
                <h2>The Team Behind FoodFusion</h2>
                <p>
                    FoodFusion is built by a passionate team of food lovers, chefs, and technology enthusiasts who are dedicated to creating a platform that fosters creativity and culinary exploration. Our team is committed to providing the best possible resources for home cooks, from recipes and cooking tutorials to community support and culinary tips.
                </p>
            </div>
        </div>

        <!-- Team Members -->
        <div class="row mt-4">
            <?php
            // Fetch team members from the database
            $query = "SELECT * FROM team_members";
            $result = mysqli_query($conn, $query);

            while ($team_member = mysqli_fetch_assoc($result)) {
                echo '<div class="col-md-4">';
                echo '<div class="team-member">';
                echo '<img src="' . $team_member['profile_image'] . '" alt="' . $team_member['name'] . '" class="img-fluid teamimg rounded-circle">';
                echo '<h3>' . $team_member['name'] . '</h3>';
                echo '<p>' . $team_member['role'] . '</p>';
                echo '<p>' . $team_member['bio'] . '</p>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>

        <!-- Call to Action -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <h3>Join the FoodFusion Community</h3>
                <p>Be part of our vibrant community of home cooks and culinary enthusiasts. Share your recipes, learn new techniques, and connect with like-minded food lovers!</p>
            </div>
        </div>

        <!-- Add Team Member Modal -->
        <div class="modal fade" id="addTeamMemberModal" tabindex="-1" aria-labelledby="addTeamMemberModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="about_us.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addTeamMemberModalLabel">Add Team Member</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Role</label>
                                <input type="text" class="form-control" id="role" name="role" required>
                            </div>
                            <div class="mb-3">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea class="form-control" id="bio" name="bio" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="profile_image" class="form-label">Profile Image</label>
                                <input type="file" class="form-control" id="profile_image" name="profile_image" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Add Team Member</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include the footer
include 'footer.php';
?>