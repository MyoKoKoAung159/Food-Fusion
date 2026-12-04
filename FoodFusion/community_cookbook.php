<?php
// session_start();
include 'header.php';
$isLoggedIn = isset($_SESSION['user']);
include './connection_db/connection_db.php';
//Pagination setup start
$limit = 6; // Number of posts per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Current page
$offset = ($page - 1) * $limit; // Offset for SQL query

// Total records count
$total_query = "SELECT COUNT(*) AS total FROM community_posts";
$total_result = $conn->query($total_query);
$total_row = $total_result->fetch_assoc();
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $limit); // Calculate total pages
//Pagination setup end

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_post'])) {
        $title = htmlspecialchars($_POST['title']);
        $content = htmlspecialchars($_POST['content']);
        $user_id = $_SESSION['user']['id'];
        $photo = null;

        if (!$isLoggedIn || !isset($_SESSION['user']['id'])) {
            $_SESSION['error'] = "You must be logged in to post.";
            echo '<script type="text/javascript">
            window.location.href = "index.php";
          </script>';
            exit;
        }

        if (!empty($_FILES['photo']['name'])) {
            $targetDir = "images/";
            $targetFile = $targetDir . basename($_FILES['photo']['name']);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

            if (getimagesize($_FILES['photo']['tmp_name']) === false) {
                echo "<div class='alert alert-danger'>File is not an image.</div>";
                $uploadOk = 0;
            }
            if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                echo "<div class='alert alert-danger'>Sorry, only JPG, JPEG, PNG & GIF files are allowed.</div>";
                $uploadOk = 0;
            }
            if ($uploadOk === 1 && move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
                $photo = $targetFile;
            }
        }

        if (!empty($title) && !empty($content)) {
            try {
                $stmt = $conn->prepare("INSERT INTO community_posts (user_id, title, content, created_at, photo) VALUES(?, ?, ?, NOW(), ?)");
                // Bind parameters
                $stmt->bind_param("isss", $user_id, $title, $content, $photo);

                // Execute the query
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    echo "<div class='alert alert-success'>Post created successfully!</div>";
                } else {
                    echo "<div class='alert alert-danger'>Failed to create post.</div>";
                }
                // Close the statement
                $stmt->close();
            } catch (PDOException $e) {
                echo "<div class='alert alert-danger'>Error creating post: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        } else {
            error_log("Execute failed: " . $stmt->error);
            $_SESSION['error'] = "Error: " . $stmt->error;
            echo '<script type="text/javascript">
            window.location.href = "index
            .php";
          </script>';
            exit;
        }
    } elseif (isset($_POST['delete_post_id'])) {
        // Delete post logic
        $post_id = (int)$_POST['delete_post_id'];
        $stmt = $conn->prepare("DELETE FROM community_posts WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $post_id, $_SESSION['user']['id']);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "<div class='alert alert-success'>Post deleted successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Failed to delete post or unauthorized action.</div>";
        }
        $stmt->close();
    }
}

// Fetch posts for the current page
$query = "SELECT community_posts.id,community_posts.user_id, community_posts.title, community_posts.content, community_posts.created_at, community_posts.photo, users.first_name, users.last_name 
          FROM community_posts 
          JOIN users ON community_posts.user_id = users.id 
          ORDER BY community_posts.created_at DESC 
          LIMIT $limit OFFSET $offset";
$result = $conn->query($query);
?>

<!-- Post Submission Form -->
<div class="container mt-4">
    <?php if ($isLoggedIn): ?>
        <h2>Share Your Recipe, Tip, or Experience</h2>
        <?php if (isset($_SESSION['success'])): ?>
            <div id="success-alert" class="alert alert-success" role="alert">
                <?= $_SESSION['success']; ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div id="error-alert" class="alert alert-danger" role="alert">
                <?= $_SESSION['error']; ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- New Post Button -->
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#newPostModal">Create New Post</button>

        <!-- Modal for New Post -->
        <div class="modal fade" id="newPostModal" tabindex="-1" aria-labelledby="newPostModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="newPostModalLabel">Create a New Post</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="community_cookbook.php" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="title" class="form-label">Post Title</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="photo" class="form-label">Upload Image</label>
                                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                            </div>
                            <button type="submit" name="create_post" class="btn btn-primary">Post</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="container mt-4 alert alert-warning">
            <h2>Please log in to post content.</h2>
        </div>
    <?php endif; ?>
</div>

<div class="container">
    <br>
    <!-- Blog Section -->
    <h2 class="text-center mb-4">Community Posts</h2>
    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($post = $result->fetch_assoc()): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <?php if (!empty($post['photo'])): ?>
                            <img src="<?= htmlspecialchars($post['photo']); ?>" class="card-img-top postimage img-fluid" alt="Post Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($post['title']); ?></h5>
                            <p class="card-text">
                                <span id="shortContent<?= $post['id']; ?>">
                                    <?= nl2br(htmlspecialchars(substr($post['content'], 0, 100))) . '...'; ?>
                                </span>
                                <span id="fullContent<?= $post['id']; ?>" style="display: none;">
                                    <?= nl2br(htmlspecialchars($post['content'])); ?>
                                </span>
                                <a href="javascript:void(0);" onclick="toggleContent(<?= $post['id']; ?>)" id="toggleButton<?= $post['id']; ?>" class="toggle-link">See More</a>
                            </p>
                        </div>
                        <div class="card-footer text-muted">
                            <small>
                                By <?= htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?>
                                | <?= date('F j, Y', strtotime($post['created_at'])); ?>
                            </small>
                            <?php if ($isLoggedIn && $post['user_id'] == $_SESSION['user']['id']): ?>
                                <!-- Edit and Delete Buttons -->
                                <div class="mt-2">
                                    <form method="POST" action="community_cookbook.php" class="d-inline">
                                        <input type="hidden" name="delete_post_id" value="<?= $post['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this post?');">Delete</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No posts available. Be the first to share!</p>
        <?php endif; ?>
    </div>
</div>

<!-- pagination link -->
<div class="container mt-4">
    <nav>
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>


<!-- Display Community Posts -->
<!-- <h2>Recent Posts</h2>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($post = $result->fetch_assoc()): ?>
            <div class="post">
                <h3><?= htmlspecialchars($post['title']); ?></h3>
                <p><strong>By:</strong> <?= htmlspecialchars($post['username']); ?> | <strong>Posted on:</strong> <?= $post['created_at']; ?></p>
                <p><?= nl2br(htmlspecialchars($post['content'])); ?></p>
            </div>
            <hr>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No posts available. Be the first to share!</p>
    <?php endif; ?> -->
</div>



<script>
    function toggleForm() {
        var form = document.getElementById('postForm');
        if (form.style.display === 'none') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }

    // Fade-out success alert
    setTimeout(() => {
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            successAlert.classList.add('hide');
            setTimeout(() => successAlert.style.display = 'none', 500); // Ensure it's removed after fade-out
        }
    }, 5000);

    // Fade-out error alert
    setTimeout(() => {
        const errorAlert = document.getElementById('error-alert');
        if (errorAlert) {
            errorAlert.classList.add('hide');
            setTimeout(() => errorAlert.style.display = 'none', 500);
        }
    }, 5000);
</script>
<?php include 'footer.php'; ?>