<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

// Check if token is provided in the URL
if (!isset($_GET['token']) && !isset($_POST['token'])) {
    die("Invalid request. No token provided.");
}

$token = $_GET['token'] ?? $_POST['token'];

// Verify the token and check expiration
$stmt = $pdo->prepare("SELECT id, email FROM users WHERE reset_token = ? AND reset_expires > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("This password reset link is invalid or has expired.");
}

// Handle the form submission for the new password
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if (empty($newPassword) || empty($confirmPassword)) {
        $error = "Please fill out both password fields.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "Passwords do not match.";
    } elseif (strlen($newPassword) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Hash the new password securely
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update the database and clear the reset token
        $updateQuery = "UPDATE users SET password_hash = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?";
        $updateStmt = $pdo->prepare($updateQuery);
        
        if ($updateStmt->execute([$hashedPassword, $user['id']])) {
            $success = "Your password has been reset successfully. You can now <a href='login.php'>log in</a>.";
        } else {
            $error = "Failed to reset password. Please try again.";
        }
    }
}
?>

<!-- HTML Form would go here -->