<?php
include 'header.php';
$isLoggedIn = isset($_SESSION['user']);

include './connection_db/connection_db.php';

$userEmail = $isLoggedIn ? $_SESSION['user']['email'] : '';
$user_id = $_SESSION['user']['id'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($isLoggedIn) {
        $email = htmlspecialchars($_POST['email']);
        $inquiryType = htmlspecialchars($_POST['inquiry_type']);
        $recipeRequest = htmlspecialchars($_POST['recipe_request']);
        $feedback = htmlspecialchars($_POST['feedback']);

        $stmt = $conn->prepare(
            "INSERT INTO contact_us (user_id, email, inquiry_type, recipe_request, feedback) 
            VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("issss", $user_id, $email, $inquiryType, $recipeRequest, $feedback);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Your message has been sent successfully!";
        } else {
            $_SESSION['error'] = "An error occurred. Please try again later.";
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "You must be logged in to send a message.";
    }
    echo '<script type="text/javascript">
            window.location.href = "contact_us.php";
          </script>';
    exit;
}
?>

<div class="contact-page">
    <div class="contact-container">
        <h2 class="text-center mb-4">Contact Us</h2>
        <?php if (!$isLoggedIn): ?>
            <div class="alert alert-warning text-center" role="alert">
                Please log in to send us a message.
            </div>
        <?php endif; ?>

        <?php if (isset($successMessage)): ?>
            <div class="alert alert-success text-center" role="alert">
                <?= $successMessage; ?>
            </div>
        <?php elseif (isset($errorMessage)): ?>
            <div class="alert alert-danger text-center" role="alert">
                <?= $errorMessage; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="contact-form">
            <div class="mb-3">
                <label for="email" class="form-label">Your Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($userEmail); ?>" <?= $isLoggedIn ? 'readonly' : ''; ?> required>
            </div>
            <div class="mb-3">
                <label for="inquiry_type" class="form-label">Inquiry Type</label>
                <select name="inquiry_type" id="inquiry_type" class="form-select" required>
                    <option value="">Select an option</option>
                    <option value="General Inquiry">General Inquiry</option>
                    <option value="Recipe Request">Recipe Request</option>
                    <option value="Feedback">Feedback</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="recipe_request" class="form-label">Recipe Request (if applicable)</label>
                <textarea name="recipe_request" id="recipe_request" class="form-control" rows="3" placeholder="Describe your recipe request (optional)"></textarea>
            </div>
            <div class="mb-3">
                <label for="feedback" class="form-label">Feedback</label>
                <textarea name="feedback" id="feedback" class="form-control" rows="3" placeholder="Provide your feedback"></textarea>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary" <?= !$isLoggedIn ? 'disabled' : ''; ?>>Send Message</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>