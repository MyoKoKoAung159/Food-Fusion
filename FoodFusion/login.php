<?php
session_start();
include "./connection_db/connection_db.php";

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email); // Bind parameters
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_array(MYSQLI_ASSOC);

    if ($user) {
        $now = new DateTime();
        if ($user['lock_until'] && $now < new DateTime($user['lock_until'])) {
            $_SESSION['error'] = "Your account is locked. Please try again after " . $user['lock_until'] . ".";
        } elseif (password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'first_name' => $user['first_name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            $stmt = $conn->prepare("UPDATE users SET failed_attempts = 0, lock_until = NULL WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $_SESSION['success'] = "Login successful!";
            header('Location: index.php');
            exit;
        } else {
            $failedAttempts = $user['failed_attempts'] + 1;
            $lockUntil = null;

            if ($failedAttempts >= 3) {
                $lockUntil = (new DateTime())->modify('+3 minutes')->format('Y-m-d H:i:s');
                $_SESSION['error'] = "Too many failed attempts. Your account is locked for 3 minutes.";
            }else {
                $_SESSION['error'] = "Invalid password. You have " . (3 - $failedAttempts) . " attempt(s) left.";
            }

            $stmt = $conn->prepare("UPDATE users SET failed_attempts = ?, lock_until = ? WHERE email = ?");
            $stmt->bind_param("iss", $failedAttempts, $lockUntil, $email);
            $stmt->execute();
        }
    } else {
        $_SESSION['error'] = "No account found with this email.";
    }
    header('Location: index.php');
    exit;
}
?>
