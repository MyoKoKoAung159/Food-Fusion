<?php
include "./connection_db/connection_db.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['regiseterEmail']);
    var_dump($email); // or print_r($email);
    error_log("Email: " . $email);
    $password = trim($_POST['registerPassword']);
    $confirm_password = trim($_POST['registerCPassword']);
    $errors = [];

    // Server-side validation
    if (empty($first_name)) {
        $errors[] = "First Name is required";
    }
    if (empty($last_name)) {
        $errors[] = "Last Name is required";
    }
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    if ($password != $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    if (empty($errors)) {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
    
        if ($stmt->num_rows > 0) {
            $_SESSION['error'] = "Email already exists.";
            header('Location: index.php');
            exit;
        } else {
            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);
    
            if ($stmt->execute()) {
                $_SESSION['success'] = "Registration successful! You can now log in.";
                header('Location: index.php');
                exit;
            } else {
                $_SESSION['error'] = "Registration failed. Please try again.";
                header('Location: index.php');
                exit;
            }
        }
    
    } else {
        $_SESSION['errors'] = $errors;
    }
}
?>
