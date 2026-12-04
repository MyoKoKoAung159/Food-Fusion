<?php
// Start the session at the very top of the file
session_start();

$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="./images/logo.png" type="image/png">
    <title>FoodFusion</title>
</head>

<body>
    <?php
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-primary" role="alert">'
            . $_SESSION['success'] .
            '</div>';
        unset($_SESSION['success']);
    } ?>

    <?php
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-primary" role="alert">'
            . $_SESSION['error'] .
            '</div>';
        unset($_SESSION['error']);
    } ?>

    <header>
        <!-- First Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light firstnav">
            <div class="container-fluid">
                <!-- Logo and Social Media Icons -->
                <a class="navbar-brand" href="index.php">
                    <img src="./images/logo.png" alt="Logo" width="50" height="50">
                    <span class="logo-name">FoodFusion</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#firstNavbarContent" aria-controls="firstNavbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="firstNavbarContent">
                    <div class="social-icons ms-auto">
                        <a href="https://www.facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                        <a href="https://www.youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
                        <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                    <!-- Login and Register Buttons -->
                    <div class="d-flex rbutton">
                        <?php if ($isLoggedIn): ?>
                            <span class="me-3">Welcome, <?= $_SESSION['user']['first_name']; ?></span>
                            <a href="logout.php" class="btn btn-danger">Logout</a>
                        <?php else: ?>
                            <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Second Navbar (Pages and Search Bar) -->
        <nav class="navbar navbar-expand-lg navbar-dark secondnav">
            <div class="container-fluid">
                <a class="navbar-brand d-lg-none" href="#">Menu</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#secondNavbarContent" aria-controls="secondNavbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="secondNavbarContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about_us.php">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="recipe_detail.php">Recipe Collection</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="community_cookbook.php">Community Cookbook</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="culinary_resource.php">Culinary Resources</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="educational_resource.php">Educational Resources</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact_us.php">Contact Us</a>
                        </li>
                    </ul>
                    <!-- Search Bar -->
                    <form method="GET" action="recipe_detail.php" class="d-flex">
                        <input type="text" class="form-control" name="search" placeholder="Search for recipes" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button type="submit" class="btn btn-primary ml-2">Search</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>


    <!-- Modal for Login -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="login.php">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="enter password">
                        </div>
                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Register -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">Register</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="errorMessages" class="text-danger mb-3"></div>
                    <form method="POST" action="register.php" id="registerForm">
                        <div class="mb-3">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" placeholder="enter first name">
                        </div>
                        <div class="mb-3">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" placeholder="enter last name">
                        </div>
                        <div class="mb-3">
                            <label for="regiseterEmail" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="regiseterEmail" name="regiseterEmail" placeholder="name@example.com">
                        </div>
                        <div class="mb-3">
                            <label for="registerPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="registerPassword" name="registerPassword" placeholder="enter password">
                        </div>
                        <div class="mb-3">
                            <label for="registerCPassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="registerCPassword" name="registerCPassword" placeholder="confirm password">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>